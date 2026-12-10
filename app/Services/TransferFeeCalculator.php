<?php

namespace App\Services;

final class TransferFeeCalculator
{
    private const FEE_PERCENT = 3;

    private const MINIMUM_FEE_CENTS = 200;

    public function calculateFeeCents(int $amountCents): int
    {
        $percentageFeeCents = intdiv(
            ($amountCents * self::FEE_PERCENT) + 50,
            100,
        );

        return max($percentageFeeCents, self::MINIMUM_FEE_CENTS);
    }
}
