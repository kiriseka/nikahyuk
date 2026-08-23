<?php

namespace App\Livewire;

use App\Models\Couple;
use App\Models\Guest;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class RsvpForm extends Component
{
    public Couple $couple;

    #[Validate('required|string|max:255')]
    public string $guestName = '';

    #[Validate('required|in:attending,declined')]
    public string $rsvpStatus = 'attending';

    #[Validate('required|integer|min:1|max:10')]
    public int $partySize = 1;

    #[Validate('nullable|string|max:500')]
    public string $dietaryNotes = '';

    public bool $submitted = false;

    public function mount(Couple $couple, string $prefillName = ''): void
    {
        $this->couple = $couple;
        $this->guestName = $prefillName;
    }

    public function submit(): void
    {
        $this->validate();

        // Rate limiting: 3 submissions per IP per 5 minutes
        $key = 'rsvp_'.request()->ip().'_'.$this->couple->id;
        if (cache()->get($key, 0) >= 3) {
            $this->addError('guestName', 'Terlalu banyak percobaan. Coba lagi dalam 5 menit.');

            return;
        }
        cache()->increment($key);
        cache()->put($key, cache()->get($key), now()->addMinutes(5));

        Guest::create([
            'couple_id' => $this->couple->id,
            'name' => $this->guestName,
            'unique_token' => Str::random(32),
            'rsvp_status' => $this->rsvpStatus,
            'party_size' => $this->rsvpStatus === 'attending' ? $this->partySize : 1,
            'dietary_notes' => $this->dietaryNotes,
            'responded_at' => now(),
        ]);

        $this->submitted = true;
    }

    public function render(): View
    {
        return view('livewire.rsvp-form');
    }
}
