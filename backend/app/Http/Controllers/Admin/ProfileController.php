<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile', ['profile' => Profile::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:2048'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $profile = Profile::current();
        $disk = Storage::disk('public');

        if ($request->hasFile('photo') || $request->boolean('remove_photo')) {
            if ($profile->photo_path) {
                $disk->delete($profile->photo_path);
            }
            $data['photo_path'] = $request->hasFile('photo')
                ? $request->file('photo')->store('profile', 'public')
                : null;
        }

        unset($data['photo']);
        $profile->update($data);

        return redirect('/admin')->with('status', 'Profile saved.');
    }
}
