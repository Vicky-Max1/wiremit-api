<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Recipient;
use App\Models\Transfer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transfer>
 */
class TransferFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'recipient_id' => Recipient::factory(),
            'amount' => '50.00',
            'fee' => '2.00',
            'total' => '52.00',
            'status' => 'PENDING',
        ];
    }

    public function forSavedRecipient(Recipient $recipient): static
    {
        return $this->state(fn (array $attributes): array => [
            'customer_id' => $recipient->customer_id,
            'recipient_id' => $recipient->getKey(),
        ]);
    }
}
