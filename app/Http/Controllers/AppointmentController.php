<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Owner;
use App\Models\PetType;
use App\Models\Veterinarian;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'doctor' => ['required', 'string', 'max:120'],
            'owner' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:30'],
            'petType' => ['required', 'in:cat,dog,rabbit,exotic'],
            'appointmentTime' => ['required', 'date', 'after:now'],
        ], [
            'owner.required' => 'Nama pemilik wajib diisi.',
            'contact.required' => 'Nomor WhatsApp wajib diisi.',
            'appointmentTime.required' => 'Waktu konsultasi wajib diisi.',
            'appointmentTime.after' => 'Waktu konsultasi harus di masa depan.',
        ]);

        $appointment = DB::transaction(function () use ($data) {
            $owner = Owner::updateOrCreate(
                ['phone' => $data['contact']],
                ['name' => $data['owner']]
            );
            $petType = PetType::where('code', $data['petType'])->firstOrFail();
            $vet = Veterinarian::firstOrCreate(['name' => $data['doctor']]);

            return Appointment::create([
                'owner_id' => $owner->owner_id,
                'pet_type_id' => $petType->pet_type_id,
                'veterinarian_id' => $vet->veterinarian_id,
                'appointment_time' => date('Y-m-d H:i:s', strtotime($data['appointmentTime'])),
                'status' => 'pending',
            ]);
        });

        return response()->json([
            'message' => 'Permintaan jadwal diterima (nomor #' . $appointment->appointment_id . '). Tim PawVibe akan menghubungi Anda.',
        ], 201);
    }
}
