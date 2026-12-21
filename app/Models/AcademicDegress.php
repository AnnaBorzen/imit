<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicDegress extends Model
{
    use HasFactory;
    protected $table = 'academic_degress';
    public $timestamps = false;

    protected $fillable = [
        'name',
    ];
}
