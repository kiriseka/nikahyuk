<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\CoupleTheme;
use App\Models\MusicTrack;
use App\Models\Template;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoupleController extends Controller
{
    /**
     * Display a listing of couples with search and filters.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $plan = $request->query('plan');

        $query = Couple::with(['user', 'template'])
            ->withCount(['guests', 'guestbookMessages']);

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('bride_name', 'like', "%{$search}%")
                    ->orWhere('groom_name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('email', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($plan && in_array($plan, ['free', 'bronze', 'silver', 'gold', 'premium'])) {
            if ($plan === 'gold' || $plan === 'premium') {
                $query->whereIn('plan', ['gold', 'premium']);
            } else {
                $query->where('plan', $plan);
            }
        }

        if ($status === 'active') {
            $query->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('subscription_expires_at')
                        ->orWhere('subscription_expires_at', '>', now());
                });
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'expired') {
            $query->whereNotNull('subscription_expires_at')
                ->where('subscription_expires_at', '<=', now());
        }

        $couples = $query->latest()->paginate(15)->withQueryString();

        return view('admin.couples.index', compact('couples', 'search', 'status', 'plan'));
    }

    /**
     * Show the form for creating a new couple account.
     */
    /**
     * Show the form for creating a new couple account.
     */
    public function create(): View
    {
        $templates = Template::where('is_active', true)->get();
        $availableSections = Couple::defaultSections();
        $musicTracks = MusicTrack::active()->get();

        return view('admin.couples.create', compact('templates', 'availableSections', 'musicTracks'));
    }

    /**
     * Store a newly created couple account.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'bride_name' => ['required', 'string', 'max:255'],
            'bride_nickname' => ['nullable', 'string', 'max:100'],
            'bride_parents' => ['nullable', 'string', 'max:255'],
            'bride_instagram' => ['nullable', 'string', 'max:100'],
            'groom_name' => ['required', 'string', 'max:255'],
            'groom_nickname' => ['nullable', 'string', 'max:100'],
            'groom_parents' => ['nullable', 'string', 'max:255'],
            'groom_instagram' => ['nullable', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:255', 'unique:couples,slug', 'regex:/^[a-z0-9-]+$/'],
            'wedding_date' => ['nullable', 'date'],
            'plan' => ['required', 'in:free,bronze,silver,gold,premium'],
            'template_id' => ['nullable', 'exists:templates,id'],
            'music_track_id' => ['nullable', 'exists:music_tracks,id'],
            'subscription_duration' => ['required', 'in:30_days,6_months,1_year,lifetime'],
            'allowed_sections' => ['nullable', 'array'],
        ]);

        $defaultSections = Couple::defaultSections();
        $submittedAllowed = $request->input('allowed_sections', null);

        $sectionsConfig = [];
        foreach ($defaultSections as $key => $default) {
            $isAllowed = $submittedAllowed !== null ? isset($submittedAllowed[$key]) && (bool) $submittedAllowed[$key] : true;
            $sectionsConfig[$key] = [
                'allowed' => $isAllowed,
                'enabled' => $isAllowed,
                'title' => $default['title'],
            ];
        }

        DB::transaction(function () use ($validated, $sectionsConfig) {
            // 1. Create User
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'couple',
            ]);

            // Calculate subscription expiry
            $expiresAt = match ($validated['subscription_duration']) {
                '30_days' => now()->addDays(30),
                '6_months' => now()->addMonths(6),
                '1_year' => now()->addYear(),
                'lifetime' => null,
            };

            // 2. Create Couple
            $couple = Couple::create([
                'user_id' => $user->id,
                'template_id' => $validated['template_id'] ?? Template::where('slug', 'elegant')->value('id'),
                'music_track_id' => $validated['music_track_id'] ?? null,
                'slug' => Str::slug($validated['slug']),
                'bride_name' => $validated['bride_name'],
                'bride_nickname' => $validated['bride_nickname'] ?? null,
                'bride_parents' => $validated['bride_parents'] ?? null,
                'bride_instagram' => $validated['bride_instagram'] ?? null,
                'groom_name' => $validated['groom_name'],
                'groom_nickname' => $validated['groom_nickname'] ?? null,
                'groom_parents' => $validated['groom_parents'] ?? null,
                'groom_instagram' => $validated['groom_instagram'] ?? null,
                'wedding_date' => $validated['wedding_date'],
                'plan' => $validated['plan'],
                'sections_config' => $sectionsConfig,
                'subscription_expires_at' => $expiresAt,
                'is_active' => true,
            ]);

            // 3. Create default theme
            CoupleTheme::create([
                'couple_id' => $couple->id,
                'template_id' => $couple->template_id,
                'primary_color' => '#C49A45',
                'secondary_color' => '#1C1917',
                'accent_color' => '#8b6f47',
                'font_family' => 'Cormorant Garamond',
            ]);
        });

        return redirect()
            ->route('admin.couples.index')
            ->with('success', "Akun pasangan {$validated['bride_name']} & {$validated['groom_name']} berhasil dibuat!");
    }

    /**
     * Show the form for editing the couple.
     */
    public function edit(Couple $couple): View
    {
        $couple->load(['user', 'template', 'musicTrack']);
        $templates = Template::all();
        $availableSections = Couple::defaultSections();
        $currentConfig = $couple->sections_config ?? $availableSections;
        $musicTracks = MusicTrack::active()->get();

        return view('admin.couples.edit', compact('couple', 'templates', 'availableSections', 'currentConfig', 'musicTracks'));
    }

    /**
     * Update the specified couple account.
     */
    public function update(Request $request, Couple $couple): RedirectResponse
    {
        $user = $couple->user;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'bride_name' => ['required', 'string', 'max:255'],
            'bride_nickname' => ['nullable', 'string', 'max:100'],
            'bride_parents' => ['nullable', 'string', 'max:255'],
            'bride_instagram' => ['nullable', 'string', 'max:100'],
            'groom_name' => ['required', 'string', 'max:255'],
            'groom_nickname' => ['nullable', 'string', 'max:100'],
            'groom_parents' => ['nullable', 'string', 'max:255'],
            'groom_instagram' => ['nullable', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('couples', 'slug')->ignore($couple->id), 'regex:/^[a-z0-9-]+$/'],
            'wedding_date' => ['nullable', 'date'],
            'venue_name' => ['nullable', 'string', 'max:255'],
            'venue_address' => ['nullable', 'string'],
            'plan' => ['required', 'in:free,bronze,silver,gold,premium'],
            'template_id' => ['nullable', 'exists:templates,id'],
            'music_track_id' => ['nullable', 'exists:music_tracks,id'],
            'subscription_expires_at' => ['nullable', 'date'],
            'is_active' => ['boolean'],
            'allowed_sections' => ['nullable', 'array'],
        ]);

        $defaultSections = Couple::defaultSections();
        $currentConfig = $couple->sections_config ?? $defaultSections;
        $submittedAllowed = $request->input('allowed_sections', null);

        $sectionsConfig = [];
        foreach ($defaultSections as $key => $default) {
            $isAllowed = $submittedAllowed !== null ? (isset($submittedAllowed[$key]) && (bool) $submittedAllowed[$key]) : true;
            $currentEnabled = $currentConfig[$key]['enabled'] ?? true;
            $currentTitle = $currentConfig[$key]['title'] ?? $default['title'];

            $sectionsConfig[$key] = [
                'allowed' => $isAllowed,
                'enabled' => $isAllowed ? $currentEnabled : false,
                'title' => $currentTitle,
            ];
        }

        DB::transaction(function () use ($couple, $user, $validated, $request, $sectionsConfig) {
            // Update User
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $user->update($userData);

            // Update Couple
            $couple->update([
                'template_id' => $validated['template_id'] ?? null,
                'music_track_id' => $validated['music_track_id'] ?? null,
                'slug' => Str::slug($validated['slug']),
                'bride_name' => $validated['bride_name'],
                'bride_nickname' => $validated['bride_nickname'] ?? null,
                'bride_parents' => $validated['bride_parents'] ?? null,
                'bride_instagram' => $validated['bride_instagram'] ?? null,
                'groom_name' => $validated['groom_name'],
                'groom_nickname' => $validated['groom_nickname'] ?? null,
                'groom_parents' => $validated['groom_parents'] ?? null,
                'groom_instagram' => $validated['groom_instagram'] ?? null,
                'wedding_date' => $validated['wedding_date'] ?? null,
                'venue_name' => $validated['venue_name'] ?? null,
                'venue_address' => $validated['venue_address'] ?? null,
                'plan' => $validated['plan'],
                'sections_config' => $sectionsConfig,
                'subscription_expires_at' => ! empty($validated['subscription_expires_at']) ? Carbon::parse($validated['subscription_expires_at']) : null,
                'is_active' => $request->boolean('is_active'),
            ]);
        });

        return redirect()
            ->route('admin.couples.index')
            ->with('success', "Data pasangan {$couple->bride_name} & {$couple->groom_name} berhasil diperbarui.");
    }

    /**
     * Toggle the couple's active status.
     */
    public function toggleActive(Couple $couple): RedirectResponse
    {
        $couple->update([
            'is_active' => ! $couple->is_active,
        ]);

        $statusText = $couple->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Undangan pasangan {$couple->bride_name} & {$couple->groom_name} berhasil {$statusText}.");
    }

    /**
     * Extend subscription validity.
     */
    public function extendSubscription(Request $request, Couple $couple): RedirectResponse
    {
        $duration = $request->input('duration');

        $baseDate = ($couple->subscription_expires_at && $couple->subscription_expires_at->isFuture())
            ? $couple->subscription_expires_at
            : now();

        $newExpiry = match ($duration) {
            '30_days' => $baseDate->copy()->addDays(30),
            '6_months' => $baseDate->copy()->addMonths(6),
            '1_year' => $baseDate->copy()->addYear(),
            'lifetime' => null,
            default => null,
        };

        $couple->update([
            'subscription_expires_at' => $newExpiry,
            'is_active' => true,
        ]);

        $label = $newExpiry ? "hingga {$newExpiry->translatedFormat('d M Y')}" : 'seumur hidup (Lifetime)';

        return back()->with('success', "Masa aktif langganan {$couple->bride_name} & {$couple->groom_name} berhasil diperpanjang {$label}.");
    }

    /**
     * Delete the couple and user account.
     */
    public function destroy(Couple $couple): RedirectResponse
    {
        $name = "{$couple->bride_name} & {$couple->groom_name}";
        $user = $couple->user;

        DB::transaction(function () use ($couple, $user) {
            $couple->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.couples.index')
            ->with('success', "Akun dan data pasangan {$name} berhasil dihapus.");
    }
}
