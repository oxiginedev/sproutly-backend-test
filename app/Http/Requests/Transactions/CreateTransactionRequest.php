<?php

declare(strict_types=1);

namespace App\Http\Requests\Transactions;

use App\Enums\TransactionEntryType;
use App\Enums\TransactionType;
use App\Rules\SufficientWalletBalance;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CreateTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'transaction_type' => ['required', 'string', Rule::enum(TransactionType::class)],
            'entry_type' => ['required', 'string', Rule::enum(TransactionEntryType::class)],
            'source_wallet_id' => [
                'sometimes',
                'string',
                Rule::exists('wallets', 'id')->where(function ($query) {
                    $query->when($this->input('entry') === 'debit', function ($q) {
                        $q->where('user_id', $this->user()->id);
                    });
                }),
            ],
            'destination_wallet_id' => [
                'sometimes',
                'string',
                Rule::exists('wallets', 'id')->where(function ($query) {
                    $query->when($this->input('entry') === 'credit', function ($q) {
                        $q->where('user_id', $this->user()->id);
                    });
                }),
            ],
            'amount' => ['required', 'integer', 'min:100'],
            'narration' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->sometimes(
            'amount',
            [new SufficientWalletBalance($this->input('source_wallet_id', 0))],
            fn ($input): bool => $this->input('entry_type') === 'debit',
        );
    }
}
