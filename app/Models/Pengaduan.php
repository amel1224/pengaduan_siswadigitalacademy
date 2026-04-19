<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';

    protected $fillable = [
        'user_id',
        'judul',
        'lokasi',
        'keterangan_masalah',
        'detail_laporan',
        'isi',
        'status',
        'tanggapan',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}