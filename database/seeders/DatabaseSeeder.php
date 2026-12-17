<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SectorSeeder::class,
            CategorySeeder::class,
            ResponsibleEntitySeeder::class,
            SettingSeeder::class,
            UserSeeder::class,
            ReportSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
