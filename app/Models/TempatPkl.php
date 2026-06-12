<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempatPkl extends Model
{
    use HasFactory;

    protected $table = 'tempat_pkls';

    protected $fillable = [
        'nama_perusahaan',
        'bidang_usaha',
        'alamat',
        'nama_pembimbing',
        'nomor_hp_pembimbing',
    ];

    public function murids()
    {
        return $this->hasMany(Murid::class, 'tempat_pkl_id');
    }

    public function monitorings()
    {
        return $this->hasMany(Monitoring::class, 'tempat_pkl_id');
    }
}
