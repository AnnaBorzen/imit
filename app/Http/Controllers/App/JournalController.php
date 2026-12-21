<?php

namespace App\Http\Controllers\App;

use App\Models\Articl;
use App\Http\Controllers\Controller;
use App\Models\Authors;
use App\Models\User;
use PharIo\Manifest\Author;

class JournalController extends Controller
{

    public function show()
    {
        $search = request('search');

        $articles = Articl::when($search, function($query) use ($search) {
            return $query->where('title_ru', 'like', '%'.$search.'%');
        })->paginate(6);

        foreach ($articles as $article) {
            $article->keywords = explode(' ', $article->keywords_ru);
            $user = User::find($article->author_id);
            $author = Authors::where('user_id',$user->id)->first();
            $article->author = $author->first_name . ' ' . $author->last_name;
        }

        return view('app.journal.main', compact('articles'));
    }

    public function showArticle($id){
        $article = Articl::whereId($id)->first();
        $article->incrementViews();

        $article->keywords = explode(' ', $article->keywords_ru);
        $user = User::find($article->author_id);
        $author = Authors::where('user_id',$user->id)->first();
        $article->author = $author->first_name . ' ' . $author->last_name;

        return view('app.journal.show', compact('article'));
    }

}


