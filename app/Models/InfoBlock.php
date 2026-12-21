<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfoBlock extends Model
{
    use HasFactory;
    protected $table = "info_block";
    public $timestamps = false;
    protected $fillable = [
        'type',
        'text',
        'color',
        'active',
    ];
}

