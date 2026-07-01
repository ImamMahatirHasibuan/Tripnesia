@extends('layouts.app')

@section('title', 'Booking ' . $trip->title . ' - Tripnesia')

@section('content')

<!-- Breadcrumb -->
<div style="background:#fff;border-bottom:1px solid var(--border);padding:12px 0">
    <div class="container">
        <nav style="font-size:13px;color:var(--gray)">
            <a href="{{ route('trips.index') }}" style="color:var(--gray);text-decoration:none">Booking</a>
            <span class="mx-2">></span>
            <span style="color:var(--dark)">Data Peserta</span>
        </nav>
    </div>
</div>

<div class="container" style="padding-top:32px;padding-bottom:48px">
<div class="row g-4">

    <!-- ===== LEFT: Form ===== -->
    <div class="col-lg-8">
        <form action="{{ route('customer.bookings.store', $trip) }}" method="POST" id="bookingForm">
            @csrf
            <input type="hidden" name="departure_id" value="{{ $departure->id }}">

            <!-- Trip Info Card -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:20px">
                <h5 style="font-size:16px;font-weight:800;margin-bottom:16px">Detail Trip</h5>
                <div style="display:flex;gap:16px;align-items:flex-start">
                    <img src="{{ $trip->thumbnail_url }}" alt="{{ $trip->title }}"
                         style="width:80px;height:64px;object-fit:cover;border-radius:10px;flex-shrink:0">
                    <div>
                        <div style="font-size:15px;font-weight:700;color:var(--dark)">{{ $trip->title }}</div>
                        <div style="font-size:12px;color:var(--gray);margin-top:4px">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $departure->departure_date->format('d M') }} - {{ $departure->return_date->format('d M Y') }}
                            &nbsp;|&nbsp;
                            <i class="bi bi-clock me-1"></i>{{ $trip->duration }} Hari {{ $trip->duration-1 }} Malam
                        </div>
                        <div style="font-size:14px;font-weight:800;color:var(--dark);margin-top:6px">
                            Rp{{ number_format($trip->price,0,',','.') }} / orang
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pemesan -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:20px">
                <h5 style="font-size:16px;font-weight:800;margin-bottom:20px">Data Pemesan</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="search-label">Nama Lengkap</label>
                        <input type="text" class="search-input" value="{{ auth()->user()->name }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="search-label">Email</label>
                        <input type="text" class="search-input" value="{{ auth()->user()->email }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="search-label">No. WhatsApp <span style="color:#EF4444">*</span></label>
                        <div style="position:relative">
                            <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;color:var(--gray)">+62</span>
                            <input type="text" name="contact_phone" class="search-input @error('contact_phone') border-danger @enderror"
                                   placeholder="812-3456-7890" value="{{ old('contact_phone', auth()->user()->phone) }}" style="padding-left:42px">
                        </div>
                        @error('contact_phone')<div style="font-size:11px;color:#EF4444;margin-top:4px">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="search-label">Kontak Darurat</label>
                        <input type="text" name="emergency_contact" class="search-input" placeholder="Nama - No. HP" value="{{ old('emergency_contact') }}">
                    </div>
                    <div class="col-12">
                        <label class="search-label">Catatan (opsional)</label>
                        <textarea name="notes" class="search-input" rows="2" placeholder="Catatan tambahan untuk trip ini..." style="resize:none">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Jumlah Peserta -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:20px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
                    <h5 style="font-size:16px;font-weight:800;margin:0">Data Peserta</h5>
                    <div style="display:flex;align-items:center;gap:12px">
                        <button type="button" id="decreaseBtn"
                                style="width:32px;height:32px;border:1.5px solid var(--border);border-radius:8px;background:#fff;font-size:16px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--dark)">
                            <i class="bi bi-dash"></i>
                        </button>
                        <span id="participantCount" style="font-size:18px;font-weight:800;min-width:24px;text-align:center">1</span>
                        <button type="button" id="increaseBtn"
                                style="width:32px;height:32px;border:none;border-radius:8px;background:var(--yellow);font-size:16px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#fff">
                            <i class="bi bi-plus"></i>
                        </button>
                        <input type="hidden" name="total_participants" id="totalParticipants" value="1">
                    </div>
                </div>

                <!-- Participant Forms -->
                <div id="participantForms">
                    @for($i = 0; $i < 1; $i++)
                    <div class="participant-form" data-index="{{ $i }}" style="background:var(--light-gray);border-radius:12px;padding:16px;margin-bottom:12px">
                        <div style="font-size:13px;font-weight:700;color:var(--dark);margin-bottom:12px">Peserta {{ $i + 1 }}</div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="search-label">Nama Lengkap <span style="color:#EF4444">*</span></label>
                                <input type="text" name="participants[{{ $i }}][name]" class="search-input" placeholder="Nama lengkap" required value="{{ $i === 0 ? auth()->user()->name : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="search-label">Jenis Kelamin <span style="color:#EF4444">*</span></label>
                                <select name="participants[{{ $i }}][gender]" class="search-select" required>
                                    <option value="male">Laki-laki</option>
                                    <option value="female">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="search-label">No. WhatsApp</label>
                                <input type="text" name="participants[{{ $i }}][phone]" class="search-input" placeholder="08xx">
                            </div>
                            <div class="col-md-6">
                                <label class="search-label">No. KTP/SIM</label>
                                <input type="text" name="participants[{{ $i }}][id_number]" class="search-input" placeholder="16 digit">
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>

            <!-- Kode Promo -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:20px">
                <h5 style="font-size:16px;font-weight:800;margin-bottom:16px">Kode Promo</h5>
                <div style="display:flex;gap:10px">
                    <input type="text" id="promoCode" name="promo_code" class="search-input" placeholder="Masukkan kode promo" style="flex:1">
                    <button type="button" id="checkPromoBtn" class="btn-outline-yellow" style="flex-shrink:0;padding:10px 20px">
                        Terapkan
                    </button>
                </div>
                <div id="promoMsg" style="font-size:12px;margin-top:8px;display:none"></div>
            </div>

            <!-- Submit -->
            <button type="button" id="proceedBtn" class="btn-yellow w-100 d-flex align-items-center justify-content-center gap-2" style="padding:16px;font-size:16px;border-radius:12px">
                Lanjut ke Pembayaran <i class="bi bi-arrow-right"></i>
            </button>
        </form>
    </div>

    <!-- ===== RIGHT: Summary ===== -->
    <div class="col-lg-4">
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px;position:sticky;top:80px">
            <h6 style="font-size:15px;font-weight:800;margin-bottom:20px">Ringkasan Pembayaran</h6>

            <div style="font-size:13px;color:var(--gray);margin-bottom:16px">
                <div style="font-weight:700;color:var(--dark);font-size:14px;margin-bottom:4px">{{ $trip->title }}</div>
                <div><i class="bi bi-calendar3 me-1"></i>{{ $departure->departure_date->format('d M') }} - {{ $departure->return_date->format('d M Y') }}</div>
                <div class="mt-1"><i class="bi bi-clock me-1"></i>{{ $trip->duration }} Hari {{ $trip->duration-1 }} Malam</div>
            </div>

            <div style="border-top:1px solid var(--border);padding-top:16px;margin-bottom:16px">
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                    <span style="color:var(--gray)">Harga per orang</span>
                    <span style="font-weight:600">Rp{{ number_format($trip->price,0,',','.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                    <span style="color:var(--gray)">Jumlah Peserta</span>
                    <span style="font-weight:600" id="summaryCount">x 1 orang</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px;display:none" id="discountRow">
                    <span style="color:#10B981">Diskon Promo</span>
                    <span style="color:#10B981;font-weight:600" id="discountAmount">-Rp0</span>
                </div>
            </div>

            <div style="background:var(--light-gray);border-radius:10px;padding:14px;display:flex;justify-content:space-between;align-items:center">
                <span style="font-size:14px;font-weight:700">Total Harga</span>
                <span style="font-size:18px;font-weight:900;color:var(--dark)" id="totalPrice">
                    Rp{{ number_format($trip->price,0,',','.') }}
                </span>
            </div>

            <div style="font-size:11px;color:var(--gray);margin-top:12px;text-align:center;line-height:1.6">
                <i class="bi bi-shield-check me-1" style="color:#10B981"></i>
                Pembayaran aman & terenkripsi.<br>
                Booking dikonfirmasi setelah pembayaran diterima.
            </div>
        </div>
    </div>

</div>
</div>

@push('scripts')
<script>
const pricePerPerson = {{ $trip->has_promo && $trip->promo_price ? $trip->promo_price : $trip->price }};
const maxQuota = {{ $departure->quota_available }};
let participantCount = 1;
let discountAmount = 0;

const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function renderParticipants() {
    const container = document.getElementById('participantForms');
    const cur = container.querySelectorAll('.participant-form').length;

    if (participantCount > cur) {
        for (let i = cur; i < participantCount; i++) {
            const div = document.createElement('div');
            div.className = 'participant-form';
            div.dataset.index = i;
            div.style.cssText = 'background:var(--light-gray);border-radius:12px;padding:16px;margin-bottom:12px';
            div.innerHTML = `
                <div style="font-size:13px;font-weight:700;color:var(--dark);margin-bottom:12px">Peserta ${i+1}</div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="search-label">Nama Lengkap <span style="color:#EF4444">*</span></label>
                        <input type="text" name="participants[${i}][name]" class="search-input" placeholder="Nama lengkap" required>
                    </div>
                    <div class="col-md-3">
                        <label class="search-label">Jenis Kelamin <span style="color:#EF4444">*</span></label>
                        <select name="participants[${i}][gender]" class="search-select" required>
                            <option value="male">Laki-laki</option>
                            <option value="female">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="search-label">No. WhatsApp</label>
                        <input type="text" name="participants[${i}][phone]" class="search-input" placeholder="08xx">
                    </div>
                    <div class="col-md-6">
                        <label class="search-label">No. KTP/SIM</label>
                        <input type="text" name="participants[${i}][id_number]" class="search-input" placeholder="16 digit">
                    </div>
                </div>
            `;
            container.appendChild(div);
        }
    } else {
        while (container.querySelectorAll('.participant-form').length > participantCount) {
            container.removeChild(container.lastElementChild);
        }
    }

    updateSummary();
}

function updateSummary() {
    const total = (pricePerPerson * participantCount) - discountAmount;
    document.getElementById('participantCount').textContent = participantCount;
    document.getElementById('totalParticipants').value = participantCount;
    document.getElementById('summaryCount').textContent = `x ${participantCount} orang`;
    document.getElementById('totalPrice').textContent = 'Rp' + total.toLocaleString('id-ID');
}

document.getElementById('decreaseBtn').addEventListener('click', () => {
    if (participantCount > 1) { participantCount--; renderParticipants(); }
});

document.getElementById('increaseBtn').addEventListener('click', () => {
    if (participantCount < maxQuota) { participantCount++; renderParticipants(); }
});

// Promo check
document.getElementById('checkPromoBtn').addEventListener('click', async () => {
    const code  = document.getElementById('promoCode').value;
    const amount = pricePerPerson * participantCount;
    const msgEl = document.getElementById('promoMsg');

    try {
        const res  = await fetch(`/api/promos/validate?code=${code}&amount=${amount}`, {
            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();

        msgEl.style.display = 'block';
        if (data.valid) {
            discountAmount = data.discount;
            msgEl.style.color = '#10B981';
            msgEl.innerHTML = `<i class="bi bi-check-circle me-1"></i>${data.message}`;
            const dr = document.getElementById('discountRow');
            dr.style.display = 'flex';
            document.getElementById('discountAmount').textContent = '-Rp' + discountAmount.toLocaleString('id-ID');
        } else {
            discountAmount = 0;
            msgEl.style.color = '#EF4444';
            msgEl.innerHTML = `<i class="bi bi-x-circle me-1"></i>${data.message}`;
        }
        updateSummary();
    } catch(e) {}
});

// Submit
document.getElementById('proceedBtn').addEventListener('click', () => {
    const form = document.getElementById('bookingForm');
    if (form.checkValidity()) form.submit();
    else form.reportValidity();
});
</script>
@endpush
@endsection
