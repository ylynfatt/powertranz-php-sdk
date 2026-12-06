<?php

declare(strict_types=1);

namespace PowerTranz\Enum;

/**
 * Transaction type codes returned in gateway responses.
 *
 * Void is 4 and refund is 5, as the sandbox reports them: a void response
 * carries TransactionType 4 and a refund response 5. Version 0.2.2 and
 * earlier had the two swapped.
 */
enum TransactionType: int
{
    case AUTH    = 1;
    case SALE    = 2;
    case CAPTURE = 3;
    case VOID    = 4;
    case REFUND  = 5;
    case CREDIT  = 6;

    public function label(): string
    {
        return match ($this) {
            self::AUTH    => 'Authorisation',
            self::SALE    => 'Sale',
            self::CAPTURE => 'Capture',
            self::REFUND  => 'Refund',
            self::VOID    => 'Void',
            self::CREDIT  => 'Credit',
        };
    }
}
