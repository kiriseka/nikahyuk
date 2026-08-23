@extends('admin.layouts.app')

@section('title', 'Moderasi Doa & Pesan Tamu')
@section('page-title', 'Moderasi Doa & Pesan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-light text-stone-900 tracking-wide" style="font-family: 'Cormorant Garamond', serif;">
                Moderasi Doa & Buku Tamu Global
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Pantau seluruh ucapan dan doa yang dikirim tamu di seluruh undangan pasangan, setujui atau hapus pesan spam.
            </p>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.guestbook.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            {{-- Search Text --}}
            <div class="sm:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama pengirim atau isi doa..."
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
            </div>

            {{-- Couple Filter --}}
            <div class="sm:col-span-4">
                <select name="couple_id"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-700 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    <option value="">Semua Pasangan Pengantin</option>
                    @foreach($couples as $c)
                    <option value="{{ $c->id }}" {{ $coupleId == $c->id ? 'selected' : '' }}>
                        {{ $c->bride_name }} & {{ $c->groom_name }} ({{ $c->slug }})
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Status Filter --}}
            <div class="sm:col-span-2">
                <select name="status"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-700 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    <option value="">Semua Status</option>
                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui (Tampil)</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Disembunyikan</option>
                </select>
            </div>

            {{-- Submit --}}
            <div class="sm:col-span-1 flex items-center gap-1">
                <button type="submit" class="w-full h-full py-2 bg-stone-800 hover:bg-stone-900 text-white rounded-xl text-xs font-semibold transition-colors flex items-center justify-center">
                    Filter
                </button>
                @if($search || $coupleId || $status)
                <a href="{{ route('admin.guestbook.index') }}" title="Reset Filter" class="p-2 text-stone-400 hover:text-stone-700 rounded-xl hover:bg-stone-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Messages Table --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50/80 border-b border-stone-200/80 text-[11px] uppercase tracking-wider text-stone-500 font-semibold">
                    <tr>
                        <th class="px-6 py-4">Pengirim & Waktu</th>
                        <th class="px-4 py-4">Untuk Pasangan</th>
                        <th class="px-6 py-4">Isi Ucapan & Doa</th>
                        <th class="px-4 py-4">Status Moderasi</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($messages as $msg)
                    <tr class="hover:bg-stone-50/60 transition-colors">
                        {{-- Pengirim & Waktu --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-semibold text-stone-900">{{ $msg->guest_name }}</div>
                            <div class="text-[11px] text-stone-400 mt-0.5">{{ $msg->created_at->diffForHumans() }}</div>
                        </td>

                        {{-- Untuk Pasangan --}}
                        <td class="px-4 py-4 whitespace-nowrap">
                            @if($msg->couple)
                            <div class="font-medium text-stone-800">
                                {{ $msg->couple->bride_name }} & {{ $msg->couple->groom_name }}
                            </div>
                            <a href="{{ route('invite.show', $msg->couple) }}" target="_blank" class="text-[11px] font-mono text-amber-600 hover:underline">
                                /{{ $msg->couple->slug }}
                            </a>
                            @else
                            <span class="text-stone-400">-</span>
                            @endif
                        </td>

                        {{-- Pesan --}}
                        <td class="px-6 py-4 max-w-md">
                            <p class="text-stone-700 leading-relaxed italic">
                                "{{ $msg->message }}"
                            </p>
                        </td>

                        {{-- Status Moderasi --}}
                        <td class="px-4 py-4 whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.guestbook.toggle-approval', $msg) }}">
                                @csrf
                                <button type="submit"
                                        title="Klik untuk ubah status tampil"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium transition-colors {{ $msg->is_approved ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200/80' : 'bg-amber-100 text-amber-800 hover:bg-amber-200/80' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $msg->is_approved ? 'bg-emerald-600' : 'bg-amber-600' }}"></span>
                                    <span>{{ $msg->is_approved ? 'Disetujui (Tampil)' : 'Disembunyikan' }}</span>
                                </button>
                            </form>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.guestbook.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan ucapan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        title="Hapus Ucapan"
                                        class="p-2 text-stone-400 hover:text-rose-600 bg-stone-100 hover:bg-rose-50 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-stone-400">
                            <p class="text-xs font-medium text-stone-600">Tidak ada pesan ucapan yang ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($messages->hasPages())
        <div class="px-6 py-4 border-t border-stone-200/80 bg-stone-50/50">
            {{ $messages->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
