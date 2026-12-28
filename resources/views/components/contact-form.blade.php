<?php

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Mary\Traits\Toast;

new class extends Component
{
    use Toast;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|email|max:255')]
    public string $email = '';

    #[Validate('required|string|max:1000')]
    public string $message = '';

    public function save(): void
    {
        $this->validate();

        Mail::to(config('app.contact_email'))->send(new ContactMessage($this->name, $this->email, $this->message));

        $this->reset();
        $this->success('Your message has been sent successfully');
    }
};
?>

<div class="contact-form p-8 bg-gray-100 rounded-2xl dark:bg-gray-900 dark:text-gray-300" data-theme="mytheme">
    <x-form wire:submit="save">
        <x-input label="Name" wire:model="name" placeholder="Enter your name" icon="o-user" clearable
            class="text-base input-primary dark:border-accent dark:bg-gray-800 dark:text-gray-100" />

        <x-input label="E-mail" type="email" wire:model="email" placeholder="Enter your email" icon="o-envelope" clearable
            class="text-base input-primary dark:border-accent dark:bg-gray-800 dark:text-gray-100" />

        <x-textarea label="Message" wire:model="message" placeholder="Enter your message" hint="Max 1000 chars"
            rows="5" class="px-4 py-2 leading-7 textarea-primary dark:border-accent dark:bg-gray-800 dark:text-gray-100" />

        <x-slot:actions>
            <x-button label="Submit" class="text-white btn-primary" type="submit" spinner="save" />
        </x-slot:actions>
    </x-form>
</div>
