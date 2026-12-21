<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\GroupVk;
use App\Models\Image;
use App\Models\News;
use Illuminate\Support\Str;
class MainController extends Controller
{

    public function show($group_id = 1)
    {
        $news = News::take(6)->get();

        foreach ($news as $new) {
            $images = Image::where('gallery_id', '=', $new->gallery_id)->get();
            $new->images_first = $images->first();
            $new->short_text = Str::words($new->text , 15, '...');
        }

        $group = GroupVk::where('id', '=', $group_id)->get()->first();

        return view('app.main', compact('news', 'group'));
    }
}
