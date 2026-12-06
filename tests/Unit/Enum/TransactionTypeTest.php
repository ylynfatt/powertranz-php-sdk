<?php

declare(strict_types=1);

namespace PowerTranz\Tests\Unit\Enum;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PowerTranz\Enum\TransactionType;

/**
 * The numeric TransactionType values the gateway sends.
 *
 * PowerTranz's developer docs are password-protected, so these are pinned to
 * what the sandbox actually returned: an authorization (1), a sale (2), a
 * capture (3), a void (4) and a partial refund (5), each read from the
 * verbatim response.
 */
final class TransactionTypeTest extends TestCase
{
    /**
     * @return array<string, array{int, TransactionType}>
     */
    public static function observedCodes(): array
    {
        return [
            'authorization' => [1, TransactionType::AUTH],
            'sale'          => [2, TransactionType::SALE],
            'capture'       => [3, TransactionType::CAPTURE],
            'void'          => [4, TransactionType::VOID],
            'refund'        => [5, TransactionType::REFUND],
        ];
    }

    #[DataProvider('observedCodes')]
    public function testMatchesTheCodeTheSandboxSent(int $code, TransactionType $expected): void
    {
        self::assertSame($expected, TransactionType::from($code));
    }
}
