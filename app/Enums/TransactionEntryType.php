<?php

declare(strict_types=1);

namespace App\Enums;

enum TransactionEntryType: string
{
    case CREDIT = 'credit';
    case DEBIT = 'debit';
}
