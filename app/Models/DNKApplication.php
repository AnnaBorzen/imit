<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DNKApplication extends Model
{
    use HasFactory;
    protected $table = "dnk_application";
    public $timestamps = true;
    protected $fillable = [
        'full_name',
        'full_name_parent',
        'phone',
        'email',
        'certificate',
        'class_number',
        'school',
    ];

    public function disciplines()
    {
        return $this->belongsToMany(DNKDiscipline::class, 'dnk_application_discipline',
            'dnk_application_id', 'dnk_discipline_id');
    }
}
