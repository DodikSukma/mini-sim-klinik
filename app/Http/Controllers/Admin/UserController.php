<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * UserController (Admin) - manajemen akun user (dokter, apoteker, admin, pasien).
 */
class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('role')->orderBy('name')->get();
        return view('pages.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('pages.users.form');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,dokter,apoteker,pasien',
        ]);

        User::create($data);

        return response()->json([
            'status'   => 'success',
            'message'  => 'User baru berhasil ditambahkan.',
            'redirect' => route('admin.users.index'),
        ], Response::HTTP_CREATED);
    }

    public function edit(string $id): JsonResponse
    {
        $user = User::findOrFail($id);
        return response()->json(['status' => 'success', 'data' => $user]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,dokter,apoteker,pasien',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data user berhasil diperbarui.',
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Anda tidak dapat menghapus akun sendiri.',
            ], 400);
        }

        $user->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'User berhasil dihapus.',
        ]);
    }

    public function show(string $id): View
    {
        $user = User::findOrFail($id);
        return view('pages.users.show', compact('user'));
    }
}
