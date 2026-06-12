<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nip',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function murids()
    {
        return $this->hasMany(Murid::class, 'guru_id');
    }

    public function monitorings()
    {
        return $this->hasMany(Monitoring::class, 'guru_id');
    }
}
