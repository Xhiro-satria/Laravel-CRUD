@extends('layouts.master')

@section('konten')
    <h1>contact</h1>
    <a href="/contact/create"><button type="button" class="btn btn-primary mb-3">tambah data</button></a>
    
    <div class="alert alert-primary">
      <b>nama toko: </b> {{$data_toko['namaToko']}}
      <br>
      <b>alamat: </b> {{$data_toko['alamat']}}
      <br>
      <b>tipe toko</b> {{$data_toko['type']}}
    </div>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            daftar produk
            <div class="d-flex gap-2">
              @if(Request()-> keyword != '')
              <a href="/contact" class="btn btn-primary">Reset</a>
              @endif
              <form class="input-group mb-3" style="width: 350px">
                <input type="text" class="form-control" name="keyword" placeholder="Search in here" aria-label="Recipient's username" aria-describedby="button-addon2">
                <button class="btn btn-primary" type="submit" id="button-addon2">Search</button>
              </form>
            </div>
        </div>
    </div>

      @if(session('messages'))
          <div class="alert alert-primary">{{session('messages')}}</div>
      @endif

        <div class="card-body">
            <table class="table table-striped table-bordered">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama Produk</th>
      <th scope="col">Stok</th>
      <th scope="col">Harga</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>

  @forelse($data_produk as $item)
    <tr>
      <th scope="row">{{$loop->iteration}}</th>
      <td>{{$item->nama_produk}}</td>
      <td>{{$item->harga}}</td>
      <td>{{$item->deskripsi}}</td>
      <td>
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapus{{$item->id_produk}}">
        Delete
        </button>
        <a href="/contact/{{$item->id_produk}}/edit"class="btn btn-warning">Edit</a>
        <a href="/contact/{{$item->id_produk}}" class="btn btn-info">Detail</a>
      </td>
    </tr>
  @empty
    <tr>
      <td colspan="5" class="">Tidak ada data</td>
    </tr>
  @endforelse
      </tbody>
</table>

    @foreach ($data_produk as $item)
    <div class="modal fade" id="hapus{{$item->id_produk}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form action="/contact/{{$item->id_produk}}" method="POST" class="modal-content">
          @csrf
          @method('DELETE')
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Konfirmasi!</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            apakah anda ingin menghapus produk {{$item->nama_produk}}
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger">Yes</button>
          </div>
        </form>
      </div>
    </div>
    @endforeach
@endsection

