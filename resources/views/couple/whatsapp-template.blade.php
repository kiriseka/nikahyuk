@extends('couple.layouts.dashboard')
@section('title', 'Template Pesan WhatsApp')

@section('dashboard-content')

<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                Template Pesan WhatsApp
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                Sesuaikan kata-kata pembuka, salam, dan format pesan yang dikirimkan saat membagikan undangan via WhatsApp.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('couple.whatsapp-blaster.index', $couple) }}"
               class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5 shadow-xs">
                <span>🚀 Buka Broadcast Blaster</span>
            </a>

            <form method="POST" action="{{ route('couple.whatsapp.reset', $couple) }}" onsubmit="return confirm('Kembalikan template ke format standar?')">
                @csrf
                <button type="submit" class="px-3 py-2 bg-white border border-stone-200 text-stone-600 hover:text-stone-900 rounded-xl text-xs font-medium transition-colors">
                    Reset ke Standar
                </button>
            </form>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <div class="flex items-center gap-2 border-b border-stone-200">
        <a href="{{ route('couple.whatsapp-blaster.index', $couple) }}"
           class="px-4 py-2.5 text-xs font-medium text-stone-500 hover:text-stone-900 transition-colors flex items-center gap-1.5">
            <span>🚀 Antrean Broadcast (Blaster)</span>
        </a>
        <a href="{{ route('couple.whatsapp.edit', $couple) }}"
           class="px-4 py-2.5 text-xs font-bold border-b-2 border-emerald-600 text-emerald-800 flex items-center gap-1.5">
            <span>✍️ Template Pesan WhatsApp</span>
        </a>
    </div>
</div>

{{-- Main Editor Card with Live Preview --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6"
     x-data="{
        template: @js($currentTemplate),
        brideName: @js($couple->bride_name),
        groomName: @js($couple->groom_name),
        coupleName: @js($couple->bride_name . ' & ' . $couple->groom_name),
        weddingDate: @js($couple->wedding_date ? $couple->wedding_date->translatedFormat('l, d F Y') : 'Sabtu, 20 Juni 2026'),
        venue: @js($couple->venue_name ?: 'Grand Ballroom Hotel'),
        link: @js(route('invite.show', ['couple' => $couple->slug, 'to' => 'Budi Santoso & Keluarga'])),
        guestName: 'Budi Santoso & Keluarga',

        insertTag(tag) {
            const textarea = document.getElementById('whatsapp-template-input');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = this.template;
            this.template = text.substring(0, start) + tag + text.substring(end);
            this.$nextTick(() => {
                textarea.focus();
                textarea.setSelectionRange(start + tag.length, start + tag.length);
            });
        },

        get renderedPreview() {
            let res = this.template || '';
            res = res.replaceAll('{guest-name}', this.guestName);
            res = res.replaceAll('{nama-tamu}', this.guestName);
            res = res.replaceAll('{bride-name}', this.brideName);
            res = res.replaceAll('{groom-name}', this.groomName);
            res = res.replaceAll('{couple-name}', this.coupleName);
            res = res.replaceAll('{date}', this.weddingDate);
            res = res.replaceAll('{tanggal}', this.weddingDate);
            res = res.replaceAll('{venue}', this.venue);
            res = res.replaceAll('{lokasi}', this.venue);
            res = res.replaceAll('{link}', this.link);
            res = res.replaceAll('{category}', 'Tamu VIP');
            res = res.replaceAll('{kategori}', 'Tamu VIP');
            res = res.replaceAll('{table}', 'Meja 01');
            res = res.replaceAll('{table-number}', 'Meja 01');
            res = res.replaceAll('{meja}', 'Meja 01');
            res = res.replaceAll('{nomor-meja}', 'Meja 01');
            return res;
        },

        loadPreset(type) {
            if (type === 'islami') {
                this.template = `Kepada Yth. {guest-name}\n\nAssalamu’alaikum Warahmatullahi Wabarakatuh,\n\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk hadir dan memberikan doa restu pada acara pernikahan kami:\n\n💍 *{bride-name} & {groom-name}*\n🗓 *{date}*\n📍 *{venue}*\n\nInformasi lengkap & konfirmasi kehadiran (RSVP) dapat diakses melalui link undangan berikut:\n{link}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir di hari bahagia kami.\n\nTerima kasih.\nWassalamu’alaikum Warahmatullahi Wabarakatuh`;
            } else if (type === 'formal') {
                this.template = `Kepada Yth. {guest-name}\n\nSalam Sejahtera,\n\nDengan penuh rasa syukur dan kebahagiaan, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri perayaan pernikahan kami:\n\n💍 *{couple-name}*\n🗓 *{date}*\n📍 *{venue}*\n\nBuka link undangan digital berikut untuk melihat rangkaian acara dan konfirmasi RSVP:\n{link}\n\nKehadiran serta doa restu Bapak/Ibu/Saudara/i sangat berarti bagi kami.\n\nHormat kami,\n*{couple-name}*`;
            } else if (type === 'santai') {
                this.template = `Hai {guest-name}! 👋\n\nKabar gembira! Kami akan melangsungkan pernikahan:\n\n💍 *{bride-name} & {groom-name}*\n🗓 *{date}*\n📍 *{venue}*\n\nYuk buka link undangan kami untuk detail lengkapnya & jangan lupa isi RSVP ya:\n{link}\n\nSampai jumpa di hari bahagia kami! 🎉`;
            }
        }
     }">

    {{-- Left: Template Editor Form --}}
    <div class="lg:col-span-7 space-y-5">
        <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-xs space-y-4">
            
            {{-- Presets Shortcuts --}}
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-stone-400 block mb-2">Contoh Format Siap Pakai:</span>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="loadPreset('islami')"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-stone-100 hover:bg-stone-200 text-stone-700 transition-colors">
                        🕌 Format Islami
                    </button>
                    <button type="button" @click="loadPreset('formal')"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-stone-100 hover:bg-stone-200 text-stone-700 transition-colors">
                        📜 Format Formal / Nasional
                    </button>
                    <button type="button" @click="loadPreset('santai')"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-stone-100 hover:bg-stone-200 text-stone-700 transition-colors">
                        🎉 Format Santai / Teman
                    </button>
                </div>
            </div>

            {{-- Placeholder Shortcode Chips --}}
            <div class="p-3.5 bg-stone-50 rounded-xl border border-stone-200/70">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-stone-600 block mb-2">
                    ⚡ Klik Kode Variabel untuk Menambahkan ke Teks:
                </span>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="insertTag('{guest-name}')"
                            class="px-2.5 py-1 text-xs font-mono font-medium bg-white border border-stone-300 rounded-lg hover:border-emerald-500 hover:text-emerald-700 transition-colors shadow-2xs"
                            title="Nama tamu spesifik yang diundang">
                        + {guest-name}
                    </button>
                    <button type="button" @click="insertTag('{bride-name}')"
                            class="px-2.5 py-1 text-xs font-mono font-medium bg-white border border-stone-300 rounded-lg hover:border-emerald-500 hover:text-emerald-700 transition-colors shadow-2xs"
                            title="Nama mempelai wanita">
                        + {bride-name}
                    </button>
                    <button type="button" @click="insertTag('{groom-name}')"
                            class="px-2.5 py-1 text-xs font-mono font-medium bg-white border border-stone-300 rounded-lg hover:border-emerald-500 hover:text-emerald-700 transition-colors shadow-2xs"
                            title="Nama mempelai pria">
                        + {groom-name}
                    </button>
                    <button type="button" @click="insertTag('{couple-name}')"
                            class="px-2.5 py-1 text-xs font-mono font-medium bg-white border border-stone-300 rounded-lg hover:border-emerald-500 hover:text-emerald-700 transition-colors shadow-2xs"
                            title="Nama kedua mempelai">
                        + {couple-name}
                    </button>
                    <button type="button" @click="insertTag('{date}')"
                            class="px-2.5 py-1 text-xs font-mono font-medium bg-white border border-stone-300 rounded-lg hover:border-emerald-500 hover:text-emerald-700 transition-colors shadow-2xs"
                            title="Hari dan tanggal pernikahan">
                        + {date}
                    </button>
                    <button type="button" @click="insertTag('{venue}')"
                            class="px-2.5 py-1 text-xs font-mono font-medium bg-white border border-stone-300 rounded-lg hover:border-emerald-500 hover:text-emerald-700 transition-colors shadow-2xs"
                            title="Nama gedung / lokasi acara">
                        + {venue}
                    </button>
                    <button type="button" @click="insertTag('{kategori}')"
                            class="px-2.5 py-1 text-xs font-mono font-medium bg-white border border-stone-300 rounded-lg hover:border-amber-500 hover:text-amber-700 transition-colors shadow-2xs"
                            title="Kategori tamu (VIP / Keluarga / Sahabat / Reguler)">
                        + {kategori}
                    </button>
                    <button type="button" @click="insertTag('{nomor-meja}')"
                            class="px-2.5 py-1 text-xs font-mono font-medium bg-white border border-stone-300 rounded-lg hover:border-blue-500 hover:text-blue-700 transition-colors shadow-2xs"
                            title="Nomor atau nama meja tamu">
                        + {nomor-meja}
                    </button>
                    <button type="button" @click="insertTag('{link}')"
                            class="px-2.5 py-1 text-xs font-mono font-bold bg-emerald-50 text-emerald-800 border border-emerald-300 rounded-lg hover:bg-emerald-100 transition-colors shadow-2xs"
                            title="Link undangan online spesifik">
                        + {link} (Wajib)
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('couple.whatsapp.update', $couple) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="whatsapp-template-input" class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-2">
                        Isi Pesan WhatsApp *
                    </label>
                    <textarea name="whatsapp_template"
                              id="whatsapp-template-input"
                              rows="12"
                              x-model="template"
                              required
                              placeholder="Tulis pesan undangan Anda di sini..."
                              class="w-full text-xs sm:text-sm font-sans bg-stone-50 border border-stone-200 rounded-xl p-4 focus:outline-none focus:border-stone-500 transition-colors leading-relaxed"></textarea>
                    @error('whatsapp_template')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-2">
                    <span class="text-[11px] text-stone-400">
                        * Gunakan format WhatsApp: *tebal*, _miring_
                    </span>

                    @if($couple->canUseWhatsappBlaster())
                    <button type="submit" id="save-whatsapp-template"
                            class="px-6 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-stone-800 transition-colors shadow-xs cursor-pointer">
                        Simpan Template
                    </button>
                    @else
                    <button type="button"
                            @click="$dispatch('open-upsell', {
                                title: '📱 WhatsApp Blaster Helper Terkunci',
                                message: 'Fitur kustomisasi template WhatsApp untuk broadcast undangan secara personal tersedia mulai dari <strong>Paket Silver (Rp 99.000)</strong> dan <strong>Gold VIP</strong>.',
                                icon: '📱',
                                plan: 'silver'
                            })"
                            class="px-6 py-2.5 bg-gradient-to-r from-amber-600 to-yellow-600 text-stone-950 rounded-xl text-xs font-bold uppercase tracking-wider hover:from-amber-700 hover:to-yellow-700 transition-all shadow-xs cursor-pointer">
                        🔒 Simpan Template (Khusus Silver &amp; Gold)
                    </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Right: Live WhatsApp Chat Bubble Preview --}}
    <div class="lg:col-span-5 space-y-4">
        <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                    <h2 class="text-sm font-semibold text-stone-800">Pratinjau Pesan di WhatsApp</h2>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Live Preview</span>
            </div>
            
            <p class="text-xs text-stone-400 mb-4">
                Tampilan real-time pesan ketika diterima oleh tamu di aplikasi WhatsApp:
            </p>

            {{-- WhatsApp Chat Mockup --}}
            <div class="rounded-2xl overflow-hidden border border-stone-300/80 bg-[#e5ddd5] shadow-inner">
                {{-- Mockup Topbar --}}
                <div class="bg-[#075e54] text-white px-4 py-2.5 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-xs font-bold">
                        💍
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold truncate">{{ $couple->bride_name }} & {{ $couple->groom_name }}</p>
                        <p class="text-[10px] text-white/80">Online</p>
                    </div>
                </div>

                {{-- Chat Message Area --}}
                <div class="p-3 sm:p-4 min-h-[300px] flex flex-col justify-end"
                     style="background-image: radial-gradient(#00000008 1px, transparent 1px); background-size: 16px 16px;">
                    
                    <div class="bg-white rounded-2xl rounded-tl-xs p-3.5 shadow-sm max-w-[95%] text-xs text-stone-800 leading-relaxed break-words space-y-2 border border-black/5">
                        <div class="whitespace-pre-line select-text" x-text="renderedPreview"></div>
                        <div class="text-[9px] text-stone-400 text-right font-mono flex items-center justify-end gap-1">
                            <span>12:00</span>
                            <span class="text-emerald-500">✓✓</span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Test Button --}}
            <div class="mt-4 pt-3 border-t border-stone-100">
                <a :href="'https://api.whatsapp.com/send?text=' + encodeURIComponent(renderedPreview)"
                   target="_blank" rel="noopener"
                   class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold transition-colors flex items-center justify-center gap-2 shadow-xs">
                    <span>📱 Tes Kirim Pesan Ini via WhatsApp</span>
                </a>
            </div>
        </div>
    </div>

</div>

@endsection
