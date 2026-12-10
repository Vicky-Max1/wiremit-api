<?php

namespace Tests\Unit;

use App\Services\TransferFeeCalculator;
use PHPUnit\Framework\TestCase;

class TransferFeeCalculatorTest extends TestCase
{
    public function test_fee_matches_the_examples_and_rounds_half_up(): void
    {
        $calculator = new TransferFeeCalculator;

        $examples = [
            '10.00' => [1000, 200],
            '50.00' => [5000, 200],
            '66.67' => [6667, 200],
            '100.00' => [10000, 300],
            '1000.00' => [100000, 3000],
            '67.50' => [6750, 203],
        ];

        foreach ($examples as $amount => [$amountCents, $expectedFeeCents]) {
            self::assertSame(
                $expectedFeeCents,
                $calculator->calculateFeeCents($amountCents),
                "Incorrect fee for USD {$amount}.",
            );
        }
    }
}
