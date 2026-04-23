<?php

namespace App\Http\Controllers;

/**
 * HomeController - landing page publik SIM Klinik.
 * Jika user sudah login, redirect ke dashboard sesuai role.
 */
class HomeController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            return match (auth()->user()->role) {
                'admin'    => redirect()->route('admin.dashboard'),
                'dokter'   => redirect()->route('dokter.dashboard'),
                'apoteker' => redirect()->route('apoteker.dashboard'),
                'pasien'   => redirect()->route('pasien.dashboard'),
                default    => redirect()->route('login'),
            };
        }

        return view('pages.home.index');
    }
}
