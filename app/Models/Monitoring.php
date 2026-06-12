<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monitoring extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'tempat_pkl_id',
        'tanggal_kunjungan',
        'catatan_monitoring',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function tempatPkl()
    {
        return $this->belongsTo(TempatPkl::class, 'tempat_pkl_id');
    }

    public function fotos()
    {
        return $this->hasMany(MonitoringFoto::class, 'monitoring_id');
    }

    public function monitoringMurids()
    {
        return $this->hasMany(MonitoringMurid::class, 'monitoring_id');
    }
}
