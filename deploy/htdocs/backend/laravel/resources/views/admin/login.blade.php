@extends('admin.layout')
@section('title', 'Log in')
@section('content')
    <h1>Log in</h1>
    <form method="POST" action="{{ url('') }}/admin/login">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')<div class="error">{{ $message }}</div>@enderror

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <label style="font-weight:400"><input type="checkbox" name="remember" value="1"> Remember me</label>

        <div class="actions"><button class="btn" type="submit">Log in</button></div>
    </form>
@endsection
