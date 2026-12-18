<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_submission_saves_message_and_dispatches_job(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Tanya Kolaborasi',
            'message' => 'Halo, saya tertarik berkolaborasi pada proyek web.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Tanya Kolaborasi',
        ]);

        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_invalid_contact_submission_fails_validation_and_does_not_dispatch_job(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
            'message' => 'pendek',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contacts', 0);
        Queue::assertNothingPushed();
    }
}
