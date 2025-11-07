@extends('layouts.master')

@section('konten')
    <h1>update data produk</h1>
    <div class="card">
        <div class="card-header">edit data</div>
        <div class="card-body">
            <form action="/contact/{{$data->id_produk}}" method="POST">
            @method('PUT')
            @csrf 
                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Nama Produk: </label>
                            <input type="text" class="form-control" name="nama_produk" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{$data->nama_produk}}">
                            @error('nama_produk')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Harga</label>
                            <input type="number" class="form-control" name="harga" id="exampleInputPassword1" value="{{$data->harga}}">
                            @error('harga')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" name="deskripsi" placeholder="Leave a comment here" id="floatingTextarea" >{{$data->deskripsi}}</textarea>
                                <label for="floatingTextarea">deskripsi</label>
                            </div>
                            @error('harga')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="col-sm-12 mt-3">
                            <button type="submit" class="btn btn-primary">edit</button>
                        </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection