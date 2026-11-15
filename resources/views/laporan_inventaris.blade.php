<!doctype html>
<html lang="id"><head><meta charset="utf-8">
<style>
body{font-family:DejaVu Sans,sans-serif;font-size:10pt}
h2{margin:0}.sub{color:#555;margin-bottom:12px}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #999;padding:4px 6px;text-align:left}
th{background:#eee}
</style></head><body>
<h2>Laporan Inventaris Sekretariat</h2>
<div class="sub">Dicetak {{ now()->format('d/m/Y H:i') }} · Total aset {{ $totalAset }} unit · Tersedia {{ $tersedia }} · Dipinjam {{ $dipinjam }}</div>
<table>
<thead><tr><th>Kode</th><th>Nama barang</th><th>Kategori</th><th>Tersedia</th><th>Dipinjam</th><th>Kondisi</th><th>Lokasi</th></tr></thead>
<tbody>
@foreach($items as $i)
<tr><td>{{ $i->kode }}</td><td>{{ $i->nama }}</td><td>{{ $i->kategori }}</td><td>{{ $i->stok }}</td><td>{{ $pinjam[$i->id] ?? 0 }}</td><td>{{ $i->kondisi }}</td><td>{{ $i->lokasi }}</td></tr>
@endforeach
</tbody></table>
</body></html>
