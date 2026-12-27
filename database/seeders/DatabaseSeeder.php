<?php


namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void {
    $this->call([
        AkademikSeeder::class,
    ]);
}
    
    
}


/*
namespace Database\Seeders;

use App\Models\User;
use App\Models\Matakuliah;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Buat 5 Dosen Dummy
        User::factory()->count(5)->create();

        // Buat 25 Mata Kuliah Dummy
        Matakuliah::factory()->count(25)->create();
    }
}
    */
