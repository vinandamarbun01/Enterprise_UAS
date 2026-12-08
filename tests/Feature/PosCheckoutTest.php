<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_removed_midtrans_method_is_rejected_without_creating_a_sale(): void
    {
        $user = User::create([
            'name' => 'Admin Test',
            'username' => 'admin-pos-test',
            'email' => 'admin-pos-test@example.test',
            'role' => 'admin',
            'password' => 'secret123',
        ]);

        $this->actingAs($user)
            ->postJson(route('pos.checkout'), ['payment_method' => 'midtrans'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['payment_method']);

        $this->assertDatabaseCount('sales', 0);
    }
}