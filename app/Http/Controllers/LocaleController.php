<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'locale' => 'required|in:en,fr',
        ]);
        $locale = $request->input('locale');

        // Persist in session
        Session::put('locale', $locale);
        // Set at runtime for the next response cycle if applicable
        App::setLocale($locale);
        // Also persist in a long-lived cookie (30 days)
        Cookie::queue('locale', $locale, 60 * 24 * 30);

        return back();
    }
}
