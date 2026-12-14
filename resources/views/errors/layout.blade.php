{{--
    [Indeks KAMI 6.26] Layout halaman error: mandiri (tanpa Vite/DB/session) dan
    tidak pernah menampilkan detail teknis (stack trace, query, path, versi).
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('code') — @yield('title') | fafakomputer.</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:#F8FAFC;color:#0A1120;font-family:"Plus Jakarta Sans",Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
        .card{max-width:440px;width:100%;background:#fff;border:1px solid #e2e8f0;border-radius:24px;box-shadow:0 10px 30px rgba(10,17,32,.08);overflow:hidden;text-align:center}
        .head{background:#0A1120;color:#fff;padding:22px}.brand{font-weight:800;font-size:22px;letter-spacing:-.02em}.brand span{color:#3B82F6}
        .body{padding:32px 28px}.code{font-size:48px;font-weight:800;letter-spacing:-.03em;margin:0;color:#1D4ED8}
        h1{font-size:18px;margin:8px 0 6px}p{font-size:13px;line-height:1.6;color:#64748B;margin:0 0 22px}
        a.btn{display:inline-block;background:#0A1120;color:#fff;text-decoration:none;font-weight:600;font-size:13px;padding:11px 22px;border-radius:12px}a.btn:hover{background:#000}
    </style>
</head>
<body>
    <main class="card" role="main">
        <div class="head"><div class="brand">fafakomputer<span>.</span></div></div>
        <div class="body">
            <p class="code">@yield('code')</p>
            <h1>@yield('title')</h1>
            <p>@yield('message')</p>
            <a class="btn" href="{{ url('/') }}">Kembali ke Beranda</a>
        </div>
    </main>
</body>
</html>
