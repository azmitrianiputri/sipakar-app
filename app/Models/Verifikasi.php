<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verifikasi extends Model
{
    use HasFactory;

    protected $table = 'verifikasi';

    protected $fillable = [
        'diverifikasi_oleh',
        'diverifikasi_type',
        'diverifikasi_id',
        'status',
        'catatan',
    ];

    public function diverifikasi()
    {
        return $this->morphTo();
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}