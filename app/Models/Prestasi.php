<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasi';

    protected $fillable = [
        'user_id',
        'kategori_prestasi_id',
        'nama_prestasi',
        'penyelenggara',
        'tingkat',
        'peringkat',
        'poin',
        'tanggal_kegiatan',
        'tahun',
        'deskripsi',
        'file_bukti',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'poin' => 'integer',
        ];
    }

    public function mahasiswa() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori() {
        return $this->belongsTo(KategoriPrestasi::class, 'kategori_prestasi_id');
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

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
