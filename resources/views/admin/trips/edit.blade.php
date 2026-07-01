@extends('layouts.admin')
@section('title','Edit Trip - Tripnesia')
@section('page-title','Edit Trip')

@section('content')
<div class="row g-4">
<div class="col-lg-8">
<form action="{{ route('admin.trips.update', $trip) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')

<div class="card-admin mb-4">
    <div class="card-admin-header"><h6>Informasi Dasar</h6></div>
    <div style="padding:20px">
        <div class="row g-3">
            <div class="col-12">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Judul Trip *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title',$trip->title) }}" required style="font-size:13px">
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Destinasi *</label>
                <input type="text" name="destination" class="form-control" value="{{ old('destination',$trip->destination) }}" required style="font-size:13px">
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Lokasi *</label>
                <input type="text" name="location" class="form-control" value="{{ old('location',$trip->location) }}" required style="font-size:13px">
            </div>
            <div class="col-md-4">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Harga (Rp) *</label>
                <input type="number" name="price" class="form-control" value="{{ old('price',$trip->price) }}" required style="font-size:13px">
            </div>
            <div class="col-md-4">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Kuota *</label>
                <input type="number" name="quota" class="form-control" value="{{ old('quota',$trip->quota) }}" required style="font-size:13px">
            </div>
            <div class="col-md-4">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Durasi (Hari) *</label>
                <input type="number" name="duration" class="form-control" value="{{ old('duration',$trip->duration) }}" required style="font-size:13px">
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Tipe Trip</label>
                <select name="type" class="form-select" style="font-size:13px">
                    <option value="open_trip" {{ old('type',$trip->type)==='open_trip'?'selected':'' }}>Open Trip</option>
                    <option value="private_trip" {{ old('type',$trip->type)==='private_trip'?'selected':'' }}>Private Trip</option>
                </select>
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Status</label>
                <select name="status" class="form-select" style="font-size:13px">
                    <option value="active" {{ old('status',$trip->status)==='active'?'selected':'' }}>Aktif</option>
                    <option value="inactive" {{ old('status',$trip->status)==='inactive'?'selected':'' }}>Nonaktif</option>
                    <option value="draft" {{ old('status',$trip->status)==='draft'?'selected':'' }}>Draft</option>
                </select>
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Tour Leader</label>
                <select name="tour_leader_id" class="form-select" style="font-size:13px">
                    <option value="">-- Tidak Ada --</option>
                    @foreach($leaders as $leader)
                    <option value="{{ $leader->id }}" {{ old('tour_leader_id',$trip->tour_leader_id)==$leader->id?'selected':'' }}>{{ $leader->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Harga Promo</label>
                <input type="number" name="promo_price" class="form-control" value="{{ old('promo_price',$trip->promo_price) }}" style="font-size:13px">
            </div>
            <div class="col-12">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Meeting Point</label>
                <input type="text" name="meeting_point" class="form-control" value="{{ old('meeting_point',$trip->meeting_point) }}" style="font-size:13px">
            </div>
            <div class="col-12">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Deskripsi *</label>
                <textarea name="description" class="form-control" rows="5" required style="font-size:13px">{{ old('description',$trip->description) }}</textarea>
            </div>
            <div class="col-12">
                <div class="d-flex gap-4 flex-wrap">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured',$trip->is_featured)?'checked':'' }} style="width:16px;height:16px;accent-color:var(--yellow)"> Featured
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px">
                        <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller',$trip->is_bestseller)?'checked':'' }} style="width:16px;height:16px;accent-color:var(--yellow)"> Bestseller
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px">
                        <input type="checkbox" name="has_promo" value="1" {{ old('has_promo',$trip->has_promo)?'checked':'' }} style="width:16px;height:16px;accent-color:var(--yellow)"> Ada Promo
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Departures Management -->
<div class="card-admin mb-4">
    <div class="card-admin-header"><h6>Jadwal Keberangkatan</h6></div>
    <div style="padding:20px">
        @foreach($trip->departures as $dep)
        <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--light-gray);border-radius:10px;margin-bottom:8px">
            <div>
                <div style="font-size:13px;font-weight:700;color:var(--dark)">{{ $dep->departure_date->format('d M Y') }} → {{ $dep->return_date->format('d M Y') }}</div>
                <div style="font-size:11px;color:#6B7280">Sisa {{ $dep->quota_available }} kursi · {{ ucfirst($dep->status) }}</div>
            </div>
            <form action="{{ route('admin.trips.departures.destroy', [$trip, $dep]) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger" style="font-size:12px"><i class="bi bi-trash"></i></button>
            </form>
        </div>
        @endforeach

        <div style="border-top:1px solid var(--border);padding-top:16px;margin-top:8px">
            <div style="font-size:13px;font-weight:700;margin-bottom:12px">Tambah Jadwal Baru</div>
            <form action="{{ route('admin.trips.departures.store', $trip) }}" method="POST">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4">
                        <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px">Tanggal Berangkat</label>
                        <input type="date" name="departure_date" class="form-control form-control-sm" required style="font-size:13px">
                    </div>
                    <div class="col-md-4">
                        <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px">Tanggal Kembali</label>
                        <input type="date" name="return_date" class="form-control form-control-sm" required style="font-size:13px">
                    </div>
                    <div class="col-md-2">
                        <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px">Kuota</label>
                        <input type="number" name="quota_available" class="form-control form-control-sm" placeholder="20" required style="font-size:13px">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" style="background:var(--yellow);color:#fff;border:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap">+ Tambah</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="d-flex gap-3">
    <button type="submit" style="background:var(--yellow);color:#fff;border:none;padding:12px 28px;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer">
        <i class="bi bi-check-lg me-1"></i> Update Trip
    </button>
    <a href="{{ route('admin.trips.index') }}" class="btn btn-outline-secondary" style="font-size:14px;padding:12px 24px;border-radius:10px">Batal</a>
</div>
</form>
</div>

<!-- Right: Thumbnail -->
<div class="col-lg-4">
    <div class="card-admin mb-4">
        <div class="card-admin-header"><h6>Thumbnail</h6></div>
        <div style="padding:20px">
            @if($trip->thumbnail)
            <img src="{{ $trip->thumbnail_url }}" style="width:100%;height:150px;object-fit:cover;border-radius:10px;margin-bottom:12px">
            @endif
            <input type="file" name="thumbnail" accept="image/*" class="form-control" style="font-size:13px">
            <div style="font-size:11px;color:#9CA3AF;margin-top:6px">Kosongkan jika tidak ingin mengubah thumbnail</div>
        </div>
    </div>
</div>
</div>
@endsection
