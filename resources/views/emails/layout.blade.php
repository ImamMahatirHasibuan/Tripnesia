<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    body { margin:0; padding:0; background:#F9FAFB; font-family:Arial,Helvetica,sans-serif; color:#111827; }
    .wrapper { max-width:560px; margin:0 auto; padding:24px 16px; }
    .card { background:#fff; border-radius:16px; overflow:hidden; border:1px solid #E5E7EB; }
    .header { background:#111827; padding:24px; text-align:center; }
    .header .brand { color:#fff; font-size:20px; font-weight:700; }
    .header .tagline { color:#9CA3AF; font-size:11px; margin-top:2px; }
    .body { padding:28px 24px; }
    .footer { text-align:center; padding:20px; font-size:11px; color:#9CA3AF; }
    .btn { display:inline-block; background:#F59E0B; color:#fff !important; text-decoration:none; padding:12px 28px; border-radius:8px; font-size:14px; font-weight:700; }
    .info-box { background:#F9FAFB; border-radius:10px; padding:14px 16px; margin:16px 0; }
    .info-row { display:flex; justify-content:space-between; font-size:13px; padding:4px 0; }
    .label { color:#6B7280; }
    .value { font-weight:700; color:#111827; }
</style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        <div class="header">
            <div class="brand">🌍 Tripnesia</div>
            <div class="tagline">Open Trip, Easy Go!</div>
        </div>
        <div class="body">
            {{ $slot }}
        </div>
    </div>
    <div class="footer">
        Tripnesia &mdash; hello@tripnesia.id &middot; +62 812-3456-7890<br>
        Email ini dikirim otomatis, mohon tidak membalas langsung ke alamat ini.
    </div>
</div>
</body>
</html>
