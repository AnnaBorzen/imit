<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Authors extends Model
{
    use HasFactory;
    protected $table = 'authors';
    public $timestamps = false;
    protected $fillable = [
        'first_name',
        'last_name',
        'first_name_en',
        'last_name_en',
        'patronymic',
        'user_id',
        'departament_id',
        'date_of_birth',
        'position_id',
        'phone',
        'email',
        'academic_degree_id',
        'is_redactor',
    ];

//    public function user()
//    {
//        return $this->belongsTo(User::class, 'user_id');
//    }
}
