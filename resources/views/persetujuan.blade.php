@extends('layout')
@section('title', 'Persetujuan')
@section('content')
<div class="mb-3">
  <h1 class="h4 mb-0">Persetujuan surat</h1>
  <small class="text-muted">Verifikasi dan tanda tangan surat peminjaman ruangan</small>
</div>

<div class="row g-3 mb-3">
  @foreach([['diajukan','Perlu disahkan'],['disetujui','Disetujui'],['ditolak','Ditolak / revisi']] as [$k,$lb])
    <div class="col-4"><div class="card p-3 text-center"><div class="h3 mb-0">{{ $hitung[$k] ?? 0 }}</div><small class="text-muted">{{ $lb }}</small></div></div>
  @endforeach
</div>

<div class="d-flex flex-wrap gap-2 align-items-center mb-3">
  @foreach([['diajukan','Menunggu'],['disetujui','Disetujui'],['ditolak','Ditolak']] as [$k,$lb])
    <a href="{{ route('persetujuan', ['tab' => $k, 'q' => $cari]) }}" class="chip text-decoration-none {{ $tab === $k ? 'on' : '' }}">{{ $lb }} ({{ $hitung[$k] ?? 0 }})</a>
  @endforeach
  <form method="GET" class="ms-auto" style="min-width:300px">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="input-group">
      <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
      <input name="q" value="{{ $cari }}" class="form-control" placeholder="Cari pemohon, nomor surat, atau kegiatan">
    </div>
  </form>
</div>

<div class="row g-3">
  <div class="col-xl-8">
  @forelse($surat as $l)
    <div class="card p-3 mb-3">
      <div class="d-flex justify-content-between">
        <small class="text-muted">{{ $l->nomor_surat }}</small>
        <span class="badge text-bg-{{ $l->warna() }}">{{ $l->status }}</span>
      </div>
      <div class="h5 my-1">{{ $l->kegiatan }}</div>
      <div class="row small text-muted g-2 mb-2">
        <div class="col-md-6"><i class="bi bi-person"></i> {{ $l->user->name }}@if($l->user->nim) · {{ $l->user->nim }}@endif</div>
        <div class="col-md-6"><i class="bi bi-building"></i> {{ $l->room->nama }} ({{ $l->jumlah_peserta }}/{{ $l->room->kapasitas }} orang)</div>
        <div class="col-md-6"><i class="bi bi-calendar-event"></i> {{ $l->tanggal->format('d/m/Y') }}</div>
        <div class="col-md-6"><i class="bi bi-clock"></i> {{ substr($l->jam_mulai,0,5) }}–{{ substr($l->jam_selesai,0,5) }}</div>
      </div>
      @if($l->keterangan)<div class="small mb-2">{{ $l->keterangan }}</div>@endif

      @if($l->status === 'diajukan')
        <form method="POST" action="{{ route('surat.status', $l) }}" class="d-flex flex-wrap gap-2">@csrf @method('PATCH')
          <input name="catatan" class="form-control form-control-sm flex-grow-1" placeholder="Catatan (wajib diisi jika ditolak / revisi)">
          <button name="status" value="ditolak" class="btn btn-sm btn-outline-danger">Tolak / Revisi</button>
          <button name="status" value="disetujui" class="btn btn-sm btn-accent">Setujui &amp; Stempel</button>
        </form>
      @else
        <div class="small text-muted border-top pt-2">
          {{ $l->status === 'disetujui' ? 'Disetujui' : 'Ditolak' }} oleh {{ $l->pemutus?->name ?? '-' }}@if($l->diputuskan_pada) · {{ $l->diputuskan_pada->format('d/m/Y H:i') }}@endif
          @if($l->catatan)<br>Catatan: {{ $l->catatan }}@endif
          @if($l->kode_validasi)<br>Kode validasi: <code>{{ $l->kode_validasi }}</code>@endif
        </div>
        @if($l->status === 'disetujui')
          <div class="mt-2"><a class="btn btn-sm btn-outline-dark" href="{{ route('surat.pdf', $l) }}"><i class="bi bi-file-earmark-pdf"></i> Unduh PDF</a></div>
        @endif
      @endif
    </div>
  @empty
    <div class="card p-4 text-muted">Tidak ada surat di tab ini.</div>
  @endforelse
  </div>

  <div class="col-xl-4"><div class="card">
    <div class="card-header fw-semibold">Riwayat keputusan</div>
    <div class="p-3">
    @forelse($riwayat as $r)
      <div class="py-2 {{ $loop->last ? '' : 'border-bottom' }}">
        <div class="small fw-semibold">{{ $r->status === 'disetujui' ? 'Disetujui' : 'Ditolak' }}: {{ $r->room->nama }}</div>
        <small class="text-muted">{{ $r->kegiatan }}<br>oleh {{ $r->pemutus?->name ?? '-' }} · {{ $r->diputuskan_pada?->format('d/m/Y H:i') }}</small>
      </div>
    @empty
      <div class="small text-muted">Belum ada keputusan.</div>
    @endforelse
    </div>
  </div></div>
</div>
@endsection
