<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DNKSchedule extends Model
{
    use HasFactory;
    protected $table = "dnk_schedule";
    public $timestamps = false;
    protected $fillable = [
        'id',
        'auditory',
        'time_start',
        'discipline_id',
        'weekday',
    ];

    public function disciplines()
    {
        return $this->hasMany(DNKDiscipline::class, 'discipline_id');
    }
}
