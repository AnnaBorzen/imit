@extends('journal.main')

@section('content')
    <div class="container">
        <div class="author-info card mb-4">
            <div class="card-body">
                <h5 class="card-title">Автор статьи</h5>
                <p class="card-text">
                    {{ $author?->last_name }} {{ $author?->first_name }}<br>
                    Email: {{ $author?->email }}
                </p>
            </div>
        </div>
        {{-- Блок редактора виден только редактору и только у чужой статьи --}}
        @if(auth()->user()->isRedactor() && auth()->id() !== $user?->id)
            @if($article->redactor_id === null || (int) $article->redactor_id === (int) auth()->id())
            <div class="article-actions card">
                <div class="card-body">
                    <form id="articleEditForm" method="POST" action="{{ route('journal.articles.update.redactor', $article->id) }}">
                        @csrf

                        <div class="mb-3 form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="editorRole" name="role" checked>
                            <label class="form-check-label" for="editorRole">Назначить меня редактором</label>
                        </div>

                        <div class="mb-3">
                            <label for="articleStatus" class="form-label">Статус статьи</label>
                            <select class="form-select" id="articleStatus" name="status"
                                    @if((int) $article->redactor_id !== (int) auth()->id()) disabled @endif
                            >
                                @foreach($statuses as $status)
                                    <option value="{{ $status->id }}"
                                        {{ $status->id === $article->status_id ? 'selected' : '' }}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small>*чтобы изменять статус статьи необходимо стать редактором</small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Сохранить изменения
                        </button>
                    </form>
                </div>
            </div>
            @else
                <div>У статьи есть редактор!({{ $sender?->email }})</div>
            @endif
        @endif

        <div class="container mt-5">
            <h2 class="mb-4">Редактирование статьи</h2>

            <div class="row">
                <div class="col-lg-7">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <form id="articleEditForm" method="POST" action="{{ route('journal.articles.update', $article->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title_ru" class="form-label">Название (Русский)</label>
                                            <input type="text" class="form-control" id="title_ru" name="title_ru"
                                                   value="{{ $article->title_ru }}" required
                                                {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>
                                        </div>

                                        <div class="mb-3">
                                            <label for="keywords_ru" class="form-label">Ключевые слова (Русский)</label>
                                            <input type="text" class="form-control" id="keywords_ru" name="keywords_ru"
                                                   value="{{ $article->keywords_ru }}" required
                                                {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>
                                        </div>

                                        <div class="mb-3">
                                            <label for="annotation_ru" class="form-label">Аннотация (Русский)</label>
                                            <textarea class="form-control" id="annotation_ru" name="annotation_ru" rows="3"
                                                      required {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>{{ $article->annotation_ru }}</textarea>
                                        </div>
                                    </div>

                                    <!-- Английская версия -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title_en" class="form-label">Название (English)</label>
                                            <input type="text" class="form-control" id="title_en" name="title_en"
                                                   value="{{ $article->title_en }}" required
                                                {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>
                                        </div>

                                        <div class="mb-3">
                                            <label for="keywords_en" class="form-label">Ключевые слова (English)</label>
                                            <input type="text" class="form-control" id="keywords_en" name="keywords_en"
                                                   value="{{ $article->keywords_en }}" required
                                                {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>
                                        </div>

                                        <div class="mb-3">
                                            <label for="annotation_en" class="form-label">Аннотация (English)</label>
                                            <textarea class="form-control" id="annotation_en" name="annotation_en" rows="3"
                                                      required {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>{{ $article->annotation_en }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Общие поля -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="udc" class="form-label">UDC</label>
                                            <input type="text" class="form-control" id="udc" name="udc"
                                                   value="{{ $article->udc }}" required
                                                {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="scientific_specialty" class="form-label">Научная специальность</label>
                                            <input type="text" class="form-control" id="scientific_specialty" name="scientific_specialty"
                                                   value="{{ $article->scientific_specialty }}" required
                                                {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="typeOfPublication" class="form-label">Тип публикации</label>
                                    <select class="form-select" id="typeOfPublication" name="typeOfPublication" required
                                        {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>
                                        @foreach($typesOfPublication as $typeOfPublication)
                                            <option value="{{ $typeOfPublication->id }}"
                                                {{ $typeOfPublication->id === $article->types_of_publication_id ? 'selected' : '' }}>
                                                {{ $typeOfPublication->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label for="articleFile" class="form-label">Файл статьи (PDF)</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="articleFile" name="pdf_file" accept=".pdf"
                                            {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>
                                        <button class="btn btn-outline-secondary" type="button"
                                            {{ auth()->user()->id !== $user?->id ? 'disabled' : '' }}>Загрузить</button>
                                    </div>
                                    <div class="form-text">Текущий файл: {{ $article->path_file ?? 'не загружен' }}</div>
                                </div>

                                <div class="article-actions">
                                    <a href="{{ Storage::url($article->path_file) }}" download class="btn btn-download">
                                        Скачать PDF
                                    </a>
                                </div>

                                @if(auth()->user()->id === $user?->id)
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="bi bi-save me-2"></i>Сохранить изменения
                                        </button>
                                    </div>
                                @endif
                            </form>

                            @if($errors->any())
                                <div class="alert alert-danger mt-3">
                                    <h5 class="alert-heading">Ошибки валидации</h5>
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>


                <div class="col-lg-5">
                    @if($sender)
                        <div id="vue-chat-box" class="h-100">
                            <chatbox
                                :friend="{{ \App\Http\Resources\UserResource::make($sender)->toJson() }}"
                                :current-user="{{ \App\Http\Resources\UserResource::make(auth()->user())->toJson() }}"
                            >
                            </chatbox>
                        </div>
                    @else
                        <div class="card h-100">
                            <div class="card-body d-flex align-items-center justify-content-center text-muted">
                                Чат появится после назначения редактора
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
@endsection
