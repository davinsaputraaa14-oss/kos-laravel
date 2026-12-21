<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfilRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('profil.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfilRequest $request)
    {
        $request->user()->update($request->validated());

        return redirect()->route('profil.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        if (!Hash::check($data['password_lama'], $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->password = $data['password'];
        $user->save();

        $request->session()->regenerate();

        return redirect()->route('profil.edit')->with('success', 'Password berhasil diubah.');
    }
}
