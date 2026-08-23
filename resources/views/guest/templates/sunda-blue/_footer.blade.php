{{-- ─── CLOSING & THANK YOU / PENUTUP ──────────────────────── --}}
<section class="thank-you relative py-24 px-6 overflow-hidden bg-[#637f94] text-white text-center">
    {{-- Background Texture --}}
    <div class="absolute inset-0 opacity-20 pointer-events-none bg-cover bg-center"
         style="background-image: url('https://api.owlink.id/uploads/contenful/kjk_2.jpg');"></div>

    <div class="relative z-10 max-w-lg mx-auto">
        <p class="font-content text-sm sm:text-base leading-relaxed text-[#f2e8e8]/95 mb-8">
            Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu kepada kami.
        </p>

        <p class="font-content text-xs uppercase tracking-widest text-[#f2e8e8]/80 mb-2">
            Kami yang berbahagia,
        </p>

        <h3 class="font-title text-4xl sm:text-5xl text-[#f2e8e8] drop-shadow-md mb-2">
            {{ $couple->bride_name }} <span class="text-2xl font-content font-light text-[#f2e8e8]/80">&amp;</span> {{ $couple->groom_name }}
        </h3>

        <p class="font-content text-xs text-[#f2e8e8]/80 mt-1">Beserta Keluarga Besar Kedua Mempelai</p>
    </div>
</section>

{{-- Footer Watermark --}}
<footer class="py-8 text-center text-xs bg-[#414e53] text-[#f2e8e8]/70 font-content">
    <p>Made with ❤️ using <span class="font-semibold text-white">NikahYuk</span></p>
    <p class="text-[10px] opacity-60 mt-0.5">nikahyuk.my.id</p>
</footer>
