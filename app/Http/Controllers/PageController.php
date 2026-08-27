<?php

namespace App\Http\Controllers;

use App\Models\BrandSetting;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display Terms & Conditions (Syarat & Ketentuan Layanan).
     */
    public function terms(): View
    {
        $setting = BrandSetting::current();

        return view('pages.terms', compact('setting'));
    }

    /**
     * Display Privacy Policy (Kebijakan Privasi).
     */
    public function privacy(): View
    {
        $setting = BrandSetting::current();

        return view('pages.privacy', compact('setting'));
    }

    /**
     * Display Refund & Cancellation Policy (Kebijakan Pengembalian Dana).
     */
    public function refundPolicy(): View
    {
        $setting = BrandSetting::current();

        return view('pages.refund', compact('setting'));
    }

    /**
     * Display Contact & Company Information (Kontak & Bantuan).
     */
    public function contact(): View
    {
        $setting = BrandSetting::current();

        return view('pages.contact', compact('setting'));
    }
}
