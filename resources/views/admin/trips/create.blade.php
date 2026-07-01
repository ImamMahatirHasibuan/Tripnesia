@extends('layouts.admin')
@section('title','Tambah Trip - Tripnesia')
@section('page-title','Tambah Trip Baru')

@section('content')
<div class="row g-4">
<div class="col-lg-8">
<form action="{{ route('admin.trips.store') }}" method="POST" enctype="multipart/form-data" id="tripForm">
@csrf

<!-- Basic Info -->
<div class="card-admin mb-4">
    <div class="card-admin-header"><h6>Informasi Dasar</h6></div>
    <div style="padding:20px">
        <div class="row g-3">
            <div class="col-12">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Judul Trip <span style="color:#EF4444">*</span></label>
                <input type="text" name="title" class="form-control" placeholder="Contoh: Labuan Bajo Sailing Trip 3D2N" value="{{ old('title') }}" required style="font-size:13px">
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Destinasi <span style="color:#EF4444">*</span></label>
                <input type="text" name="destination" class="form-control" placeholder="Labuan Bajo" value="{{ old('destination') }}" required style="font-size:13px">
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Lokasi (Kota/Provinsi) <span style="color:#EF4444">*</span></label>
                <input type="text" name="location" class="form-control" placeholder="NTT" value="{{ old('location') }}" required style="font-size:13px">
            </div>
            <div class="col-md-4">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Harga (Rp) <span style="color:#EF4444">*</span></label>
                <input type="number" name="price" class="form-control" placeholder="1750000" value="{{ old('price') }}" required style="font-size:13px">
            </div>
            <div class="col-md-4">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Kuota <span style="color:#EF4444">*</span></label>
                <input type="number" name="quota" class="form-control" placeholder="20" value="{{ old('quota') }}" required style="font-size:13px">
            </div>
            <div class="col-md-4">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Durasi (Hari) <span style="color:#EF4444">*</span></label>
                <input type="number" name="duration" class="form-control" placeholder="3" value="{{ old('duration') }}" required style="font-size:13px">
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Tipe Trip</label>
                <select name="type" class="form-select" style="font-size:13px">
                    <option value="open_trip" {{ old('type')=='open_trip'?'selected':'' }}>Open Trip</option>
                    <option value="private_trip" {{ old('type')=='private_trip'?'selected':'' }}>Private Trip</option>
                </select>
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Tour Leader</label>
                <select name="tour_leader_id" class="form-select" style="font-size:13px">
                    <option value="">-- Pilih Tour Leader --</option>
                    @foreach($leaders as $leader)
                    <option value="{{ $leader->id }}" {{ old('tour_leader_id')==$leader->id?'selected':'' }}>{{ $leader->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Meeting Point</label>
                <input type="text" name="meeting_point" class="form-control" placeholder="Bandara Komodo Labuan Bajo" value="{{ old('meeting_point') }}" style="font-size:13px">
            </div>
            <div class="col-12">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Deskripsi <span style="color:#EF4444">*</span></label>
                <textarea name="description" class="form-control" rows="5" placeholder="Deskripsi lengkap trip..." required style="font-size:13px">{{ old('description') }}</textarea>
            </div>
        </div>
    </div>
</div>

<!-- Status & Options -->
<div class="card-admin mb-4">
    <div class="card-admin-header"><h6>Status & Opsi</h6></div>
    <div style="padding:20px">
        <div class="row g-3">
            <div class="col-md-4">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Status</label>
                <select name="status" class="form-select" style="font-size:13px">
                    <option value="active" {{ old('status','active')==='active'?'selected':'' }}>Aktif</option>
                    <option value="inactive" {{ old('status')==='inactive'?'selected':'' }}>Nonaktif</option>
                    <option value="draft" {{ old('status')==='draft'?'selected':'' }}>Draft</option>
                </select>
            </div>
            <div class="col-md-4">
                <label style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:6px;display:block">Harga Promo (opsional)</label>
                <input type="number" name="promo_price" class="form-control" placeholder="0" value="{{ old('promo_price') }}" style="font-size:13px">
            </div>
            <div class="col-md-4"></div>
            <div class="col-12">
                <div class="d-flex gap-4 flex-wrap">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured')?'checked':'' }} style="width:16px;height:16px;accent-color:var(--yellow)">
                        Featured Trip
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px">
                        <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller')?'checked':'' }} style="width:16px;height:16px;accent-color:var(--yellow)">
                        Bestseller
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px">
                        <input type="checkbox" name="has_promo" value="1" id="hasPromo" {{ old('has_promo')?'checked':'' }} style="width:16px;height:16px;accent-color:var(--yellow)">
                        Ada Promo Harga
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fasilitas -->
<div class="card-admin mb-4">
    <div class="card-admin-header">
        <h6>Fasilitas</h6>
        <button type="button" id="addFacility" style="background:var(--yellow);color:#fff;border:none;padding:5px 14px;border-radius:6px;font-size:12px;font-weight:700">+ Tambah</button>
    </div>
    <div style="padding:20px">
        <div id="facilitiesContainer">
            @forelse(old('facilities',[]) as $i => $fac)
            <div class="d-flex gap-2 mb-2 facility-row">
                <input type="text" name="facilities[]" class="form-control" value="{{ $fac }}" placeholder="Contoh: Hotel Bintang 3" style="font-size:13px">
                <button type="button" class="btn btn-sm btn-outline-danger remove-facility" style="flex-shrink:0"><i class="bi bi-trash"></i></button>
            </div>
            @empty
            @for($i=0;$i<3;$i++)
            <div class="d-flex gap-2 mb-2 facility-row">
                <input type="text" name="facilities[]" class="form-control" placeholder="Contoh: Hotel Bintang 3" style="font-size:13px">
                <button type="button" class="btn btn-sm btn-outline-danger remove-facility" style="flex-shrink:0"><i class="bi bi-trash"></i></button>
            </div>
            @endfor
            @endforelse
        </div>
    </div>
</div>

<!-- Itinerary -->
<div class="card-admin mb-4">
    <div class="card-admin-header">
        <h6>Itinerary</h6>
        <button type="button" id="addItinDay" style="background:var(--yellow);color:#fff;border:none;padding:5px 14px;border-radius:6px;font-size:12px;font-weight:700">+ Tambah Hari</button>
    </div>
    <div style="padding:20px" id="itineraryContainer">
        @forelse(old('itinerary',[]) as $day => $acts)
        <div class="itin-day mb-3" data-day="{{ $day }}">
            <div style="font-size:13px;font-weight:700;margin-bottom:8px">Hari {{ $day+1 }}</div>
            @foreach((array)$acts as $i => $act)
            <div class="d-flex gap-2 mb-2">
                <input type="text" name="itinerary[{{ $day }}][]" class="form-control" value="{{ $act }}" placeholder="Kegiatan..." style="font-size:13px">
                <button type="button" class="btn btn-sm btn-outline-danger remove-itin-act"><i class="bi bi-x"></i></button>
            </div>
            @endforeach
            <button type="button" class="btn btn-sm btn-outline-secondary add-itin-act" data-day="{{ $day }}" style="font-size:12px">+ Kegiatan</button>
        </div>
        @empty
        <div class="itin-day mb-3" data-day="0">
            <div style="font-size:13px;font-weight:700;margin-bottom:8px">Hari 1</div>
            <div class="d-flex gap-2 mb-2">
                <input type="text" name="itinerary[0][]" class="form-control" placeholder="Kegiatan Hari 1..." style="font-size:13px">
                <button type="button" class="btn btn-sm btn-outline-danger remove-itin-act"><i class="bi bi-x"></i></button>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary add-itin-act" data-day="0" style="font-size:12px">+ Kegiatan</button>
        </div>
        @endforelse
    </div>
</div>

<div class="d-flex gap-3">
    <button type="submit" style="background:var(--yellow);color:#fff;border:none;padding:12px 28px;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer">
        <i class="bi bi-check-lg me-1"></i> Simpan Trip
    </button>
    <a href="{{ route('admin.trips.index') }}" class="btn btn-outline-secondary" style="font-size:14px;padding:12px 24px;border-radius:10px">Batal</a>
</div>
</form>
</div>

<!-- Right: Thumbnail & Images -->
<div class="col-lg-4">
    <div class="card-admin mb-4">
        <div class="card-admin-header"><h6>Thumbnail Trip</h6></div>
        <div style="padding:20px">
            <div id="thumbnailPreview" style="width:100%;height:160px;background:var(--light-gray);border-radius:10px;border:2px dashed var(--border);display:flex;align-items:center;justify-content:center;margin-bottom:12px;overflow:hidden;cursor:pointer" onclick="document.getElementById('thumbnailInput').click()">
                <div style="text-align:center;color:#9CA3AF">
                    <i class="bi bi-image" style="font-size:32px;display:block;margin-bottom:6px"></i>
                    <span style="font-size:12px">Klik untuk upload thumbnail</span>
                </div>
            </div>
            <input type="file" name="thumbnail" id="thumbnailInput" accept="image/*" style="display:none" onchange="previewThumb(this)">
            <button type="button" onclick="document.getElementById('thumbnailInput').click()" style="width:100%;background:var(--light-gray);border:1px solid var(--border);border-radius:8px;padding:8px;font-size:13px;color:var(--dark);cursor:pointer">
                <i class="bi bi-upload me-1"></i> Pilih File
            </button>
        </div>
    </div>

    <div class="card-admin">
        <div class="card-admin-header"><h6>Foto Tambahan</h6></div>
        <div style="padding:20px">
            <input type="file" name="images[]" multiple accept="image/*" class="form-control" style="font-size:13px">
            <div style="font-size:11px;color:#9CA3AF;margin-top:6px">Max 5 foto, masing-masing maks 2MB</div>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script>
function previewThumb(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const prev = document.getElementById('thumbnailPreview');
            prev.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Add facility
let facCount = document.querySelectorAll('.facility-row').length;
document.getElementById('addFacility').addEventListener('click', () => {
    const div = document.createElement('div');
    div.className = 'd-flex gap-2 mb-2 facility-row';
    div.innerHTML = `<input type="text" name="facilities[]" class="form-control" placeholder="Fasilitas..." style="font-size:13px"><button type="button" class="btn btn-sm btn-outline-danger remove-facility" style="flex-shrink:0"><i class="bi bi-trash"></i></button>`;
    document.getElementById('facilitiesContainer').appendChild(div);
    facCount++;
});

document.getElementById('facilitiesContainer').addEventListener('click', e => {
    if (e.target.closest('.remove-facility')) e.target.closest('.facility-row').remove();
});

// Add itinerary day
let dayCount = document.querySelectorAll('.itin-day').length;
document.getElementById('addItinDay').addEventListener('click', () => {
    const div = document.createElement('div');
    div.className = 'itin-day mb-3';
    div.dataset.day = dayCount;
    div.innerHTML = `
        <div style="font-size:13px;font-weight:700;margin-bottom:8px">Hari ${dayCount+1}</div>
        <div class="d-flex gap-2 mb-2">
            <input type="text" name="itinerary[${dayCount}][]" class="form-control" placeholder="Kegiatan..." style="font-size:13px">
            <button type="button" class="btn btn-sm btn-outline-danger remove-itin-act"><i class="bi bi-x"></i></button>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary add-itin-act" data-day="${dayCount}" style="font-size:12px">+ Kegiatan</button>
    `;
    document.getElementById('itineraryContainer').appendChild(div);
    dayCount++;
});

document.getElementById('itineraryContainer').addEventListener('click', e => {
    if (e.target.closest('.remove-itin-act')) e.target.closest('.d-flex').remove();
    if (e.target.closest('.add-itin-act')) {
        const day  = e.target.closest('.add-itin-act').dataset.day;
        const div  = document.createElement('div');
        div.className = 'd-flex gap-2 mb-2';
        div.innerHTML = `<input type="text" name="itinerary[${day}][]" class="form-control" placeholder="Kegiatan..." style="font-size:13px"><button type="button" class="btn btn-sm btn-outline-danger remove-itin-act"><i class="bi bi-x"></i></button>`;
        e.target.closest('.itin-day').insertBefore(div, e.target.closest('.add-itin-act'));
    }
});
</script>
@endpush
@endsection
