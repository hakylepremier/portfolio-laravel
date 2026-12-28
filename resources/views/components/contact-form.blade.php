<?php

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|email|max:255')]
    public string $email = '';

    #[Validate('required|string|max:1000')]
    public string $message = '';

    public bool $sent = false;

    public function save(): void
    {
        $this->sent = false;
        $this->validate();

        Mail::to(config('app.contact_email'))->send(new ContactMessage($this->name, $this->email, $this->message));

        $this->reset();
        $this->sent = true;
    }
};
?>

<form wire:submit="save" class="grid grid-cols-[repeat(auto-fit,minmax(min(220px,100%),1fr))] gap-[18px] text-[17px]" novalidate>
    @foreach (['name' => ['Name', 'text'], 'email' => ['Email', 'email'], 'message' => ['Message', null]] as $field => [$label, $type])
        <div @class(['flex flex-col gap-1.5', 'col-span-full' => ! $type])>
            <label for="contact-{{ $field }}">{{ $label }}</label>
            @if ($type)
                <input type="{{ $type }}" id="contact-{{ $field }}" wire:model="{{ $field }}" autocomplete="{{ $field }}" class="field" required
                    @error($field) aria-invalid="true" aria-describedby="contact-{{ $field }}-error" @enderror>
            @else
                <textarea id="contact-{{ $field }}" wire:model="{{ $field }}" rows="4" maxlength="1000" class="field resize-y" required
                    @error($field) aria-invalid="true" aria-describedby="contact-{{ $field }}-error" @enderror></textarea>
            @endif
            @error($field)
                <p id="contact-{{ $field }}-error" class="text-amber">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    <div class="col-span-full flex flex-wrap items-center gap-x-6 gap-y-3">
        <button type="submit" class="button-blue" wire:loading.attr="disabled">
            <span wire:loading.remove>Send message</span>
            <span wire:loading>Sending…</span>
        </button>
        <p role="status">
            @if ($sent)
                Thanks, your message has been sent.
            @endif
        </p>
    </div>
</form>
