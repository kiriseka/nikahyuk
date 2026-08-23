{{-- ─── CLOSING & THANK YOU / PENUTUP ──────────────────────── --}}
<section class="thank-you relative py-24 px-6 overflow-hidden bg-gradient-to-b from-[#466377] via-[#354a59] to-[#22323d] text-white text-center">
    
    {{-- Background Texture with Parallax --}}
    <div class="absolute inset-0 opacity-15 pointer-events-none bg-cover bg-center mix-blend-overlay"
         data-parallax-depth="0.1"
         style="background-image: url('https://api.owlink.id/uploads/contenful/kjk_2.jpg');"></div>

    {{-- Bottom Grass Motif --}}
    <div class="absolute bottom-0 left-0 right-0 h-16 pointer-events-none z-10 opacity-70 bg-repeat-x bg-bottom"
         style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/7E9r8DQIacHcVcxCCs2Lo3/62f3197fb320a270fa750e0238505cd1/rmputblu.png'); background-size: contain;"></div>

    <div class="relative z-10 max-w-lg mx-auto">
        
        {{-- Siger Sunda Crest with AOS --}}
        <div class="flex justify-center mb-4" data-aos="zoom-in" data-aos-duration="900">
            <svg class="w-16 h-8 text-[#f5e6a3] filter drop-shadow-md" viewBox="0 0 100 45" fill="currentColor">
                <path d="M50 0 L58 18 L68 10 L64 26 L76 20 L70 34 L85 30 L74 42 L50 36 L26 42 L15 30 L30 34 L24 20 L36 26 L32 10 L42 18 Z" opacity="0.95"/>
                <circle cx="50" cy="10" r="3" fill="#ffffff"/>
                <circle cx="35" cy="18" r="2" fill="#ffffff"/>
                <circle cx="65" cy="18" r="2" fill="#ffffff"/>
            </svg>
        </div>

        <p class="font-content text-sm sm:text-base leading-relaxed text-white/95 mb-8"
           data-aos="fade-up" data-aos-delay="100">
            Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu kepada kami.
        </p>

        <p class="font-serif-royal text-xs uppercase tracking-[0.25em] text-[#f5e6a3] mb-3 font-semibold"
           data-aos="fade-up" data-aos-delay="200">
            Kami yang berbahagia,
        </p>

        <h3 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] drop-shadow-md mb-1"
            data-aos="fade-up" data-aos-delay="300">
            {{ $couple->bride_name }}
        </h3>
        <div class="flex items-center justify-center gap-3 my-1"
             data-aos="zoom-in" data-aos-delay="350">
            <span class="h-px w-8 bg-[#d4af37]/60"></span>
            <span class="font-serif-royal text-xl text-[#f5e6a3]">&amp;</span>
            <span class="h-px w-8 bg-[#d4af37]/60"></span>
        </div>
        <h3 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] drop-shadow-md mb-3"
            data-aos="fade-up" data-aos-delay="400">
            {{ $couple->groom_name }}
        </h3>

        <p class="font-content text-xs text-white/80 mt-2"
           data-aos="fade-up" data-aos-delay="450">
            Beserta Keluarga Besar Kedua Mempelai
        </p>
    </div>
</section>

{{-- Footer Watermark --}}
<footer class="py-8 text-center text-xs bg-[#1a2832] text-[#f5e6a3]/70 font-content border-t border-[#d4af37]/20">
    <p>Made with ❤️ using <span class="font-semibold text-white">NikahYuk</span></p>
    <p class="text-[10px] opacity-60 mt-0.5 tracking-wider">nikahyuk.my.id</p>
</footer>
