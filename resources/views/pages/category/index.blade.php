@extends('layouts.master')

@section('content')
<h1>Daftar Kategori Produk</h1>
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
                </tr>
            </thead>
            <tbody>
                @forelse ($data_category as $item)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $item->category_name }}</td>
                    <td>{{ $item->description ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">Data kategori belum tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
