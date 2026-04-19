@extends('layouts.app')
@section('page-title', 'Tinjau Pengaduan')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Tinjau Pengaduan 🛡️</div>
        <div class="page-sub">ID #{{ $pengaduan->id }}</div>
    </div>
    <a href="{{ route('pengaduan.list.admin') }}" class="btn btn-secondary">← Kembali</a>
</div>

@if(session('success'))
    <div class="alert alert-success">✅ {{ session('success') }}</div>
@endif

<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start">
    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="card">
            <div class="card-header">
                <div class="card-title">📄 Detail Pengaduan</div>
                @php
                    $cls = match($pengaduan->status) { 'Menunggu'=>'badge-menunggu','Diproses'=>'badge-diproses','Selesai'=>'badge-selesai','Ditolak'=>'badge-ditolak',default=>'badge-menunggu' };
                    $ico = match($pengaduan->status) { 'Menunggu'=>'⏳','Diproses'=>'🔄','Selesai'=>'✅','Ditolak'=>'❌',default=>'⏳' };
                @endphp
                <span class="badge {{ $cls }}" style="font-size:13px;padding:6px 16px">{{ $ico }} {{ $pengaduan->status }}</span>
            </div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:20px">
                    <div>
                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:5px">Pelapor</div>
                        <div style="font-weight:600;color:var(--text-dark)">{{ $pengaduan->user->nama ?? $pengaduan->user->username }}</div>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $pengaduan->user->username }}</div>
                    </div>
                    <div>
                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:5px">Tanggal</div>
                        <div>{{ $pengaduan->created_at->format('d M Y, H:i') }}</div>
                    </div>
                    <div>
                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:5px">Judul</div>
                        <div style="font-weight:600">{{ $pengaduan->judul }}</div>
                    </div>
                    <div>
                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:5px">Lokasi</div>
                        <div>{{ $pengaduan->lokasi ?? '-' }}</div>
                    </div>
                </div>
                @if($pengaduan->detail_laporan)
                <div style="margin-bottom:14px">
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:6px">Detail Laporan</div>
                    <div style="background:var(--gray50);padding:14px;border-radius:10px;font-size:13px;line-height:1.7">{{ $pengaduan->detail_laporan }}</div>
                </div>
                @endif
                @if($pengaduan->isi)
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:6px">Kronologi Lengkap</div>
                    <div style="background:var(--gray50);padding:14px;border-radius:10px;font-size:13px;line-height:1.7">{{ $pengaduan->isi }}</div>
                </div>
                @endif
            </div>
        </div>

        @if($pengaduan->foto)
        <div class="card">
            <div class="card-header"><div class="card-title">🖼️ Foto Pendukung</div></div>
            <div class="card-body">
                <img src="{{ asset('storage/' . $pengaduan->foto) }}" style="max-width:100%;border-radius:12px">
            </div>
        </div>
        @endif
    </div>

    <!-- UPDATE STATUS -->
    <div class="card" style="position:sticky;top:84px">
        <div class="card-header"><div class="card-title">⚙️ Update Status</div></div>
        <div class="card-body">
            <form method="POST" action="{{ route('pengaduan.update.status', $pengaduan->id) }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label">Status Pengaduan</label>
                    <select class="form-control" name="status">
                        @foreach(['Menunggu','Diproses','Selesai','Ditolak'] as $s)
                            <option value="{{ $s }}" {{ $pengaduan->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggapan Admin</label>
                    <textarea class="form-control" name="tanggapan" placeholder="Tulis tanggapan atau catatan untuk pelapor...">{{ $pengaduan->tanggapan }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection