<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKarya extends Model
{
    protected $table = 'kategori_karya';

    protected $fillable = ['nama', 'deskripsi'];

    public function karya() {
        return $this->hasMany(Karya::class, 'kategori_karya_id');
    }
}
