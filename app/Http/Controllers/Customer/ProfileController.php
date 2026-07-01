<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Rules\SafeImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('customer.profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone'  => 'nullable|string|max:20',
            'avatar' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048', new SafeImageUpload],
        ]);

        $data = $request->only(['name', 'email', 'phone']);

        // Jika email diganti, wajib verifikasi ulang karena email lama yang
        // sudah terverifikasi tidak otomatis berarti email baru valid milik user ini.
        if ($data['email'] !== $user->email) {
            $data['email_verified_at'] = null;
        }

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        if ($request->has('email') && $request->email !== $user->getOriginal('email')) {
            $user->sendEmailVerificationNotification();
            return back()->with('success', 'Profil berhasil diperbarui. Silakan verifikasi email barumu.');
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->with('error', 'Password saat ini tidak benar.');
        }

        auth()->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
