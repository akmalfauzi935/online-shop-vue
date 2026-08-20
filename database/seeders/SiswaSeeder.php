<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        Siswa::create([
            'nama' => 'Akmal',
            'kelas' => 'XII PPLG 1',
        ]);

        Siswa::create([
            'nama' => 'Iqbal',
            'kelas' => 'XII PPLG 2',
        ]);

        Siswa::create([
            'nama' => 'Budi',
            'kelas' => 'XII PPLG 3',
        ]);
    }
}