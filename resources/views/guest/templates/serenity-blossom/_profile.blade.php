{{-- ─── BRIDE & GROOM PROFILE SECTION ───────────────────────── --}}
<section id="profile" data-builder-section="profile" class="relative py-20 px-6 overflow-hidden">
    <div class="max-w-3xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p data-builder-section="profile" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-semibold mb-2">
                {{ $couple->getSectionSubtitle('profile', 'Pasangan Mempelai') }}
            </p>
            <h2 data-builder-section="profile" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547] mb-3">
                {{ $couple->getSectionTitle('profile', 'Mempelai yang Berbahagia') }}
            </h2>
            <p data-builder-section="profile" data-builder-part="content" class="text-xs sm:text-sm text-[#537a99] max-w-md mx-auto mb-12 leading-relaxed">
                {{ $couple->getSectionContent('profile', 'Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Dengan memohon rahmat dan ridho-Nya, kami mengumumkan pernikahan kami:') }}
            </p>
        </div>

        {{-- Couple Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 sm:gap-10 items-stretch">
            
            {{-- 1. Bride Card --}}
            <div data-aos="fade-right" data-aos-duration="1200"
                 class="bg-white/80 backdrop-blur-xl border border-pink-100 rounded-[36px] p-7 sm:p-9 shadow-xl shadow-pink-900/5 flex flex-col items-center justify-between text-center relative group hover:shadow-2xl transition-all duration-300">
                
                {{-- Fluttering Butterfly Ornament --}}
                <div class="absolute -top-3 -right-3 w-10 h-10 animate-flutter">
                    <svg class="w-8 h-8 text-[#d87a88]" viewBox="0 0 64 64" fill="currentColor">
                        <path d="M32 28 C28 14 12 10 6 18 C0 26 8 42 28 34 C30 33 32 30 32 28 Z" class="wing-left" fill="#d87a88"/>
                        <path d="M32 28 C36 14 52 10 58 18 C64 26 56 42 36 34 C34 33 32 30 32 28 Z" class="wing-right" fill="#e28e9b"/>
                    </svg>
                </div>

                <div>
                    {{-- Bride Photo --}}
                    <div class="w-36 h-36 sm:w-44 sm:h-44 rounded-full p-1.5 bg-gradient-to-tr from-[#d87a88] via-white to-[#edf4f9] shadow-lg mx-auto mb-5 relative" data-builder-photo="bride_photo">
                        <div class="w-full h-full rounded-full overflow-hidden bg-[#fdf2f5] flex items-center justify-center">
                            @if($couple->bride_photo_url)
                                <img src="{{ $couple->bride_photo_url }}" alt="{{ $couple->bride_name }}" class="w-full h-full object-cover">
                            @else
                                <span class="font-serif text-3xl sm:text-4xl text-[#d87a88] font-bold">
                                    {{ mb_substr($couple->bride_nickname ?? $couple->bride_name, 0, 1) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Bride Full Name --}}
                    <h3 class="font-serif text-xl sm:text-2xl font-bold text-[#223547] mb-1">
                        <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
                    </h3>

                    {{-- Bride Nickname --}}
                    <p class="text-xs font-semibold text-[#d87a88] tracking-widest uppercase mb-3">
                        (<span data-builder-field="bride_nickname">{{ $couple->bride_nickname ?? $couple->bride_name }}</span>)
                    </p>

                    {{-- Bride Parents --}}
                    <p data-builder-field="bride_parents" class="text-xs text-[#537a99] leading-relaxed max-w-xs mx-auto mb-4">
                        {{ $couple->bride_parents ?? 'Putri tercinta dari Keluarga' }}
                    </p>
                </div>

                {{-- Bride Instagram Link --}}
                <a id="bride-instagram-link"
                   href="{{ $couple->bride_instagram_clean ? 'https://instagram.com/' . $couple->bride_instagram_clean : 'https://instagram.com' }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#fdf2f5] hover:bg-pink-100 text-[#d87a88] text-xs font-medium transition-colors cursor-pointer group">
                    <svg class="w-3.5 h-3.5 fill-current transition-transform group-hover:scale-110" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span>@<span data-builder-field="bride_instagram">{{ $couple->bride_instagram_clean ?? 'instagram' }}</span></span>
                </a>
            </div>

            {{-- 2. Groom Card --}}
            <div data-aos="fade-left" data-aos-duration="1200"
                 class="bg-white/80 backdrop-blur-xl border border-sky-100 rounded-[36px] p-7 sm:p-9 shadow-xl shadow-sky-900/5 flex flex-col items-center justify-between text-center relative group hover:shadow-2xl transition-all duration-300">
                
                {{-- Fluttering Butterfly Ornament --}}
                <div class="absolute -top-3 -left-3 w-10 h-10 animate-flutter" style="animation-delay: 1s;">
                    <svg class="w-8 h-8 text-[#537a99]" viewBox="0 0 64 64" fill="currentColor">
                        <path d="M32 28 C28 14 12 10 6 18 C0 26 8 42 28 34 C30 33 32 30 32 28 Z" class="wing-left" fill="#537a99"/>
                        <path d="M32 28 C36 14 52 10 58 18 C64 26 56 42 36 34 C34 33 32 30 32 28 Z" class="wing-right" fill="#7b9eb8"/>
                    </svg>
                </div>

                <div>
                    {{-- Groom Photo --}}
                    <div class="w-36 h-36 sm:w-44 sm:h-44 rounded-full p-1.5 bg-gradient-to-tr from-[#537a99] via-white to-[#fdf2f5] shadow-lg mx-auto mb-5 relative" data-builder-photo="groom_photo">
                        <div class="w-full h-full rounded-full overflow-hidden bg-[#edf4f9] flex items-center justify-center">
                            @if($couple->groom_photo_url)
                                <img src="{{ $couple->groom_photo_url }}" alt="{{ $couple->groom_name }}" class="w-full h-full object-cover">
                            @else
                                <span class="font-serif text-3xl sm:text-4xl text-[#537a99] font-bold">
                                    {{ mb_substr($couple->groom_nickname ?? $couple->groom_name, 0, 1) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Groom Full Name --}}
                    <h3 class="font-serif text-xl sm:text-2xl font-bold text-[#223547] mb-1">
                        <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
                    </h3>

                    {{-- Groom Nickname --}}
                    <p class="text-xs font-semibold text-[#537a99] tracking-widest uppercase mb-3">
                        (<span data-builder-field="groom_nickname">{{ $couple->groom_nickname ?? $couple->groom_name }}</span>)
                    </p>

                    {{-- Groom Parents --}}
                    <p data-builder-field="groom_parents" class="text-xs text-[#537a99] leading-relaxed max-w-xs mx-auto mb-4">
                        {{ $couple->groom_parents ?? 'Putra tercinta dari Keluarga' }}
                    </p>
                </div>

                {{-- Groom Instagram Link --}}
                <a id="groom-instagram-link"
                   href="{{ $couple->groom_instagram_clean ? 'https://instagram.com/' . $couple->groom_instagram_clean : 'https://instagram.com' }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#edf4f9] hover:bg-sky-100 text-[#537a99] text-xs font-medium transition-colors cursor-pointer group">
                    <svg class="w-3.5 h-3.5 fill-current transition-transform group-hover:scale-110" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span>@<span data-builder-field="groom_instagram">{{ $couple->groom_instagram_clean ?? 'instagram' }}</span></span>
                </a>
            </div>

        </div>

    </div>
</section>
