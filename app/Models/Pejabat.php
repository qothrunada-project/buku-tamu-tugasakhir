<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pejabat extends Model
{
    protected $table = 'pejabat';
    protected $fillable = [
        'nama_jabatan',
        'bidang'
    ];
    public function tamu()
    {
        return $this->hasMany(Tamu::class, 'id_pejabat', 'id');
    }
}
