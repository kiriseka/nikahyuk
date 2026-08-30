<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\PlanTier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CouponController extends Controller
{
    /**
     * Display a listing of coupons.
     */
    public function index(Request $request): View
    {
        $query = Coupon::query()->withCount('usages');

        // Filter: Search
        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'LIKE', "%{$search}%")
                    ->orWhere('name', 'LIKE', "%{$search}%");
            });
        }

        // Filter: Status
        $status = $request->input('status', 'all');
        if ($status === 'active') {
            $query->active();
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'expired') {
            $query->whereNotNull('expires_at')->where('expires_at', '<', now());
        }

        // Filter: Type
        if ($type = $request->input('type')) {
            $query->where('discount_type', $type);
        }

        $coupons = $query->latest('id')->paginate(15)->withQueryString();

        // Summary Stats
        $totalCoupons = Coupon::count();
        $activeCoupons = Coupon::active()->count();
        $totalRedemptions = CouponUsage::count();
        $totalDiscountGiven = CouponUsage::sum('discount_amount');

        return view('admin.coupons.index', compact(
            'coupons',
            'totalCoupons',
            'activeCoupons',
            'totalRedemptions',
            'totalDiscountGiven',
            'status',
            'search'
        ));
    }

    /**
     * Show the form for creating a new coupon.
     */
    public function create(): View
    {
        $planTiers = PlanTier::all();
        $roles = [
            'couple' => 'Pasangan Pengantin (couple)',
            'wo' => 'Wedding Organizer (wo)',
            'vendor' => 'Mitra / Vendor (vendor)',
        ];

        return view('admin.coupons.create', compact('planTiers', 'roles'));
    }

    /**
     * Store a newly created coupon in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'alpha_num', 'unique:coupons,code'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'discount_type' => ['required', Rule::in([Coupon::TYPE_PERCENTAGE, Coupon::TYPE_FIXED])],
            'discount_value' => ['required', 'integer', 'min:1'],
            'max_discount_amount' => ['nullable', 'integer', 'min:1'],
            'min_order_amount' => ['nullable', 'integer', 'min:0'],
            'target_user_type' => ['required', Rule::in([Coupon::TARGET_ALL, Coupon::TARGET_NEW_USERS, Coupon::TARGET_OLD_USERS])],
            'target_roles' => ['nullable', 'array'],
            'target_roles.*' => ['string'],
            'target_plan_tiers' => ['nullable', 'array'],
            'target_plan_tiers.*' => ['string'],
            'max_uses_total' => ['nullable', 'integer', 'min:1'],
            'max_uses_per_user' => ['required', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['min_order_amount'] = (int) ($validated['min_order_amount'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active', true);

        // Clear max_discount_amount if fixed discount
        if ($validated['discount_type'] === Coupon::TYPE_FIXED) {
            $validated['max_discount_amount'] = null;
        }

        $coupon = Coupon::create($validated);

        return redirect()->route('admin.coupons.index')
            ->with('success', "Kupon '{$coupon->code}' berhasil dibuat.");
    }

    /**
     * Display the specified coupon details and redemptions history.
     */
    public function show(Coupon $coupon): View
    {
        $coupon->loadCount('usages');
        $usages = $coupon->usages()
            ->with(['order', 'couple', 'user'])
            ->latest('used_at')
            ->paginate(20);

        return view('admin.coupons.show', compact('coupon', 'usages'));
    }

    /**
     * Show the form for editing the specified coupon.
     */
    public function edit(Coupon $coupon): View
    {
        $planTiers = PlanTier::all();
        $roles = [
            'couple' => 'Pasangan Pengantin (couple)',
            'wo' => 'Wedding Organizer (wo)',
            'vendor' => 'Mitra / Vendor (vendor)',
        ];

        return view('admin.coupons.edit', compact('coupon', 'planTiers', 'roles'));
    }

    /**
     * Update the specified coupon in storage.
     */
    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'alpha_num', Rule::unique('coupons', 'code')->ignore($coupon->id)],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'discount_type' => ['required', Rule::in([Coupon::TYPE_PERCENTAGE, Coupon::TYPE_FIXED])],
            'discount_value' => ['required', 'integer', 'min:1'],
            'max_discount_amount' => ['nullable', 'integer', 'min:1'],
            'min_order_amount' => ['nullable', 'integer', 'min:0'],
            'target_user_type' => ['required', Rule::in([Coupon::TARGET_ALL, Coupon::TARGET_NEW_USERS, Coupon::TARGET_OLD_USERS])],
            'target_roles' => ['nullable', 'array'],
            'target_roles.*' => ['string'],
            'target_plan_tiers' => ['nullable', 'array'],
            'target_plan_tiers.*' => ['string'],
            'max_uses_total' => ['nullable', 'integer', 'min:1'],
            'max_uses_per_user' => ['required', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['min_order_amount'] = (int) ($validated['min_order_amount'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active', false);

        if ($validated['discount_type'] === Coupon::TYPE_FIXED) {
            $validated['max_discount_amount'] = null;
        }

        $coupon->update($validated);

        return redirect()->route('admin.coupons.index')
            ->with('success', "Kupon '{$coupon->code}' berhasil diperbarui.");
    }

    /**
     * Toggle the active status of a coupon.
     */
    public function toggleActive(Request $request, Coupon $coupon): JsonResponse|RedirectResponse
    {
        $coupon->update([
            'is_active' => ! $coupon->is_active,
        ]);

        $msg = $coupon->is_active ? "Kupon '{$coupon->code}' berhasil diaktifkan." : "Kupon '{$coupon->code}' dinonaktifkan.";

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'is_active' => $coupon->is_active,
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Remove the specified coupon from storage.
     */
    public function destroy(Coupon $coupon): RedirectResponse
    {
        $code = $coupon->code;
        $coupon->delete();

        return redirect()->route('admin.coupons.index')
            ->with('success', "Kupon '{$code}' berhasil dihapus.");
    }
}
