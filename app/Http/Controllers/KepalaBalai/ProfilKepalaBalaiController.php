<?php

namespace App\Http\Controllers\KepalaBalai;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfilKepalaBalaiController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $user->load('role');

        return view('kepala-balai.profil.index', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required'],
            'password' => [
                'required',
                'confirmed',
                'different:password_lama',
                Password::min(8),
            ],
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('kepala-balai.profil.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
