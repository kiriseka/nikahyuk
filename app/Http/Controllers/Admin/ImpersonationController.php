<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    /**
     * Impersonate a couple user and redirect to their dashboard.
     */
    public function impersonate(Request $request, Couple $couple): RedirectResponse
    {
        $currentUser = $request->user();

        if (! $currentUser || ! $currentUser->isAdmin()) {
            abort(403, 'Hanya Administrator yang dapat melakukan impersonasi.');
        }

        $targetUser = $couple->user;

        if (! $targetUser) {
            return back()->with('error', 'User akun pasangan ini tidak ditemukan.');
        }

        // Store original admin ID in session
        $request->session()->put('impersonator_id', $currentUser->id);

        Auth::login($targetUser);

        return redirect()
            ->route('couple.dashboard', ['couple' => $couple->slug])
            ->with('success', "Anda sedang masuk sebagai {$couple->bride_name} & {$couple->groom_name}.");
    }

    /**
     * Leave impersonation and restore administrator session.
     */
    public function leave(Request $request): RedirectResponse
    {
        if (! $request->session()->has('impersonator_id')) {
            return redirect()->route('admin.dashboard');
        }

        $adminId = $request->session()->pull('impersonator_id');
        $admin = User::find($adminId);

        if ($admin && $admin->isAdmin()) {
            Auth::login($admin);

            return redirect()
                ->route('admin.couples.index')
                ->with('success', 'Kembali ke Admin Center.');
        }

        Auth::logout();

        return redirect()->route('login');
    }
}
