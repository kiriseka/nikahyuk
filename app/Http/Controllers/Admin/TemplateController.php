<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\CoupleTheme;
use App\Models\Event;
use App\Models\GiftAccount;
use App\Models\GuestbookMessage;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TemplateController extends Controller
{
    /**
     * Display a listing of all invitation templates.
     */
    public function index(): View
    {
        $templates = Template::withCount('couples')->latest()->get();

        return view('admin.templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new template.
     */
    public function create(): View
    {
        $defaultBlade = $this->getDefaultBladeBoilerplate();

        return view('admin.templates.create', compact('defaultBlade'));
    }

    /**
     * Store a newly created template and save its Blade view file.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:templates,slug', 'regex:/^[a-z0-9-]+$/'],
            'description' => ['nullable', 'string'],
            'blade_content' => ['nullable', 'string'],
            'preview_image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $slug = Str::slug($validated['slug']);

        $imagePath = null;
        if ($request->hasFile('preview_image')) {
            $imagePath = $request->file('preview_image')->store('templates', 'public');
        }

        $template = Template::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'preview_image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        // Write Blade template file on disk
        $bladeContent = ! empty($validated['blade_content']) ? $validated['blade_content'] : $this->getDefaultBladeBoilerplate();
        $templateDir = resource_path("views/guest/templates/{$slug}");

        if (! File::exists($templateDir)) {
            File::makeDirectory($templateDir, 0755, true);
        }

        File::put("{$templateDir}/show.blade.php", $bladeContent);

        return redirect()
            ->route('admin.templates.index')
            ->with('success', "Template '{$template->name}' dan file Blade berhasil dibuat.");
    }

    /**
     * Show the form for editing the template and its Blade code.
     */
    public function edit(Template $template): View
    {
        $filePath = resource_path("views/guest/templates/{$template->slug}/show.blade.php");
        $bladeContent = File::exists($filePath) ? File::get($filePath) : $this->getDefaultBladeBoilerplate();

        return view('admin.templates.edit', compact('template', 'bladeContent'));
    }

    /**
     * Update the specified template and its Blade view file.
     */
    public function update(Request $request, Template $template): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('templates', 'slug')->ignore($template->id), 'regex:/^[a-z0-9-]+$/'],
            'description' => ['nullable', 'string'],
            'blade_content' => ['nullable', 'string'],
            'preview_image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $oldSlug = $template->slug;
        $newSlug = Str::slug($validated['slug']);

        $imagePath = $template->preview_image_path;
        if ($request->hasFile('preview_image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('preview_image')->store('templates', 'public');
        }

        $template->update([
            'name' => $validated['name'],
            'slug' => $newSlug,
            'description' => $validated['description'],
            'preview_image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        // Manage Blade files on disk
        $oldDir = resource_path("views/guest/templates/{$oldSlug}");
        $newDir = resource_path("views/guest/templates/{$newSlug}");

        if ($oldSlug !== $newSlug && File::exists($oldDir)) {
            File::moveDirectory($oldDir, $newDir);
        }

        if (! File::exists($newDir)) {
            File::makeDirectory($newDir, 0755, true);
        }

        if (! empty($validated['blade_content'])) {
            File::put("{$newDir}/show.blade.php", $validated['blade_content']);
        }

        return redirect()
            ->route('admin.templates.index')
            ->with('success', "Template '{$template->name}' dan file Blade berhasil diperbarui.");
    }

    /**
     * Toggle the active status of a template.
     */
    public function toggleActive(Template $template): RedirectResponse
    {
        $template->update([
            'is_active' => ! $template->is_active,
        ]);

        $status = $template->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Template {$template->name} berhasil {$status}.");
    }

    /**
     * Render a live preview of the template with mock data.
     */
    public function preview(Template $template): View
    {
        $demoCouple = new Couple([
            'slug' => 'demo-preview',
            'bride_name' => 'Adinda Putri',
            'groom_name' => 'Dimas Pratama',
            'wedding_date' => now()->addMonths(2)->startOfDay(),
            'venue_name' => 'Grand Ballroom Hotel Mulia',
            'venue_address' => 'Jl. Asia Afrika Senayan, Gelora, Jakarta Pusat',
            'venue_lat' => -6.2195,
            'venue_lng' => 106.8000,
            'story' => 'Pertemuan pertama kami berawal dari sebuah perpustakaan kota di tahun 2019. Melalui tawa, mimpi bersama, dan doa kedua orang tua, kami mantap melangkah ke jenjang pernikahan yang suci.',
            'music_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
            'plan' => 'premium',
            'is_active' => true,
        ]);

        $demoCouple->setRelation('template', $template);

        $demoTheme = new CoupleTheme([
            'primary_color' => '#C49A45',
            'secondary_color' => '#1C1917',
            'font_family' => 'Cormorant Garamond',
        ]);
        $demoCouple->setRelation('theme', $demoTheme);

        $events = collect([
            new Event([
                'id' => 1,
                'title' => 'Akad Nikah',
                'event_date' => now()->addMonths(2)->startOfDay(),
                'start_time' => now()->addMonths(2)->setTime(8, 0),
                'end_time' => now()->addMonths(2)->setTime(10, 0),
                'venue_name' => 'Masjid Agung Al-Azhar',
                'location' => 'Masjid Agung Al-Azhar',
                'venue_address' => 'Kebayoran Baru, Jakarta Selatan',
                'address' => 'Kebayoran Baru, Jakarta Selatan',
                'notes' => 'Harap hadir 15 menit sebelum acara dimulai.',
            ]),
            new Event([
                'id' => 2,
                'title' => 'Resepsi Pernikahan',
                'event_date' => now()->addMonths(2)->startOfDay(),
                'start_time' => now()->addMonths(2)->setTime(11, 30),
                'end_time' => now()->addMonths(2)->setTime(14, 0),
                'venue_name' => 'Grand Ballroom Hotel Mulia',
                'location' => 'Grand Ballroom Hotel Mulia',
                'venue_address' => 'Jl. Asia Afrika Senayan, Jakarta Pusat',
                'address' => 'Jl. Asia Afrika Senayan, Jakarta Pusat',
                'notes' => 'Dress code: Formal / Batik Elegan.',
            ]),
        ]);
        $demoCouple->setRelation('events', $events);

        $giftAccounts = collect([
            new GiftAccount([
                'type' => 'bank_transfer',
                'bank_name' => 'BCA',
                'account_number' => '8801234567',
                'account_name' => 'Dimas Pratama',
            ]),
            new GiftAccount([
                'type' => 'address',
                'bank_name' => 'Alamat Pengiriman Kado',
                'account_name' => 'Adinda & Dimas',
                'phone_number' => '081234567890',
                'address' => 'Jl. Boulevard Raya Blok A No. 12, Kebayoran Baru, Jakarta Selatan 12180',
            ]),
        ]);
        $demoCouple->setRelation('giftAccounts', $giftAccounts);

        $msg1 = (new GuestbookMessage)->forceFill([
            'guest_name' => 'Keluarga Besar Ridwan',
            'message' => 'Selamat menempuh hidup baru untuk Adinda & Dimas! Semoga sakinah, mawaddah, warahmah.',
            'created_at' => now()->subHours(2),
        ]);
        $msg2 = (new GuestbookMessage)->forceFill([
            'guest_name' => 'Sahabat SMA 28',
            'message' => 'Lancar sampai hari H yaa bro Dimas & Adinda! Happy wedding!',
            'created_at' => now()->subHours(5),
        ]);
        $guestbookMessages = collect([$msg1, $msg2]);
        $demoCouple->setRelation('guestbookMessages', $guestbookMessages);
        $demoCouple->setRelation('galleryPhotos', collect([]));

        $viewName = "guest.templates.{$template->slug}.show";
        if (! view()->exists($viewName)) {
            $viewName = 'guest.templates.elegant.show';
        }

        return view($viewName, [
            'couple' => $demoCouple,
            'guestName' => 'Tamu Kehormatan',
        ]);
    }

    /**
     * Delete a template if not in use.
     */
    public function destroy(Template $template): RedirectResponse
    {
        if ($template->couples()->count() > 0) {
            return back()->with('error', "Template '{$template->name}' sedang digunakan oleh pasangan dan tidak dapat dihapus.");
        }

        if ($template->preview_image_path && Storage::disk('public')->exists($template->preview_image_path)) {
            Storage::disk('public')->delete($template->preview_image_path);
        }

        $templateDir = resource_path("views/guest/templates/{$template->slug}");
        if (File::exists($templateDir)) {
            File::deleteDirectory($templateDir);
        }

        $template->delete();

        return redirect()
            ->route('admin.templates.index')
            ->with('success', "Template '{$template->name}' berhasil dihapus.");
    }

    /**
     * Get the default Blade template boilerplate.
     */
    private function getDefaultBladeBoilerplate(): string
    {
        return <<<'BLADE'
@extends('guest.layouts.invitation')

@section('content')
<div class="min-h-screen bg-stone-900 text-stone-100 antialiased font-sans selection:bg-amber-500 selection:text-white">

    {{-- Hero Section --}}
    <section class="min-h-screen flex flex-col items-center justify-center text-center p-6 relative overflow-hidden">
        <div class="max-w-xl mx-auto space-y-6">
            @if(!empty($guestName))
            <div class="inline-block px-4 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs tracking-widest uppercase border border-amber-500/30">
                Kepada Yth. {{ $guestName }}
            </div>
            @endif

            <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold">Undangan Pernikahan</p>
            
            <h1 class="text-5xl sm:text-6xl font-light text-white italic" style="font-family: 'Cormorant Garamond', serif;">
                {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="w-16 h-px bg-amber-400/60 mx-auto my-4"></div>
            <p class="text-lg font-medium text-stone-200">
                {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
            </p>
            @endif

            @if($couple->venue_name)
            <p class="text-xs text-stone-400">
                {{ $couple->venue_name }} — {{ $couple->venue_address }}
            </p>
            @endif
        </div>
    </section>

    {{-- Story Section --}}
    @if($couple->hasSection('story') && !empty($couple->story))
    <section class="py-20 px-6 bg-stone-950/80 text-center">
        <div class="max-w-xl mx-auto space-y-4">
            <h2 class="text-3xl font-light text-amber-300" style="font-family: 'Cormorant Garamond', serif;">{{ $couple->getSectionTitle('story', 'Kisah Cinta Kami') }}</h2>
            <div class="w-12 h-px bg-amber-400/40 mx-auto my-3"></div>
            <p class="text-sm text-stone-300 leading-relaxed whitespace-pre-line">{{ $couple->story }}</p>
        </div>
    </section>
    @endif

    {{-- Events Timeline Section --}}
    @if($couple->hasSection('events') && $couple->events->isNotEmpty())
    <section class="py-20 px-6 max-w-3xl mx-auto space-y-8">
        <div class="text-center space-y-2">
            <h2 class="text-3xl font-light text-amber-300" style="font-family: 'Cormorant Garamond', serif;">{{ $couple->getSectionTitle('events', 'Rangkaian Acara') }}</h2>
            <p class="text-xs text-stone-400">Waktu dan lokasi pelaksanaan acara</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($couple->events as $event)
            <div class="bg-stone-800/80 border border-stone-700/60 p-6 rounded-2xl space-y-3">
                <h3 class="text-xl font-semibold text-white">{{ $event->title }}</h3>
                <p class="text-xs text-amber-400 font-medium">{{ $event->event_date?->translatedFormat('l, d F Y') }}</p>
                <p class="text-xs text-stone-300 font-mono">{{ $event->start_time }} - {{ $event->end_time ?: 'Selesai' }}</p>
                <div class="pt-2 border-t border-stone-700 text-xs text-stone-400">
                    <p class="font-medium text-stone-300">{{ $event->venue_name }}</p>
                    <p>{{ $event->venue_address }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Interactive RSVP Section --}}
    @if($couple->hasSection('rsvp'))
    <section class="py-16 px-6 bg-stone-950 text-center">
        <div class="max-w-md mx-auto">
            @livewire('guest.rsvp-modal', ['couple' => $couple, 'guestName' => $guestName])
        </div>
    </section>
    @endif

    {{-- Gift / Rekening Section --}}
    @if($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())
    <section class="py-20 px-6 max-w-xl mx-auto text-center space-y-6">
        <h2 class="text-3xl font-light text-amber-300" style="font-family: 'Cormorant Garamond', serif;">{{ $couple->getSectionTitle('gift', 'Tanda Kasih (Digital Gift)') }}</h2>
        <div class="space-y-4">
            @foreach($couple->giftAccounts as $acc)
            <div class="bg-stone-800/80 border border-stone-700 p-5 rounded-xl flex items-center justify-between">
                <div class="text-left">
                    <p class="text-xs uppercase font-bold text-amber-400">{{ $acc->bank_name }}</p>
                    <p class="text-lg font-mono font-bold text-white tracking-wider">{{ $acc->account_number }}</p>
                    <p class="text-xs text-stone-400">a.n {{ $acc->account_name }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Guestbook Wishes Section --}}
    @if($couple->hasSection('guestbook'))
    <section class="py-20 px-6 bg-stone-900 border-t border-stone-800">
        <div class="max-w-2xl mx-auto">
            @livewire('guest.guestbook-section', ['couple' => $couple, 'guestName' => $guestName])
        </div>
    </section>
    @endif

    {{-- Footer --}}
    <footer class="py-10 text-center text-xs text-stone-500 border-t border-stone-800">
        <p>Created with &hearts; via <span class="text-amber-400 font-medium">TemanHidup</span></p>
    </footer>

</div>
@endsection
BLADE;
    }
}
