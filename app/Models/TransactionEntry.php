<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TransactionEntryStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class TransactionEntry extends Model
{
    use HasUuids;

    public function credit(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'transactions',
            'debit_entry',
            'credit_entry'
        )
            ->withTimestamps()
            ->withPivot('id')
            ->using(Transaction::class);
    }

    public function debit(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'transactions',
            'credit_entry',
            'debit_entry'
        )
            ->withTimestamps()
            ->withPivot('id')
            ->using(Transaction::class);
    }

    public function sourceWallet()
    {
        return $this->belongsTo(Wallet::class, 'source_wallet_id');
    }

    public function destinationWallet()
    {
        return $this->belongsTo(Wallet::class, 'destination_wallet_id');
    }

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'status' => TransactionEntryStatus::class,
        ];
    }
}
