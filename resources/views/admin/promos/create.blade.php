@extends('layouts.admin')
@section('title','Tambah Promo - Tripnesia')
@section('page-title','Tambah Promo')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card-admin">
    <div class="card-admin-header"><h6>Data Promo Baru</h6></div>
    <div style="padding:24px">
        <form action="{{ route('admin.promos.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Kode Promo *</label>
                    <input type="text" name="code" class="form-control" value="{{ old('code') }}" placeholder="SUMMER2024" required style="font-size:13px;text-transform:uppercase">
                </div>
                <div class="col-md-6">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Nama Promo *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Promo Musim Panas" required style="font-size:13px">
                </div>
                <div class="col-md-4">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Tipe Diskon *</label>
                    <select name="type" class="form-select" style="font-size:13px" id="promoType">
                        <option value="percentage" {{ old('type')==='percentage'?'selected':'' }}>Persentase (%)</option>
                        <option value="fixed" {{ old('type')==='fixed'?'selected':'' }}>Fixed (Rp)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Nilai Diskon *</label>
                    <input type="number" name="discount" class="form-control" value="{{ old('discount') }}" placeholder="20" required style="font-size:13px">
                </div>
                <div class="col-md-4" id="maxDiscountWrap">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Maks. Diskon (Rp)</label>
                    <input type="number" name="max_discount" class="form-control" value="{{ old('max_discount') }}" placeholder="500000" style="font-size:13px">
                </div>
                <div class="col-md-6">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Min. Pembelian (Rp)</label>
                    <input type="number" name="min_purchase" class="form-control" value="{{ old('min_purchase',0) }}" style="font-size:13px">
                </div>
                <div class="col-md-6">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Limit Penggunaan</label>
                    <input type="number" name="usage_limit" class="form-control" value="{{ old('usage_limit') }}" placeholder="Kosongkan = tidak terbatas" style="font-size:13px">
                </div>
                <div class="col-md-6">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Tanggal Mulai *</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required style="font-size:13px">
                </div>
                <div class="col-md-6">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Tanggal Berakhir *</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required style="font-size:13px">
                </div>
                <div class="col-md-6">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Status</label>
                    <select name="status" class="form-select" style="font-size:13px">
                        <option value="active" {{ old('status','active')==='active'?'selected':'' }}>Aktif</option>
                        <option value="inactive" {{ old('status')==='inactive'?'selected':'' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-12 d-flex gap-3">
                    <button type="submit" style="background:var(--yellow);color:#fff;border:none;padding:11px 24px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer">Simpan Promo</button>
                    <a href="{{ route('admin.promos.index') }}" class="btn btn-outline-secondary" style="font-size:14px;padding:11px 20px;border-radius:8px">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>

@push('scripts')
<script>
document.getElementById('promoType').addEventListener('change', function() {
    document.getElementById('maxDiscountWrap').style.display = this.value === 'percentage' ? 'block' : 'none';
});
</script>
@endpush
@endsection
