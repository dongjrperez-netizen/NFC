<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · Card Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: #f3f4f6; color: #111827; }
        header { background: #111827; color: #fff; }
        header .inner { max-width: 760px; margin: 0 auto; padding: 14px 20px; display: flex; gap: 18px; align-items: center; }
        header a, header button { color: #d1d5db; text-decoration: none; background: none; border: 0; font: inherit; cursor: pointer; padding: 0; }
        header a:hover, header button:hover, header a.active { color: #fff; }
        header strong { margin-right: auto; }
        header { position: sticky; top: 0; z-index: 20; }

        /* Settings dropdown (top right) */
        .settings-menu { position: relative; }
        .settings-menu summary { list-style: none; cursor: pointer; color: #d1d5db; display: flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 10px; }
        .settings-menu summary::-webkit-details-marker { display: none; }
        .settings-menu summary:hover, .settings-menu[open] summary { color: #fff; background: rgba(255,255,255,.1); }
        .settings-menu[open] summary svg { transform: rotate(45deg); }
        .settings-menu summary svg { transition: transform .2s ease; }
        .settings-menu .menu { position: absolute; right: 0; top: calc(100% + 8px); min-width: 170px; background: #fff; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,.18); padding: 6px; z-index: 30; }
        .settings-menu .menu a, .settings-menu .menu button { display: block; width: 100%; text-align: left; padding: 10px 12px; border-radius: 8px; color: #111827; font-size: .95rem; }
        .settings-menu .menu a:hover, .settings-menu .menu button:hover { background: #f3f4f6; color: #111827; }
        .settings-menu .menu form { margin: 0; }
        .settings-menu .menu a.current { background: #eff6ff; color: #1d4ed8; font-weight: 600; }
        .badge-thumb { width: 52px; height: 52px; object-fit: contain; border-radius: 8px; background: #f9fafb; flex-shrink: 0; }
        .badge-preview { display: block; width: 110px; height: 110px; object-fit: contain; border-radius: 10px; background: #f9fafb; margin-bottom: 8px; }
        .link-info .badge-thumb + .link-url { flex-basis: auto; flex: 1; min-width: 0; }
        .settings-menu .menu button { color: #dc2626; }
        .settings-menu .menu button:hover { color: #dc2626; }

        /* Bottom tab bar */
        body.has-nav main { padding-bottom: 90px; }
        .bottom-nav { position: fixed; left: 0; right: 0; bottom: 0; z-index: 20; display: flex; justify-content: center; gap: 4px; background: #111827; padding: 8px 12px calc(8px + env(safe-area-inset-bottom)); box-shadow: 0 -2px 10px rgba(0,0,0,.15); }
        .bottom-nav a { flex: 1; max-width: 160px; display: flex; flex-direction: column; align-items: center; gap: 3px; padding: 6px 4px; border-radius: 10px; color: #9ca3af; text-decoration: none; font-size: .78rem; font-weight: 600; }
        .bottom-nav a svg { width: 22px; height: 22px; }
        .bottom-nav a:hover { color: #fff; }
        .bottom-nav a.active { color: #fff; background: rgba(37,99,235,.35); }
        main { max-width: 760px; margin: 28px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        h1 { font-size: 1.4rem; margin: 0 0 18px; }
        label { display: block; font-weight: 600; font-size: .9rem; margin: 14px 0 6px; }
        input[type=text], input[type=email], input[type=url], input[type=password], textarea, select {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font: inherit; background: #fff;
        }
        textarea { min-height: 90px; resize: vertical; }
        .btn { display: inline-block; padding: 9px 16px; border-radius: 8px; border: 0; background: #2563eb; color: #fff; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn:hover { background: #1d4ed8; }
        .btn-light { background: #e5e7eb; color: #111827; }
        .btn-light:hover { background: #d1d5db; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 5px 10px; font-size: .85rem; }
        .actions { margin-top: 22px; display: flex; gap: 10px; }
        .status { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .error { color: #dc2626; font-size: .85rem; margin-top: 4px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
        .page-head { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .page-head h1 { margin: 0; }
        .link-list { list-style: none; margin: 0; padding: 0; }
        .link-item { display: flex; align-items: center; gap: 12px; padding: 14px 0; border-bottom: 1px solid #e5e7eb; }
        .link-item:last-child { border-bottom: 0; }
        .link-info { flex: 1; min-width: 0; display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; }
        .link-url { flex-basis: 100%; color: #6b7280; font-size: .85rem; text-decoration: none; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .link-url:hover { color: #2563eb; }
        .badge { font-size: .75rem; color: #374151; background: #f3f4f6; border-radius: 999px; padding: 2px 8px; }
        .link-tools { display: flex; gap: 6px; flex-shrink: 0; }
        .link-tools form { margin: 0; }
        .btn:disabled { opacity: .4; cursor: default; }
        .photo { width: 96px; height: 96px; border-radius: 50%; object-fit: cover; background: #e5e7eb; display: block; }
        .muted { color: #6b7280; font-size: .85rem; }
        @media (max-width: 560px) {
            .row { grid-template-columns: 1fr; }
            main { margin: 16px auto; padding: 0 12px; }
            .card { padding: 18px 16px; }
            header .inner { padding: 12px 16px; gap: 14px; }
            .link-item { flex-direction: column; align-items: stretch; }
            .link-tools .btn-sm { padding: 8px 12px; }
            .link-tools form:last-child { margin-left: auto; }
        }
    </style>
</head>
<body class="{{ auth()->check() ? 'has-nav' : '' }}">
@auth
    <header>
        <div class="inner">
            <strong>Card Admin</strong>
            <details class="settings-menu">
                <summary aria-label="Settings menu" title="Settings">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                </summary>
                <div class="menu">
                    <a href="{{ url('') }}/admin" class="{{ request()->is('admin') ? 'current' : '' }}">Profile</a>
                    <a href="{{ url('') }}/admin/settings" class="{{ request()->is('admin/settings') ? 'current' : '' }}">Settings</a>
                    <form method="POST" action="{{ url('') }}/admin/logout">@csrf<button type="submit">Log out</button></form>
                </div>
            </details>
        </div>
    </header>

    <nav class="bottom-nav" aria-label="Admin sections">
        <a href="{{ url('') }}/admin/links" class="{{ request()->is('admin/links*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            <span>Links</span>
        </a>
        <a href="{{ url('') }}/admin/showcase" class="{{ request()->is('admin/showcase') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
            <span>Showcase</span>
        </a>
        <a href="{{ url('') }}/admin/badges" class="{{ request()->is('admin/badges*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.48 12.89 17 22l-5-3-5 3 1.52-9.11"/></svg>
            <span>Badges</span>
        </a>
    </nav>

    <script>
        // Close the settings dropdown when clicking outside it or pressing Escape.
        document.addEventListener('click', function (e) {
            document.querySelectorAll('details.settings-menu[open]').forEach(function (d) {
                if (!d.contains(e.target)) d.removeAttribute('open');
            });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') document.querySelectorAll('details.settings-menu[open]').forEach(function (d) { d.removeAttribute('open'); });
        });
    </script>
@endauth
<main>
    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif
    <div class="card">
        @yield('content')
    </div>
</main>
</body>
</html>
