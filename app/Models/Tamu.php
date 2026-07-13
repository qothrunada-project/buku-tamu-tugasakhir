<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pejabat;
use App\Models\TujuanKunjungan;
use App\Models\User;

class Tamu extends Model
{
    use HasFactory;

    protected $table = 'tamu';

    protected $fillable = [
        'nama',
        'telepon',
        'instansi',
        'tanggal_kunjungan',
        'keperluan',
        'feedback',
        'saran',
        'id_user',
        'id_pejabat',
        'id_tujuan',
    ];

    public function pejabat()
    {
        return $this->belongsTo(Pejabat::class, 'id_pejabat', 'id');
    }

    public function tujuan()
    {
        return $this->belongsTo(TujuanKunjungan::class, 'id_tujuan', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
