<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'text',
        'views_count',
        'date_publish',
        'gallery_id',
        'doc_id',
        'group_vk_id',
        'post_vk_id',
    ];

    public $timestamps = true;

    public function group(): BelongsTo
    {
        return $this->belongsTo(GroupVk::class, 'group_vk_id', 'id');
    }
}
