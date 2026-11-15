<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $members = auth()->user()->role === 'pengurus' ? User::orderBy('name')->get() : collect();
        return view('profil_pengguna', compact('members'));
    }

    public function update(Request $r)
    {
        $user = auth()->user();

        $d = $r->validate([
            'name'     => 'required|string|max:100',
            'nim'      => 'nullable|string|max:30',
            'jabatan'  => 'nullable|string|max:60',
            'no_hp'    => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($d['foto']);
        if (empty($d['password'])) {
            unset($d['password']);
        }

        if ($r->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $d['foto'] = $r->file('foto')->store('foto', 'public');
        } elseif ($r->boolean('hapus_foto') && $user->foto) {
            Storage::disk('public')->delete($user->foto);
            $d['foto'] = null;
        }

        $user->forceFill($d)->save();

        return back()->with('ok', 'Profil disimpan.');
    }

    public function storeMember(Request $r)
    {
        abort_unless(auth()->user()->role === 'pengurus', 403);
        User::forceCreate($r->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role'     => 'required|in:pengurus,anggota',
            'nim'      => 'nullable|string|max:30',
            'jabatan'  => 'nullable|string|max:60',
        ]));

        return back()->with('ok', 'Anggota ditambahkan.');
    }

    public function destroyMember(User $user)
    {
        abort_unless(auth()->user()->role === 'pengurus', 403);
        if ($user->id === auth()->id()) {
            return back()->withErrors(['name' => 'Akun yang sedang dipakai tidak bisa dihapus.']);
        }
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }
        $user->delete();

        return back()->with('ok', 'Anggota dihapus.');
    }
}
