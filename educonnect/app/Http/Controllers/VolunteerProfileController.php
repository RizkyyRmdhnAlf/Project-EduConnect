<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class VolunteerProfileController extends Controller
{
    public function show(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('volunteer.profile', compact('user'));
    }

    public function edit(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('volunteer.profile-edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'location' => ['nullable', 'string', 'max:120'],
            'institution' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'display_name.required' => 'Nama wajib diisi.',
            'display_name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email harus berformat valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'location.max' => 'Lokasi maksimal 120 karakter.',
            'institution.max' => 'Institusi maksimal 255 karakter.',
            'bio.max' => 'Bio maksimal 1000 karakter.',
            'profile_photo.image' => 'Foto profil harus berupa gambar.',
            'profile_photo.mimes' => 'Foto profil harus berformat JPG, JPEG, PNG, atau WEBP.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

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

        return to_route('relawan.profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
