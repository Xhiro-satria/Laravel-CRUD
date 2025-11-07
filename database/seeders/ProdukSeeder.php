<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //menambah data
        DB::table('tb_produk')->insert([[
            'nama_produk' => 'samsung',
            'harga' => '24000',
            'deskripsi' => 'ini data dummy',
            'kategori_id' => '2',
            'created_at' => now(),
            'updated_at' => now()
        ],
    [
            'nama_produk' => 'lenovo',
            'harga' => '45000',
            'deskripsi' => 'ini data dummy',
            'kategori_id' => '3',
            'created_at' => now(),
            'updated_at' => now()
        ]]);
    }
}
