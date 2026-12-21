<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;
use App\Models\Articl;
use App\Models\Authors;
use App\Models\DNKApplication;
use App\Models\JournalStatus;
use App\Models\TypeOfPublication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\NewChatMessage;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use PharIo\Manifest\Author;
use Illuminate\Support\Facades\Log;

class ArticlesController extends Controller
{
    public function __construct()
    {
        $this->middleware('authorOrRedactor');
    }

    public function list(){
        $user_id = Auth::id();
        $articles = Articl::where('author_id', $user_id)->paginate(10);

        return view('journal.articles.list', compact('articles'));
    }

    public function listAll(){
        $articles = Articl::paginate(10);

        return view('journal.articles.list_all', compact('articles'));
    }

    public function store(){
        $typesOfPublication = TypeOfPublication::all();
        return view('journal.articles.create', compact('typesOfPublication'));
    }

    public function create(Request $request){
        try {
            $validatedData = $request->validate([
                'title_ru' => 'required|max:255',
                'title_en'  => 'required|max:255',
                'keywords_ru' => 'required|max:255',
                'keywords_en'  => 'required|max:255',
                'annotation_ru'  => 'required|max:255',
                'annotation_en'  => 'required|max:255',
                'udc'  => 'required|max:255',
                'typeOfPublication'  => 'required|max:255',
                'scientific_specialty'  => 'required|max:255',
                'pdf_file' => 'required',
            ]);

            $user_id = Auth::id();

            try {
                $filename = time() . '_' . $request->file('pdf_file')->getClientOriginalName();
                $path = $request->file('pdf_file')->storeAs('public/pdf/article', $filename);
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['pdf' => 'Ошибка загрузки файла: '.$e->getMessage()]);
            }

            Articl::create([
                'title_ru'  => $validatedData['title_ru'],
                'title_en'  => $validatedData['title_en'],
                'keywords_ru' => $validatedData['keywords_ru'],
                'keywords_en' => $validatedData['keywords_en'],
                'annotation_ru'  => $validatedData['annotation_ru'],
                'annotation_en' => $validatedData['annotation_en'],
                'udc' => $validatedData['udc'],
                'types_of_publication_id' => $validatedData['typeOfPublication'],
                'scientific_specialty' => $validatedData['scientific_specialty'],
                'author_id' => $user_id,
                'status_id' => 1,
                'views_count' => 0,
                'path_file' => $path,
            ]);
            return redirect()->route('journal.list')
                ->with('success', 'Статья успешно добавлена');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['unexpected_error' => 'Произошла непредвиденная ошибка: '.$e->getMessage()]);
        }
    }

    public function edit($id){
        $article = Articl::with('status')->whereId($id)->firstOrFail();
        $typesOfPublication = TypeOfPublication::all();
        $statuses = JournalStatus::all();
        $user = User::where('id', $article->author_id)->first();
        $author = Authors::where('user_id', $article->author_id)->first();

        if(auth()->user()->role === 'redactor'){
            $sender = User::where('id', $article->author_id)->first();
        } else if(auth()->user()->role === 'author') {
            $sender = User::where('id', $article->redactor_id)->first();
        }

        return view('journal.articles.edit', compact('article', 'typesOfPublication', 'user', 'author',
        'statuses', 'sender'));
    }

    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'title_ru' => 'required|max:255',
                'title_en'  => 'required|max:255',
                'keywords_ru' => 'required|max:255',
                'keywords_en'  => 'required|max:255',
                'annotation_ru'  => 'required|max:255',
                'annotation_en'  => 'required|max:255',
                'udc'  => 'required|max:255',
                'typeOfPublication'  => 'required|max:255',
                'scientific_specialty'  => 'required|max:255',
                'pdf_file' => 'nullable',
            ]);

            $article = Articl::where('id', $id)->firstOrFail();

            try {
                if($request->file('pdf_file')){
                    $filename = time() . '_' . $request->file('pdf_file')->getClientOriginalName();
                    $path = $request->file('pdf_file')->storeAs('public/pdf/article', $filename);
                }
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['pdf' => 'Ошибка загрузки файла: '.$e->getMessage()]);
            }

            $article->title_ru = $validatedData['title_ru'];
            $article->title_en = $validatedData['title_en'];
            $article->keywords_ru = $validatedData['keywords_ru'];
            $article->keywords_en = $validatedData['keywords_en'];
            $article->annotation_ru = $validatedData['annotation_ru'];
            $article->udc = $validatedData['udc'];
            $article->types_of_publication_id = $validatedData['typeOfPublication'];
            $article->scientific_specialty = $validatedData['scientific_specialty'];
            if($request->file('pdf_file')){
                $article->path_file = $path;
            }
            $article->save();

            return redirect()->route('journal.list')
                ->with('success', 'Статья успешно обновлена');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['unexpected_error' => 'Произошла непредвиденная ошибка: '.$e->getMessage()]);
        }
    }

    public function editRedactor(Request $request, $id){
        $article = Articl::whereId($id)->firstOrFail();

        if($request['role'] === 'on') {
            $article->update([
                'redactor_id' => auth()->user()->id,
                'status_id' => $request['status'] ?? $article->status_id,
            ]);
        } else {
            $article->update([
                'redactor_id' => null,
            ]);
        }

        return redirect()->route('journal.articles.edit', $article->id);
    }

    public function messages($sender) {
        return Message::query()
            ->where(function ($query) use ($sender) {
                $query->where('sender_id', auth()->id())
                    ->where('receiver_id', $sender);
            })
            ->orWhere(function ($query) use ($sender) {
                $query->where('sender_id', $sender)
                    ->where('receiver_id', auth()->id());
            })
            ->with(['sender', 'receiver'])
            ->orderBy('id', 'asc')
            ->get();
    }

    public function messagesPost(Request $request, $sender){
        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $sender,
            'text' => request()->input('message'),
        ]);

        Log::info("Попытка отправить событие NewChatMessage", [
            'message_id' => $message->id,
            'channel' => 'chat.'.$message->receiver_id
        ]);

        try {
            broadcast(new NewChatMessage($message))->toOthers();
        } catch (\Exception $e) {
            Log::error("Ошибка broadcast: " . $e->getMessage());
        }

        return $message;
    }

}
