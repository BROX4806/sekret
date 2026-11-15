<?php

namespace App\Http\Controllers;

use App\Models\BookingLetter;
use App\Models\InventoryTransaction as Trx;
use App\Models\Item;
use App\Models\Room;

class DashboardController extends Controller
{
    public function index()
    {
        $u = auth()->user();
        $sum = fn (string $tipe) => (int) Trx::where('tipe', $tipe)->sum('jumlah');
        $dipinjam = max(0, $sum('keluar') - $sum('kembali'));
        $base = [
            'totalJenis' => Item::count(),
            'totalAset'  => (int) Item::sum('stok') + $dipinjam,
            'dipinjam'   => $dipinjam,
            'hilang'     => $sum('hilang'),
        ];

        $jadwal = BookingLetter::with('room')->where('status', 'disetujui')
            ->whereDate('tanggal', today())->orderBy('jam_mulai')->get();

        if ($u->role === 'pengurus') {
            $now = now()->format('H:i');

            $ruangan = Room::orderBy('nama')->get()->map(function ($r) use ($jadwal, $now) {
                $b = $jadwal->where('room_id', $r->id);
                $aktif = $b->first(fn ($x) => substr($x->jam_mulai, 0, 5) <= $now && $now < substr($x->jam_selesai, 0, 5));
                $nanti = $b->first(fn ($x) => substr($x->jam_mulai, 0, 5) > $now);
                $x = $aktif ?? $nanti;

                return [
                    'nama'      => $r->nama,
                    'kapasitas' => $r->kapasitas,
                    'status'    => $aktif ? 'aktif' : ($nanti ? 'akan' : 'kosong'),
                    'kegiatan'  => $x?->kegiatan,
                    'jam'       => $x ? substr($x->jam_mulai, 0, 5) . '–' . substr($x->jam_selesai, 0, 5) : null,
                ];
            });

            return view('dashboard_pengurus', $base + [
                'menunggu' => BookingLetter::where('status', 'diajukan')->count(),
                'antrean'  => BookingLetter::with(['room', 'user'])->where('status', 'diajukan')->latest()->limit(5)->get(),
                'ruangan'  => $ruangan,
            ]);
        }

        $ruangTotal = Room::count();

        return view('dashboard', $base + [
            'ruangTotal'    => $ruangTotal,
            'ruangReady'    => max(0, $ruangTotal - $jadwal->pluck('room_id')->unique()->count()),
            'suratAktif'    => BookingLetter::where('user_id', $u->id)->where('status', 'diajukan')->count(),
            'terbaru'       => BookingLetter::with(['room', 'user'])->where('user_id', $u->id)->latest()->limit(5)->get(),
            'jadwalHariIni' => $jadwal,
        ]);
    }
}
