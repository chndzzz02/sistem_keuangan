@extends('layouts.app')

@section('content')
<h1>Edit Transaksi</h1>

<!-- Tambah alert jika ada pesan -->
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="date" class="form-label">Tanggal</label>
        <input type="date" class="form-control @error('date') is-invalid @enderror"
               name="date"
               value="{{ old('date', \Carbon\Carbon::parse($transaction->date)->format('Y-m-d')) }}"
               required>
        @error('date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="account_id" class="form-label">Akun</label>
        <select name="account_id" class="form-select @error('account_id') is-invalid @enderror" required>
            <option value="">Pilih Akun</option>
            @foreach($accounts as $account)
                <option value="{{ $account->id }}"
                        {{ old('account_id', $transaction->account_id) == $account->id ? 'selected' : '' }}>
                    {{ $account->name }}
                </option>
            @endforeach
        </select>
        @error('account_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Kategori</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Pilih Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                        {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="amount" class="form-label">Jumlah</label>
        <input type="number" name="amount"
               class="form-control @error('amount') is-invalid @enderror"
               value="{{ old('amount', $transaction->amount) }}" required>
        @error('amount')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="type" class="form-label">Jenis Transaksi</label>
        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
            <option value="income" {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>Pemasukan</option>
            <option value="expense" {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
        </select>
        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status Transaksi</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="pending" {{ old('status', $transaction->status) == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="completed" {{ old('status', $transaction->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
            <option value="failed" {{ old('status', $transaction->status) == 'failed' ? 'selected' : '' }}>Gagal</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea name="description"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $transaction->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex">
        <button type="submit" class="btn btn-success me-2">Update</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection