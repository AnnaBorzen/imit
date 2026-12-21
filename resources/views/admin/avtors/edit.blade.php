@extends('layouts.admin')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h4 class="mb-0">Изменение прав пользователя</h4>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="alert alert-info mb-4">
                            <p class="mb-1"><strong>Пользователь:</strong> {{ $author->last_name }} {{ $author->first_name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $author->email }}</p>
                            <p class="mb-0 font-weight-bold">Вы уверены, что хотите изменить его права?</p>
                        </div>

                        <form method="post" action="{{ route('admin.author.update', $author->id) }}">
                            @csrf

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="editorRole" name="role"
                                           {{ $role === \App\Enums\UserRole::Redactor ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="editorRole">Назначить редактором</label>
                                    <small class="form-text text-muted">Пользователь получит доступ к редактированию материалов</small>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left mr-2"></i>Назад
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-2"></i>Сохранить изменения
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
