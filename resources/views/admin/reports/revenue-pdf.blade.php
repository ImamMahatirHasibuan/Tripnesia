<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif; }
        body { font-size:12px;color:#111827; }
        .header { background:#111827;color:#fff;padding:20px 24px;margin-bottom:20px; }
        .header h1 { font-size:18px;font-weight:700; }
        .header p { font-size:11px;opacity:0.7;margin-top:3px; }
        .content { padding:0 24px; }
        .summary { background:#FEF3C7;border-radius:8px;padding:14px;margin-bottom:16px;display:flex;justify-content:space-between; }
        .summary-item { text-align:center; }
        .summary-label { font-size:10px;color:#92400E; }
        .summary-value { font-size:16px;font-weight:700;color:#111827;margin-top:2px; }
        table { width:100%;border-collapse:collapse; }
        th { background:#F9FAFB;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6B7280;padding:8px 10px;border-bottom:2px solid #E5E7EB;text-align:left; }
        td { padding:9px 10px;border-bottom:1px solid #F3F4F6;font-size:11px; }
        tr:nth-child(even) td { background:#FAFAFA; }
        .footer { padding:16px 24px;border-top:1px solid #E5E7EB;margin-top:20px;font-size:10px;color:#9CA3AF;text-align:center; }
    </style>
</head>
<body>
<div class="header">
    <h1>🌍 Tripnesia — Laporan Revenue</h1>
    <p>Dicetak: {{ now()->format('d M Y H:i') }}</p>
</div>
<div class="content">
    <div class="summary">
        <div class="summary-item"><div class="summary-label">Total Transaksi</div><div class="summary-value">{{ $payments->count() }}</div></div>
        <div class="summary-item"><div class="summary-label">Total Revenue</div><div class="summary-value">Rp{{ number_format($payments->sum('amount'),0,',','.') }}</div></div>
        <div class="summary-item"><div class="summary-label">Rata-rata/Transaksi</div><div class="summary-value">Rp{{ $payments->count() ? number_format($payments->sum('amount')/$payments->count(),0,',','.') : '0' }}</div></div>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Trip</th>
                <th>Metode</th>
                <th>Jumlah</th>
                <th>Tgl Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td>
                <td style="font-family:monospace">{{ $p->midtrans_order_id ?? '-' }}</td>
                <td>{{ $p->booking->user->name }}</td>
                <td>{{ Str::limit($p->booking->trip->title,28) }}</td>
                <td>{{ $p->payment_method ?? '-' }}</td>
                <td style="font-weight:700">Rp{{ number_format($p->amount,0,',','.') }}</td>
                <td>{{ $p->paid_at?->format('d M Y') ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="footer">Tripnesia — Open Trip, Easy Go! | hello@tripnesia.id</div>
</body>
</html>
