@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">{{ isset($transaction) ? 'Edit Transaksi' : 'Tambah Transaksi' }}</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ isset($transaction) ? route('transactions.update', $transaction->id) : route('transactions.store') }}" method="POST">
                @csrf
                @if(isset($transaction))
                @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="account_id" class="form-label">Akun</label>
                    <select name="account_id" class="form-select @error('account_id') is-invalid @enderror" required>
                        <option value="">Pilih Akun</option>
                        @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ (old('account_id', $transaction->account_id ?? '') == $account->id) ? 'selected' : '' }}>
                            {{ $account->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select class="form-select" name="category_id" required>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (old('category_id', $transaction->category_id ?? '') == $category->id) ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="amount" value="{{ old('amount', $transaction->amount ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="date" value="{{ old('date', isset($transaction) ? $transaction->date->format('Y-m-d') : '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Jenis Transaksi</label>
                    <select class="form-select" name="type" required>
                        <option value="income" {{ old('type', $transaction->type ?? '') == 'income' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="expense" {{ old('type', $transaction->type ?? '') == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" name="status" required>
                        <option value="pending" {{ old('status', $transaction->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ old('status', $transaction->status ?? '') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="failed" {{ old('status', $transaction->status ?? '') == 'failed' ? 'selected' : '' }}>Gagal</option>
                    </select>
                </div>

                <!-- Tambahan Deskripsi -->
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $transaction->description ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">{{ isset($transaction) ? 'Update' : 'Simpan' }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
