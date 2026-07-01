@extends('layouts.app')
@section('title', 'QR Check-in - Tripnesia')

@section('content')
<div style="background:var(--light-gray);min-height:100vh;padding:32px 0">
<div class="container" style="max-width:600px">

    <div style="text-align:center;margin-bottom:32px">
        <h4 style="font-size:20px;font-weight:900">QR Check-in</h4>
        <p style="font-size:14px;color:var(--gray)">{{ $trip->title }}</p>
    </div>

    <!-- QR Code Scanner Section -->
    <div style="background:#fff;border-radius:20px;border:1px solid var(--border);padding:32px;text-align:center;margin-bottom:20px">
        <div style="width:200px;height:200px;background:var(--light-gray);border-radius:16px;margin:0 auto 20px;display:flex;align-items:center;justify-content:center;overflow:hidden">
            <img src="data:image/png;base64,{{ $qrCode }}" style="width:100%;height:100%;object-fit:contain">
        </div>
        <p style="font-size:13px;color:var(--gray);margin-bottom:16px">Scan QR Code ini dengan kamera peserta untuk check-in otomatis</p>

        <!-- Manual Check-in -->
        <div style="border-top:1px solid var(--border);padding-top:20px;margin-top:4px">
            <div style="font-size:13px;font-weight:700;margin-bottom:12px">Atau Input Nomor Tiket Manual</div>
            <div style="display:flex;gap:8px">
                <input type="text" id="ticketInput" class="search-input" placeholder="TKT-XXXXXXXX-XXXXXX" style="flex:1;font-family:monospace">
                <button onclick="doCheckin()" class="btn-yellow" style="flex-shrink:0;padding:10px 18px;border-radius:8px;border:none;cursor:pointer;font-weight:700">
                    Check-in
                </button>
            </div>
            <div id="checkinResult" style="margin-top:12px;display:none"></div>
        </div>
    </div>

    <!-- Recent Check-ins -->
    <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px">
        <h6 style="font-size:14px;font-weight:800;margin-bottom:16px">Check-in Terakhir</h6>
        <div id="checkinList" style="font-size:13px;color:var(--gray);text-align:center;padding:16px">
            Belum ada check-in hari ini
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('tourleader.trips.show', $trip) }}" style="color:var(--gray);text-decoration:none;font-size:13px;display:inline-flex;align-items:center;gap:6px">
            <i class="bi bi-arrow-left"></i> Kembali ke Trip
        </a>
    </div>

</div>
</div>

@push('scripts')
<script>
const checkins = [];

async function doCheckin() {
    const ticket = document.getElementById('ticketInput').value.trim();
    if (!ticket) return;

    const resultEl = document.getElementById('checkinResult');
    resultEl.style.display = 'block';
    resultEl.innerHTML = '<div style="color:#6B7280;font-size:13px">Memproses...</div>';

    try {
        const res  = await fetch('{{ route("tourleader.participants.checkin") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ ticket_number: ticket })
        });
        const data = await res.json();

        if (data.success) {
            resultEl.innerHTML = `<div style="background:#D1FAE5;border-radius:10px;padding:12px 16px;color:#065F46;font-size:13px;font-weight:600"><i class="bi bi-check-circle-fill me-2"></i>${data.message} — ${data.booking}</div>`;
            document.getElementById('ticketInput').value = '';
            addCheckinToList(data.booking, data.passenger);
        } else {
            resultEl.innerHTML = `<div style="background:#FEE2E2;border-radius:10px;padding:12px 16px;color:#991B1B;font-size:13px;font-weight:600"><i class="bi bi-x-circle-fill me-2"></i>${data.message}</div>`;
        }
    } catch(e) {
        resultEl.innerHTML = `<div style="background:#FEE2E2;border-radius:10px;padding:12px 16px;color:#991B1B;font-size:13px">Terjadi kesalahan koneksi</div>`;
    }
}

function addCheckinToList(booking, passengers) {
    checkins.unshift({ booking, passengers, time: new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}) });
    const list = document.getElementById('checkinList');
    list.innerHTML = checkins.map(c => `
        <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #F3F4F6">
            <div>
                <div style="font-size:13px;font-weight:700;color:var(--dark)">${c.booking}</div>
                <div style="font-size:11px;color:#6B7280">${Array.isArray(c.passengers)?c.passengers.join(', '):c.passengers}</div>
            </div>
            <span style="font-size:11px;color:#6B7280">${c.time}</span>
        </div>
    `).join('');
}

document.getElementById('ticketInput').addEventListener('keydown', e => {
    if (e.key === 'Enter') doCheckin();
});
</script>
@endpush
@endsection
