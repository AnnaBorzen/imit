<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DNKDiscipline extends Model
{
    use HasFactory;
    protected $table = "dnk_discipline";
    protected $fillable = [
        'name',
        'description',
        'dnk_section_id',
        'class_school'
    ];
}
