<?php

declare(strict_types=1);

namespace App\Actions\Transaction;

use App\Enums\Currency;
use App\Enums\TransactionEntryStatus;
use App\Enums\TransactionEntryType;
use App\Events\TransactionCreated;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class CreateTransactionAction
{
    public function handle(array $data)
    {
        DB::transaction(function () use ($data) {
            $sourceWalletId = data_get($data, 'source_wallet_id');

            $sourceWallet = Wallet::query()
                ->where('id', $sourceWalletId)
                ->lockForUpdate()
                ->first();

            if ($sourceWallet && $sourceWallet->available_balance < (int) $data['amount']) {
                Log::error('Attempt to debit more than available balance', [
                    'wallet_id' => $sourceWalletId,
                    'available_balance' => $sourceWallet->available_balance,
                    'attempted_debit' => $data['amount'],
                ]);

                throw ValidationException::withMessages([
                    'amount' => ['Insufficient wallet balance.'],
                ]);
            }

            $sourceWallet?->decrement('book_balance', $data['amount']);
            $sourceWallet?->decrement('available_balance', $data['amount']);

            $destinationWalletId = data_get($data, 'destination_wallet_id');

            $destinationWallet = Wallet::query()
                ->where('id', $destinationWalletId)
                ->lockForUpdate()
                ->first();

            $destinationWallet?->increment('book_balance', $data['amount']);
            $destinationWallet?->increment('available_balance', $data['amount']);

            $transaction = Transaction::create([
                'type' => $data['transaction_type'],
                'source_wallet_id' => $sourceWalletId,
                'destination_wallet_id' => $destinationWalletId,
                'narration' => $data['narration'],
            ]);

            $transaction->entries()->create([
                'reference' => Str::uuid()->getHex()->toString(),
                'entry_type' => TransactionEntryType::DEBIT,
                'wallet_id' => $sourceWalletId,
                'currency' => $sourceWallet?->currency ?? Currency::NGN,
                'amount' => $data['amount'],
                'narration' => $data['narration'],
                'status' => TransactionEntryStatus::PENDING,
            ]);

            $transaction->entries()->create([
                'reference' => Str::uuid()->getHex()->toString(),
                'entry_type' => TransactionEntryType::CREDIT,
                'wallet_id' => $destinationWalletId,
                'currency' => $destinationWallet?->currency ?? Currency::NGN,
                'amount' => $data['amount'],
                'narration' => $data['narration'] ?? null,
                'status' => TransactionEntryStatus::PENDING,
            ]);

            TransactionCreated::dispatch($transaction);
        });
    }
}
