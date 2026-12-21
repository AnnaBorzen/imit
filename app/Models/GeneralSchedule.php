<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSchedule extends Model
{
    protected $table = 'general_schedule';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'date_start',
        'date_end',
        'groups',
        'type_schedule_id',
        'file_path',
        'isFile',
        'active',
    ];

    public function typeSchedule()
    {
        return $this->belongsTo(TypeSchedule::class, 'type_schedule_id');
    }
}
