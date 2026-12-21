<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DNKSection extends Model
{
    use HasFactory;
    protected $table = "dnk_section";
    public $timestamps = false;
    protected $fillable = [
        'name',
        'description',
    ];

    public function disciplines()
    {
        return $this->hasMany(DNKDiscipline::class, 'dnk_section_id');
    }
}
