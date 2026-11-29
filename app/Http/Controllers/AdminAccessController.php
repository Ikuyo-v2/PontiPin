<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminAccessController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (session('admin_access', false) === true) {
            return redirect()->route('admin-page.index');
        }

        return view('admin-access');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! hash_equals((string) config('app.admin_password'), $validated['password'])) {
            return back()->withErrors([
                'password' => 'The admin password is incorrect.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('admin_access', true);

        return redirect()->route('admin-page.index');
    }
}
