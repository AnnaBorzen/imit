<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentsVk extends Model
{
    use HasFactory;

    // Укажите, если хотите использовать нестандартное имя таблицы
    protected $table = 'docs_vk';

    // Укажите, какие поля можно массово заполнять
    protected $fillable = [
        'new_id',
    ];

    // Если вы хотите отключить автоматическое управление временными метками, закомментируйте следующую строку
    public $timestamps = true;

    // Здесь можно добавить дополнительные методы или отношения, если необходимо
}

