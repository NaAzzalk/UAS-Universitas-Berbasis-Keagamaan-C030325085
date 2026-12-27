<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seluruh seeder data awal Portal Resmi Universitas Islam Al-Hikmah.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SiteSettingSeeder::class,
            HeroSlideSeeder::class,
            LeaderMessageSeeder::class,
            AgendaSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            VisionMissionSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            TestimonialSeeder::class,
            SystemLinkSeeder::class,
        ]);
    }
}
