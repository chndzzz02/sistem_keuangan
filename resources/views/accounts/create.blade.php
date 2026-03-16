@extends('layouts.app')

@section('content')
<h1>Tambahkan Akun Baru</h1>

<form action="{{ route('accounts.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Nama Akun</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="balance" class="form-label">Saldo awal</label>
        <input type="number" step="0.01" class="form-control @error('balance') is-invalid @enderror" name="balance" value="{{ old('balance') }}" required>
        @error('balance') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary" type="submit">Simpan Akun</button>
    <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
