@extends('layouts.app')
@section('title', 'Tulis Ulasan - Tripnesia')

@section('content')
<div style="background:var(--light-gray);min-height:100vh;padding:32px 0">
<div class="container" style="max-width:680px">

    <h4 style="font-size:20px;font-weight:900;margin-bottom:24px">Tulis Ulasan</h4>

    <!-- Trip Info -->
    <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:20px;display:flex;gap:16px;align-items:center">
        <img src="{{ $trip->thumbnail_url }}" style="width:72px;height:56px;object-fit:cover;border-radius:10px;flex-shrink:0">
        <div>
            <div style="font-size:15px;font-weight:800;color:var(--dark)">{{ $trip->title }}</div>
            <div style="font-size:12px;color:var(--gray)"><i class="bi bi-geo-alt me-1"></i>{{ $trip->destination }}</div>
        </div>
    </div>

    <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px">
        <form action="{{ route('customer.reviews.store', $trip) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="booking_id" value="{{ $booking->id }}">

            <!-- Star Rating -->
            <div style="margin-bottom:24px">
                <label style="font-size:13px;font-weight:700;display:block;margin-bottom:12px">Rating <span style="color:#EF4444">*</span></label>
                <div class="d-flex gap-2" id="starContainer">
                    @for($i = 1; $i <= 5; $i++)
                    <button type="button" class="star-btn" data-value="{{ $i }}"
                            style="font-size:36px;background:none;border:none;cursor:pointer;color:#D1D5DB;transition:color 0.15s;padding:0">
                        ★
                    </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating') }}" required>
                <div id="ratingLabel" style="font-size:13px;color:var(--gray);margin-top:6px">Pilih rating</div>
            </div>

            <!-- Comment -->
            <div style="margin-bottom:20px">
                <label style="font-size:13px;font-weight:700;display:block;margin-bottom:8px">Ulasan <span style="color:#EF4444">*</span></label>
                <textarea name="comment" class="search-input" rows="5" placeholder="Ceritakan pengalamanmu selama trip ini..." required
                          style="resize:none;font-size:13px;line-height:1.7">{{ old('comment') }}</textarea>
                <div style="font-size:11px;color:#9CA3AF;margin-top:4px">Minimal 10 karakter</div>
            </div>

            <!-- Photo Upload -->
            <div style="margin-bottom:24px">
                <label style="font-size:13px;font-weight:700;display:block;margin-bottom:8px">Foto (opsional)</label>
                <div style="border:2px dashed var(--border);border-radius:10px;padding:20px;text-align:center;cursor:pointer" onclick="document.getElementById('reviewPhoto').click()">
                    <div id="photoPreviewWrap" style="display:none;margin-bottom:10px">
                        <img id="photoPreview" style="max-height:160px;border-radius:8px;object-fit:cover">
                    </div>
                    <i class="bi bi-camera" style="font-size:28px;color:#9CA3AF;display:block;margin-bottom:6px"></i>
                    <div style="font-size:13px;color:#9CA3AF">Klik untuk upload foto</div>
                    <div style="font-size:11px;color:#D1D5DB;margin-top:3px">Max 2MB · JPG, PNG</div>
                    <input type="file" id="reviewPhoto" name="image" accept="image/*" style="display:none" onchange="previewPhoto(this)">
                </div>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn-yellow" style="padding:12px 28px;border-radius:10px;font-size:14px">
                    <i class="bi bi-send me-1"></i> Kirim Ulasan
                </button>
                <a href="{{ route('trips.show', $trip) }}" class="btn-outline-yellow" style="padding:12px 24px;border-radius:10px;font-size:14px;text-decoration:none">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
</div>

@push('scripts')
<script>
const labels = {1:'Sangat Buruk',2:'Buruk',3:'Cukup',4:'Bagus',5:'Sangat Bagus!'};
let current = {{ old('rating', 0) }};

function renderStars(val) {
    document.querySelectorAll('.star-btn').forEach((btn,i) => {
        btn.style.color = i < val ? '#F59E0B' : '#D1D5DB';
    });
    document.getElementById('ratingInput').value = val;
    document.getElementById('ratingLabel').textContent = val ? labels[val] : 'Pilih rating';
    document.getElementById('ratingLabel').style.color = val ? 'var(--yellow-dark)' : 'var(--gray)';
}

document.querySelectorAll('.star-btn').forEach(btn => {
    btn.addEventListener('click', () => { current = parseInt(btn.dataset.value); renderStars(current); });
    btn.addEventListener('mouseenter', () => renderStars(parseInt(btn.dataset.value)));
    btn.addEventListener('mouseleave', () => renderStars(current));
});

renderStars(current);

function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('photoPreview').src = e.target.result;
            document.getElementById('photoPreviewWrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
