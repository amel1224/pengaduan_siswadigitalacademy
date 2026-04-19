@extends('layouts.app')
@section('page-title', 'Dashboard Admin')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Dashboard Admin 🛡️</div>
        <div class="page-sub">Pantau dan kelola semua pengaduan siswa</div>
    </div>
    <a href="{{ route('pengaduan.list.admin') }}" class="btn btn-primary">📋 Semua Pengaduan</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple">📋</div>
        <div class="stat-num">{{ $totalPengaduan }}</div>
        <div class="stat-label">Total Pengaduan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow">⏳</div>
        <div class="stat-num">{{ $menungguDitinjau }}</div>
        <div class="stat-label">Menunggu Ditinjau</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-num">{{ $selesai }}</div>
        <div class="stat-label">Selesai Ditangani</div>
    </div>
</div>

@php $pengaduanTerbaru = \App\Models\Pengaduan::with('user')->latest()->take(6)->get(); @endphp
<div class="table-wrap">
    <div style="padding:20px 24px;border-bottom:1px solid var(--gray100);display:flex;align-items:center;justify-content:space-between">
        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:15px;color:var(--text-dark)">📌 Pengaduan Terbaru</div>
        <a href="{{ route('pengaduan.list.admin') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    @if($pengaduanTerbaru->isEmpty())
        <div style="padding:48px;text-align:center;color:var(--text-muted)">
            <div style="font-size:40px;margin-bottom:12px">📭</div>
            <div style="font-weight:600">Belum ada pengaduan masuk</div>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Pelapor</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengaduanTerbaru as $p)
                <tr>
                    <td>
                        <div style="font-weight:600;color:var(--text-dark)">{{ $p->user->nama ?? $p->user->username }}</div>
                    </td>
                    <td>{{ $p->judul }}</td>
                    <td>
                        @php
                            $badgeClass = match($p->status) {
                                'Menunggu' => 'badge-menunggu', 'Diproses' => 'badge-diproses',
                                'Selesai'  => 'badge-selesai',  'Ditolak'  => 'badge-ditolak',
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
                        <a href="{{ route('pengaduan.detail.admin', $p->id) }}" class="btn btn-detail btn-sm">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection