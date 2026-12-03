@extends('layouts.master')

@section('content')
<h1>Detail Produk</h1>
<hr>
<div class="card">
    <div class="card-header">
        Detail Produk
    </div>
    <div class="card-body">
        <p class="card-text"><strong>Nama Produk :</strong> {{ $data_produk->name_product }}</p>
        <p class="card-text"><strong>Stok Produk :</strong> {{ $data_produk->stock_product }}</p>
        <p class="card-text"><strong>Harga Produk :</strong> Rp. {{ number_format($data_produk->price_product, 0, ',', '.') }}</p>
        <p class="card-text"><strong>Deskripsi :</strong> {{ $data_produk->desc_product }}</p>
        <p class="card-text"><strong>Kategori :</strong> {{ $data_produk->id_category }}</p>
        <a href="/product" class="btn btn-primary">Kembali ke Produk</a>
    </div>
</div>
@endsection
