<?php
namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller {
    public function edit(Request $request): View {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function account(Request $request): View {
        return view('profile.account', ['user' => $request->user()]);
    }

    public function tos(): View {
        return view('profile.tos');
    }

    public function update(Request $request): RedirectResponse {
        $user = $request->user();
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['nullable', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'avatar'     => ['nullable', 'image', 'max:2048'],
        ]);

        $user->name = trim($data['first_name'].' '.($data['last_name'] ?? ''));
        $user->email = $data['email'];

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }
        $user->save();

        return redirect()->route('profile.edit')->with('ok', 'Profile updated.');
    }

    public function updateAccount(Request $request): RedirectResponse {
        $user = $request->user();
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);
        $user->update($data);

        return redirect()->route('profile.account')->with('ok', 'Account updated.');
    }

    public function destroy(Request $request): RedirectResponse {
        $request->validateWithBag('userDeletion', ['password' => ['required', 'current_password']]);
        $user = $request->user();

        Auth::logout();
        if ($user->avatar) Storage::disk('public')->delete($user->avatar);
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
