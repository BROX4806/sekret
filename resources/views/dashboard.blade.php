@extends('layout')
@section('title', 'Beranda')
@section('content')
@php
$u = auth()->user();
$stats = [
  ['bi-box-seam', 'Total aset fisik', $totalAset, 'dari '.$totalJenis.' jenis barang'],
  ['bi-arrow-left-right', 'Sedang dipinjam', $dipinjam, 'unit · '.$hilang.' tercatat hilang'],
  ['bi-door-open', 'Ruangan tersedia', $ruangReady, 'dari '.$ruangTotal.' ruangan hari ini'],
  ['bi-envelope-paper', 'Surat aktif saya', $suratAktif, 'menunggu persetujuan'],
];
@endphp
<div class="hero mb-4">
  <div class="small opacity-75">{{ now()->translatedFormat('l, d F Y') }}</div>
  <h1 class="h3 mb-1">Halo, {{ strtok($u->name, ' ') }} </h1>
 <div class="opacity-75">Anggota aktif @if($u->jabatan) · {{ $u->jabatan }} @endif</div>
</div>

<div class="row g-3 mb-4">
  @foreach($stats as [$ic, $label, $nilai, $ket])
  <div class="col-6 col-xl-3"><div class="card p-3 h-100 flex-row align-items-center gap-3">
    <div class="stat-i"><i class="bi {{ $ic }}"></i></div>
    <div><div class="small text-muted">{{ $label }}</div><div class="h3 mb-0">{{ $nilai }}</div><small class="text-muted">{{ $ket }}</small></div>
  </div></div>
  @endforeach
</div>

<div class="row g-3">
  <div class="col-xl-8"><div class="card h-100">
    <div class="card-header d-flex justify-content-between align-items-center fw-semibold">Surat peminjaman saya <a href="{{ route('surat') }}" class="small text-decoration-none" style="color:var(--maroon)">Lihat semua</a></div>
    <div class="table-responsive"><table class="table align-middle mb-0">
      <thead><tr><th>Nomor</th><th>Ruangan</th><th>Tanggal</th><th>Status</th></tr></thead>
      <tbody>
      @forelse($terbaru as $l)
        <tr><td>{{ $l->nomor_surat }}</td><td>{{ $l->room->nama }}</td>
            <td>{{ $l->tanggal->format('d/m/Y') }}</td><td><span class="badge text-bg-{{ $l->warna() }}">{{ $l->status }}</span></td></tr>
      @empty
        <tr><td colspan="4" class="text-muted">Belum ada surat. Ajukan lewat menu Peminjaman.</td></tr>
      @endforelse
      </tbody></table></div>
  </div></div>

  <div class="col-xl-4">
    <div class="card mb-3"><div class="card-header fw-semibold">Jadwal ruangan hari ini</div>
      <div class="p-3">
      @forelse($jadwalHariIni as $j)
        <div class="d-flex justify-content-between align-items-center py-2 {{ $loop->last ? '' : 'border-bottom' }}">
          <div><div class="fw-semibold">{{ $j->room->nama }}</div><small class="text-muted">{{ $j->kegiatan }}</small></div>
          <span class="badge badge-soft">{{ substr($j->jam_mulai,0,5) }}–{{ substr($j->jam_selesai,0,5) }}</span>
        </div>
      @empty
        <div class="text-muted small">Tidak ada ruangan terpakai hari ini.</div>
      @endforelse
      </div>
    </div>
    <div class="card p-3 d-flex flex-row gap-3" style="background:#fff7e8;border-color:#f3e0b8">
      <i class="bi bi-info-circle text-warning fs-5"></i>
      <div class="small"><div class="fw-semibold">Aturan pengembalian</div>Pastikan kabel &amp; adaptor dikembalikan ke sekretariat sebelum jam 17.00.</div>
    </div>
  </div>
</div>
@endsection
