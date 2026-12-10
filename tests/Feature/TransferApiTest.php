<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Recipient;
use App\Models\Transfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransferApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_returns_ok(): void
    {
        $this->getJson('/health')
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);
    }

    public function test_customer_can_create_a_transfer_to_their_saved_recipient(): void
    {
        $customer = Customer::factory()->create();
        $recipient = Recipient::factory()->for($customer)->create();

        $this->postJson('/transfers', [
            'customerId' => $customer->id,
            'recipientId' => $recipient->id,
            'amount' => '100.00',
        ])
            ->assertCreated()
            ->assertJsonPath('data.customerId', $customer->id)
            ->assertJsonPath('data.recipientId', $recipient->id)
            ->assertJsonPath('data.amount', '100.00')
            ->assertJsonPath('data.fee', '3.00')
            ->assertJsonPath('data.total', '103.00')
            ->assertJsonPath('data.status', 'PENDING');

        $this->assertDatabaseHas('transfers', [
            'customer_id' => $customer->id,
            'recipient_id' => $recipient->id,
            'amount' => '100.00',
            'fee' => '3.00',
            'total' => '103.00',
            'status' => 'PENDING',
        ]);
    }

    public function test_transfer_creation_rejects_invalid_amount(): void
    {
        $customer = Customer::factory()->create();
        $recipient = Recipient::factory()->for($customer)->create();

        $this->postJson('/transfers', [
            'customerId' => $customer->id,
            'recipientId' => $recipient->id,
            'amount' => '9.99',
        ])
            ->assertBadRequest()
            ->assertJsonStructure(['message']);
    }

    public function test_transfer_creation_rejects_a_recipient_owned_by_another_customer(): void
    {
        $customer = Customer::factory()->create();
        $anotherCustomer = Customer::factory()->create();
        $recipient = Recipient::factory()->for($anotherCustomer)->create();

        $this->postJson('/transfers', [
            'customerId' => $customer->id,
            'recipientId' => $recipient->id,
            'amount' => '50.00',
        ])
            ->assertBadRequest()
            ->assertJsonStructure(['message']);
    }

    public function test_customer_can_retrieve_a_transfer(): void
    {
        $recipient = Recipient::factory()->create();
        $transfer = Transfer::factory()->forSavedRecipient($recipient)->create();

        $this->getJson("/transfers/{$transfer->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $transfer->id)
            ->assertJsonPath('data.status', 'PENDING');
    }

    public function test_customer_transfer_list_can_be_filtered_by_status(): void
    {
        $recipient = Recipient::factory()->create();

        $pendingTransfer = Transfer::factory()
            ->forSavedRecipient($recipient)
            ->create();

        Transfer::factory()
            ->forSavedRecipient($recipient)
            ->create(['status' => 'PAID']);

        $this->getJson("/customers/{$recipient->customer_id}/transfers?status=PENDING")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $pendingTransfer->id);
    }

    public function test_pending_transfer_can_be_cancelled(): void
    {
        $recipient = Recipient::factory()->create();
        $transfer = Transfer::factory()->forSavedRecipient($recipient)->create();

        $this->patchJson("/transfers/{$transfer->id}/cancel")
            ->assertOk()
            ->assertJsonPath('data.status', 'CANCELLED');

        $this->assertDatabaseHas('transfers', [
            'id' => $transfer->id,
            'status' => 'CANCELLED',
        ]);
    }

    public function test_non_pending_transfer_cannot_be_cancelled(): void
    {
        $recipient = Recipient::factory()->create();
        $transfer = Transfer::factory()
            ->forSavedRecipient($recipient)
            ->create(['status' => 'PAID']);

        $this->patchJson("/transfers/{$transfer->id}/cancel")
            ->assertStatus(409)
            ->assertJsonStructure(['message']);
    }

    public function test_missing_transfer_returns_not_found(): void
    {
        $this->getJson('/transfers/999999')
            ->assertNotFound();
    }

    public function test_transfer_creation_converts_dollars_to_cents_before_calculating_the_fee(): void
    {
        $customer = Customer::factory()->create();
        $recipient = Recipient::factory()->for($customer)->create();

        $this->postJson('/transfers', [
            'customerId' => $customer->id,
            'recipientId' => $recipient->id,
            'amount' => '67.50',
        ])
            ->assertCreated()
            ->assertJsonPath('data.amount', '67.50')
            ->assertJsonPath('data.fee', '2.03')
            ->assertJsonPath('data.total', '69.53');

        $this->assertDatabaseHas('transfers', [
            'customer_id' => $customer->id,
            'recipient_id' => $recipient->id,
            'amount' => '67.50',
            'fee' => '2.03',
            'total' => '69.53',
        ]);
    }
}
