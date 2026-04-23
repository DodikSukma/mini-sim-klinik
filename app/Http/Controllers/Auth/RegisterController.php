<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * RegisterController - hanya membuka pendaftaran untuk role `pasien`.
 * Admin, dokter, dan apoteker dibuat lewat seeder / admin panel.
 */
class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('pages.auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:6|confirmed',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'nullable|date|before_or_equal:today',
            'no_telp'       => 'nullable|string|max:20',
            'alamat'        => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => $data['password'],
                'role'     => 'pasien',
            ]);

            Pasien::create([
                'user_id'       => $user->id,
                'nama'          => $data['name'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'alamat'        => $data['alamat'] ?? null,
                'no_telp'       => $data['no_telp'] ?? null,
            ]);

            DB::commit();

            Auth::login($user);

            return redirect()->route('pasien.dashboard')
                ->with('success', 'Pendaftaran berhasil. Selamat datang di SIM Klinik!');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Pendaftaran gagal: ' . $e->getMessage());
        }
    }
}
