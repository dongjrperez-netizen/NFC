@extends('admin.layout')
@section('title', 'Links')
@section('content')
    <div class="page-head">
        <h1>Connect with me links</h1>
        <a href="{{ url('') }}/admin/links/create" class="btn">+ Add link</a>
    </div>

    @if ($links->isEmpty())
        <p class="muted">No links yet.</p>
    @else
        <ul class="link-list">
            @foreach ($links as $link)
                <li class="link-item">
                    <div class="link-info">
                        <strong>{{ $link->name }}</strong>
                        <span class="badge">{{ $link->icon }}</span>
                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="link-url" title="{{ $link->url }}">{{ $link->url }}</a>
                    </div>
                    <div class="link-tools">
                        <form method="POST" action="{{ url('') }}/admin/links/{{ $link->id }}/move/up">@csrf
                            <button class="btn btn-light btn-sm" title="Move up" aria-label="Move {{ $link->name }} up" @disabled($loop->first)>↑</button></form>
                        <form method="POST" action="{{ url('') }}/admin/links/{{ $link->id }}/move/down">@csrf
                            <button class="btn btn-light btn-sm" title="Move down" aria-label="Move {{ $link->name }} down" @disabled($loop->last)>↓</button></form>
                        <a href="{{ url('') }}/admin/links/{{ $link->id }}/edit" class="btn btn-light btn-sm">Edit</a>
                        <form method="POST" action="{{ url('') }}/admin/links/{{ $link->id }}" onsubmit="return confirm('Delete {{ addslashes($link->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button></form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
