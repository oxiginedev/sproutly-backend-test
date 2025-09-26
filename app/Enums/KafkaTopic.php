<?php

declare(strict_types=1);

namespace App\Enums;

enum KafkaTopic: string
{
    case TRANSACTIONS = 'transactions';
}
