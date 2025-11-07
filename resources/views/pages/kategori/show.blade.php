@extends('layouts.master')

@section('konten')
    <h1>daftar kategori</h1>
    <hr>
    <a href="/kategori/create" class="btn btn-primary mb-3">tambah</a>
    <div class="card">
        <div class="card-header">
            Tabel Kategori
        </div>
        <div class="card-body">
        <table class="table">
        <thead>
            <tr>
            <th scope="col">No</th>
            <th scope="col">Nama</th>
            <th scope="col">deskripsi</th>
            <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($kategori as $item)
            <tr>
                <th scope="row">{{$loop->iteraton}}</th>
                <td>{{$item -> nama}}</td>
                <td>{{$item -> deskripsi}}</td>
                <td>
                    <div class="btn btn-warning">Edit</div>
                    <div class="btn btn-danger">Delete</div>
                </td>
            </tr>
        @empty
        <tr>
            <td class="text-center">Data tidak ada!</td>
        </tr>
        @endforelse
        </tbody>
        </table>
        </div>
    </div>
@endsection