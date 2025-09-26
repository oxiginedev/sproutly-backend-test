<?php

declare(strict_types=1);

use App\Jobs\ExportTransactionsJob;
use App\Models\User;
use Illuminate\Support\Facades\Bus;

test('user can export transaction', function () {
    Bus::fake();

    $user = User::factory()->create();

    $response = $this->actingAs($user)->postJson(route('api.v1.transactions.export'));

    $response->assertOk();

    Bus::assertDispatched(ExportTransactionsJob::class);
});
