@extends('couple.layouts.dashboard')

@section('title', 'Doa & Ucapan Restu - ' . ($couple->bride_nickname ?? 'Wedding'))

@section('dashboard-content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-stone-900 flex items-center gap-2">
                <span>💬</span> Doa &amp; Ucapan Restu Tamu
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Kelola pesan doa restu dari para tamu di undangan Anda. Sembunyikan atau hapus pesan yang tidak diinginkan.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('invite.show', $couple) }}#guestbook" target="_blank" rel="noopener"
               class="px-4 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold flex items-center gap-1.5 transition-colors border border-stone-200 shadow-2xs">
                <span>Lihat di Undangan</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0 border border-amber-100">
                💌
            </div>
            <div>
                <p class="text-xs text-stone-500 font-medium">Total Ucapan</p>
                <p class="text-xl font-bold text-stone-900">{{ number_format($totalCount) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0 border border-emerald-100">
                ✨
            </div>
            <div>
                <p class="text-xs text-stone-500 font-medium">Tampil di Undangan</p>
                <p class="text-xl font-bold text-emerald-600">{{ number_format($approvedCount) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-stone-50 text-stone-500 flex items-center justify-center text-xl shrink-0 border border-stone-200">
                🔒
            </div>
            <div>
                <p class="text-xs text-stone-500 font-medium">Disembunyikan</p>
                <p class="text-xl font-bold text-stone-600">{{ number_format($hiddenCount) }}</p>
            </div>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('couple.guestbook.index', $couple) }}" class="flex flex-col sm:flex-row gap-3">
            {{-- Search Text --}}
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama pengirim atau isi pesan ucapan..."
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
            </div>

            {{-- Status Filter --}}
            <div class="sm:w-48">
                <select name="status"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-700 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    <option value="">Semua Status</option>
                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Tampil di Undangan</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Disembunyikan</option>
                </select>
            </div>

            {{-- Submit & Reset --}}
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-semibold transition-colors flex items-center justify-center">
                    Cari
                </button>
                @if($search || $status)
                <a href="{{ route('couple.guestbook.index', $couple) }}" title="Reset Pencarian" class="p-2 text-stone-400 hover:text-stone-700 rounded-xl hover:bg-stone-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Messages List --}}
    @if($messages->isNotEmpty())

        {{-- 1. Mobile Cards (< md) --}}
        <div class="md:hidden space-y-3">
            @foreach($messages as $msg)
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs space-y-3">
                {{-- Header: Guest Info --}}
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200/70 text-amber-700 font-bold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($msg->guest_name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="font-bold text-stone-900 text-sm leading-snug">{{ $msg->guest_name }}</h3>
                            <p class="text-[11px] text-stone-400 mt-0.5">{{ $msg->created_at->translatedFormat('d M Y, H:i') }} ({{ $msg->created_at->diffForHumans() }})</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $msg->is_approved ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-600' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $msg->is_approved ? 'bg-emerald-600' : 'bg-stone-400' }}"></span>
                        <span>{{ $msg->is_approved ? 'Tampil' : 'Disembunyikan' }}</span>
                    </span>
                </div>

                {{-- Message Text --}}
                <div class="p-3 bg-stone-50 rounded-xl border border-stone-100 text-xs text-stone-700 leading-relaxed italic">
                    "{{ $msg->message }}"
                </div>

                {{-- Action Buttons --}}
                <div class="pt-2 border-t border-stone-100 flex items-center justify-between gap-2">
                    <form method="POST" action="{{ route('couple.guestbook.toggle-approval', [$couple, $msg]) }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-colors border {{ $msg->is_approved ? 'border-stone-200 text-stone-600 hover:bg-stone-50' : 'border-emerald-200 text-emerald-700 bg-emerald-50 hover:bg-emerald-100' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                @if($msg->is_approved)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                @endif
                            </svg>
                            <span>{{ $msg->is_approved ? 'Sembunyikan' : 'Tampilkan' }}</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('couple.guestbook.destroy', [$couple, $msg]) }}" onsubmit="return confirm('Hapus pesan ucapan dari {{ addslashes($msg->guest_name) }} secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- 2. Desktop Table (>= md) --}}
        <div class="hidden md:block bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-stone-600">
                    <thead class="bg-stone-50/80 border-b border-stone-200/80 text-[11px] uppercase tracking-wider text-stone-500 font-semibold">
                        <tr>
                            <th class="px-6 py-4">Pengirim &amp; Waktu</th>
                            <th class="px-6 py-4">Isi Ucapan &amp; Doa Restu</th>
                            <th class="px-4 py-4 text-center">Status Tampil</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($messages as $msg)
                        <tr class="hover:bg-stone-50/60 transition-colors">
                            {{-- Pengirim & Waktu --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-stone-900 text-sm">{{ $msg->guest_name }}</div>
                                <div class="text-[11px] text-stone-400 mt-0.5">{{ $msg->created_at->translatedFormat('d M Y, H:i') }}</div>
                                <div class="text-[10px] text-stone-400">({{ $msg->created_at->diffForHumans() }})</div>
                            </td>

                            {{-- Pesan --}}
                            <td class="px-6 py-4 max-w-lg">
                                <p class="text-stone-700 leading-relaxed italic">
                                    "{{ $msg->message }}"
                                </p>
                            </td>

                            {{-- Status Moderasi / Tampil --}}
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                <form method="POST" action="{{ route('couple.guestbook.toggle-approval', [$couple, $msg]) }}">
                                    @csrf
                                    <button type="submit"
                                            title="Klik untuk ubah status tampil"
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium transition-colors cursor-pointer {{ $msg->is_approved ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $msg->is_approved ? 'bg-emerald-600' : 'bg-stone-400' }}"></span>
                                        <span>{{ $msg->is_approved ? 'Tampil' : 'Disembunyikan' }}</span>
                                    </button>
                                </form>
                            </td>

                            {{-- Aksi Hapus --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <form method="POST" action="{{ route('couple.guestbook.destroy', [$couple, $msg]) }}" onsubmit="return confirm('Hapus ucapan doa restu dari {{ addslashes($msg->guest_name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            title="Hapus Ucapan"
                                            class="p-2 text-stone-400 hover:text-rose-600 bg-stone-100 hover:bg-rose-50 rounded-xl transition-colors cursor-pointer inline-flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($messages->hasPages())
        <div class="mt-4">
            {{ $messages->links() }}
        </div>
        @endif

    @else
        {{-- Empty State --}}
        <div class="bg-white rounded-2xl border border-stone-200/80 p-8 sm:p-12 text-center text-stone-500 shadow-xs space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto text-2xl border border-amber-100">
                💬
            </div>
            <div>
                <h3 class="text-base font-bold text-stone-900">Belum Ada Ucapan &amp; Doa Restu</h3>
                <p class="text-xs text-stone-400 max-w-md mx-auto mt-1">
                    @if($search || $status)
                        Tidak ditemukan ucapan yang cocok dengan filter atau kata kunci pencarian Anda.
                    @else
                        Ucapan dan doa dari para tamu yang mengisi buku tamu di undangan digital Anda akan muncul di sini secara otomatis.
                    @endif
                </p>
            </div>
            @if($search || $status)
                <div class="pt-2">
                    <a href="{{ route('couple.guestbook.index', $couple) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold rounded-xl transition-colors">
                        Reset Filter
                    </a>
                </div>
            @endif
        </div>
    @endif

</div>
@endsection
