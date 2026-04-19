@extends('layouts.app')
@section('page-title', 'Pengaduan Saya')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Pengaduan Saya 📋</div>
        <div class="page-sub">Daftar semua pengaduan yang pernah Anda buat</div>
    </div>
    <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">✏️ Buat Pengaduan</a>
</div>

@if(session('success'))
    <div class="alert alert-success">✅ {{ session('success') }}</div>
@endif

<div class="table-wrap">
    @if($pengaduan->isEmpty())
        <div style="padding:48px;text-align:center;color:var(--text-muted)">
            <div style="font-size:40px;margin-bottom:12px">📭</div>
            <div style="font-weight:600;margin-bottom:6px">Belum ada pengaduan</div>
            <div style="font-size:13px;margin-bottom:20px">Klik tombol "Buat Pengaduan" untuk memulai</div>
            <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">✏️ Buat Pengaduan</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengaduan as $i => $p)
                <tr>
                    <td style="color:var(--text-muted);font-weight:600">{{ $i + 1 }}</td>
                    <td style="font-weight:500;color:var(--text-dark)">{{ $p->judul }}</td>
                    <td style="color:var(--text-muted)">{{ $p->lokasi ?? '-' }}</td>
                    <td>
                        @php
                            $cls = match($p->status) { 'Menunggu'=>'badge-menunggu','Diproses'=>'badge-diproses','Selesai'=>'badge-selesai','Ditolak'=>'badge-ditolak',default=>'badge-menunggu' };
                            $ico = match($p->status) { 'Menunggu'=>'⏳','Diproses'=>'🔄','Selesai'=>'✅','Ditolak'=>'❌',default=>'⏳' };
                        @endphp
                        <span class="badge {{ $cls }}">{{ $ico }} {{ $p->status }}</span>
                    </td>
                    <td style="color:var(--text-muted)">{{ $p->created_at->format('d M Y') }}</td>
                    <td style="display:flex;gap:6px;flex-wrap:wrap">
                        <a href="{{ route('pengaduan.detail.siswa', $p->id) }}" class="btn btn-detail btn-sm">Detail</a>
                        @if($p->status === 'Menunggu')
                            <a href="{{ route('pengaduan.edit', $p->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('pengaduan.destroy', $p->id) }}" onsubmit="return confirm('Yakin hapus pengaduan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection