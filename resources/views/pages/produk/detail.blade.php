@extends('layouts.master')

@section('konten')
    <h1>Detail Produk</h1>
        
    <div class="card">
        <div class="header">
            <h6>detail produk</h6>
        </div>

        <div class="card-body">
            <img src="https://placehold.co/600x400" class="img-fluid" alt="...">
            <p>Nama Produk: {{$produk->nama_produk}}</p>
            <p>Harga: Rp.{{$produk->harga}}</p>
            <p>Deskripsi: {{$produk->deskripsi}}</p>
            <p>Kategori: elektronik</p>
            <p>Stok: 3</p>
            <a href="/contact" type="button" class="btn btn-primary">kembali ke produk</a>
        </div>
    </div>
@endsection

