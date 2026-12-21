<?php

namespace App\Http\Controllers\App;

use App\Models\Articl;
use App\Http\Controllers\Controller;
use App\Models\Authors;
use App\Models\JournalStatus;

class JournalController extends Controller
{

    public function show()
    {
        $search = request('search');

        // на публичных страницах показываем только принятые статьи
        $articles = Articl::where('status_id', JournalStatus::ACCEPTED_ID)
            ->when($search, function($query) use ($search) {
                return $query->where('title_ru', 'like', '%'.$search.'%');
            })->paginate(6);

        foreach ($articles as $article) {
            $this->decorate($article);
        }

        return view('app.journal.main', compact('articles'));
    }

    public function showArticle($id){
        // черновики и статьи на модерации публично недоступны
        $article = Articl::whereId($id)
            ->where('status_id', JournalStatus::ACCEPTED_ID)
            ->firstOrFail();

        $article->incrementViews();
        $this->decorate($article);

        return view('app.journal.show', compact('article'));
    }

    /**
     * Ключевые слова и автор для вывода на публичной странице.
     */
    private function decorate(Articl $article): void
    {
        $article->keywords = explode(' ', (string) $article->keywords_ru);
        $author = Authors::where('user_id', $article->author_id)->first();
        $article->author = $author
            ? trim($author->first_name.' '.$author->last_name)
            : 'Автор не указан';
    }

}


