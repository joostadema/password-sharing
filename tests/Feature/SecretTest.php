<?php

namespace Tests\Feature;

use App\Models\Secret;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecretTest extends TestCase
{
    // empty database on each test
    use RefreshDatabase;

    public function test_a_secret_can_be_created(): void
    {
        $data = [
            'ciphertext' => 'encrypted-password-abc123',
            'iv' => '0123456789abcdef',
            'expires_at' => now('Europe/Amsterdam')->addDays(3)->toDateString(), // imitate dutch datepicker
            'max_uses' => 1,
        ];

        $response = $this->postJson(route('secrets.store'), $data);

        $response->assertCreated();
        $response->assertJsonStructure(['url']);

        $this->assertDatabaseHas('secrets', [
            'ciphertext' => 'encrypted-password-abc123',
            'iv' => '0123456789abcdef',
            'max_uses' => 1,
            'use_count' => 0,
        ]);
    }

    public function test_a_secret_can_be_revealed(): void
    {
        $secret = Secret::create([
            'ciphertext' => 'encrypted-password-abc123',
            'iv' => '0123456789abcdef',
            'expires_at' => now()->addDays(3),
            'max_uses' => 2,
        ]);

        $response = $this->postJson(route('secrets.reveal', $secret));

        $response->assertOk();
        $response->assertJson([
            'ciphertext' => 'encrypted-password-abc123',
            'iv' => '0123456789abcdef',
        ]);
        $this->assertSame(1, $secret->fresh()->use_count);
    }

    public function test_a_secret_is_deleted_after_final_use(): void
    {
        $secret = Secret::create([
            'ciphertext' => 'encrypted-password-abc123',
            'iv' => '0123456789abcdef',
            'expires_at' => now()->addDays(3),
            'max_uses' => 1,
        ]);

        $this->postJson(route('secrets.reveal', $secret))->assertOk();

        $this->assertDatabaseMissing('secrets', ['id' => $secret->id]);

        $this->postJson(route('secrets.reveal', $secret))->assertNotFound();
    }
}
