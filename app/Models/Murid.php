<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nis',
        'kelas',
        'jurusan',
        'guru_id',
        'tempat_pkl_id',
        'tgl_mulai_pkl',
        'tgl_selesai_pkl',
        'status_pkl',
    ];

    protected function casts(): array
    {
        return [
            'tgl_mulai_pkl' => 'date',
            'tgl_selesai_pkl' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function tempatPkl()
    {
        return $this->belongsTo(TempatPkl::class, 'tempat_pkl_id');
    }

    public function jurnals()
    {
        return $this->hasMany(Jurnal::class, 'murid_id');
    }

    public function monitoringMurids()
    {
        return $this->hasMany(MonitoringMurid::class, 'murid_id');
    }
}
