<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Mail\ContactMessageMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_submission_success_queues_email()
    {
        Mail::fake();

        $payload = [
            'name' => 'Jean Michel',
            'email' => 'jean@example.com',
            'phone' => '0102030405',
            'subject' => 'Besoin d\'un consultant',
            'content' => 'Bonjour, ceci est un test.'
        ];

        $response = $this->postJson('/contact', $payload);

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('messages', [
            'email' => 'jean@example.com'
        ]);

        Mail::assertQueued(ContactMessageMail::class);
    }

    public function test_contact_form_requires_name_and_email()
    {
        $response = $this->postJson('/contact', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email', 'content']);
    }
}
