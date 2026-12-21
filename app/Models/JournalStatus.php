<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalStatus extends Model
{
    use HasFactory;
    protected $table = 'journal_status';
    public $timestamps = false;
    protected $fillable = [
        'name',
        'description',
    ];
}
