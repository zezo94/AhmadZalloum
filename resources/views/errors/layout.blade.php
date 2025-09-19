@php
    $status = $status ?? (isset($code) ? (int)$code : null);
    $title  = trim(($title ?? '') ?: __('An error occurred'));
    $desc   = trim(($description ?? '') ?: ($message ?? ''));
@endphp
    <!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $status ? $status.' | ' : '' }}{{ $title }}</title>
    <style>
        :root{
            --bg:#0f172a; --card:#111827; --muted:#94a3b8; --text:#e5e7eb; --accent:#22c55e; --danger:#ef4444; --warn:#f59e0b;
            --ring: rgba(34,197,94,.25);
        }
        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Inter,Arial,sans-serif;
            background: radial-gradient(1200px 800px at 80% -10%, #1e293b, transparent 60%), var(--bg); color:var(--text);
            display:flex; align-items:center; justify-content:center; padding:24px;
        }
        .card{
            width:min(880px,100%); background:linear-gradient(180deg,rgba(255,255,255,.02),transparent 40%), var(--card);
            border:1px solid rgba(255,255,255,.06); border-radius:20px; padding:28px 28px 22px;
            box-shadow:0 20px 60px rgba(0,0,0,.35), inset 0 1px 0 rgba(255,255,255,.04);
            position:relative; overflow:hidden;
        }
        .badge{
            position:absolute; left:18px; top:18px;
            background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.08); color:var(--muted);
            padding:6px 10px; font-size:12px; border-radius:999px; backdrop-filter: blur(6px);
        }
        .code{
            font-size:80px; font-weight:800; letter-spacing:.04em; line-height:1; margin:10px 0 6px;
            background:linear-gradient(90deg,#22c55e, #10b981, #06b6d4);
            -webkit-background-clip:text; background-clip:text; color:transparent;
        }
        h1{margin:12px 0 10px; font-size:28px}
        p{margin:6px 0 0; color:var(--muted); line-height:1.8}
        .actions{display:flex; gap:10px; margin-top:20px; flex-wrap:wrap}
        a.btn, button.btn{
            appearance:none; border:none; cursor:pointer;
            background:rgba(34,197,94,.12); color:#d1fae5; border:1px solid rgba(34,197,94,.35);
            padding:10px 14px; border-radius:12px; font-weight:600; text-decoration:none; transition:.2s ease;
        }
        a.btn:hover, button.btn:hover{ transform:translateY(-1px); box-shadow:0 6px 18px var(--ring) }
        .ghost{ background:transparent; color:var(--text); border-color:rgba(255,255,255,.12)}
        .meta{margin-top:18px; font-size:13px; color:var(--muted)}
        .details{margin-top:10px; padding:12px; border-radius:12px; background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.06);}
        .sep{height:1px; background:rgba(255,255,255,.06); margin:16px -28px}
        .hint{font-size:13px; color:#eab308}
        @media (max-width:520px){ .code{font-size:56px} }
    </style>
</head>
<body>
<main class="card" role="main" aria-labelledby="error-title">
    @if($status)
        <div class="badge">Error {{ $status }}</div>
        <div class="code">{{ $status }}</div>
    @endif

    <h1 id="error-title">{{ $title }}</h1>
    @if($desc)<p>{{ $desc }}</p>@endif

    <div class="actions">
        <a class="btn" href="{{ url('/') }}">Go Home</a>
        <button class="btn ghost" onclick="history.back()">Back</button>
        @isset($extraAction)
            {!! $extraAction !!}
        @endisset
    </div>

    <div class="sep" aria-hidden="true"></div>

    <div class="meta">
        @yield('meta')
        @if(config('app.debug') && isset($exception))
            <div class="details">
                <div class="hint">Debug mode is ON — exception message:</div>
                <div style="direction:ltr;white-space:pre-wrap;margin-top:8px;">
                    {{ $exception->getMessage() }}
                </div>
            </div>
        @endif
    </div>
</main>
</body>
</html>
