<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\KafkaTopic;
use App\Events\TransactionCreated;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Junges\Kafka\Facades\Kafka;
use Junges\Kafka\Message\Message;

final class PublishTransactionToKafka implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TransactionCreated $event): void
    {
        Log::info('Attempting to publish message to kafka');

        $message = new Message(body: [
            ...$event->transaction->toArray(),
        ]);

        try {
            Kafka::publish('brokers')
                ->onTopic(KafkaTopic::TRANSACTIONS->value)
                ->withMessage($message);

            Log::info('Transaction published to kafka');
        } catch (Exception $exception) {
            Log::error('failed to publish message to kafka', [
                'kafka-topic' => KafkaTopic::TRANSACTIONS,
                'kafka-message' => $message->toArray(),
                'exception' => $exception,
            ]);
        }
    }
}
