@extends('admin.layout')
@section('title', $badge->exists ? 'Edit badge' : 'Add badge')
@section('content')
    <h1>{{ $badge->exists ? 'Edit badge' : 'Add badge' }}</h1>
    <form method="POST" action="{{ url($badge->exists ? '/admin/badges/'.$badge->id : '/admin/badges') }}" enctype="multipart/form-data">
        @csrf
        @if ($badge->exists) @method('PUT') @endif

        <label for="image">Badge image</label>
        @if ($badge->exists)
            <img src="{{ $badge->imageUrl() }}" alt="Current badge" class="badge-preview">
            <p class="muted">Choose a new file only if you want to replace it.</p>
        @endif
        <input id="image" type="file" name="image" accept="image/*" @unless($badge->exists) required @endunless>
        @error('image')<div class="error">{{ $message }}</div>@enderror

        <label for="url">Link</label>
        <input id="url" type="url" name="url" value="{{ old('url', $badge->url) }}" placeholder="https://... (e.g. your badge verification page)" required>
        @error('url')<div class="error">{{ $message }}</div>@enderror

        <div class="actions">
            <button class="btn" type="submit">Save</button>
            <a href="{{ url('') }}/admin/badges" class="btn btn-light">Cancel</a>
        </div>
    </form>
@endsection
