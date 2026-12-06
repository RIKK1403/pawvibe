<?php

namespace Database\Seeders;

use App\Models\ConsultationTopic;
use App\Models\PetType;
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

        foreach (['Drh. Sarah Amanda', 'Drh. Kevin Prasetyo', 'Drh. Nurul Aulia'] as $name) {
            Veterinarian::firstOrCreate(['name' => $name]);
        }
    }
}
