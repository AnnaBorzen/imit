<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentVk extends Model
{
    use HasFactory;

    // Укажите, если хотите использовать нестандартное имя таблицы
    protected $table = 'doc_vk';

    // Укажите, какие поля можно массово заполнять
    protected $fillable = [
        'url',
        'docks_vk_id',
        'name',
    ];

    // Если вы хотите отключить автоматическое управление временными метками, закомментируйте следующую строку
    public $timestamps = true;

    // Здесь можно добавить дополнительные методы или отношения, если необходимо
}
