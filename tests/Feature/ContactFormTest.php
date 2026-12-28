<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_message_is_emailed_and_the_form_is_cleared(): void
    {
        Mail::fake();
        config(['app.contact_email' => 'owner@example.com']);

        Livewire::test('contact-form')
            ->set('name', 'Ama')
            ->set('email', 'ama@example.com')
            ->set('message', 'I need a website')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('name', '')
            ->assertSet('message', '')
            ->assertSee('Thanks, your message has been sent.');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
            return $mail->hasTo('owner@example.com')
                && $mail->envelope()->subject === 'Contact Message: Ama'
                && str_contains($mail->render(), 'I need a website')
                && str_contains($mail->render(), 'ama@example.com');
        });
    }

    public function test_invalid_message_is_rejected(): void
    {
        Mail::fake();

        Livewire::test('contact-form')
            ->set('email', 'not-an-email')
            ->call('save')
            ->assertHasErrors(['name' => 'required', 'email' => 'email', 'message' => 'required']);

        Mail::assertNothingSent();
    }

    public function test_message_can_be_up_to_1000_characters(): void
    {
        Mail::fake();
        config(['app.contact_email' => 'owner@example.com']);

        $form = Livewire::test('contact-form')->set('name', 'Ama')->set('email', 'ama@example.com');

        $form->set('message', str_repeat('a', 1001))->call('save')->assertHasErrors(['message' => 'max']);
        $form->set('message', str_repeat('a', 1000))->call('save')->assertHasNoErrors();

        Mail::assertSentCount(1);
    }
}
