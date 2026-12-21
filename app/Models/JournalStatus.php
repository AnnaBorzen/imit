<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalStatus extends Model
{
    use HasFactory;

    /**
     * Статус «Принята» (id из ReferenceDataSeeder): только такие статьи видны публично.
     */
    public const ACCEPTED_ID = 2;

    protected $table = 'journal_status';
    public $timestamps = false;
    protected $fillable = [
        'name',
        'description',
    ];
}
