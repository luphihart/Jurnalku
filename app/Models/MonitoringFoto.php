<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringFoto extends Model
{
    use HasFactory;

    protected $table = 'monitoring_fotos';

    protected $fillable = [
        'monitoring_id',
        'path',
    ];

    public function monitoring()
    {
        return $this->belongsTo(Monitoring::class, 'monitoring_id');
    }
}
