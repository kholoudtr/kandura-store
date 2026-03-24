<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

    $superAdmin = User::firstOrCreate([
        'name' => 'Super Admin',
        'email' => 'superadmin@example.com',
        'password' => bcrypt('123456'),
        'phone' => '0988290198',
        'is_active' => 1
    ]);

    $superAdmin->assignRole('super_admin');
    }
    }

