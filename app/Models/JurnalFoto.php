<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JurnalFoto extends Model
{
    use HasFactory;

    protected $table = 'jurnal_fotos';

    protected $fillable = [
        'jurnal_id',
        'path',
    ];

    public function jurnal()
    {
        return $this->belongsTo(Jurnal::class, 'jurnal_id');
    }
}
