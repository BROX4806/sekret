<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    private function pengurusOnly(): void
    {
        abort_unless(auth()->user()->role === 'pengurus', 403, 'Hanya pengurus sekretariat.');
    }

    private function data(): array
    {
        $items = Item::orderBy('nama')->get();

        $pinjam = InventoryTransaction::selectRaw(
            "item_id, SUM(CASE WHEN tipe = 'keluar' THEN jumlah WHEN tipe = 'kembali' THEN -jumlah ELSE 0 END) AS n"
        )->groupBy('item_id')->pluck('n', 'item_id')->map(fn ($n) => max(0, (int) $n));

        $hilang   = (int) InventoryTransaction::where('tipe', 'hilang')->sum('jumlah');
        $dipinjam = (int) $pinjam->sum();
        $tersedia = (int) $items->sum('stok');

        return [
            'items'       => $items,
            'pinjam'      => $pinjam,
            'tersedia'    => $tersedia,
            'dipinjam'    => $dipinjam,
            'totalAset'   => $tersedia + $dipinjam,
            'rusakHilang' => (int) $items->where('kondisi', '!=', 'baik')->sum('stok') + $hilang,
        ];
    }

    public function index()
    {
        return view('inventaris', $this->data());
    }

    public function pdf()
    {
        $this->pengurusOnly();

        return Pdf::loadView('laporan_inventaris', $this->data())->download('laporan-inventaris.pdf');
    }

    public function store(Request $r)
    {
        $this->pengurusOnly();
        Item::create($r->validate([
            'kode'     => 'required|string|max:30|unique:items,kode',
            'nama'     => 'required|string|max:120',
            'kategori' => 'required|string|max:60',
            'stok'     => 'required|integer|min:0',
            'kondisi'  => 'required|in:baik,rusak ringan,rusak berat',
            'lokasi'   => 'nullable|string|max:100',
        ]));

        return back()->with('ok', 'Barang ditambahkan.');
    }

    public function update(Request $r, Item $item)
    {
        $this->pengurusOnly();
        $item->update($r->validate([
            'kondisi' => 'required|in:baik,rusak ringan,rusak berat',
            'lokasi'  => 'nullable|string|max:100',
        ]));

        return back()->with('ok', 'Barang diperbarui.');
    }

    public function destroy(Item $item)
    {
        $this->pengurusOnly();
        $item->delete();

        return back()->with('ok', 'Barang dihapus.');
    }

    public function log()
    {
        return view('log_transaksi', [
            'items' => Item::orderBy('nama')->get(),
            'logs'  => InventoryTransaction::with(['item', 'user'])->latest('tanggal')->latest('id')->limit(50)->get(),
        ]);
    }

    public function storeLog(Request $r)
    {
        $this->pengurusOnly();
        $d = $r->validate([
            'item_id'    => 'required|exists:items,id',
            'tipe'       => 'required|in:masuk,keluar,kembali,hilang',
            'jumlah'     => 'required|integer|min:1',
            'tanggal'    => 'required|date',
            'peminjam'   => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($d) {
                $item = Item::lockForUpdate()->findOrFail($d['item_id']);
                $tambah = in_array($d['tipe'], ['masuk', 'kembali']);

                if (! $tambah && $d['jumlah'] > $item->stok) {
                    throw new \RuntimeException("Stok {$item->nama} hanya {$item->stok}.");
                }

                $tambah ? $item->increment('stok', $d['jumlah']) : $item->decrement('stok', $d['jumlah']);
                InventoryTransaction::create($d + ['user_id' => auth()->id()]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['jumlah' => $e->getMessage()]);
        }

        return back()->with('ok', 'Transaksi dicatat dan stok diperbarui.');
    }
}
