<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Conversation;
use App\Models\User;
use App\Models\Veterinarian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin', [
            'stats' => [
                'users' => User::where('role', User::ROLE_USER)->count(),
                'dokter' => User::where('role', User::ROLE_DOKTER)->count(),
                'conversations' => Conversation::count(),
                'appointments' => Appointment::count(),
            ],
            'users' => User::orderBy('role')->orderBy('name')->get(),
            'appointments' => Appointment::with(['owner', 'veterinarian', 'petType'])
                ->latest('appointment_id')
                ->limit(100)
                ->get(),
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(User::ROLES)],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = User::create($data);
        $this->syncVeterinarian($user);

        return back()->with('status', 'Akun ' . $user->name . ' (' . $user->roleLabel() . ') berhasil dibuat.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['role' => 'Anda tidak dapat mengubah peran akun Anda sendiri.']);
        }

        $data = $request->validate(['role' => ['required', Rule::in(User::ROLES)]]);
        $user->update(['role' => $data['role']]);
        $this->syncVeterinarian($user);

        return back()->with('status', 'Peran ' . $user->name . ' diubah menjadi ' . $user->roleLabel() . '.');
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'completed', 'cancelled'])],
        ]);
        $appointment->update($data);

        return back()->with('status', 'Status janji temu #' . $appointment->appointment_id . ' diperbarui.');
    }

    /** Dokter baru otomatis masuk ke tabel veterinarians agar bisa dipilih di form jadwal. */
    private function syncVeterinarian(User $user): void
    {
        if ($user->isDokter()) {
            Veterinarian::firstOrCreate(['name' => $user->name]);
        }
    }
}
