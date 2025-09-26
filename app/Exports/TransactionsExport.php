<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;

final class TransactionsExport implements FromQuery
{
    use Exportable;

    public function __construct(
        private User $user,
        private Carbon $from,
        private Carbon $to,
    ) {}

    public function query()
    {
        return Transaction::query()
            ->whereHas('sourceWallet', function ($query) {
                $query->where('user_id', $this->user->id);
            })
            ->whereHas('destinationWallet', function ($query) {
                $query->where('user_id', $this->user->id);
            })
            ->whereBetween('created_at', [$this->from, $this->to])
            ->latest();
    }
}
