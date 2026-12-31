<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-portal magang</title>
</head>
<body>
    <h1>Login</h1>

    @if ($errors->any())
        <div style="color :red;">{{$errors->first()}}</div>
    @endif

    <form method="POST" action="{{route('login')}}">
        @csrf
        <div>
            <lable>Email</lable>
            <input type="email" name="email" value="{{old('email')}}" required>
        </div>
        <div>
            <lable>password</lable>
            <input type="password" name="password" required>
        </div>
        <div>
            <button type="submit">masuk</button>
        </div>
    </form>

    <p>Belum punya akun <a href="{{route('register')}}">daftar</a></p>
</body>
</html>