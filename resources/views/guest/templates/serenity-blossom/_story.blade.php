{{-- ─── LOVE STORY SECTION ───────────────────────────────────── --}}
<section id="story" class="relative py-20 px-6 overflow-hidden">
    <div class="max-w-2xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p class="text-xs uppercase tracking-[0.3em] text-[#537a99] font-semibold mb-2">
                Kisah Kasih
            </p>
            <h2 class="font-script text-4xl sm:text-5xl text-[#223547] mb-8">
                {{ $couple->getSectionTitle('story', 'Cerita Cinta Kami') }}
            </h2>
        </div>

        {{-- Story Card Container --}}
        <div data-aos="fade-up" data-aos-duration="1200"
             class="bg-white/85 backdrop-blur-xl border border-pink-100 rounded-[36px] p-8 sm:p-10 shadow-xl shadow-pink-900/5 text-left relative leading-relaxed text-xs sm:text-sm text-[#455a64]">
            
            {{-- Decorative Blossom Header --}}
            <div class="flex items-center justify-center gap-3 mb-6">
                <div class="h-px bg-gradient-to-r from-transparent to-[#d87a88]/40 w-16"></div>
                <span class="text-lg">🌸</span>
                <div class="h-px bg-gradient-to-l from-transparent to-[#d87a88]/40 w-16"></div>
            </div>

            <div class="space-y-4 font-content whitespace-pre-line text-justify sm:text-center">
                {{ $couple->story }}
            </div>

            {{-- Closing Heart Monogram --}}
            <div class="mt-8 pt-6 border-t border-pink-100/70 text-center">
                <span class="font-script text-2xl sm:text-3xl text-[#d87a88]">
                    {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
                </span>
            </div>

        </div>

    </div>
</section>
