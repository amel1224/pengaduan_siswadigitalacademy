@extends('layouts.app')
@section('page-title', 'Detail Pengaduan')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Detail Pengaduan</div>
        <div class="page-sub">ID #{{ $pengaduan->id }}</div>
    </div>
    <a href="{{ route('pengaduan.list') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div style="max-width:700px;display:flex;flex-direction:column;gap:20px">
    <div class="card">
        <div class="card-header">
            <div class="card-title">📄 Informasi Pengaduan</div>
            @php
                $cls = match($pengaduan->status) { 'Menunggu'=>'badge-menunggu','Diproses'=>'badge-diproses','Selesai'=>'badge-selesai','Ditolak'=>'badge-ditolak',default=>'badge-menunggu' };
                $ico = match($pengaduan->status) { 'Menunggu'=>'⏳','Diproses'=>'🔄','Selesai'=>'✅','Ditolak'=>'❌',default=>'⏳' };
            @endphp
            <span class="badge {{ $cls }}" style="font-size:13px;padding:6px 16px">{{ $ico }} {{ $pengaduan->status }}</span>
        </div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:5px">Judul</div>
                    <div style="font-weight:600;color:var(--text-dark)">{{ $pengaduan->judul }}</div>
                </div>
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:5px">Lokasi</div>
                    <div>{{ $pengaduan->lokasi ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:5px">Keterangan Masalah</div>
                    <div>{{ $pengaduan->keterangan_masalah ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:5px">Tanggal</div>
                    <div>{{ $pengaduan->created_at->format('d M Y, H:i') }}</div>
                </div>
            </div>
            @if($pengaduan->detail_laporan)
            <div style="margin-bottom:16px">
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:6px">Detail Laporan</div>
                <div style="background:var(--gray50);padding:14px;border-radius:10px;font-size:13px;line-height:1.7">{{ $pengaduan->detail_laporan }}</div>
            </div>
            @endif
            @if($pengaduan->isi)
            <div style="margin-bottom:16px">
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:6px">Kronologi Lengkap</div>
                <div style="background:var(--gray50);padding:14px;border-radius:10px;font-size:13px;line-height:1.7">{{ $pengaduan->isi }}</div>
            </div>
            @endif
            @if($pengaduan->foto)
            <div>
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:8px">Foto Pendukung</div>
                <img src="{{ asset('storage/' . $pengaduan->foto) }}" style="max-width:100%;border-radius:12px;border:1px solid var(--gray200)">
            </div>
            @endif
        </div>
    </div>

    @if($pengaduan->tanggapan)
    <div class="card">
        <div class="card-header"><div class="card-title">💬 Tanggapan Admin</div></div>
        <div class="card-body">
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;padding:16px;border-radius:10px;font-size:13px;line-height:1.7;color:#166534">
                {{ $pengaduan->tanggapan }}
            </div>
        </div>
    </div>
    @endif

    @if($pengaduan->status === 'Menunggu')
    <div style="display:flex;gap:12px">
        <a href="{{ route('pengaduan.edit', $pengaduan->id) }}" class="btn btn-secondary">✏️ Edit Pengaduan</a>
        <form method="POST" action="{{ route('pengaduan.destroy', $pengaduan->id) }}" onsubmit="return confirm('Yakin hapus pengaduan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑️ Hapus</button>
        </form>
    </div>
    @endif
</div>
@endsection