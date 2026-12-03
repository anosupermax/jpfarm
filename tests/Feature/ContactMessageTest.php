<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_contact_message_can_be_submitted(): void
    {
        $response = $this->post(route('contact.submit'), [
            'name' => 'Ada Obi',
            'email' => 'ada@example.com',
            'phone' => '0800 000 0000',
            'interest' => 'Farm visit',
            'message' => 'I would like to visit the farm next week.',
        ]);

        $response
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Ada Obi',
            'email' => 'ada@example.com',
            'interest' => 'Farm visit',
        ]);
    }

    public function test_a_contact_message_can_be_submitted_without_a_phone_number(): void
    {
        $response = $this->post(route('contact.submit'), [
            'name' => 'Chidi Eze',
            'email' => 'chidi@example.com',
            'interest' => 'Fresh produce supply',
            'message' => 'Please share your current maize volumes.',
        ]);

        $response->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'chidi@example.com',
            'phone' => null,
        ]);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->from(route('contact'))
            ->post(route('contact.submit'), []);

        $response
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'interest', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }
}
