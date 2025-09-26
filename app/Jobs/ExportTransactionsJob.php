<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Exports\TransactionsExport;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

final class ExportTransactionsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private User $user,
        private Carbon $from,
        private Carbon $to,
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $filename = sprintf('transaction_%s-%s.csv', $this->from->toDateString(), $this->to->toDateString());

        Excel::store(new TransactionsExport($this->user, $this->from, $this->to), $filename);
    }
}
