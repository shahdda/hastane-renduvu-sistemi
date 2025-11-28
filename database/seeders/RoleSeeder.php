<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['admin', 'doktor', 'hasta'];

        // Clean up older English role names if they exist.
        Role::whereIn('name', ['doctor', 'patient'])->delete();

        foreach ($roles as $roleName) {
            Role::firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web']
            );
        }

        $defaultUsers = [
            [
                'name' => 'Sistem Yöneticisi',
                'email' => 'admin@example.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Dr. Can Kaya',
                'email' => 'doktor@example.com',
                'role' => 'doktor',
            ],
            [
                'name' => 'Mehmet Yılmaz',
                'email' => 'hasta@example.com',
                'role' => 'hasta',
            ],
        ];

        foreach ($defaultUsers as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                ]
            );

            $user->syncRoles([$userData['role']]);

            if ($userData['role'] === 'doktor') {
                Doctor::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'ad' => 'Can',
                        'soyad' => 'Kaya',
                        'email' => $user->email,
                        'telefon' => '+90 555 111 22 33',
                        'uzmanlik' => 'Kardiyoloji',
                    ]
                );
            }

            if ($userData['role'] === 'hasta') {
                Patient::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'ad' => 'Mehmet',
                        'soyad' => 'Demir',
                        'email' => $user->email,
                        'telefon' => '+90 555 333 44 55',
                        'tc_kimlik_no' => '12345678901',
                        'cinsiyet' => 'Erkek',
                    ]
                );
            }
        }
    }
}
