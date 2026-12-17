<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    public function index(): View
    {
        return view('admin.links.index', ['links' => SocialLink::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.links.form', ['link' => new SocialLink, 'icons' => SocialLink::ICONS]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = (int) SocialLink::max('sort_order') + 1;
        SocialLink::create($data);

        return redirect('/admin/links')->with('status', 'Link added.');
    }

    public function edit(SocialLink $link): View
    {
        return view('admin.links.form', ['link' => $link, 'icons' => SocialLink::ICONS]);
    }

    public function update(Request $request, SocialLink $link): RedirectResponse
    {
        $link->update($this->validated($request));

        return redirect('/admin/links')->with('status', 'Link updated.');
    }

    public function destroy(SocialLink $link): RedirectResponse
    {
        $link->delete();

        return redirect('/admin/links')->with('status', 'Link deleted.');
    }

    public function move(SocialLink $link, string $direction): RedirectResponse
    {
        $links = SocialLink::ordered()->get()->values();
        $index = $links->search(fn (SocialLink $l) => $l->is($link));
        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if ($target >= 0 && $target < $links->count()) {
            $swapped = $links->all();
            [$swapped[$index], $swapped[$target]] = [$swapped[$target], $swapped[$index]];

            DB::transaction(function () use ($swapped) {
                foreach ($swapped as $i => $l) {
                    $l->update(['sort_order' => $i + 1]);
                }
            });
        }

        return redirect('/admin/links');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'icon' => ['required', Rule::in(SocialLink::ICONS)],
            'url' => ['required', 'url', 'max:2048'],
        ]);
    }
}
