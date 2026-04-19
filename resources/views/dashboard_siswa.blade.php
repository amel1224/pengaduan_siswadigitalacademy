@extends('layouts.app')
@section('page-title', 'Dashboard Siswa')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Halo, {{ Auth::user()->nama ?? Auth::user()->username }}! 👋</div>
        <div class="page-sub">Selamat datang di portal pengaduan siswa</div>
    </div>
    <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">✏️ Buat Pengaduan</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple">📋</div>
        <div class="stat-num">{{ $totalPengaduan }}</div>
        <div class="stat-label">Total Pengaduan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow">🔄</div>
        <div class="stat-num">{{ $sedangDiproses }}</div>
        <div class="stat-label">Sedang Diproses</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-num">{{ $selesai }}</div>
        <div class="stat-label">Selesai Ditangani</div>
    </div>
</div>

<div class="table-wrap">
    <div style="padding:20px 24px;border-bottom:1px solid var(--gray100);display:flex;align-items:center;justify-content:space-between">
        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:15px;color:var(--text-dark)">📌 Pengaduan Terbaru Saya</div>
        <a href="{{ route('pengaduan.list') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    @php $pengaduanList = Auth::user()->pengaduan()->latest()->take(5)->get(); @endphp
    @if($pengaduanList->isEmpty())
        <div style="padding:48px;text-align:center;color:var(--text-muted)">
            <div style="font-size:40px;margin-bottom:12px">📭</div>
            <div style="font-weight:600;margin-bottom:6px">Belum ada pengaduan</div>
            <div style="font-size:13px">Klik tombol "Buat Pengaduan" untuk memulai</div>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengaduanList as $p)
                <tr>
                    <td style="font-weight:500">{{ $p->judul }}</td>
                    <td>
                        @php
                            $badgeClass = match($p->status) {
                                'Menunggu' => 'badge-menunggu',
                                'Diproses' => 'badge-diproses',
                                'Selesai'  => 'badge-selesai',
                                'Ditolak'  => 'badge-ditolak',
                                default    => 'badge-menunggu'
                            };
                            $icon = match($p->status) {
                                'Menunggu' => '⏳', 'Diproses' => '🔄',
                                'Selesai'  => '✅', 'Ditolak'  => '❌', default => '⏳'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $icon }} {{ $p->status }}</span>
                    </td>
                    <td style="color:var(--text-muted)">{{ $p->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('pengaduan.detail.siswa', $p->id) }}" class="btn btn-detail btn-sm">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection