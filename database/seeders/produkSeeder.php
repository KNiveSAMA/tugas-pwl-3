<?php

namespace Database\Seeders;
// use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class produkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            'nama_Produk' => 'knuckle',
            'harga'=>300000,
            'supplier_id'=>1
        ]);

        DB::table('products')->insert([
            'nama_Produk' => 'Oni Knife',
            'harga'=>750000,
            'supplier_id'=>2
        ]);
        //
    }
}
