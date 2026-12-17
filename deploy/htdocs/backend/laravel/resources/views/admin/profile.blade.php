@extends('admin.layout')
@section('title', 'Profile')
@section('content')
    <h1>Profile</h1>
    <form method="POST" action="{{ url('') }}/admin" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Photo</label>
        @if ($profile->photoUrl())
            <img src="{{ $profile->photoUrl() }}" alt="Profile photo" class="photo">
            <label style="font-weight:400"><input type="checkbox" name="remove_photo" value="1"> Remove photo (use default)</label>
        @else
            <p class="muted">Using the default photo from the card.</p>
        @endif
        <input type="file" name="photo" accept="image/*">
        @error('photo')<div class="error">{{ $message }}</div>@enderror

        @php
            $fields = [
                ['name', 'Name', 'text'], ['title', 'Title', 'text'],
                ['phone', 'Phone', 'text'], ['email', 'Email', 'email'],
                ['location', 'Location', 'text'], ['portfolio_url', 'Portfolio URL', 'url'],
            ];
        @endphp
        <div class="row">
            @foreach ($fields as [$key, $label, $type])
                <div>
                    <label for="{{ $key }}">{{ $label }}</label>
                    <input id="{{ $key }}" type="{{ $type }}" name="{{ $key }}" value="{{ old($key, $profile->$key) }}" @if($key === 'name') required @endif>
                    @error($key)<div class="error">{{ $message }}</div>@enderror
                </div>
            @endforeach
        </div>

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description', $profile->description) }}</textarea>
        @error('description')<div class="error">{{ $message }}</div>@enderror

        <div class="actions"><button class="btn" type="submit">Save profile</button></div>
    </form>
@endsection
