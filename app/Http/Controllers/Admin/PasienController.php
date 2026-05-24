<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PasienController (Admin) - master data pasien.
 * Admin bisa lihat seluruh profil pasien (Pasien model), berbeda dari
 * UserController yang hanya mengelola akun user (User model).
 */
class PasienController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');

        $pasiens = Pasien::with('user')
            ->when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_telp', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->paginate(50)
            ->withQueryString();

        return view('pages.admin.pasien.index', compact('pasiens', 'search'));
    }
}
