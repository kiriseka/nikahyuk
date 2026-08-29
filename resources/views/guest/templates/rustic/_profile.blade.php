{{-- ─── RUSTIC PROFILE SECTION ─────────────────────────────────── --}}
<section id="profile" data-builder-section="profile" class="relative py-20 px-6 text-center" data-aos="fade-up">
    <div class="max-w-4xl mx-auto">
        <p data-builder-section="profile" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#7c6043] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('profile', 'Pasangan Mempelai') }}
        </p>
        <h2 data-builder-section="profile" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-[#5c4a35] italic mb-3">
            {{ $couple->getSectionTitle('profile', 'Mempelai yang Berbahagia') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#7c6043]/50 mx-auto mb-6"></div>
        <p data-builder-section="profile" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-[#5c4a35] opacity-80 max-w-md mx-auto mb-12 leading-relaxed">
            {{ $couple->getSectionContent('profile', 'Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Dengan memohon rahmat dan ridho-Nya, kami mengumumkan pernikahan kami:') }}
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
            {{-- Bride Card --}}
            <div class="bg-[#fdfbf7] rounded-3xl p-8 border-2 border-dashed border-[#7c6043]/30 shadow-md flex flex-col items-center justify-between text-center" data-aos="fade-right">
                <div>
                    <div class="w-32 h-44 rounded-t-full rounded-b-lg overflow-hidden mb-5 border-2 border-[#7c6043] bg-[#f0e9dc] shadow-sm mx-auto relative" data-builder-photo="bride_photo">
                        @if($couple->bride_photo_url)
                            <img src="{{ $couple->bride_photo_url }}" alt="{{ $couple->bride_name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center font-serif text-4xl text-[#7c6043] italic">
                                {{ $couple->bride_initial }}
                            </div>
                        @endif
                    </div>

                    <span class="text-[10px] uppercase tracking-widest font-semibold px-3 py-1 rounded-full bg-[#f0e9dc] text-[#7c6043] border border-[#7c6043]/30 mb-2 inline-block">
                        Mempelai Wanita
                    </span>

                    <h3 class="font-serif text-2xl font-bold text-[#7c6043] my-2">
                        <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
                    </h3>
                    <p class="text-xs font-semibold text-[#5c4a35] tracking-widest uppercase mb-3">
                        (<span data-builder-field="bride_nickname">{{ $couple->bride_nickname ?? $couple->bride_name }}</span>)
                    </p>

                    <p data-builder-field="bride_parents" class="text-xs text-[#5c4a35] leading-relaxed max-w-xs mx-auto mb-4">
                        {{ $couple->bride_parents ?? 'Putri tercinta dari Keluarga' }}
                    </p>
                </div>

                <a id="bride-instagram-link"
                   href="{{ $couple->bride_instagram_clean ? 'https://instagram.com/' . $couple->bride_instagram_clean : 'https://instagram.com' }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full border border-[#7c6043]/40 bg-[#f0e9dc] hover:bg-[#7c6043] hover:text-white text-xs text-[#7c6043] transition-colors">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span data-builder-field="bride_instagram">{{ '@' . ($couple->bride_instagram_clean ?? 'instagram') }}</span>
                </a>
            </div>

            {{-- Groom Card --}}
            <div class="bg-[#fdfbf7] rounded-3xl p-8 border-2 border-dashed border-[#7c6043]/30 shadow-md flex flex-col items-center justify-between text-center" data-aos="fade-left">
                <div>
                    <div class="w-32 h-44 rounded-t-full rounded-b-lg overflow-hidden mb-5 border-2 border-[#7c6043] bg-[#f0e9dc] shadow-sm mx-auto relative" data-builder-photo="groom_photo">
                        @if($couple->groom_photo_url)
                            <img src="{{ $couple->groom_photo_url }}" alt="{{ $couple->groom_name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center font-serif text-4xl text-[#7c6043] italic">
                                {{ $couple->groom_initial }}
                            </div>
                        @endif
                    </div>

                    <span class="text-[10px] uppercase tracking-widest font-semibold px-3 py-1 rounded-full bg-[#f0e9dc] text-[#7c6043] border border-[#7c6043]/30 mb-2 inline-block">
                        Mempelai Pria
                    </span>

                    <h3 class="font-serif text-2xl font-bold text-[#7c6043] my-2">
                        <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
                    </h3>
                    <p class="text-xs font-semibold text-[#5c4a35] tracking-widest uppercase mb-3">
                        (<span data-builder-field="groom_nickname">{{ $couple->groom_nickname ?? $couple->groom_name }}</span>)
                    </p>

                    <p data-builder-field="groom_parents" class="text-xs text-[#5c4a35] leading-relaxed max-w-xs mx-auto mb-4">
                        {{ $couple->groom_parents ?? 'Putra tercinta dari Keluarga' }}
                    </p>
                </div>

                <a id="groom-instagram-link"
                   href="{{ $couple->groom_instagram_clean ? 'https://instagram.com/' . $couple->groom_instagram_clean : 'https://instagram.com' }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full border border-[#7c6043]/40 bg-[#f0e9dc] hover:bg-[#7c6043] hover:text-white text-xs text-[#7c6043] transition-colors">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span data-builder-field="groom_instagram">{{ '@' . ($couple->groom_instagram_clean ?? 'instagram') }}</span>
                </a>
            </div>
        </div>
    </div>
</section>
