<?php

namespace App\Models;

use App\Models\siswa;
use App\Models\obat;
use Illuminate\Database\Eloquent\Model;

class kunjungan extends Model
{
    protected $fillable = [
        'siswa_id',
        'obat_id',
        'tanggal_kunjungan',
        'keluhan',
        'jumlah_obat'
    ];

    public $timestamps = false;

    public function siswa()
    {
        return $this->belongsTo(siswa::class);
    }

    public function obat()
    {
        return $this->belongsTo(obat::class);
    }
}
