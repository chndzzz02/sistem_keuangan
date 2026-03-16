@extends('layouts.app')

@section('content')
<h1>Tambahkan Kategori Baru</h1>

<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Nama Kategori</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="type" class="form-label">Tipe</label>
        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
            <option value="">Pilih Tipe</option>
            <option value="income" {{ old('type') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
            <option value="expense" {{ old('type') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
        </select>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary" type="submit">Simpan Kategori</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection