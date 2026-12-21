<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DNKSection extends Model
{
    use HasFactory;
    protected $table = "dnk_section";
    protected $fillable = [
        'name',
        'description',
        'file_path',
    ];

    public function disciplines()
    {
        return $this->hasMany(DNKDiscipline::class, 'dnk_section_id');
    }
}
