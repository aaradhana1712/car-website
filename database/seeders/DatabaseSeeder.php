<?php
namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CarCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'sellerType' => 'admin',
            'phone' => '+251911111111',
            'whatsapp' => '+251911111111',
            'telegram' => '@AdminUser',
        ]);

        $brands = ['Toyota', 'Hyundai', 'Mitsubishi', 'BYD', 'Volkswagen'];
        foreach ($brands as $brand) {
            Brand::create(['name' => $brand]);
        }

        $categories = ['Sedan', 'SUV', 'Pickup', 'Hatchback'];
        foreach ($categories as $category) {
            CarCategory::create(['name' => $category]);
        }
    }
}