<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\produk;

class ContactController extends Controller
{
    public function index(Request $request){
        $data_toko = [
            'namaToko' => 'saiber mobile',
            'alamat' => 'jakal',
            'type' => 'ruko'
        ];

        $search = $request -> keyword;

        $data_produk = produk::when($search, function ($query, $search){
            return $query->where('nama_produk', 'like', "%{$search}%")
            -> orWhere('deskripsi', 'like', "%{$search}%");
        })->get(); //ambil semua data di table produk
        //dd($data);
        return view('pages.produk.show',[
            'data_toko' => $data_toko,
            'data_produk' => $data_produk
        ]);
    }
    public function create(){
        return view('pages.produk.add');
    }
    public function store(Request  $request){
        //validasi
       $request->validate([
            'nama_produk'=>'required|min:4|max:12', //wajib diisi
            'harga'=>'required',
            'deskripsi'=>'required'
       ],[
            'nama_produk.min' => 'nama produk min 4 karakter',
            'nama_produk.max' => 'nama produk max 12 karakter',
            'nama_produk.required' => 'nama produk wajib diisi',
            'harga.required' => 'harga wajib diisi',
            'deskripsi.required' => 'deskripsi wajib diisi'
       ]);

       //menambahkan data ke table produk
       produk::create([
        'nama_produk'=> $request -> nama_produk,
        'harga' => $request -> harga,
        'deskripsi' => $request-> deskripsi,
        'kategori_id' => '1' 
       ]);

       //kembali ke contact
       return redirect('/contact')->with('messages','success');
    }

    public function show($id){
        //query
        $data = produk::findOrFail($id);

        //query builder
        //DB::table('tb_produk')->where('id_produk', $id)->firstOrFail();

        return view('pages.produk.detail', [
            'produk'=> $data
        ]);
    }

    public function edit($id){
        //memgambil 1 data spesifik dari parameter
        $data = produk::findOrFail($id);

        return view('pages.produk.edit', [
            'data' => $data,
        ]);
    }

    public function update($id, Request $request){
        $request->validate([
            'nama_produk'=>'required|min:4|max:12', //wajib diisi
            'harga'=>'required',
            'deskripsi'=>'required'
       ],[
            'nama_produk.min' => 'nama produk min 4 karakter',
            'nama_produk.max' => 'nama produk max 12 karakter',
            'nama_produk.required' => 'nama produk wajib diisi',
            'harga.required' => 'harga wajib diisi',
            'deskripsi.required' => 'deskripsi wajib diisi'
       ]);

       //menambahkan data ke table produk
       produk::create([
        'nama_produk'=> $request -> nama_produk,
        'harga' => $request -> harga,
        'deskripsi' => $request-> deskripsi,
        'kategori_id' => '1' 
       ]);

       //query simpan data yg tlah update
       produk::where('id_produk', $id)-> update([
            'nama_produk' =>$request ->nama_produk,
            'harga' =>$request ->harga,
            'deskripsi' => $request -> deskripsi
       ]);

       return redirect('contact')-> with('messages', 'data berhasil di edit');
    }

    public function destroy($id){
        //menghapus data di database
        produk::findOrFail($id)->delete();
        return redirect('/contact')->with('messages', 'data berhasil dihapus');
    }
}
