<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BadgeController extends Controller
{
    public function index(): View
    {
        return view('admin.badges.index', ['badges' => Badge::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.badges.form', ['badge' => new Badge]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'max:4096'],
            'url' => ['required', 'url', 'max:2048'],
        ]);

        Badge::create([
            'image_path' => $request->file('image')->store('badges', 'public'),
            'url' => $data['url'],
            'sort_order' => (int) Badge::max('sort_order') + 1,
        ]);

        return redirect('/admin/badges')->with('status', 'Badge added.');
    }

    public function edit(Badge $badge): View
    {
        return view('admin.badges.form', ['badge' => $badge]);
    }

    public function update(Request $request, Badge $badge): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['nullable', 'image', 'max:4096'],
            'url' => ['required', 'url', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($badge->image_path);
            $badge->image_path = $request->file('image')->store('badges', 'public');
        }
        $badge->url = $data['url'];
        $badge->save();

        return redirect('/admin/badges')->with('status', 'Badge updated.');
    }

    public function destroy(Badge $badge): RedirectResponse
    {
        Storage::disk('public')->delete($badge->image_path);
        $badge->delete();

        return redirect('/admin/badges')->with('status', 'Badge deleted.');
    }

    public function move(Badge $badge, string $direction): RedirectResponse
    {
        $badges = Badge::ordered()->get()->values();
        $index = $badges->search(fn (Badge $b) => $b->is($badge));
        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if ($target >= 0 && $target < $badges->count()) {
            $items = $badges->all();
            [$items[$index], $items[$target]] = [$items[$target], $items[$index]];

            DB::transaction(function () use ($items) {
                foreach ($items as $i => $b) {
                    $b->update(['sort_order' => $i + 1]);
                }
            });
        }

        return redirect('/admin/badges');
    }
}
