<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminSedder::class); // استدعاء Seeder المسؤولين
        $this->call(UserSeeder::class); // استدعاء Seeder المستخدمين
        $this->call(SettingSeeder::class);;
    }
}
