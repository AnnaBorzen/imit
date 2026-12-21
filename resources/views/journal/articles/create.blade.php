@extends('journal.main')

@section('content')
    <div class="container">
        <h2>Создание статьи</h2>

        <div class="container mt-5 mb-3" style="text-align: left">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <form id="registrationForm" method="POST" action="{{ route('journal.articles.create') }}" enctype="multipart/form-data">
                                @csrf<!-- {{ csrf_field() }} -->
                                <div class="mb-3">
                                    <label for="title_ru" class="form-label">Название</label>
                                    <input type="text" class="form-control" id="title_ru" name="title_ru"
                                           value="{{ old('title_ru') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="title_en" class="form-label">Название En</label>
                                    <input type="text" class="form-control" id="title_en" name="title_en"
                                           value="{{ old('title_en') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="keywords_ru" class="form-label">Ключевые слова</label>
                                    <input type="text" class="form-control" id="keywords_ru" name="keywords_ru"
                                           value="{{ old('keywords_ru') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="keywords_en" class="form-label">Ключевые слова En</label>
                                    <input type="text" class="form-control" id="keywords_en" name="keywords_en"
                                           value="{{ old('keywords_en') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="annotation_ru" class="form-label">Аннотация</label>
                                    <input type="text" class="form-control" id="annotation_ru" name="annotation_ru"
                                           value="{{ old('annotation_ru') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="annotation_en" class="form-label">Аннотация En</label>
                                    <input type="text" class="form-control" id="annotation_en" name="annotation_en"
                                           value="{{ old('annotation_en') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="udc" class="form-label">UDC</label>
                                    <input type="text" class="form-control" id="udc" name="udc"
                                           value="{{ old('udc') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Тип публикации</label>
                                    <select class="form-select" aria-label="Default select example" name="typeOfPublication" required>
                                        @foreach($typesOfPublication as $typeOfPublication)
                                            <option value="{{$typeOfPublication->id}}">{{$typeOfPublication->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="scientific_specialty" class="form-label">Научная специальность</label>
                                    <input type="text" class="form-control" id="scientific_specialty" name="scientific_specialty"
                                           value="{{ old('scientific_specialty') }}" required>
                                </div>
                                <label for="inputGroupFile02">Файл</label>
                                <div class="input-group mb-3">
                                    <input type="file" class="form-control" id="inputGroupFile02" name="pdf_file" accept="pdf_file">
                                    <label class="input-group-text" for="inputGroupFile02">Загрузить</label>
                                </div>
                                <button type="submit" class="btn btn-primary m-2">Отправить на проверку</button>
                            </form>
                        </div>
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
