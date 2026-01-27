<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Building;
use App\Models\DeviceType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default users
        User::create([
            'name' => 'مدير النظام',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'موظف الدعم 1',
            'username' => 'user1',
            'password' => Hash::make('user123'),
            'role' => 'support',
        ]);

        User::create([
            'name' => 'موظف الدعم 2',
            'username' => 'user2',
            'password' => Hash::make('user123'),
            'role' => 'support',
        ]);

        // Create default buildings
        $buildings = [
            'المبني الرئيسي',
            'المبني الإداري',
            'مبني الخدمات',
            'المبني الجديد',
            'مبني الإنتاج',
        ];

        foreach ($buildings as $building) {
            Building::create(['name' => $building]);
        }

        // Create default device types
        $deviceTypes = [
            'كمبيوتر مكتبي',
            'لاب توب',
            'طابعة',
            'سكانر',
            'هاتف IP',
            'جهاز آخر',
        ];

        foreach ($deviceTypes as $type) {
            DeviceType::create(['name' => $type]);
        }
    }
}
