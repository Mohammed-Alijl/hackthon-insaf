<?php

namespace App\Http\Controllers\Lawyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LawyerAuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user() !== null && in_array($request->user()->role, ['lawyer', 'admin'], true)) {
            return redirect()->route('lawyer.reports.index');
        }

        return view('lawyer.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'بيانات الدخول غير صحيحة.',
            ]);
        }

        if (! in_array($request->user()->role, ['lawyer', 'admin'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'هذا الحساب غير مخوّل بدخول لوحة المحامين.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('lawyer.reports.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('lawyer.login');
    }
}
