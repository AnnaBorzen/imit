<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;
use App\Models\Articl;
use App\Models\Authors;
use App\Models\JournalStatus;
use App\Models\TypeOfPublication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\NewChatMessage;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class ArticlesController extends Controller
{
    // Контроллер доступен только author/redactor: middleware задаётся в routes/web.php

    public function list(){
        $user_id = Auth::id();
        $articles = Articl::where('author_id', $user_id)->paginate(10);

        return view('journal.articles.list', compact('articles'));
    }

    public function listAll(){
        Gate::authorize('viewAll', Articl::class);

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

        // смотреть статью в кабинете могут только её автор и редакторы
        Gate::authorize('view', $article);

        $typesOfPublication = TypeOfPublication::all();
        $statuses = JournalStatus::all();
        $user = User::where('id', $article->author_id)->first();
        $author = Authors::where('user_id', $article->author_id)->first();

        // собеседник по чату: автор общается с назначенным редактором, редактор — с автором
        $sender = auth()->id() === $article->author_id
            ? User::where('id', $article->redactor_id)->first()
            : $user;

        return view('journal.articles.edit', compact('article', 'typesOfPublication', 'user', 'author',
        'statuses', 'sender'));
    }

    public function update(Request $request, $id)
    {
        $article = Articl::where('id', $id)->firstOrFail();

        // изменять статью может только её автор (id из URL не даёт прав на чужую статью)
        Gate::authorize('update', $article);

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

        // только редактор; взять статью можно, если редактор не назначен,
        // управлять статусом — только у статьи, назначенной на себя
        Gate::authorize('redact', $article);

        if($request->boolean('role')) {
            $validated = $request->validate([
                'status' => ['nullable', 'integer', 'exists:journal_status,id'],
            ]);

            $article->update([
                'redactor_id' => auth()->user()->id,
                'status_id' => $validated['status'] ?? $article->status_id,
            ]);
        } else {
            $article->update([
                'redactor_id' => null,
            ]);
        }

        return redirect()->route('journal.articles.edit', $article->id);
    }

    public function messages($sender) {
        $this->ensureChatPartner((int) $sender);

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
        $this->ensureChatPartner((int) $sender);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $sender,
            'text' => $validated['message'],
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

    /**
     * Переписка разрешена только между автором статьи и её редактором.
     */
    private function ensureChatPartner(int $partnerId): void
    {
        abort_if($partnerId === (int) auth()->id(), 403);

        $linked = Articl::where(function ($query) use ($partnerId) {
            $query->where('author_id', auth()->id())
                ->where('redactor_id', $partnerId);
        })->orWhere(function ($query) use ($partnerId) {
            $query->where('author_id', $partnerId)
                ->where('redactor_id', auth()->id());
        })->exists();

        abort_unless($linked, 403, 'Переписка доступна только автору и редактору статьи');
    }

}
