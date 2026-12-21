<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport"
          content="width=device-width,
                   initial-scale=1,
                   shrink-to-fit=no" />
    <link rel="stylesheet"
          href=
              "https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" />
    <title>Bootstrap Form</title>
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form id="registrationForm" method="POST" action="{{ route('admin.login') }}">
                        @csrf<!-- {{ csrf_field() }} -->
                        <div class="form-group">
                            <label for="email">
                                Логин
                            </label>
                            <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="form-control"
                                    id="login"
                                    placeholder="Login" required />
                            </div>
                            <div class="form-group">
                            <label for="password">
                                Пароль
                            </label>
                            <input
                                    name="password"
                                    type="password"
                                   class="form-control"
                                   id="password"
                                   placeholder="Password"
                                   required />
                        </div>
                        <button class="btn btn-danger" type="submit">
                            Войти
                        </button>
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
</body>

</html>
