<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShowcaseController extends Controller
{
    public function edit(): View
    {
        return view('admin.showcase', ['profile' => Profile::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'showcase_label' => ['nullable', 'string', 'max:100'],
            'showcase_url' => ['nullable', 'required_if_accepted:showcase_enabled', 'url', 'max:2048'],
        ]);
        $data['showcase_enabled'] = $request->boolean('showcase_enabled');

        Profile::current()->update($data);

        return redirect('/admin/showcase')->with('status', 'Showcase saved.');
    }
}
