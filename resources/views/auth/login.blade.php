@extends('layouts.app')

@section('content')
<style>
    body {
        background: rgb(43, 88, 235);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        width: 400px;
        padding: 30px 40px;
    }
    .login-card h2 {
        color: #5a2d82;
        font-weight: 700;
        margin-bottom: 25px;
        text-align: center;
    }
    .input-group-text {
        background-color: #5a2d82;
        color: white;
        border: none;
        border-radius: 0.375rem 0 0 0.375rem;
    }
    .form-control:focus {
        border-color: #5a2d82;
        box-shadow: 0 0 8px #7f63a1;
    }
    .btn-primary {
        background-color: #5a2d82;
        border: none;
        width: 100%;
        font-weight: 600;
        padding: 10px;
        transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #7f63a1;
    }
    .form-check-label {
        color: #5a2d82;
    }
    .register-link {
        text-align: center;
        margin-top: 20px;
        color: #5a2d82;
    }
    .register-link a {
        color: #9b77bf;
        font-weight: 600;
        text-decoration: none;
    }
    .register-link a:hover {
        text-decoration: underline;
    }
</style>

<div class="login-card shadow-sm">
    <h2><i class="fa-solid fa-user-lock"></i> Login</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Email" required value="{{ old('email') }}">
        </div>

        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember"><i class="fa-solid fa-eye"></i> Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>

        <p class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </p>
    </form>
</div>
@endsection
