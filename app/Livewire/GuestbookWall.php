<?php

namespace App\Livewire;

use App\Models\Couple;
use App\Models\GuestbookMessage;
use Illuminate\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class GuestbookWall extends Component
{
    public Couple $couple;

    #[Validate('required|string|max:100')]
    public string $guestName = '';

    #[Validate('required|string|max:1000')]
    public string $message = '';

    public bool $submitted = false;

    public function mount(Couple $couple, string $prefillName = ''): void
    {
        $this->couple = $couple;
        $this->guestName = $prefillName;
    }

    public function postMessage(): void
    {
        $this->validate();

        // Rate limiting: 2 messages per IP per 10 minutes
        $key = 'guestbook_'.request()->ip().'_'.$this->couple->id;
        if (cache()->get($key, 0) >= 2) {
            $this->addError('message', 'Terlalu banyak pesan. Coba lagi dalam 10 menit.');

            return;
        }
        cache()->increment($key);
        cache()->put($key, cache()->get($key), now()->addMinutes(10));

        GuestbookMessage::create([
            'couple_id' => $this->couple->id,
            'guest_name' => $this->guestName,
            'message' => $this->message,
            'is_approved' => true,
        ]);

        $this->reset(['message', 'submitted']);
        $this->submitted = true;
    }

    public function render(): View
    {
        $messages = collect();

        if (! empty($this->couple->id)) {
            $messages = GuestbookMessage::where('couple_id', $this->couple->id)
                ->where('is_approved', true)
                ->latest()
                ->limit(50)
                ->get();
        }

        if ($messages->isEmpty() && $this->couple->relationLoaded('guestbookMessages')) {
            $messages = $this->couple->guestbookMessages;
        }

        return view('livewire.guestbook-wall', ['messages' => $messages]);
    }
}
