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
    .register-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        width: 450px;
        padding: 30px 40px;
    }
    .register-card h2 {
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
    .login-link {
        text-align: center;
        margin-top: 20px;
        color: #5a2d82;
    }
    .login-link a {
        color: #9b77bf;
        font-weight: 600;
        text-decoration: none;
    }
    .login-link a:hover {
        text-decoration: underline;
    }
</style>

<div class="register-card shadow-sm">
    <h2><i class="fa-solid fa-user-plus"></i> Daftar Akun</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
            <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required value="{{ old('name') }}">
        </div>

        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Email" required value="{{ old('email') }}">
        </div>

        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-user-check"></i> Daftar
        </button>

        <p class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </p>
    </form>
</div>
@endsection
