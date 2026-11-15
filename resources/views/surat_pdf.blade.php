<!doctype html>
<html lang="id"><head><meta charset="utf-8">
<style>
body{font-family:DejaVu Serif,serif;font-size:12pt;line-height:1.5;margin:20px 30px}
h2{text-align:center;margin:0}.sub{text-align:center;margin-bottom:6px}
hr{border:0;border-top:2px solid #000;margin:8px 0 18px}
td{vertical-align:top;padding:1px 6px 1px 0}
</style></head><body>
<h2>SEKRETARIAT ORGANISASI</h2>
<div class="sub">Surat Permohonan Peminjaman Ruangan</div><hr>
<table>
<tr><td>Nomor</td><td>:</td><td>{{ $l->nomor_surat }}</td></tr>
<tr><td>Perihal</td><td>:</td><td>Peminjaman {{ $l->room->nama }}</td></tr>
</table>
<p>Yth. Pengelola Ruangan,<br>{{ $l->room->lokasi }}</p>
<p>Dengan hormat, kami yang bertanda tangan di bawah ini mengajukan peminjaman ruangan dengan rincian:</p>
<table>
<tr><td>Kegiatan</td><td>:</td><td>{{ $l->kegiatan }}</td></tr>
<tr><td>Ruangan</td><td>:</td><td>{{ $l->room->nama }}</td></tr>
<tr><td>Tanggal</td><td>:</td><td>{{ $l->tanggal->translatedFormat('l, d F Y') }}</td></tr>
<tr><td>Waktu</td><td>:</td><td>{{ substr($l->jam_mulai,0,5) }} – {{ substr($l->jam_selesai,0,5) }}</td></tr>
<tr><td>Peserta</td><td>:</td><td>{{ $l->jumlah_peserta }} orang</td></tr>
@if($l->keterangan)<tr><td>Keterangan</td><td>:</td><td>{{ $l->keterangan }}</td></tr>@endif
</table>
<p>Demikian surat ini kami sampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.</p>
<br>
<table width="100%"><tr>
<td width="55%"></td>
<td>Hormat kami,<br>Pemohon<br><br><br><br><strong>{{ $l->user->name }}</strong>@if($l->user->nim)<br>NIM {{ $l->user->nim }}@endif</td>
</tr></table>
<p style="font-size:10pt;margin-top:30px">Status: disetujui oleh sekretariat pada {{ $l->updated_at->translatedFormat('d F Y') }}.</p>
</body></html>
