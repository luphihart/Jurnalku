<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jurnal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'murid_id',
        'tanggal_kegiatan',
        'jam_mulai',
        'jam_selesai',
        'deskripsi_kegiatan',
        'kendala',
        'status_jurnal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
        ];
    }

    public function murid()
    {
        return $this->belongsTo(Murid::class, 'murid_id');
    }

    public function fotos()
    {
        return $this->hasMany(JurnalFoto::class, 'jurnal_id');
    }
}
