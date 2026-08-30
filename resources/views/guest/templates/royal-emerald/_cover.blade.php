{{-- ─── ROYAL EMERALD OPENING COVER SCREEN ────────────────────────── --}}
<div id="invitation-cover"
     x-show="!opened"
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-gradient-to-b from-[#021511] via-[#062b22] to-[#010b09] text-[#f9f6f0] select-none p-4"
     @if(!empty($isBuilder)) style="display: none !important;" @endif>

    {{-- Botanical Arch & Gold Shimmer Background --}}
    <div class="absolute inset-0 pointer-events-none opacity-20 flex items-center justify-center">
        <svg viewBox="0 0 400 600" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full max-w-lg text-[#d4af37]">
            <path d="M50 550 V200 C50 100 150 50 200 50 C250 50 350 100 350 200 V550" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4"/>
            <path d="M70 550 V210 C70 120 160 70 200 70 C240 70 330 120 330 210 V550" stroke="currentColor" stroke-width="0.75"/>
            <circle cx="200" cy="50" r="8" stroke="currentColor" stroke-width="1.5"/>
            <circle cx="200" cy="50" r="3" fill="currentColor"/>
        </svg>
    </div>

    {{-- Central Royal Glass Card --}}
    <div class="relative z-20 w-full max-w-sm px-6 py-8 rounded-[2rem] text-center border border-[#d4af37]/40 shadow-2xl backdrop-blur-xl bg-[#062b22]/90 flex flex-col items-center justify-between min-h-[580px] max-h-[92vh] overflow-y-auto">
        
        {{-- Top Royal Badge --}}
        <div class="pt-2">
            <div class="flex items-center justify-center gap-2 mb-2">
                <span class="h-px w-6 bg-[#d4af37]/60"></span>
                <span class="text-xs uppercase tracking-[0.3em] text-[#d4af37] font-garamond font-semibold">
                    <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
                </span>
                <span class="h-px w-6 bg-[#d4af37]/60"></span>
            </div>
            <p class="text-xs uppercase tracking-[0.25em] text-[#8fa39e] font-garamond font-medium">
                <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
            </p>
        </div>

        {{-- Couple Portrait Arch Frame --}}
        <div data-builder-photo="couple_photo" class="inline-block relative my-3">
            @if($couple->couple_photo_url)
            <div class="relative w-32 h-44 shrink-0">
                <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#d4af37] shadow-2xl bg-[#021511]">
                    <img src="{{ $couple->couple_photo_url }}"
                         alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                         class="w-full h-full object-cover">
                </div>
                <div class="absolute -inset-1.5 rounded-t-full rounded-b-3xl border border-[#d4af37]/30 pointer-events-none"></div>
            </div>
            @else
            <div class="w-24 h-24 my-3 rounded-full border-2 border-[#d4af37] flex items-center justify-center bg-[#021511] text-[#d4af37] font-garamond text-3xl shadow-xl">
                {{ substr($couple->bride_name, 0, 1) }} &amp; {{ substr($couple->groom_name, 0, 1) }}
            </div>
            @endif
        </div>

        {{-- Couple Names in Luxury Serif --}}
        <div class="my-auto py-1 w-full">
            <h1 class="font-garamond text-3xl sm:text-4xl text-[#f9f6f0] leading-snug drop-shadow-md">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="font-playfair italic text-xl text-[#d4af37]">&amp;</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
            <h1 class="font-garamond text-3xl sm:text-4xl text-[#f9f6f0] leading-snug drop-shadow-md">
                {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="mt-3 inline-flex items-center gap-1.5 px-4 py-1 rounded-full border border-[#d4af37]/40 bg-[#021511]/80 text-xs text-[#d4af37] font-garamond">
                <svg class="w-3.5 h-3.5 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
            </div>
            @endif
        </div>

        {{-- Guest Recipient & Open Button --}}
        <div class="pt-3 pb-2 w-full">
            <div class="mb-4 p-3.5 rounded-2xl bg-[#021511]/90 border border-[#d4af37]/30 shadow-inner">
                <p class="text-[11px] text-[#8fa39e] font-garamond mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <p class="font-garamond text-lg text-[#f9f6f0] font-bold tracking-wide break-words line-clamp-2">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                @if(!empty($guest))
                    @if($guest->category === 'vip')
                        <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#d4af37]/20 text-[#fef08a] border border-[#d4af37]/40 font-garamond">
                            Tamu Kehormatan (VIP)
                        </span>
                    @elseif($guest->category === 'family')
                        <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-900/60 text-emerald-200 border border-emerald-500/40 font-garamond">
                            Keluarga Besar
                        </span>
                    @endif
                    @if($guest->table_number)
                        <p class="text-xs font-semibold text-[#d4af37] font-garamond mt-1">Meja: {{ $guest->table_number }}</p>
                    @endif
                    @if($guest->custom_greeting)
                        <p class="text-xs text-[#f9f6f0]/80 italic font-garamond mt-1">&ldquo;{{ $guest->custom_greeting }}&rdquo;</p>
                    @endif
                @endif
                <p class="text-[10px] text-[#8fa39e]/70 italic mt-1">*Mohon maaf bila ada kesalahan penulisan nama &amp; gelar</p>
            </div>

            <button type="button"
                    @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                    class="w-full py-3.5 px-6 rounded-full font-garamond font-bold text-sm text-[#021511] bg-gradient-to-r from-[#d4af37] via-[#fef08a] to-[#d4af37] hover:brightness-110 transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-xl flex items-center justify-center gap-2 cursor-pointer border border-[#fef08a]/60">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#021511]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="tracking-widest uppercase">Buka Undangan</span>
            </button>
        </div>
    </div>
</div>
