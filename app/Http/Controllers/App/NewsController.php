<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GroupVk;
use App\Models\Image;
use App\Models\News;
use Illuminate\Support\Str;
use App\Services\VkService as Vk;
class NewsController extends Controller
{

    public function show()
    {
        $news = News::with('group')->whereNotNull('text')
            ->where('text', '<>', '')->paginate(6);

        foreach ($news as $new) {
            $images = Image::where('gallery_id', '=', $new->gallery_id)->get();
            $new->images_first = $images->first();
            $new->short_text = Str::words($new->text , 18, '...');
        }

        $groups_vk = GroupVk::all();

        return view('app.news.list', compact('news',  'groups_vk'));
    }
}
