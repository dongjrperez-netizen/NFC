@extends('admin.layout')
@section('title', 'Badges')
@section('content')
    <div class="page-head">
        <h1>Badges</h1>
        <a href="{{ url('') }}/admin/badges/create" class="btn">+ Add badge</a>
    </div>

    @if ($badges->isEmpty())
        <p class="muted">No badges yet. Add one to show it at the bottom of your card.</p>
    @else
        <ul class="link-list">
            @foreach ($badges as $badge)
                <li class="link-item">
                    <div class="link-info">
                        <img src="{{ $badge->imageUrl() }}" alt="Badge" class="badge-thumb">
                        <a href="{{ $badge->url }}" target="_blank" rel="noopener noreferrer" class="link-url" title="{{ $badge->url }}">{{ $badge->url }}</a>
                    </div>
                    <div class="link-tools">
                        <form method="POST" action="{{ url('') }}/admin/badges/{{ $badge->id }}/move/up">@csrf
                            <button class="btn btn-light btn-sm" title="Move up" aria-label="Move badge up" @disabled($loop->first)>↑</button></form>
                        <form method="POST" action="{{ url('') }}/admin/badges/{{ $badge->id }}/move/down">@csrf
                            <button class="btn btn-light btn-sm" title="Move down" aria-label="Move badge down" @disabled($loop->last)>↓</button></form>
                        <a href="{{ url('') }}/admin/badges/{{ $badge->id }}/edit" class="btn btn-light btn-sm">Edit</a>
                        <form method="POST" action="{{ url('') }}/admin/badges/{{ $badge->id }}" onsubmit="return confirm('Delete this badge?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button></form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
