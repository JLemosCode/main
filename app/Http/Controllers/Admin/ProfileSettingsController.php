<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileSettingsController extends Controller
{
    use StoresImages;

    public function edit(): View
    {
        return view('admin.profile-settings', ['profile' => Profile::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::current();
        $data = $request->validate([
            'handle' => ['required', 'string', 'max:30'],
            'name' => ['required', 'string', 'max:60'],
            'category' => ['nullable', 'string', 'max:60'],
            'bio' => ['nullable', 'string', 'max:600'],
            'link_label' => ['nullable', 'string', 'max:80'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'followers' => ['required', 'integer', 'min:0'],
            'following' => ['required', 'integer', 'min:0'],
            'dm_keyword' => ['required', 'string', 'max:20'],
            'contact_email' => ['nullable', 'email', 'max:160'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'weather_city' => ['nullable', 'string', 'max:80'],
            'weather_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'weather_lon' => ['nullable', 'numeric', 'between:-180,180'],
        ]);
        unset($data['avatar']);
        $data['verified'] = $request->boolean('verified');
        $data['avatar_path'] = $this->storeImage($request, 'avatar', 'avatars', $profile->avatar_path);
        $profile->update($data);

        return back()->with('status', 'Perfil atualizado.');
    }
}
