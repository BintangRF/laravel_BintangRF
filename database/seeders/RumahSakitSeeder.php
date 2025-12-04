<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RumahSakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rumah_sakits')->insert([
            [
                'nama' => 'RS Sehat',
                'alamat' => 'Jl. Sehat No 1',
                'email' => 'rs@sehat.com',
                'telepon' => '08123456789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'RS Maju',
                'alamat' => 'Jl. Maju No 2',
                'email' => 'rs@maju.com',
                'telepon' => '08198765432',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
