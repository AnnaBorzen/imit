<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DNKDiscipline extends Model
{
    use HasFactory;
    protected $table = "dnk_discipline";
    public $timestamps = false;
    protected $fillable = [
        'name',
        'description',
        'dnk_section_id',
        'class_school'
    ];
}
