@extends('layouts.app')
@section('page-title', 'Semua Pengaduan')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Semua Pengaduan 📋</div>
        <div class="page-sub">Kelola dan tinjau seluruh pengaduan siswa</div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">✅ {{ session('success') }}</div>
@endif

<div class="table-wrap">
    @if($pengaduan->isEmpty())
        <div style="padding:48px;text-align:center;color:var(--text-muted)">
            <div style="font-size:40px;margin-bottom:12px">📭</div>
            <div style="font-weight:600">Belum ada pengaduan masuk</div>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelapor</th>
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
                    <td>
                        <div style="font-weight:600;color:var(--text-dark)">{{ $p->user->nama ?? $p->user->username }}</div>
                        <div style="font-size:11px;color:var(--text-muted)">{{ $p->user->username }}</div>
                    </td>
                    <td style="font-weight:500">{{ $p->judul }}</td>
                    <td style="color:var(--text-muted)">{{ $p->lokasi ?? '-' }}</td>
                    <td>
                        @php
                            $cls = match($p->status) { 'Menunggu'=>'badge-menunggu','Diproses'=>'badge-diproses','Selesai'=>'badge-selesai','Ditolak'=>'badge-ditolak',default=>'badge-menunggu' };
                            $ico = match($p->status) { 'Menunggu'=>'⏳','Diproses'=>'🔄','Selesai'=>'✅','Ditolak'=>'❌',default=>'⏳' };
                        @endphp
                        <span class="badge {{ $cls }}">{{ $ico }} {{ $p->status }}</span>
                    </td>
                    <td style="color:var(--text-muted)">{{ $p->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('pengaduan.detail.admin', $p->id) }}" class="btn btn-detail btn-sm">Tinjau</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection