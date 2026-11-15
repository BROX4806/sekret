<?php

namespace App\Http\Controllers;

use App\Models\BookingLetter;
use App\Models\Room;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LetterController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $q = BookingLetter::with(['room', 'user'])->latest();

        if ($user->role !== 'pengurus') {
            $q->where('user_id', $user->id);
        }

        return view('peminjaman_ruangan', [
            'letters' => $q->get(),
            'rooms'   => Room::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $r)
    {
        abort_unless(auth()->user()->role !== 'pengurus', 403, 'Pengurus tidak mengajukan surat.');

        $d = $r->validate([
            'room_id'        => 'required|exists:rooms,id',
            'kegiatan'       => 'required|string|max:150',
            'tanggal'        => 'required|date|after_or_equal:today',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
            'jumlah_peserta' => 'required|integer|min:1',
            'keterangan'     => 'nullable|string|max:255',
        ]);

        $room = Room::findOrFail($d['room_id']);

        if ($d['jumlah_peserta'] > $room->kapasitas) {
            return back()->withInput()->withErrors([
                'jumlah_peserta' => "Kapasitas {$room->nama} hanya {$room->kapasitas} orang.",
            ]);
        }

        $l = BookingLetter::create($d + ['user_id' => auth()->id(), 'status' => 'diajukan']);

        $bulan = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][now()->month - 1];
        $l->update(['nomor_surat' => sprintf('%03d/SEK/%s/%d', $l->id, $bulan, now()->year)]);

        return back()->with('ok', "Surat {$l->nomor_surat} diajukan.");
    }

    public function status(Request $r, BookingLetter $letter)
    {
        abort_unless(auth()->user()->role === 'pengurus', 403, 'Hanya pengurus sekretariat.');

        $d = $r->validate([
            'status'  => 'required|in:disetujui,ditolak',
            'catatan' => 'required_if:status,ditolak|nullable|string|max:255',
        ]);

        if ($letter->status !== 'diajukan') {
            return back()->withErrors(['status' => 'Surat ini sudah diputuskan sebelumnya.']);
        }

        if ($d['status'] === 'disetujui') {
            $bentrok = BookingLetter::where('id', '!=', $letter->id)
                ->where('room_id', $letter->room_id)
                ->where('tanggal', $letter->tanggal->toDateString())
                ->where('status', 'disetujui')
                ->where('jam_mulai', '<', $letter->jam_selesai)
                ->where('jam_selesai', '>', $letter->jam_mulai)
                ->exists();

            if ($bentrok) {
                return back()->withErrors(['status' => 'Jadwal bentrok dengan booking lain yang sudah disetujui.']);
            }
        }

        $letter->update($d + [
            'diputuskan_oleh' => auth()->id(),
            'diputuskan_pada' => now(),
            'kode_validasi'   => $d['status'] === 'disetujui' ? strtoupper(Str::random(10)) : null,
        ]);

        return back()->with('ok', "Surat {$letter->nomor_surat} {$d['status']}.");
    }

    public function pdf(BookingLetter $letter)
    {
        $user = auth()->user();

        abort_unless($user->role === 'pengurus' || $letter->user_id === $user->id, 403);
        abort_unless($letter->status === 'disetujui', 403, 'Surat belum disetujui.');

        $name = 'surat-' . str_replace('/', '-', $letter->nomor_surat) . '.pdf';

        return Pdf::loadView('surat_pdf', ['l' => $letter->load(['room', 'user'])])->download($name);
    }
}
