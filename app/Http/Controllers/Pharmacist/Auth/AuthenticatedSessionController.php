<?php

namespace App\Http\Controllers\Pharmacist\Auth;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Events\PharmacistLogout;
use App\Events\PharmacistLogined;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Auth\PharmacistLoginRequest;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('pharmacist.auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(PharmacistLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        event(new PharmacistLogined(Auth::guard('pharmacist')->user()->id));

        session()->flash('welcome');

        return redirect()->intended(route('pharmacist.dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        event(new PharmacistLogout(Auth::guard('pharmacist')->user()->id));

        Auth::guard('pharmacist')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
