<?php

declare(strict_types=1);

namespace App\Rules;

use App\Models\Wallet;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class SufficientWalletBalance implements ValidationRule
{
    public function __construct(private string $walletId) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $wallet = Wallet::query()->firstWhere('id', $this->walletId);

        if ((int) $value > (int) ($wallet?->available_balance ?? 0)) {
            $fail('The :attribute is more than the wallet balance.');
        }
    }
}
