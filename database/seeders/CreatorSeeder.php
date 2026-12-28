<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * [Modul 5 - RBAC] Membuat akun dengan role 'creator' melalui seeder,
     * karena registrasi publik hanya menghasilkan role default 'user'.
     */
    public function run(): void
    {
        $creator = User::firstOrCreate(
            ['email' => 'creator@flipplay.local'],
            [
                'name'     => 'FlipPlay Creator',
                'password' => Hash::make('password123'),
            ]
        );

        // Set role secara eksplisit (karena 'role' tidak ada di $fillable)
        if ($creator->role !== 'creator') {
            $creator->role = 'creator';
            $creator->save();
        }
    }
}
