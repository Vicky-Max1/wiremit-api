<?php

namespace App\Services;

final class TransferFeeCalculator
{
    public function calculateFeeCents(int $amountCents): int
    {
        $percentageFeeCents = intdiv(($amountCents * 3) + 50, 100);

        return max($percentageFeeCents, 200);
    }
}
