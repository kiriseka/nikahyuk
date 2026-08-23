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
        return view('admin.templates.create');
    }

    /**
     * Store a newly created template.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:templates,slug', 'regex:/^[a-z0-9-]+$/'],
            'description' => ['nullable', 'string'],
            'preview_image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('preview_image')) {
            $imagePath = $request->file('preview_image')->store('templates', 'public');
        }

        Template::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'],
            'preview_image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.templates.index')
            ->with('success', "Template '{$validated['name']}' berhasil ditambahkan ke katalog.");
    }

    /**
     * Show the form for editing the template.
     */
    public function edit(Template $template): View
    {
        return view('admin.templates.edit', compact('template'));
    }

    /**
     * Update the specified template.
     */
    public function update(Request $request, Template $template): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('templates', 'slug')->ignore($template->id), 'regex:/^[a-z0-9-]+$/'],
            'description' => ['nullable', 'string'],
            'preview_image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = $template->preview_image_path;
        if ($request->hasFile('preview_image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('preview_image')->store('templates', 'public');
        }

        $template->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'],
            'preview_image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.templates.index')
            ->with('success', "Template '{$template->name}' berhasil diperbarui.");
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
        // Construct mock couple for preview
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
                'title' => 'Akad Nikah',
                'event_date' => now()->addMonths(2)->startOfDay(),
                'start_time' => '08:00',
                'end_time' => '10:00',
                'venue_name' => 'Masjid Agung Al-Azhar',
                'venue_address' => 'Kebayoran Baru, Jakarta Selatan',
                'notes' => 'Harap hadir 15 menit sebelum acara dimulai.',
            ]),
            new Event([
                'title' => 'Resepsi Pernikahan',
                'event_date' => now()->addMonths(2)->startOfDay(),
                'start_time' => '11:30',
                'end_time' => '14:00',
                'venue_name' => 'Grand Ballroom Hotel Mulia',
                'venue_address' => 'Jl. Asia Afrika Senayan, Jakarta Pusat',
                'notes' => 'Dress code: Formal / Batik Elegan.',
            ]),
        ]);
        $demoCouple->setRelation('events', $events);

        $giftAccounts = collect([
            new GiftAccount([
                'bank_name' => 'BCA',
                'account_number' => '8801234567',
                'account_name' => 'Dimas Pratama',
            ]),
            new GiftAccount([
                'bank_name' => 'Mandiri',
                'account_number' => '1230009876543',
                'account_name' => 'Adinda Putri',
            ]),
        ]);
        $demoCouple->setRelation('giftAccounts', $giftAccounts);

        $guestbookMessages = collect([
            new GuestbookMessage([
                'guest_name' => 'Keluarga Besar Ridwan',
                'message' => 'Selamat menempuh hidup baru untuk Adinda & Dimas! Semoga sakinah, mawaddah, warahmah.',
                'created_at' => now()->subHours(2),
            ]),
            new GuestbookMessage([
                'guest_name' => 'Sahabat SMA 28',
                'message' => 'Lancar sampai hari H yaa bro Dimas & Adinda! Happy wedding!',
                'created_at' => now()->subHours(5),
            ]),
        ]);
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

        $template->delete();

        return redirect()
            ->route('admin.templates.index')
            ->with('success', "Template '{$template->name}' berhasil dihapus.");
    }
}
