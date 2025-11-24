<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_with_username_works(): void
    {
        // Create a user for testing
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Try to login with username
        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password',
        ]);

        // Should redirect to home page after successful login
        $response->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_email_works(): void
    {
        // Create a user for testing
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Try to login with email
        $response = $this->post('/login', [
            'username' => 'test@example.com',  // Using email in username field
            'password' => 'password',
        ]);

        // Should redirect to home page after successful login
        $response->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        // Create a user for testing
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Try to login with wrong password
        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'wrongpassword',
        ]);

        // Should redirect back with error
        $response->assertRedirect();
        $response->assertSessionHasErrors();
        $this->assertGuest();
    }
}