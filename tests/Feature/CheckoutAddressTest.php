<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_shows_saved_addresses_for_logged_in_user(): void
    {
        $user = User::factory()->create();

        $address = Address::create([
            'user_id' => $user->id,
            'name' => 'Test User',
            'mobile' => '9876543210',
            'address' => 'Flat 101, Main Street',
            'landmark' => 'Near Market',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'pincode' => '302001',
            'country' => 'India',
            'is_default' => true,
        ]);

        $response = $this->actingAs($user)->get('/checkout');

        $response->assertOk()
            ->assertSee('Use saved address')
            ->assertSee($address->address)
            ->assertSee($address->city)
            ->assertSee($address->state)
            ->assertSee($address->pincode);
    }

    public function test_account_address_requires_valid_mobile_and_pincode(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/account/addresses', [
            'name' => 'Test User',
            'mobile' => 'abc',
            'country_code' => '+91',
            'address' => 'Main Street',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'pincode' => '12345',
            'country' => 'India',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['mobile', 'pincode']);
    }
}
