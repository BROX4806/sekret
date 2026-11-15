<?php

namespace App\Http\Controllers;

use App\Models\BookingLetter;

class ApprovalController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'pengurus', 403, 'Hanya pengurus sekretariat.');

        $tab  = in_array(request('tab'), ['diajukan', 'disetujui', 'ditolak']) ? request('tab') : 'diajukan';
        $cari = trim((string) request('q'));

        $surat = BookingLetter::with(['room', 'user', 'pemutus'])
            ->where('status', $tab)
            ->when($cari, fn ($q) => $q->where(function ($w) use ($cari) {
                $w->where('nomor_surat', 'like', "%{$cari}%")
                  ->orWhere('kegiatan', 'like', "%{$cari}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"));
            }))
            ->latest()->get();

        return view('persetujuan', [
            'tab'     => $tab,
            'cari'    => $cari,
            'surat'   => $surat,
            'hitung'  => BookingLetter::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'riwayat' => BookingLetter::with(['room', 'pemutus'])->whereIn('status', ['disetujui', 'ditolak'])
                            ->orderByDesc('diputuskan_pada')->limit(6)->get(),
        ]);
    }
}
