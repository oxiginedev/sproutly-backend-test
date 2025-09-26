<?php

declare(strict_types=1);

use App\Actions\Transaction\CreateTransactionAction;
use App\Enums\Currency;
use App\Enums\TransactionEntryStatus;
use App\Enums\TransactionEntryType;
use App\Events\TransactionCreated;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

it('creates a transaction and updates wallet balances', function () {
    Event::fake();

    $sourceWallet = Wallet::factory()->create([
        'book_balance' => 10000,
        'available_balance' => 10000,
        'currency' => Currency::NGN,
    ]);

    $destinationWallet = Wallet::factory()->create([
        'book_balance' => 5000,
        'available_balance' => 5000,
        'currency' => Currency::NGN,
    ]);

    $data = [
        'source_wallet_id' => $sourceWallet->id,
        'destination_wallet_id' => $destinationWallet->id,
        'amount' => 2000,
        'transaction_type' => 'transfer',
        'entry_type' => TransactionEntryType::DEBIT,
        'narration' => 'Test transfer',
    ];

    (new CreateTransactionAction())->handle($data);

    $sourceWallet->refresh();
    $destinationWallet->refresh();

    expect($sourceWallet->book_balance)->toBe(8000)
        ->and($sourceWallet->available_balance)->toBe(8000)
        ->and($destinationWallet->book_balance)->toBe(7000)
        ->and($destinationWallet->available_balance)->toBe(7000);

    $transaction = Transaction::where('source_wallet_id', $sourceWallet->id)->first();

    expect($transaction)->not->toBeNull();

    $entries = $transaction->entries;

    expect($entries)->toHaveCount(2);

    $debitEntry = $entries->firstWhere('entry_type', TransactionEntryType::DEBIT);
    $creditEntry = $entries->firstWhere('entry_type', TransactionEntryType::CREDIT);

    expect($debitEntry)->not->toBeNull()
        ->and($debitEntry->wallet_id)->toBe($sourceWallet->id)
        ->and($debitEntry->amount)->toBe(2000)
        ->and($debitEntry->status)->toBe(TransactionEntryStatus::PENDING);

    expect($creditEntry)->not->toBeNull()
        ->and($creditEntry->wallet_id)->toBe($destinationWallet->id)
        ->and($creditEntry->amount)->toBe(2000)
        ->and($creditEntry->status)->toBe(TransactionEntryStatus::PENDING);

    Event::assertDispatched(TransactionCreated::class, function ($event) use ($transaction) {
        return $event->transaction->id === $transaction->id;
    });
});

it('throws validation exception if source wallet has insufficient balance', function () {
    Log::spy();

    $sourceWallet = Wallet::factory()->create([
        'book_balance' => 1000,
        'available_balance' => 1000,
        'currency' => Currency::NGN,
    ]);

    $destinationWallet = Wallet::factory()->create([
        'book_balance' => 5000,
        'available_balance' => 5000,
        'currency' => Currency::NGN,
    ]);

    $data = [
        'source_wallet_id' => $sourceWallet->id,
        'destination_wallet_id' => $destinationWallet->id,
        'amount' => 2000,
        'transaction_type' => 'transfer',
        'entry_type' => TransactionEntryType::DEBIT,
        'narration' => 'Test transfer',
    ];

    expect(fn () => (new CreateTransactionAction())->handle($data))
        ->toThrow(ValidationException::class);

    Log::shouldHaveReceived('error')->once();
});
