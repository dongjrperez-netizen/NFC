@extends('admin.layout')
@section('title', $link->exists ? 'Edit link' : 'Add link')
@section('content')
    <h1>{{ $link->exists ? 'Edit link' : 'Add link' }}</h1>
    <form method="POST" action="{{ url($link->exists ? '/admin/links/'.$link->id : '/admin/links') }}">
        @csrf
        @if ($link->exists) @method('PUT') @endif

        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $link->name) }}" placeholder="e.g. GitHub" required>
        @error('name')<div class="error">{{ $message }}</div>@enderror

        <label for="icon">Icon</label>
        <select id="icon" name="icon" required>
            @foreach ($icons as $icon)
                <option value="{{ $icon }}" @selected(old('icon', $link->icon) === $icon)>{{ ucfirst($icon) }}</option>
            @endforeach
        </select>
        @error('icon')<div class="error">{{ $message }}</div>@enderror

        <label for="url">URL</label>
        <input id="url" type="url" name="url" value="{{ old('url', $link->url) }}" placeholder="https://..." required>
        @error('url')<div class="error">{{ $message }}</div>@enderror

        <div class="actions">
            <button class="btn" type="submit">Save</button>
            <a href="{{ url('') }}/admin/links" class="btn btn-light">Cancel</a>
        </div>
    </form>
@endsection
