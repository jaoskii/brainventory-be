<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Brainventory API</title>
    <style>
        :root {
            --bg: #0b1220; --panel: #121a2b; --border: #223050;
            --text: #e6ecf7; --muted: #8fa0bd; --accent: #4f8cff;
            --get: #2f9e6e; --post: #4f8cff; --patch: #d29922; --del: #e5534b;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font: 15px/1.55 -apple-system, "Segoe UI", Roboto, sans-serif; background: var(--bg); color: var(--text); }
        .wrap { max-width: 1040px; margin: 0 auto; padding: 48px 24px 80px; }
        h1 { font-size: 28px; margin: 0 0 4px; }
        h1 span { color: var(--accent); }
        .sub { color: var(--muted); margin-bottom: 32px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
        .card { background: var(--panel); border: 1px solid var(--border); border-radius: 10px; padding: 18px 20px; }
        .card h2 { font-size: 16px; margin: 0 0 2px; }
        .card .status { font-size: 12px; color: var(--muted); margin-bottom: 12px; }
        .status b.ready { color: var(--get); }
        .status b.stub { color: var(--patch); }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        td { padding: 3px 0; vertical-align: top; }
        td.m { width: 62px; font-weight: 700; font-family: ui-monospace, monospace; font-size: 12px; }
        td.p { font-family: ui-monospace, monospace; color: var(--muted); word-break: break-all; }
        .GET { color: var(--get); } .POST { color: var(--post); }
        .PATCH { color: var(--patch); } .DELETE { color: var(--del); }
        .note { margin-top: 36px; padding: 16px 20px; background: var(--panel); border: 1px solid var(--border); border-left: 3px solid var(--accent); border-radius: 8px; color: var(--muted); font-size: 14px; }
        code { background: #1a2540; padding: 1px 6px; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Brainventory <span>API</span></h1>
    <div class="sub">Laravel {{ app()->version() }} &middot; API v1 &middot; MySQL &middot; mirrors the Angular FE module map</div>

    <div class="grid">
        @foreach ($modules as $module)
        <div class="card">
            <h2>{{ $module['name'] }}</h2>
            <div class="status">FE route: <code>{{ $module['fe'] }}</code> &middot; <b class="{{ $module['ready'] ? 'ready' : 'stub' }}">{{ $module['ready'] ? 'implemented' : 'stub (501)' }}</b></div>
            <table>
                @foreach ($module['routes'] as [$method, $path])
                <tr><td class="m {{ $method }}">{{ $method }}</td><td class="p">{{ $path }}</td></tr>
                @endforeach
            </table>
        </div>
        @endforeach
    </div>

    <div class="note">
        Stub endpoints return <code>501</code> until the legacy universe-aims SQL dump
        (tables, stored procedures, triggers) is analyzed. Full route list:
        <code>php artisan route:list --path=api</code>. Serve on port 3000 for the FE dev
        environment: <code>php artisan serve --port=3000</code>.
    </div>
</div>
</body>
</html>
