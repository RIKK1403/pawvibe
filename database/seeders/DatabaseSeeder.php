<?php

namespace Database\Seeders;

use App\Models\ConsultationTopic;
use App\Models\PetType;
use App\Models\User;
use App\Models\Veterinarian;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['cat', 'Kucing'],
            ['dog', 'Anjing'],
            ['rabbit', 'Kelinci'],
            ['exotic', 'Hewan eksotis & burung'],
        ] as [$code, $name]) {
            PetType::firstOrCreate(['code' => $code], ['name' => $name]);
        }

        foreach ([
            ['general', 'Pemeriksaan Umum & Flu'],
            ['nutrition', 'Nutrisi, Berat & Diet'],
            ['dermatology', 'Dermatologi & Masalah Kulit'],
            ['behavior', 'Perilaku & Gejala Stres'],
            ['digestive', 'Pencernaan & Muntah/Diare'],
        ] as [$code, $name]) {
            ConsultationTopic::firstOrCreate(['code' => $code], ['name' => $name]);
        }

        // Akun contoh — kata sandi "password". GANTI sebelum dipakai di server sungguhan.
        $accounts = [
            ['Admin PawVibe', 'admin@pawvibe.test', User::ROLE_ADMIN],
            ['Drh. Sarah Amanda', 'sarah@pawvibe.test', User::ROLE_DOKTER],
            ['Drh. Kevin Prasetyo', 'kevin@pawvibe.test', User::ROLE_DOKTER],
            ['Drh. Nurul Aulia', 'nurul@pawvibe.test', User::ROLE_DOKTER],
            ['Annisa Rahmawati', 'user@pawvibe.test', User::ROLE_USER],
        ];
        foreach ($accounts as [$name, $email, $role]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password', 'role' => $role]
            );
            if ($user->isDokter()) {
                Veterinarian::firstOrCreate(['name' => $user->name]);
            }
        }
    }
}
