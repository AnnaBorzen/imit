<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IntraSemesterAssessment extends Model
{
    use HasFactory;
    protected $table = 'intra_semester_assessment';
    public $timestamps = false;
    protected $fillable = [
        'groups',
        'one_certification_date_start',
        'one_certification_date_end',
        'two_certification_date_start',
        'two_certification_date_end',
        'three_certification_date_start',
        'three_certification_date_end',
    ];
}
