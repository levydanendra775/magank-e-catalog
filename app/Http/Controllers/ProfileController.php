<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = Auth::guard('web')->user() ?? Auth::guard('admin')->user() ?? $request->user();

        // Load wishlist items
        $wishlist = $user->wishlist()
            ->where('status_publish', true)
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->latest('wishlists.created_at')
            ->get();

        // Load user's ratings & reviews
        $ratings = $user->wisataRatings()
            ->with('wisata')
            ->latest()
            ->get();

        return view('profile.edit', compact('user', 'wishlist', 'ratings'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = Auth::guard('web')->user() ?? Auth::guard('admin')->user() ?? $request->user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated')
            ->with('success', 'Informasi profil berhasil diperbarui!');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::guard('web')->user() ?? Auth::guard('admin')->user() ?? $request->user();

        $request->validateWithBag('userDeletion', [
            'password' => ['required', function ($attribute, $value, $fail) use ($user) {
                if (!\Illuminate\Support\Facades\Hash::check($value, $user->password)) {
                    $fail('Kata sandi tidak cocok.');
                }
            }],
        ]);

        Auth::guard('web')->logout();
        Auth::guard('admin')->logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
