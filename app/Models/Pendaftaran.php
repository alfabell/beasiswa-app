<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    // Mengizinkan penyimpanan pada kolom-kolom berikut
    protected $fillable = [
        'nama', 'email', 'nomor_hp', 'semester', 'ipk', 
        'jenis_beasiswa', 'berkas_syarat', 'status_ajuan'
    ];
}
