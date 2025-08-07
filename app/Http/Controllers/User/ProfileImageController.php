<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProfileImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProfileImageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $path = $request->file('image')->store('profile_images', 'public');

        ProfileImage::updateOrCreate(
            ['user_id' => auth()->id()],
            ['image_path' => $path]
        );

        return redirect()->back()->with('success', 'Profile image updated!');
    }

    public function destroy()
    {
        $profileImage =  Auth::user()->profileImage;

        if ($profileImage && Storage::disk('public')->exists($profileImage->image_path)) {
            Storage::disk('public')->delete($profileImage->image_path); 
        }

        $profileImage?->delete(); // 💾 Deletes DB record

        return redirect()->back()->with('success', 'Profile image removed.');
    }

}
