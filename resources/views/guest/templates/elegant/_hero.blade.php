<section class="relative min-h-screen flex flex-col items-center justify-center text-center overflow-hidden"
         style="background-color: var(--c-secondary);">

    {{-- Decorative floral corner ornaments --}}
    <div class="absolute top-0 left-0 w-40 h-40 opacity-20 pointer-events-none" aria-hidden="true">
        <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0 Q50 50 0 100 Q50 50 100 0" stroke="currentColor" stroke-width="1.5" class="text-primary"/>
            <circle cx="100" cy="0" r="3" fill="currentColor" class="text-primary"/>
            <circle cx="0" cy="100" r="3" fill="currentColor" class="text-primary"/>
        </svg>
    </div>
    <div class="absolute top-0 right-0 w-40 h-40 opacity-20 pointer-events-none rotate-90" aria-hidden="true">
        <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0 Q50 50 0 100 Q50 50 100 0" stroke="currentColor" stroke-width="1.5" class="text-primary"/>
        </svg>
    </div>

    <div class="relative z-10 px-6 py-20 max-w-lg mx-auto">
        {{-- Guest greeting --}}
        @if($guestName)
        <div class="mb-6">
            <p class="font-sans text-xs tracking-[0.3em] uppercase mb-1 opacity-70" style="color: var(--c-accent);">
                Kepada Yth.
            </p>
            <p class="font-invitation text-2xl italic" style="color: var(--c-primary);">
                {{ $guestName }}
            </p>
            @if(isset($guest) && $guest)
                <div class="mt-2 flex items-center justify-center gap-2 flex-wrap">
                    @if($guest->isVip())
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                            ⭐ Tamu Kehormatan (VIP)
                        </span>
                    @elseif($guest->isFamily())
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            🏡 Keluarga Besar
                        </span>
                    @elseif($guest->isCloseFriend())
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-100 text-sky-800 border border-sky-300">
                            ✨ Sahabat Dekat
                        </span>
                    @endif

                    @if($guest->table_number)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-800 border border-stone-300">
                            🪑 Meja: {{ $guest->table_number }}
                        </span>
                    @endif
                </div>
                @if($guest->custom_greeting)
                    <p class="mt-3 text-xs italic font-sans text-stone-600 bg-white/70 backdrop-blur-xs p-2.5 rounded-xl border border-stone-200/60 max-w-sm mx-auto">
                        "{{ $guest->custom_greeting }}"
                    </p>
                @endif
            @endif
        </div>
        @endif

        {{-- Opening Badge --}}
        <p class="font-sans text-xs tracking-[0.25em] uppercase mb-4 opacity-70" style="color: var(--c-accent);">
            {{ $couple->greeting_badge_text }}
        </p>

        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-70" style="color: var(--c-accent);">
            {{ $couple->cover_title_text }}
        </p>

        {{-- Couple Picture Arch Frame --}}
        @if($couple->couple_photo_url)
        <div class="relative mx-auto w-44 h-60 sm:w-52 sm:h-68 my-6">
            <div class="w-full h-full rounded-t-full rounded-b-lg overflow-hidden border-2 shadow-lg"
                 style="border-color: var(--c-primary); background-color: var(--c-secondary);">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
            <div class="absolute -inset-1.5 rounded-t-full rounded-b-xl border opacity-40 pointer-events-none"
                 style="border-color: var(--c-primary);"></div>
        </div>
        @endif

        {{-- Bride & Groom names --}}
        <h1 class="font-invitation text-5xl md:text-7xl leading-tight mb-3" style="color: var(--c-charcoal, #2d2d2d);">
            {{ $couple->bride_name }}
        </h1>
        <div class="flex items-center justify-center gap-4 my-3">
            <div class="h-px w-16" style="background-color: var(--c-primary); opacity: 0.5;"></div>
            <span class="font-invitation text-2xl italic" style="color: var(--c-primary);">&amp;</span>
            <div class="h-px w-16" style="background-color: var(--c-primary); opacity: 0.5;"></div>
        </div>
        <h1 class="font-invitation text-5xl md:text-7xl leading-tight mb-10" style="color: var(--c-charcoal, #2d2d2d);">
            {{ $couple->groom_name }}
        </h1>

        {{-- Date --}}
        @if($couple->wedding_date)
        <div class="inline-block border rounded-sm px-8 py-4 mb-10" style="border-color: var(--c-primary); opacity: 0.9;">
            <p class="font-sans text-xs tracking-[0.3em] uppercase mb-1 opacity-60" style="color: var(--c-accent);">
                {{ $couple->wedding_date->translatedFormat('l') }}
            </p>
            <p class="font-invitation text-2xl" style="color: var(--c-primary);">
                {{ $couple->wedding_date->translatedFormat('d F Y') }}
            </p>
        </div>
        @endif

        {{-- Venue --}}
        @if($couple->venue_name)
        <p class="font-sans text-sm opacity-70" style="color: var(--c-accent);">
            {{ $couple->venue_name }}
        </p>
        @if($couple->venue_address)
        <p class="font-sans text-xs mt-1 opacity-50" style="color: var(--c-accent);">
            {{ $couple->venue_address }}
        </p>
        @endif
        @endif

        {{-- Scroll cue --}}
        <div class="mt-16 flex flex-col items-center gap-2 animate-bounce opacity-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" style="color: var(--c-primary);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
</section>
