@extends('layouts.app')
@section('title', $trip->title . ' - Tour Leader')

@section('content')
<div style="background:var(--light-gray);min-height:calc(100vh - 70px);padding:32px 0">
<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px">
        <div>
            <h4 style="font-size:20px;font-weight:800;margin-bottom:4px">{{ $trip->title }}</h4>
            <div style="font-size:13px;color:var(--gray)"><i class="bi bi-geo-alt me-1"></i>{{ $trip->destination }}, {{ $trip->location }}</div>
        </div>
        <a href="{{ route('tourleader.trips.index') }}" style="font-size:13px;color:var(--gray);text-decoration:none;display:flex;align-items:center;gap:6px">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            <!-- Peserta per Departure -->
            @foreach($trip->departures as $dep)
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);margin-bottom:20px;overflow:hidden">
                <div style="padding:16px 20px;background:var(--light-gray);border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                    <div>
                        <div style="font-size:14px;font-weight:800;color:var(--dark)">
                            {{ $dep->departure_date->format('d M Y') }} → {{ $dep->return_date->format('d M Y') }}
                        </div>
                        <div style="font-size:12px;color:var(--gray)">Sisa kuota: {{ $dep->quota_available }}</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('tourleader.participants.qr-checkin', $trip) }}" style="background:#1D4ED8;color:#fff;text-decoration:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;display:flex;align-items:center;gap:5px">
                            <i class="bi bi-qr-code-scan"></i> QR Check-in
                        </a>
                    </div>
                </div>

                @php
                $bookings = $trip->bookings->where('departure_id', $dep->id)->whereIn('status',['paid','confirmed','completed']);
                @endphp

                @if($bookings->count() > 0)
                <div style="overflow-x:auto">
                    <table style="width:100%;border-collapse:collapse">
                        <thead>
                            <tr style="background:#FAFAFA">
                                <th style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6B7280;padding:10px 16px;border-bottom:1px solid var(--border);text-align:left">Nama</th>
                                <th style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6B7280;padding:10px 16px;border-bottom:1px solid var(--border);text-align:left">No. HP</th>
                                <th style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6B7280;padding:10px 16px;border-bottom:1px solid var(--border);text-align:left">Gender</th>
                                <th style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6B7280;padding:10px 16px;border-bottom:1px solid var(--border);text-align:center">Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                            @foreach($booking->participants as $p)
                            <tr>
                                <td style="font-size:13px;font-weight:600;padding:10px 16px;border-bottom:1px solid #F3F4F6">{{ $p->name }}</td>
                                <td style="font-size:12px;color:#6B7280;padding:10px 16px;border-bottom:1px solid #F3F4F6">{{ $p->phone ?? '-' }}</td>
                                <td style="font-size:12px;padding:10px 16px;border-bottom:1px solid #F3F4F6">{{ $p->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td style="padding:10px 16px;border-bottom:1px solid #F3F4F6;text-align:center">
                                    <button onclick="toggleAttendance({{ $p->id }}, this)"
                                            style="background:{{ $p->is_attended ? '#D1FAE5' : '#F3F4F6' }};color:{{ $p->is_attended ? '#065F46' : '#6B7280' }};border:none;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;cursor:pointer;transition:all 0.15s"
                                            data-attended="{{ $p->is_attended ? 'true' : 'false' }}">
                                        {{ $p->is_attended ? '✓ Hadir' : 'Belum' }}
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div style="padding:24px;text-align:center;color:var(--gray);font-size:13px">Belum ada peserta terdaftar untuk jadwal ini</div>
                @endif
            </div>
            @endforeach

        </div>
        <div class="col-lg-4">

            <!-- Upload Dokumentasi -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:20px">
                <h6 style="font-size:14px;font-weight:800;margin-bottom:16px">Upload Dokumentasi</h6>
                <form action="{{ route('tourleader.trips.upload-doc', $trip) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div style="margin-bottom:12px">
                        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Jadwal</label>
                        <select name="departure_id" class="form-select form-select-sm" style="font-size:13px">
                            @foreach($trip->departures as $dep)
                            <option value="{{ $dep->id }}">{{ $dep->departure_date->format('d M Y') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom:12px">
                        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">File</label>
                        <input type="file" name="file" class="form-control form-control-sm" required style="font-size:13px">
                    </div>
                    <div style="margin-bottom:16px">
                        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Caption</label>
                        <input type="text" name="caption" class="form-control form-control-sm" placeholder="Keterangan foto..." style="font-size:13px">
                    </div>
                    <button type="submit" class="btn-yellow w-100" style="padding:10px;font-size:13px;border-radius:8px;border:none;cursor:pointer">
                        <i class="bi bi-upload me-1"></i> Upload
                    </button>
                </form>
            </div>

            <!-- Existing Docs -->
            @if($trip->documentations->count() > 0)
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px">
                <h6 style="font-size:14px;font-weight:800;margin-bottom:16px">Dokumentasi ({{ $trip->documentations->count() }})</h6>
                @foreach($trip->documentations->take(6) as $doc)
                <div style="font-size:12px;display:flex;align-items:center;gap:8px;padding:6px 0;border-bottom:1px solid #F3F4F6">
                    <i class="bi bi-file-earmark" style="color:var(--yellow)"></i>
                    <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" style="color:var(--dark);text-decoration:none;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $doc->caption ?? basename($doc->file_path) }}</a>
                </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>

</div>
</div>

@push('scripts')
<script>
async function toggleAttendance(participantId, btn) {
    try {
        const res  = await fetch(`/tour-leader/participants/${participantId}/attendance`, {
            method: 'PUT',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (data.attended) {
            btn.style.background = '#D1FAE5'; btn.style.color = '#065F46';
            btn.textContent = '✓ Hadir'; btn.dataset.attended = 'true';
        } else {
            btn.style.background = '#F3F4F6'; btn.style.color = '#6B7280';
            btn.textContent = 'Belum'; btn.dataset.attended = 'false';
        }
    } catch(e) { alert('Gagal update kehadiran'); }
}
</script>
@endpush
@endsection
