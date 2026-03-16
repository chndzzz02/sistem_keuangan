@extends('layouts.app')

@section('content')
<h1>Kategori</h1>
<a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Tambah Kategori Baru</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Tipe</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>{{ $category->type_label }}</td>
            <td>
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('categories.delete', $category->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus kategori ini?');">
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
