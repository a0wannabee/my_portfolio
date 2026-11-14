<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AvatarController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=200,min_height=200',
        ]);

        $user = $request->user();
        $oldAvatar = $user->avatar;

        $user->update([
            'avatar' => $request->file('avatar')->store('avatars', 'public'),
        ]);

        if ($oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
