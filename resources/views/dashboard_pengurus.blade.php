@extends('layout')
@section('title', 'Dashboard')
@section('content')
@php
$u = auth()->user();
$stats = [
  ['bi-box-seam', 'Total aset', $totalAset, 'unit · '.$totalJenis.' jenis barang'],
  ['bi-arrow-left-right', 'Sedang dipinjam', $dipinjam, 'unit belum kembali'],
  ['bi-envelope-paper', 'Perlu tanda tangan', $menunggu, 'surat menunggu'],
  ['bi-exclamation-triangle', 'Hilang', $hilang, 'unit tercatat'],
];
$label = ['aktif' => ['Sedang aktif', 'success'], 'akan' => ['Akan dipakai', 'warning'], 'kosong' => ['Kosong', 'secondary']];
@endphp

<div class="hero mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <div class="small opacity-75">{{ now()->translatedFormat('l, d F Y') }}</div>
    <h1 class="h3 mb-1">Halo, {{ strtok($u->name, ' ') }}</h1>
    <div class="opacity-75">{{ $u->jabatan ?: 'Pengurus sekretariat' }}</div>
  </div>
  <div class="text-lg-end">
    <div class="fw-semibold mb-2">{{ $menunggu }} surat perlu tindakan</div>
    <a href="{{ route('persetujuan') }}" class="btn btn-light btn-sm">Tinjau sekarang <i class="bi bi-arrow-right"></i></a>
  </div>
</div>

<div class="row g-3 mb-4">
  @foreach($stats as [$ic, $lb, $nilai, $ket])
  <div class="col-6 col-xl-3"><div class="card p-3 h-100 flex-row align-items-center gap-3">
    <div class="stat-i"><i class="bi {{ $ic }}"></i></div>
    <div><div class="small text-muted">{{ $lb }}</div><div class="h3 mb-0">{{ $nilai }}</div><small class="text-muted">{{ $ket }}</small></div>
  </div></div>
  @endforeach
</div>

<div class="card p-3 mb-4">
  <div class="fw-semibold mb-2">Aksi cepat</div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('inventaris') }}" class="btn btn-outline-dark"><i class="bi bi-plus-circle"></i> Tambah aset baru</a>
    <a href="{{ route('log') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left-right"></i> Catat transaksi barang</a>
    <a href="{{ route('inventaris.pdf') }}" class="btn btn-outline-dark"><i class="bi bi-file-earmark-pdf"></i> Unduh laporan inventaris</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-xl-7"><div class="card h-100">
    <div class="card-header d-flex justify-content-between fw-semibold">Antrean permohonan
      <a href="{{ route('persetujuan') }}" class="small text-decoration-none" style="color:var(--maroon)">Lihat semua</a></div>
    <div class="p-3">
    @forelse($antrean as $l)
      <div class="py-3 {{ $loop->last ? '' : 'border-bottom' }}">
        <div class="d-flex justify-content-between">
          <div class="fw-semibold">{{ $l->kegiatan }}</div><small class="text-muted">{{ $l->nomor_surat }}</small>
        </div>
        <div class="small text-muted mb-2">{{ $l->room->nama }} · {{ $l->user->name }} · {{ $l->tanggal->format('d/m/Y') }}, {{ substr($l->jam_mulai,0,5) }}–{{ substr($l->jam_selesai,0,5) }}</div>
        <div class="d-flex gap-2">
          <form method="POST" action="{{ route('surat.status', $l) }}" onsubmit="return confirm('Setujui surat {{ $l->nomor_surat }}?')">@csrf @method('PATCH')
            <input type="hidden" name="status" value="disetujui">
            <button class="btn btn-sm btn-accent">Setujui</button>
          </form>
          <a href="{{ route('persetujuan') }}" class="btn btn-sm btn-outline-dark">Tinjau detail</a>
        </div>
      </div>
    @empty
      <div class="text-muted">Tidak ada permohonan menunggu.</div>
    @endforelse
    </div>
  </div></div>

  <div class="col-xl-5"><div class="card h-100">
    <div class="card-header fw-semibold">Keterisian ruangan hari ini</div>
    <div class="p-3">
    @forelse($ruangan as $r)
      <div class="d-flex justify-content-between align-items-center py-2 {{ $loop->last ? '' : 'border-bottom' }}">
        <div>
          <div class="fw-semibold">{{ $r['nama'] }} <small class="text-muted fw-normal">· {{ $r['kapasitas'] }} orang</small></div>
          <small class="text-muted">{{ $r['kegiatan'] ? $r['kegiatan'].' · '.$r['jam'] : 'Tidak ada jadwal hari ini' }}</small>
        </div>
        <span class="badge text-bg-{{ $label[$r['status']][1] }}">{{ $label[$r['status']][0] }}</span>
      </div>
    @empty
      <div class="text-muted">Belum ada ruangan terdaftar.</div>
    @endforelse
    </div>
  </div></div>
</div>
@endsection