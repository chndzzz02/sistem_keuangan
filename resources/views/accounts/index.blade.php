@extends('layouts.app')

@section('content')
<h1>Akun</h1>
<a href="{{ route('accounts.create') }}" class="btn btn-primary mb-3">Tambahkan Akun Baru</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Saldo</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($accounts as $account)
        <tr>
            <td>{{ $account->name }}</td>
            <td>{{ number_format($account->balance, 2) }}</td>
            <td>
                <a href="{{ route('accounts.show', $account->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('accounts.export.pdf', $account->id) }}" class="btn btn-success btn-sm" target="_blank">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>

                <form action="{{ route('accounts.delete', $account->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus akun ini?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection