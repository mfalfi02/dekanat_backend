<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DosenDekanatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('dosen_dekanats')->insert([
            [
                'name' => 'Prof. Dr. Sutrisno, M.Si.',
                'email' => 'sutrisno.dekan@unwidha.ac.id',
                'password' => Hash::make('password'),
                'position' => 'Dekan',
                'room' => 'Ruang Dekan',
                'is_available' => true,
                'contact_number' => '0561-123456',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Sri Wahyuni, M.Pd.',
                'email' => 'sriwahyuni.wd1@unwidha.ac.id',
                'password' => Hash::make('password'),
                'position' => 'Wakil Dekan I',
                'room' => 'Ruang WD I',
                'is_available' => false,
                'contact_number' => '0561-234567',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Ahmad Rahman, M.T.',
                'email' => 'ahmadrahman.wd2@unwidha.ac.id',
                'password' => Hash::make('password'),
                'position' => 'Wakil Dekan II',
                'room' => 'Ruang WD II',
                'is_available' => true,
                'contact_number' => '0561-345678',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dra. Maria Sari, M.M.',
                'email' => 'mariasari.wd3@unwidha.ac.id',
                'password' => Hash::make('password'),
                'position' => 'Wakil Dekan III',
                'room' => 'Ruang WD III',
                'is_available' => false,
                'contact_number' => '0561-456789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Prof. Budi Santoso, S.E., M.Ak.',
                'email' => 'budi.tu@unwidha.ac.id',
                'password' => Hash::make('password'),
                'position' => 'Kepala Tata Usaha',
                'room' => 'Ruang TU',
                'is_available' => true,
                'contact_number' => '0561-567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Drs. Hendri Pratama, M.Pd.',
                'email' => 'hendri.sekretaris@unwidha.ac.id',
                'password' => Hash::make('password'),
                'position' => 'Sekretaris Dekanat',
                'room' => 'Ruang Sekretaris',
                'is_available' => false,
                'contact_number' => '0561-678901',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
