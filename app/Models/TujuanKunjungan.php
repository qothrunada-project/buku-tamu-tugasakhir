<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TujuanKunjungan extends Model
{
    protected $table = 'tujuan_kunjungan';
    protected $fillable = [
        'nama_tujuan'
    ];
    public function tamu()
    {
        return $this->hasMany(Tamu::class, 'id_tujuan', 'id');
    }
}
