<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Verifikasi extends Model
{
    protected $table = 'verifikasi';

    protected $fillable = [
        'diverifikasi_id',
        'diverifikasi_type',
        'diverifikasi_oleh',
        'jenis_verifikasi',
        'status',
        'catatan',
        'tanggal_verifikasi',
    ];

    public function diverifikasi() {
        return $this->morphTo();
    }

    public function verifikator() {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}