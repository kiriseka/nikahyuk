{{-- ─── GROOM & BRIDE PROFILES ─────────────────────────────── --}}
<section id="coupleProfile" class="relative py-20 px-6 overflow-hidden bg-gradient-to-b from-[#526f84] via-[#466377] to-[#526f84] text-white" data-builder-section="profile">
    <div class="relative z-10 max-w-xl mx-auto text-center">
        
        {{-- Section Subtitle & Title --}}
        <p class="text-xs uppercase tracking-[0.3em] text-[#f5e6a3] font-serif-royal font-semibold mb-2"
           data-aos="fade-up">
            Pasangan Mempelai
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] mb-12 drop-shadow-md"
            data-aos="fade-up" data-aos-delay="100">
            Mempelai Bahagia
        </h2>

        <div class="space-y-12 sm:space-y-16">
            
            {{-- 1. Mempelai Wanita (Bride) with 3D Scroll Parallax & AOS --}}
            <div class="relative">
                {{-- Floral Stem Behind Card --}}
                <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                     alt="Floral Accent" 
                     class="absolute -top-12 -left-4 sm:-left-8 w-20 sm:w-28 pointer-events-none z-0 opacity-85 animation-stem-sway-left filter drop-shadow-md">
                
                <div data-parallax-3d="card"
                     data-tilt-3d
                     data-aos="fade-right"
                     data-aos-duration="900"
                     class="parallax-3d-card p-6 sm:p-8 rounded-[36px] bg-[#fbf7f4] text-[#37474f] shadow-2xl border-2 border-[#d4af37]/40 relative z-10 overflow-hidden text-center sm:text-left flex flex-col sm:flex-row items-center gap-6 group hover:shadow-[0_25px_50px_rgba(34,50,61,0.5)] transition-all">
                    
                    {{-- Corner Flourishes --}}
                    <div class="corner-flourish corner-flourish-tl text-[#d4af37]">
                        <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
                    </div>
                    <div class="corner-flourish corner-flourish-br text-[#d4af37]">
                        <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
                    </div>

                    {{-- Arched Photo Frame with Glow Ring --}}
                    <div class="relative w-36 h-48 sm:w-40 sm:h-52 shrink-0">
                        <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-3 border-[#d4af37] shadow-lg bg-stone-100 relative z-10">
                            @if($couple->bride_photo_url)
                            <img src="{{ $couple->bride_photo_url }}" alt="<span data-builder-field="bride_name">{{ $couple->bride_name }}</span>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @else
                            <div class="w-full h-full flex items-center justify-center bg-[#526f84]/10 text-[#526f84] font-title text-4xl">
                                {{ substr($couple->bride_name, 0, 1) }}
                            </div>
                            @endif
                        </div>
                        <div class="absolute -inset-1.5 rounded-t-full rounded-b-2xl border border-[#d4af37]/30 pointer-events-none transition-all group-hover:scale-105 group-hover:border-[#d4af37]/60"></div>
                    </div>

                    {{-- Bride Details --}}
                    <div class="flex-1 w-full">
                        <span class="inline-block px-3.5 py-0.5 rounded-full bg-[#526f84]/15 text-[#354a59] text-[11px] font-serif-royal font-bold uppercase tracking-wider mb-1 shadow-xs">
                            Mempelai Wanita
                        </span>
                        <h3 class="font-title text-3xl sm:text-4xl text-[#22323d] font-bold leading-tight my-1">
                            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
                        </h3>
                        @if($couple->bride_parents)
                        <p class="font-content text-xs text-[#526f84] mt-2 leading-relaxed">
                            Putri tercinta dari: <br>
                            <strong class="text-[#22323d] font-semibold"><span data-builder-field="bride_parents">{{ $couple->bride_parents }}</span></strong>
                        </p>
                        @endif

                        @if($couple->bride_instagram)
                        <a href="https://instagram.com/{{ ltrim($couple->bride_instagram, '@') }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 mt-4 px-4 py-1.5 rounded-full bg-[#354a59] text-[#f5e6a3] text-xs font-content font-medium hover:bg-[#22323d] hover:text-white transition-all transform hover:scale-105 shadow-md group/btn">
                            <svg class="w-3.5 h-3.5 fill-current text-[#f5e6a3] group-hover/btn:rotate-12 transition-transform" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                            <span>{{ '@' . ltrim($couple->bride_instagram, '@') }}</span>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Foreground Overlapping Bush --}}
                <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
                     alt="Botanical Bush" 
                     class="absolute -bottom-6 -left-6 sm:-left-8 w-28 sm:w-40 pointer-events-none z-20 opacity-90 animation-flora-sway-left filter drop-shadow-xl">
            </div>

            {{-- Cultural Divider Ampersand with Gunungan/Siger motif --}}
            <div class="flex items-center justify-center gap-4 py-2" data-aos="zoom-in" data-aos-duration="800">
                <div class="h-px w-20 bg-gradient-to-r from-transparent via-[#f5e6a3] to-transparent"></div>
                <div class="w-11 h-11 rounded-full border-2 border-[#d4af37] bg-[#354a59] flex items-center justify-center shadow-lg gold-aura-pulse">
                    <span class="font-serif-royal text-xl text-[#f5e6a3] font-bold">&amp;</span>
                </div>
                <div class="h-px w-20 bg-gradient-to-r from-transparent via-[#f5e6a3] to-transparent"></div>
            </div>

            {{-- 2. Mempelai Pria (Groom) with 3D Scroll Parallax & AOS --}}
            <div class="relative">
                {{-- Floral Stem Behind Card --}}
                <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                     alt="Floral Accent" 
                     class="absolute -top-12 -right-4 sm:-right-8 w-20 sm:w-28 pointer-events-none z-0 opacity-85 animation-stem-sway-right filter drop-shadow-md">

                <div data-parallax-3d="card"
                     data-tilt-3d
                     data-aos="fade-left"
                     data-aos-duration="900"
                     class="parallax-3d-card p-6 sm:p-8 rounded-[36px] bg-[#fbf7f4] text-[#37474f] shadow-2xl border-2 border-[#d4af37]/40 relative z-10 overflow-hidden text-center sm:text-right flex flex-col sm:flex-row-reverse items-center gap-6 group hover:shadow-[0_25px_50px_rgba(34,50,61,0.5)] transition-all">
                    
                    {{-- Corner Flourishes --}}
                    <div class="corner-flourish corner-flourish-tr text-[#d4af37]">
                        <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
                    </div>
                    <div class="corner-flourish corner-flourish-bl text-[#d4af37]">
                        <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
                    </div>

                    {{-- Arched Photo Frame with Glow Ring --}}
                    <div class="relative w-36 h-48 sm:w-40 sm:h-52 shrink-0">
                        <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-3 border-[#d4af37] shadow-lg bg-stone-100 relative z-10">
                            @if($couple->groom_photo_url)
                            <img src="{{ $couple->groom_photo_url }}" alt="<span data-builder-field="groom_name">{{ $couple->groom_name }}</span>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @else
                            <div class="w-full h-full flex items-center justify-center bg-[#526f84]/10 text-[#526f84] font-title text-4xl">
                                {{ substr($couple->groom_name, 0, 1) }}
                            </div>
                            @endif
                        </div>
                        <div class="absolute -inset-1.5 rounded-t-full rounded-b-2xl border border-[#d4af37]/30 pointer-events-none transition-all group-hover:scale-105 group-hover:border-[#d4af37]/60"></div>
                    </div>

                    {{-- Groom Details --}}
                    <div class="flex-1 w-full">
                        <span class="inline-block px-3.5 py-0.5 rounded-full bg-[#526f84]/15 text-[#354a59] text-[11px] font-serif-royal font-bold uppercase tracking-wider mb-1 shadow-xs">
                            Mempelai Pria
                        </span>
                        <h3 class="font-title text-3xl sm:text-4xl text-[#22323d] font-bold leading-tight my-1">
                            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
                        </h3>
                        @if($couple->groom_parents)
                        <p class="font-content text-xs text-[#526f84] mt-2 leading-relaxed">
                            Putra tercinta dari: <br>
                            <strong class="text-[#22323d] font-semibold"><span data-builder-field="groom_parents">{{ $couple->groom_parents }}</span></strong>
                        </p>
                        @endif

                        @if($couple->groom_instagram)
                        <a href="https://instagram.com/{{ ltrim($couple->groom_instagram, '@') }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 mt-4 px-4 py-1.5 rounded-full bg-[#354a59] text-[#f5e6a3] text-xs font-content font-medium hover:bg-[#22323d] hover:text-white transition-all transform hover:scale-105 shadow-md group/btn">
                            <svg class="w-3.5 h-3.5 fill-current text-[#f5e6a3] group-hover/btn:rotate-12 transition-transform" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                            <span>{{ '@' . ltrim($couple->groom_instagram, '@') }}</span>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Foreground Overlapping Bush --}}
                <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
                     alt="Botanical Bush" 
                     class="absolute -bottom-6 -right-6 sm:-right-8 w-28 sm:w-40 pointer-events-none z-20 opacity-90 animation-flora-sway-right filter drop-shadow-xl">
            </div>

        </div>
    </div>
</section>
