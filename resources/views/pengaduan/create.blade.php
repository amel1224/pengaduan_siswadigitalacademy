@extends('layouts.app')
@section('page-title', 'Buat Pengaduan')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Buat Pengaduan Baru ✏️</div>
        <div class="page-sub">Sampaikan keluhan Anda dengan jelas dan lengkap</div>
    </div>
    <a href="{{ route('pengaduan.list') }}" class="btn btn-secondary">← Kembali</a>
</div>

@if($errors->any())
    <div class="alert alert-error">
        ⚠️ <strong>Terdapat kesalahan:</strong>
        <ul style="margin-top:6px;padding-left:18px">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div style="max-width:660px">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Judul Pengaduan</label>
                    <input class="form-control" type="text" name="judul" required placeholder="Ringkasan singkat masalah" value="{{ old('judul') }}">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Lokasi Kejadian</label>
                        <input class="form-control" type="text" name="lokasi" placeholder="Contoh: Kelas X IPA 1, Kantin" value="{{ old('lokasi') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Keterangan Masalah</label>
                        <input class="form-control" type="text" name="keterangan_masalah" placeholder="Jenis / kategori masalah" value="{{ old('keterangan_masalah') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Detail Laporan</label>
                    <textarea class="form-control" name="detail_laporan" placeholder="Jelaskan secara detail kejadian, waktu, dan pihak yang terlibat...">{{ old('detail_laporan') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Isi / Kronologi Lengkap</label>
                    <textarea class="form-control" name="isi" style="min-height:130px" placeholder="Tuliskan kronologi lengkap pengaduan Anda...">{{ old('isi') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Foto Pendukung (opsional)</label>
                    <input class="form-control" type="file" name="foto" accept="image/*" style="padding:8px 14px">
                </div>
                <div style="display:flex;gap:12px;margin-top:8px">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center">Kirim Pengaduan →</button>
                    <a href="{{ route('pengaduan.list') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection