<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Landlords sign in with their phone number, which most people remember better than an email.
 */
class AuthController extends Controller
{
    public function login(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $request->merge(['phone' => User::normalisePhone($request->input('phone'))]);

        $credentials = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, true)) {
            return back()->withErrors(['phone' => __('The phone number or password is wrong.')])->onlyInput('phone');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function register(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'phone' => User::normalisePhone($request->input('phone')),
            'whatsapp' => filled($request->input('whatsapp')) ? User::normalisePhone($request->input('whatsapp')) : null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^0[67]\d{8}$/', Rule::unique('users', 'phone')],
            'whatsapp' => ['nullable', 'regex:/^0[67]\d{8}$/'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'phone.regex' => __('Enter a Tanzanian mobile number, e.g. 0712 345 678.'),
            'whatsapp.regex' => __('Enter a Tanzanian mobile number, e.g. 0712 345 678.'),
            'phone.unique' => __('This phone number already has an account. Sign in instead.'),
        ]);

        $user = User::create($validated);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('properties.create')->with('status', __('Welcome, :name! Start by adding your first property.', ['name' => $user->name]));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
