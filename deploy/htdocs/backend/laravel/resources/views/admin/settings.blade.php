@extends('admin.layout')
@section('title', 'Settings')
@section('content')
    <h1>Settings</h1>
    <form method="POST" action="{{ url('') }}/admin/settings">
        @csrf
        @method('PUT')

        <label for="email">Login email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
        @error('email')<div class="error">{{ $message }}</div>@enderror

        <label for="password">New password</label>
        <input id="password" type="password" name="password" autocomplete="new-password" placeholder="Leave empty to keep your current password">
        @error('password')<div class="error">{{ $message }}</div>@enderror

        <label for="password_confirmation">Confirm new password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">

        <label for="current_password">Current password <span class="muted">(required to save)</span></label>
        <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
        @error('current_password')<div class="error">{{ $message }}</div>@enderror

        <div class="actions"><button class="btn" type="submit">Save settings</button></div>
    </form>
@endsection
