<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karya extends Model
{
    protected $table = 'karya';

    protected $fillable = [
        'user_id',
        'kategori_karya_id',
        'judul_karya',
        'sumber_karya',
        'tahun_pembuatan',
        'deskripsi',
        'file_karya',
        'tautan_proyek',
        'thumbnail',
        'status',
    ];

    public function mahasiswa() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori() {
        return $this->belongsTo(KategoriKarya::class, 'kategori_karya_id');
    }

    public function verifikasi() {
        return $this->morphMany(Verifikasi::class, 'diverifikasi');
    }

    public function riwayatVerifikasi() {
        return $this->morphMany(Verifikasi::class, 'diverifikasi');
    }

    public function verifikasiTerbaru() {
        return $this->morphOne(Verifikasi::class, 'diverifikasi')->latestOfMany();
    }
}