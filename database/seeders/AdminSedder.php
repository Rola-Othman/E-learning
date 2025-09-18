<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSedder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create(
        [
            'name'=>'Admin',
            'email'=>'admin@gmail.com',
            'password'=> bcrypt('12345678'),
        ]);// انشاء مسؤول افتراضي
    }
}
