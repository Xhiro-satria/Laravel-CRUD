<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    //inisialisasi table produk
protected $table = 'tb_produk';
    //primary key dalam table
protected $primaryKey = 'id_produk';
    //tabel yg dapat diisi
protected $guarded = ['id_produk'];
}
