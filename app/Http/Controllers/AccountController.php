<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(): View
    {
        return view('account.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $request->merge([
            'phone' => User::normalisePhone($request->input('phone')),
            'whatsapp' => filled($request->input('whatsapp')) ? User::normalisePhone($request->input('whatsapp')) : null,
        ]);

        $user->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^0[67]\d{8}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'whatsapp' => ['nullable', 'regex:/^0[67]\d{8}$/'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], ['phone.regex' => __('Enter a Tanzanian mobile number, e.g. 0712 345 678.'), 'whatsapp.regex' => __('Enter a Tanzanian mobile number, e.g. 0712 345 678.')]));

        return back()->with('status', __('Saved.'));
    }

    public function password(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return back()->with('status', __('Your password is changed.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate(['delete_password' => ['required', 'current_password']]);

        /** @var User $user */
        $user = $request->user();
        Storage::disk('local')->deleteDirectory('photos/'.$user->id);

        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', __('Your account and all its records have been deleted.'));
    }
}
