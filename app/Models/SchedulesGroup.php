<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchedulesGroup extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $table = 'group_schedule';

    protected $fillable = [
    'schedule_generate_id',
    'group_id',
    'schedule_id',
];

    public $timestamps = true;

    public function generalSchedule()
    {
        return $this->belongsTo(GeneralSchedule::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
