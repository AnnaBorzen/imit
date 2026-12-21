<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DNKApplicationToDiscipline extends Model
{
    use HasFactory;
    protected $table = "dnk_application_discipline";
    public $timestamps = false;
    protected $fillable = [
        'dnk_application_id',
        'dnk_discipline_id',
    ];
}
