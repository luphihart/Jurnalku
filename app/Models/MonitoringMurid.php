<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringMurid extends Model
{
    use HasFactory;

    protected $table = 'monitoring_murids';

    protected $fillable = [
        'monitoring_id',
        'murid_id',
    ];

    public function monitoring()
    {
        return $this->belongsTo(Monitoring::class, 'monitoring_id');
    }

    public function murid()
    {
        return $this->belongsTo(Murid::class, 'murid_id');
    }
}
