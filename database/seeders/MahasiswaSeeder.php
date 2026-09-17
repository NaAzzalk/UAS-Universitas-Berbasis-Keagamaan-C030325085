<?php

/* ori
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{

    public function run(): void
    {
        //
    }
}

*/
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
class MahasiswaSeeder extends Seeder
{

public function run(): void
{
\App\Models\Mahasiswa::factory()->count(50)->create();
}

}