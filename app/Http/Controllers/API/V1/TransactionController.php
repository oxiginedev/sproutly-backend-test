<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1;

use App\Actions\Transaction\CreateTransactionAction;
use App\Http\Requests\Transactions\CreateTransactionRequest;
use App\Http\Requests\Transactions\ExportTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Jobs\ExportTransactionsJob;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

final class TransactionController
{
    public function index(Request $request)
    {
        $user = $request->user();

        $perPage = $request->query('per_page', '20');
        $page = $request->query('page', null);

        $transactions = Transaction::query()
            ->whereHas('sourceWallet', fn (Builder $query) => $query->where('user_id', $user->id))
            ->orWhereHas('destinationWallet', fn (Builder $query) => $query->where('user_id', $user->id))
            ->with('entries')
            ->latest()
            ->simplePaginate(
                perPage: $perPage,
                page: $page,
            );

        return TransactionResource::collection($transactions);
    }

    public function store(CreateTransactionRequest $request, CreateTransactionAction $createTransactionAction)
    {
        $createTransactionAction->handle($request->validated());

        return response()->json([
            'message' => 'Transaction created',
        ]);
    }

    public function export(ExportTransactionRequest $request): JsonResponse
    {
        $from = $request->date('from') ?? Carbon::now()->subDays(29);
        $to = $request->date('to') ?? Carbon::now();

        dispatch(new ExportTransactionsJob($request->user(), $from, $to));

        return response()->json([
            'message' => 'You will be notified when export is complete',
        ]);
    }
}
