@extends('admin.layout')
@section('title', 'Showcase')
@section('content')
    <h1>Showcase</h1>
    <p class="muted">Adds a button under "Visit My Portfolio" on your card, e.g. your TikTok showcase.</p>
    <form method="POST" action="{{ url('') }}/admin/showcase">
        @csrf
        @method('PUT')

        <label style="font-weight:400">
            <input type="checkbox" name="showcase_enabled" value="1" @checked(old('showcase_enabled', $profile->showcase_enabled))>
            Show the showcase button on my card
        </label>

        <label for="showcase_label">Button text</label>
        <input id="showcase_label" type="text" name="showcase_label" value="{{ old('showcase_label', $profile->showcase_label) }}" placeholder="View My Showcase">
        @error('showcase_label')<div class="error">{{ $message }}</div>@enderror

        <label for="showcase_url">Showcase URL</label>
        <input id="showcase_url" type="url" name="showcase_url" value="{{ old('showcase_url', $profile->showcase_url) }}" placeholder="https://www.tiktok.com/@yourname">
        @error('showcase_url')<div class="error">{{ $message }}</div>@enderror

        <div class="actions"><button class="btn" type="submit">Save showcase</button></div>
    </form>
@endsection
