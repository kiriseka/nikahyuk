@extends('admin.layouts.app')
@section('title', 'Manajemen Paket & Fitur Tier')
@section('page-title', 'Paket & Fitur Tier')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-size: 1.6rem;">
                    ⚙️ Konfigurasi Paket Akun & Hak Akses Fitur
                </h1>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">
                    Atur batas kuota tamu, harga, unggahan galeri, dan hak akses fitur untuk setiap tier secara dinamis.
                    Perubahan langsung berlaku pada seluruh akun pasangan.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                    ● Real-Time Dynamic Gating
                </span>
            </div>
        </div>
    </div>

    {{-- Tiers Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        @foreach($tiers as $tier)
        <div class="bg-white border border-stone-200/80 rounded-2xl shadow-xs overflow-hidden flex flex-col justify-between">
            
            {{-- Tier Card Header --}}
            <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between bg-stone-50/70">
                <div class="flex items-center gap-2.5">
                    @if($tier->code === 'gold')
                        <span class="text-xl">👑</span>
                    @elseif($tier->code === 'silver')
                        <span class="text-xl">🥈</span>
                    @elseif($tier->code === 'bronze')
                        <span class="text-xl">🥉</span>
                    @else
                        <span class="text-xl">🌱</span>
                    @endif
                    <div>
                        <h2 class="text-base font-bold text-stone-900">{{ $tier->name }}</h2>
                        <span class="font-mono text-[10px] text-stone-400 uppercase tracking-widest">code: {{ $tier->code }}</span>
                    </div>
                </div>

                <div class="text-right">
                    <span class="text-sm font-bold text-stone-900">{{ $tier->price_formatted }}</span>
                    <p class="text-[10px] text-stone-400">/ selamanya</p>
                </div>
            </div>

            {{-- Form for Updating Tier Settings --}}
            <form method="POST" action="{{ route('admin.plan-tiers.update', $tier) }}" class="p-6 space-y-5 flex-1 flex flex-col justify-between">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    {{-- Row 1: Display Name & Price --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1">
                                Nama Tampilan Paket *
                            </label>
                            <input type="text" name="name" value="{{ old('name', $tier->name) }}" required
                                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-amber-500 transition-colors">
                            @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1">
                                Harga Paket (IDR) *
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-semibold text-stone-400">Rp</span>
                                <input type="number" name="price" value="{{ old('price', $tier->price) }}" min="0" step="1000" required
                                       class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl pl-9 pr-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-amber-500 transition-colors">
                            </div>
                            @error('price') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Row 2: Limit Quotas (Max Guests, Max Photos, Max Events, Max Gifts) --}}
                    <div class="p-4 bg-stone-50 rounded-xl border border-stone-200/80 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-stone-800">📊 Batas Kuota Sumber Daya</span>
                            <span class="text-[10px] text-stone-500 italic">* Kosongkan isian untuk UNLIMITED (Tanpa Batas)</span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Tamu</label>
                                <input type="number" name="max_guests" value="{{ old('max_guests', $tier->max_guests) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Foto</label>
                                <input type="number" name="max_gallery_photos" value="{{ old('max_gallery_photos', $tier->max_gallery_photos) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Acara</label>
                                <input type="number" name="max_events" value="{{ old('max_events', $tier->max_events) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Rekening</label>
                                <input type="number" name="max_gift_accounts" value="{{ old('max_gift_accounts', $tier->max_gift_accounts) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Cerita</label>
                                <input type="number" name="max_love_stories" value="{{ old('max_love_stories', $tier->max_love_stories) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Frame</label>
                                <input type="number" name="max_photobooth_frames" value="{{ old('max_photobooth_frames', $tier->max_photobooth_frames) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Photobooth</label>
                                <input type="number" name="max_photobooth_photos" value="{{ old('max_photobooth_photos', $tier->max_photobooth_photos) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Meja</label>
                                <input type="number" name="max_seating_tables" value="{{ old('max_seating_tables', $tier->max_seating_tables) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Kado</label>
                                <input type="number" name="max_gift_registries" value="{{ old('max_gift_registries', $tier->max_gift_registries) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Budget Pos</label>
                                <input type="number" name="max_budget_expenses" value="{{ old('max_budget_expenses', $tier->max_budget_expenses) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Unduh ZIP</label>
                                <input type="number" name="max_bulk_download_photos" value="{{ old('max_bulk_download_photos', $tier->max_bulk_download_photos) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. Video</label>
                                <input type="number" name="max_videos" value="{{ old('max_videos', $tier->max_videos) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-600 mb-1">Maks. WA Blast/Sesi</label>
                                <input type="number" name="max_whatsapp_blast_batch" value="{{ old('max_whatsapp_blast_batch', $tier->max_whatsapp_blast_batch) }}" placeholder="∞ Unlimited"
                                       class="w-full text-xs bg-white border border-stone-300 rounded-lg px-2.5 py-2 focus:border-amber-500 focus:outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- Row 3: Feature Permissions & Toggles --}}
                    <div class="p-4 bg-stone-50 rounded-xl border border-stone-200/80 space-y-2.5">
                        <span class="text-xs font-bold uppercase tracking-wider text-stone-800 block">✨ Hak Akses Fitur</span>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_remove_watermark" value="1" {{ $tier->can_remove_watermark ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">Bebas Hapus Watermark</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_custom_music" value="1" {{ $tier->can_custom_music ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">Upload MP3 Kustom</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_calendar_sync" value="1" {{ $tier->can_calendar_sync ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">Calendar Sync (.ics / Google)</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_guest_segmentation" value="1" {{ $tier->can_guest_segmentation ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">Segmentasi Tamu & Meja</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_whatsapp_blaster" value="1" {{ $tier->can_whatsapp_blaster ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">WhatsApp Blaster Helper</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_qr_checkin" value="1" {{ $tier->can_qr_checkin ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">QR Check-in &amp; Scanner Hari-H</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_photobooth" value="1" {{ $tier->can_photobooth ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">📸 Virtual Photobooth &amp; Twibbon</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_seating_chart" value="1" {{ $tier->can_seating_chart ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">🪑 Denah Meja (Seating Chart)</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_gift_registry" value="1" {{ $tier->can_gift_registry ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">🎁 Kado Impian (Gift Registry)</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_budget_planner" value="1" {{ $tier->can_budget_planner ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">📊 Budget &amp; Expense Planner</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_bulk_download_album" value="1" {{ $tier->can_bulk_download_album ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">📦 Unduh Massal Album (.ZIP)</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_video" value="1" {{ $tier->can_video ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">🎬 Video Pernikahan (YouTube / Vimeo)</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="can_visual_builder" value="1" {{ $tier->can_visual_builder ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-medium text-stone-700">🎨 Visual Builder (Live In-Place Editor)</span>
                            </label>

                            <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                                <input type="checkbox" name="is_active" value="1" {{ $tier->is_active ? 'checked' : '' }}
                                       class="rounded text-emerald-600 focus:ring-emerald-500">
                                <span class="font-semibold text-emerald-800">Paket Aktif &amp; Dijual</span>
                            </label>
                        </div>
                    </div>

                    {{-- Row 4: Allowed Template Tiers --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">
                            🎨 Akses Template yang Diizinkan untuk Paket Ini:
                        </label>
                        @php
                            $allowedTemplates = $tier->allowed_template_tiers ?? ['free'];
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-stone-50 border border-stone-300 rounded-lg text-xs font-medium cursor-pointer hover:border-stone-500">
                                <input type="checkbox" name="allowed_template_tiers[]" value="free" {{ in_array('free', $allowedTemplates) ? 'checked' : '' }} class="rounded text-stone-800">
                                <span>Template Free</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 border border-amber-300 rounded-lg text-xs font-medium cursor-pointer hover:border-amber-500">
                                <input type="checkbox" name="allowed_template_tiers[]" value="bronze" {{ in_array('bronze', $allowedTemplates) ? 'checked' : '' }} class="rounded text-amber-600">
                                <span>Template Bronze</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-lg text-xs font-medium cursor-pointer hover:border-slate-500">
                                <input type="checkbox" name="allowed_template_tiers[]" value="silver" {{ in_array('silver', $allowedTemplates) ? 'checked' : '' }} class="rounded text-slate-700">
                                <span>Template Silver</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-50 border border-yellow-300 rounded-lg text-xs font-medium cursor-pointer hover:border-yellow-500">
                                <input type="checkbox" name="allowed_template_tiers[]" value="gold" {{ in_array('gold', $allowedTemplates) ? 'checked' : '' }} class="rounded text-yellow-700">
                                <span>Template Gold (VIP)</span>
                            </label>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1">
                            Deskripsi Singkat Paket
                        </label>
                        <input type="text" name="description" value="{{ old('description', $tier->description) }}"
                                placeholder="Contoh: Paket hemat untuk pernikahan intim..."
                                class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-amber-500 transition-colors">
                    </div>
                </div>

                <div class="pt-4 border-t border-stone-100 flex items-center justify-end">
                    <button type="submit"
                            class="w-full sm:w-auto px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-semibold tracking-wider uppercase transition-colors shadow-xs">
                        💾 Simpan Perubahan {{ $tier->name }}
                    </button>
                </div>
            </form>
        </div>
        @endforeach
    </div>

</div>
@endsection
