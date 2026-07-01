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
        table { width:100%;border-collapse:collapse;margin-top:16px; }
        th { background:#F9FAFB;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6B7280;padding:8px 10px;border-bottom:2px solid #E5E7EB;text-align:left; }
        td { padding:9px 10px;border-bottom:1px solid #F3F4F6;font-size:11px;vertical-align:top; }
        tr:nth-child(even) td { background:#FAFAFA; }
        .badge { padding:3px 8px;border-radius:10px;font-size:10px;font-weight:700; }
        .footer { padding:16px 24px;border-top:1px solid #E5E7EB;margin-top:20px;font-size:10px;color:#9CA3AF;text-align:center; }
    </style>
</head>
<body>
<div class="header">
    <h1>🌍 Tripnesia — Laporan Booking</h1>
    <p>Dicetak: {{ now()->format('d M Y H:i') }}</p>
</div>
<div class="content">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Booking</th>
                <th>Customer</th>
                <th>Trip</th>
                <th>Tgl Berangkat</th>
                <th>Peserta</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $i => $b)
            <tr>
                <td>{{ $i+1 }}</td>
                <td style="font-family:monospace;font-weight:700">{{ $b->booking_code }}</td>
                <td>{{ $b->user->name }}</td>
                <td>{{ Str::limit($b->trip->title,30) }}</td>
                <td>{{ $b->departure->departure_date->format('d M Y') }}</td>
                <td style="text-align:center">{{ $b->total_participants }}</td>
                <td style="font-weight:700">Rp{{ number_format($b->total_price,0,',','.') }}</td>
                <td>{{ ucfirst($b->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px;font-size:12px;font-weight:700">Total: {{ $bookings->count() }} booking</div>
</div>
<div class="footer">Tripnesia — Open Trip, Easy Go! | hello@tripnesia.id</div>
</body>
</html>
