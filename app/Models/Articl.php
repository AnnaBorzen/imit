<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Articl extends Model
{
    use HasFactory;
    protected $table = 'articles';
    public $timestamps = true;
    protected $dateFormat = 'Y-m-d H:i:s';
    protected $fillable = [
        'title_ru',
        'title_en',
        'keywords_ru',
        'keywords_en',
        'annotation_ru',
        'annotation_en',
        'udc',
        'types_of_publication_id',
        'scientific_specialty',
        'author_id',
        'status_id',
        'views_count',
        'path_file',
        'redactor_id',
    ];

    public function status()
    {
        return $this->belongsTo(JournalStatus::class, 'status_id');
    }

    public function incrementViews()
    {
        $this->timestamps = false;
        $this->increment('views_count');
        $this->timestamps = true;
        $this->save();
    }
}
