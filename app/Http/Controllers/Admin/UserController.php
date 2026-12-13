<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role', 'pegawai']);

        // Pencarian pengguna
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhereHas('pegawai', function ($pegawai) use ($search) {
                        $pegawai->where('nama', 'like', "%{$search}%")
                            ->orWhere('nip', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan role
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        // Filter status akun
        if ($request->filled('status_akun')) {
            $query->where('status_akun', $request->status_akun);
        }

        // Daftar pengguna
        $users = $query
            ->orderBy('username')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan
        $totalPengguna = User::count();
        $totalAdmin = User::whereHas('role', function ($q) {
            $q->where('nama_role', 'Admin');
        })->count();

        $totalPegawai = User::whereHas('role', function ($q) {
            $q->where('nama_role', 'Pegawai');
        })->count();

        $totalKepalaBalai = User::whereHas('role', function ($q) {
            $q->where('nama_role', 'Kepala Balai');
        })->count();

        $roles = Role::orderBy('nama_role')->get();

        return view('admin.pengguna.index', compact(
            'users',
            'roles',
            'totalPengguna',
            'totalAdmin',
            'totalPegawai',
            'totalKepalaBalai'
        ));
    }

public function create()
{
    $roles = Role::orderBy('nama_role')->get();

    // Hanya pegawai yang belum memiliki akun
    $pegawais = Pegawai::whereDoesntHave('user')
        ->orderBy('nama')
        ->get();

    return view('admin.pengguna.create', compact('roles', 'pegawais'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'pegawai_id' => [
            'nullable',
            'exists:pegawais,id_pegawai',
            Rule::unique('users', 'pegawai_id'),
        ],
        'role_id' => [
            'required',
            'exists:roles,id_role',
        ],
        'username' => [
            'required',
            'string',
            'max:100',
            'unique:users,username',
        ],
        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed',
        ],
        'status_akun' => [
            'required',
            'in:Aktif,Tidak Aktif',
        ],
    ], [
        'pegawai_id.unique' => 'Pegawai tersebut sudah memiliki akun.',
        'username.unique' => 'Username sudah digunakan.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);

    DB::transaction(function () use ($validated) {
        User::create($validated);
    });

    return redirect()
        ->route('admin.pengguna.index')
        ->with('success', 'Akun pengguna berhasil ditambahkan.');
}

public function edit($id)
{
    $user = User::with(['role', 'pegawai'])
        ->findOrFail($id);

    $roles = Role::orderBy('nama_role')->get();

    // Pegawai yang belum memiliki akun + pegawai yang sedang terhubung
    $pegawais = Pegawai::whereDoesntHave('user')
        ->orWhere('id_pegawai', $user->pegawai_id)
        ->orderBy('nama')
        ->get();

    return view('admin.pengguna.edit', compact(
        'user',
        'roles',
        'pegawais'
    ));
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $validated = $request->validate([
        'pegawai_id' => [
            'nullable',
            'exists:pegawais,id_pegawai',
            Rule::unique('users', 'pegawai_id')->ignore($user->id_user, 'id_user'),
        ],
        'role_id' => [
            'required',
            'exists:roles,id_role',
        ],
        'username' => [
            'required',
            'string',
            'max:100',
            Rule::unique('users', 'username')->ignore($user->id_user, 'id_user'),
        ],
        'status_akun' => [
            'required',
            'in:Aktif,Tidak Aktif',
        ],
    ], [
        'pegawai_id.unique' => 'Pegawai tersebut sudah memiliki akun.',
        'username.unique' => 'Username sudah digunakan.',
    ]);

    DB::transaction(function () use ($user, $validated) {
        $user->update($validated);
    });

    return redirect()
        ->route('admin.pengguna.index')
        ->with('success', 'Data pengguna berhasil diperbarui.');
}

public function resetPassword(Request $request, $id)
{
    $user = User::findOrFail($id);

    $validated = $request->validate([
        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed',
        ],
    ], [
        'password.required' => 'Password baru wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);

    $user->update([
        'password' => $validated['password'],
    ]);

    return redirect()
        ->route('admin.pengguna.index')
        ->with('success', 'Password pengguna berhasil direset.');
}

public function destroy($id)
{
    $user = User::findOrFail($id);

    // Mencegah Admin menghapus akun sendiri
    if ($user->id_user == request()->user()->id_user) {
        return redirect()
            ->route('admin.pengguna.index')
            ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
    }

    $user->delete();

    return redirect()
        ->route('admin.pengguna.index')
        ->with('success', 'Akun pengguna berhasil dihapus.');
}
}
