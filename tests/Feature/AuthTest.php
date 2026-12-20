<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_a_landlord_registers_with_a_phone_number_written_in_any_common_way(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mama Neema',
            'phone' => '+255 712 345 678',
            'password' => 'siri123',
            'password_confirmation' => 'siri123',
        ]);

        $response->assertRedirect(route('properties.create'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['name' => 'Mama Neema', 'phone' => '0712345678', 'email' => null]);
    }

    public function test_registration_refuses_a_number_that_is_not_a_tanzanian_mobile(): void
    {
        $this->withSession(['locale' => 'en'])->post('/register', [
            'name' => 'Someone',
            'phone' => '0212345678',
            'password' => 'siri123',
            'password_confirmation' => 'siri123',
        ])->assertSessionHasErrors(['phone' => 'Enter a Tanzanian mobile number, e.g. 0712 345 678.']);

        $this->assertGuest();
    }

    public function test_a_phone_number_can_only_have_one_account(): void
    {
        User::factory()->create(['phone' => '0712345678']);

        $this->withSession(['locale' => 'en'])->post('/register', [
            'name' => 'Someone',
            'phone' => '0712 345 678',
            'password' => 'siri123',
            'password_confirmation' => 'siri123',
        ])->assertSessionHasErrors(['phone' => 'This phone number already has an account. Sign in instead.']);
    }

    public function test_a_landlord_signs_in_with_phone_and_password(): void
    {
        User::factory()->create(['phone' => '0754000111', 'password' => 'siri123']);

        $this->post('/login', ['phone' => '255754000111', 'password' => 'siri123'])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_a_wrong_password_does_not_sign_in(): void
    {
        User::factory()->create(['phone' => '0754000111', 'password' => 'siri123']);

        $this->withSession(['locale' => 'en'])->post('/login', ['phone' => '0754000111', 'password' => 'wrong'])
            ->assertSessionHasErrors(['phone' => 'The phone number or password is wrong.']);

        $this->assertGuest();
    }

    public function test_landlord_pages_send_guests_to_sign_in(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}
