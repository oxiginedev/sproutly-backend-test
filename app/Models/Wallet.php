<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Currency;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read string $id
 * @property-read string $user_id
 * @property-read Currency $currency
 * @property-read int $book_balance
 * @property-read int $available_balance
 * @property-read CarbonImmutable $created_at
 * @property-read CarbonImmutable $updated_at
 * @property-read User $user
 */
final class Wallet extends Model
{
    use HasFactory;
    use HasUuids;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function debitTransactionEntries(): HasMany
    {
        return $this->hasMany(TransactionEntry::class, 'source_wallet_id');
    }

    public function creditTransactionEntries(): HasMany
    {
        return $this->hasMany(TransactionEntry::class, 'destination_wallet_id');
    }

    protected function casts(): array
    {
        return [
            'currency' => Currency::class,
        ];
    }
}
