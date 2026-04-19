@extends('layouts.app')
@section('page-title', 'Edit Pengaduan')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Edit Pengaduan ✏️</div>
        <div class="page-sub">Perbarui informasi pengaduan Anda</div>
    </div>
    <a href="{{ route('pengaduan.list') }}" class="btn btn-secondary">← Kembali</a>
</div>

@if($errors->any())
    <div class="alert alert-error">
        ⚠️ <strong>Terdapat kesalahan:</strong>
        <ul style="margin-top:6px;padding-left:18px">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div style="max-width:660px">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('pengaduan.update', $pengaduan->id) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label">Judul Pengaduan</label>
                    <input class="form-control" type="text" name="judul" required value="{{ old('judul', $pengaduan->judul) }}" placeholder="Judul pengaduan">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Lokasi Kejadian</label>
                        <input class="form-control" type="text" name="lokasi" value="{{ old('lokasi', $pengaduan->lokasi) }}" placeholder="Lokasi">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Keterangan Masalah</label>
                        <input class="form-control" type="text" name="keterangan_masalah" value="{{ old('keterangan_masalah', $pengaduan->keterangan_masalah) }}" placeholder="Kategori masalah">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Detail Laporan</label>
                    <textarea class="form-control" name="detail_laporan" placeholder="Detail laporan...">{{ old('detail_laporan', $pengaduan->detail_laporan) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Isi / Kronologi Lengkap</label>
                    <textarea class="form-control" name="isi" style="min-height:130px" placeholder="Kronologi lengkap...">{{ old('isi', $pengaduan->isi) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Foto Pendukung (opsional)</label>
                    @if($pengaduan->foto)
                        <div style="margin-bottom:10px">
                            <img src="{{ asset('storage/' . $pengaduan->foto) }}" style="height:80px;border-radius:8px;border:1px solid var(--gray200)">
                            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">Foto saat ini. Upload baru untuk mengganti.</div>
                        </div>
                    @endif
                    <input class="form-control" type="file" name="foto" accept="image/*" style="padding:8px 14px">
                </div>
                <div style="display:flex;gap:12px;margin-top:8px">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center">Simpan Perubahan →</button>
                    <a href="{{ route('pengaduan.list') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection