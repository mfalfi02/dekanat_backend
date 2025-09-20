<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('mahasiswas')->insert([
            [
                'name' => 'Ahmad Rizki Pratama',
                'email' => 'ahmad.untan.ac.id',
                'password' => Hash::make('password'),
                'nim' => '123456789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Doni Pratama',
                'email' => 'doni.pratama@mhs.ac.id',
                'password' => Hash::make('password'),
                'nim' => '123456790',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sari Indah Permata',
                'email' => 'sari.indah@mhs.ac.id',
                'password' => Hash::make('password'),
                'nim' => '123456791',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
