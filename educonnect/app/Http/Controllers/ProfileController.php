<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProfileController extends Controller
{
    /**
     * Show the profile summary page for pelajar, pengelola, and admin users.
     */
    public function show(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasRole('relawan')) {
            return to_route('relawan.profile.show');
        }

        return view('profile.show', [
            'user' => $user,
        ]);
    }

    /**
     * Show the profile edit form for pelajar, pengelola, and admin users.
     */
    public function edit(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasRole('relawan')) {
            return to_route('relawan.profile.edit');
        }

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the authenticated user's profile information.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validated();

        $newPhotoPath = null;
        if (isset($validated['profile_photo'])) {
            $newPhotoPath = $validated['profile_photo']->store('profile-photos', 'public');

            if ($newPhotoPath === false) {
                return back()
                    ->withInput()
                    ->with('error', 'Foto profil gagal disimpan. Silakan coba kembali.');
            }
        }

        $oldPhotoPath = $user->profile_photo_path;
        $profileData = Arr::only($validated, ['display_name', 'email', 'location', 'institution', 'bio']);

        if ($profileData['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        if ($newPhotoPath !== null) {
            $profileData['profile_photo_path'] = $newPhotoPath;
        }

        try {
            $user->update($profileData);
        } catch (QueryException $exception) {
            report($exception);

            if ($newPhotoPath !== null && ! Storage::disk('public')->delete($newPhotoPath)) {
                report(new RuntimeException('Foto profil gagal dibersihkan setelah pembaruan profil gagal.'));
            }

            return back()
                ->withInput()
                ->with('error', 'Profil gagal diperbarui. Silakan coba kembali.');
        }

        if ($newPhotoPath !== null && $oldPhotoPath !== null && ! Storage::disk('public')->delete($oldPhotoPath)) {
            report(new RuntimeException('Foto profil sebelumnya gagal dihapus setelah foto profil diperbarui.'));
        }

        return to_route('profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
