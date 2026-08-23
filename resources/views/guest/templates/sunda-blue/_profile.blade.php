{{-- ─── GROOM & BRIDE PROFILES ─────────────────────────────── --}}
<section id="coupleProfile" class="relative py-20 px-6 overflow-hidden bg-[#637f94] text-white">
    <div class="relative z-10 max-w-xl mx-auto text-center">
        <p class="text-xs uppercase tracking-[0.25em] text-[#f2e8e8]/80 font-medium font-content mb-2">
            Pasangan Mempelai
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#f2e8e8] mb-12 drop-shadow-md">
            Mempelai Bahagia
        </h2>

        <div class="space-y-12 sm:space-y-16">
            {{-- 1. Mempelai Wanita (Bride) --}}
            <div class="p-6 sm:p-8 rounded-3xl bg-[#f2e8e8] text-[#414e53] shadow-2xl border border-[#414e53]/20 relative overflow-hidden text-center sm:text-left flex flex-col sm:flex-row items-center gap-6">
                {{-- Arched Photo Frame --}}
                <div class="relative w-36 h-48 sm:w-40 sm:h-52 shrink-0">
                    <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#637f94] shadow-md bg-stone-100">
                        @if($couple->galleryPhotos->isNotEmpty())
                        <img src="{{ $couple->galleryPhotos->first()->url }}" alt="{{ $couple->bride_name }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-stone-200 text-stone-400 font-title text-3xl">
                            {{ substr($couple->bride_name, 0, 1) }}
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Bride Details --}}
                <div class="flex-1">
                    <p class="text-xs uppercase tracking-widest text-[#637f94] font-semibold font-content mb-1">Mempelai Wanita</p>
                    <h3 class="font-title text-3xl sm:text-4xl text-[#414e53] font-bold leading-tight">
                        {{ $couple->bride_name }}
                    </h3>
                    @if($couple->bride_parents)
                    <p class="font-content text-xs text-[#45535e] mt-2 leading-relaxed">
                        Putri dari {{ $couple->bride_parents }}
                    </p>
                    @endif

                    @if($couple->bride_instagram)
                    <a href="https://instagram.com/{{ ltrim($couple->bride_instagram, '@') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 mt-4 px-3.5 py-1.5 rounded-full bg-[#637f94] text-white text-xs font-content hover:bg-[#414e53] transition-colors shadow-xs">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        <span>{{ '@' . ltrim($couple->bride_instagram, '@') }}</span>
                    </a>
                    @endif
                </div>
            </div>

            {{-- Divider Ampersand --}}
            <div class="flex items-center justify-center gap-4">
                <div class="h-px w-16 bg-[#f2e8e8]/40"></div>
                <span class="font-title text-4xl text-[#f2e8e8] font-bold">&amp;</span>
                <div class="h-px w-16 bg-[#f2e8e8]/40"></div>
            </div>

            {{-- 2. Mempelai Pria (Groom) --}}
            <div class="p-6 sm:p-8 rounded-3xl bg-[#f2e8e8] text-[#414e53] shadow-2xl border border-[#414e53]/20 relative overflow-hidden text-center sm:text-right flex flex-col sm:flex-row-reverse items-center gap-6">
                {{-- Arched Photo Frame --}}
                <div class="relative w-36 h-48 sm:w-40 sm:h-52 shrink-0">
                    <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#637f94] shadow-md bg-stone-100">
                        @if($couple->galleryPhotos->count() > 1)
                        <img src="{{ $couple->galleryPhotos->skip(1)->first()->url }}" alt="{{ $couple->groom_name }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-stone-200 text-stone-400 font-title text-3xl">
                            {{ substr($couple->groom_name, 0, 1) }}
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Groom Details --}}
                <div class="flex-1">
                    <p class="text-xs uppercase tracking-widest text-[#637f94] font-semibold font-content mb-1">Mempelai Pria</p>
                    <h3 class="font-title text-3xl sm:text-4xl text-[#414e53] font-bold leading-tight">
                        {{ $couple->groom_name }}
                    </h3>
                    @if($couple->groom_parents)
                    <p class="font-content text-xs text-[#45535e] mt-2 leading-relaxed">
                        Putra dari {{ $couple->groom_parents }}
                    </p>
                    @endif

                    @if($couple->groom_instagram)
                    <a href="https://instagram.com/{{ ltrim($couple->groom_instagram, '@') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 mt-4 px-3.5 py-1.5 rounded-full bg-[#637f94] text-white text-xs font-content hover:bg-[#414e53] transition-colors shadow-xs">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        <span>{{ '@' . ltrim($couple->groom_instagram, '@') }}</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
