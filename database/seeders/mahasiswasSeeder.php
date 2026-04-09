<?php

namespace Database\Seeders;
// use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// use Illuminate\Support\Facades\DB;
class mahasiswasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
            'username'=>'Dragon of Dojima',
            'first_name'=>'Kazuma',
            'last_name'=>'Kiryu',
            'email'=>'Kazzchan@gmail.com',
            'email_verified_at' => now(),
            'password'=>Hash::make('12345678'),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
