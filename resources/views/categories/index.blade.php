@extends('layouts.app')

@section('content')
    <h1>Daftar Category</h1>

    <!-- PERBAIKAN 1: Menampilkan pesan sukses dari Controller (Session Flash) -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- PERBAIKAN 2: Mengubah href="#" menjadi route yang benar -->
    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Tambah Category</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Category</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop Data Category --}}
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <!-- PERBAIKAN 3: Menambahkan konfirmasi sebelum menghapus data -->
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                            style="display: inline-block;"
                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Data category tidak tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection