<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Error') - Tripnesia</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { font-family:'Inter',sans-serif; margin:0; padding:0; box-sizing:border-box; }
        body {
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#F9FAFB;
            color:#111827;
            text-align:center;
            padding:24px;
        }
        .code { font-size:88px; font-weight:900; color:#F59E0B; line-height:1; margin-bottom:8px; }
        .title { font-size:22px; font-weight:800; margin-bottom:10px; }
        .desc { font-size:14px; color:#6B7280; max-width:380px; margin:0 auto 28px; line-height:1.7; }
        .btn { display:inline-flex; align-items:center; gap:8px; background:#F59E0B; color:#fff; text-decoration:none; padding:12px 28px; border-radius:50px; font-size:14px; font-weight:700; }
        .brand { display:flex; align-items:center; justify-content:center; gap:8px; margin-bottom:32px; }
        .brand-icon { width:32px; height:32px; background:#F59E0B; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:14px; }
        .brand-name { font-size:16px; font-weight:700; color:#111827; }
    </style>
</head>
<body>
<div>
    <div class="brand">
        <div class="brand-icon"><i class="bi bi-geo-alt-fill"></i></div>
        <span class="brand-name">Tripnesia</span>
    </div>
    @yield('content')
</div>
</body>
</html>
