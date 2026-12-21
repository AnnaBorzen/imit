<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;
    protected $table = "teacher";
    public $timestamps = false;
    protected $fillable = [
        'name',
        'surname',
        'patronymic',
        'post',
        'img_path',
        'phone',
        'email',
        'departments_id',
    ];

}
