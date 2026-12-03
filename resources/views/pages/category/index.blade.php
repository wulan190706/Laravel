@extends('layouts.master')

@section('content')
<h1>Daftar Kategori</h1>
<hr>
<div class="card">
    <div class="card-header">
        Kategori Kami
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data_category as $item)
                <tr>
                    <th scope="row">{{ ($data_category->perPage() * ($data_category->currentPage() - 1)) + $loop->iteration }}</th>
                    <td>{{ $item->category_name }}</td>
                    <td>{{ $item->description ?? '-' }}</td>
                    <td>
                        <button type="button" class="btn btn-warning">Edit</button>
                        <button type="button" class="btn btn-danger">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Data kategori belum tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <p class="mb-1">Halaman : {{ $data_category->currentPage() }}</p>
        <p class="mb-1">Jumlah Data : {{ $data_category->total() }}</p>
        <p class="mb-1">Data Per Halaman : {{ $data_category->perPage() }}</p>
        <div class="mt-2">
            {{ $data_category->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
