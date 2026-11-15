@extends('layout')
@section('title', 'Peminjaman ruangan')
@section('content')
<h1 class="h4 mb-3">Surat peminjaman ruangan</h1>

@if(auth()->user()->role !== 'pengurus')
<form method="POST" action="{{ route('surat.store') }}" class="card p-3 mb-4">@csrf
  <div class="row g-2">
    <div class="col-12 col-md-3"><select name="room_id" class="form-select" required>
      <option value="">Pilih ruangan</option>
      @foreach($rooms as $r)<option value="{{ $r->id }}" @selected(old('room_id') == $r->id)>{{ $r->nama }} (maks. {{ $r->kapasitas }})</option>@endforeach
    </select></div>
    <div class="col-12 col-md-4"><input name="kegiatan" class="form-control" placeholder="Nama kegiatan" value="{{ old('kegiatan') }}" required></div>
    <div class="col-6 col-md-2"><input type="date" name="tanggal" min="{{ now()->toDateString() }}" class="form-control" value="{{ old('tanggal') }}" required></div>
    <div class="col-3 col-md-1"><input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}" required></div>
    <div class="col-3 col-md-1"><input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai') }}" required></div>
    <div class="col-6 col-md-1"><input type="number" min="1" name="jumlah_peserta" class="form-control" placeholder="Orang" value="{{ old('jumlah_peserta') }}" required></div>
    <div class="col-12 col-md-9"><input name="keterangan" class="form-control" placeholder="Keterangan tambahan (opsional)" value="{{ old('keterangan') }}"></div>
    <div class="col-12 col-md-3"><button class="btn btn-accent w-100">Ajukan surat</button></div>
  </div>
</form>
@endif

<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Nomor</th><th>Pemohon</th><th>Ruangan</th><th>Kegiatan</th><th>Jadwal</th><th>Status</th><th></th></tr></thead>
  <tbody>
  @forelse($letters as $l)
    <tr>
      <td>{{ $l->nomor_surat }}</td><td>{{ $l->user->name }}</td><td>{{ $l->room->nama }}</td><td>{{ $l->kegiatan }}</td>
      <td>{{ $l->tanggal->format('d/m/Y') }}<br><small class="text-muted">{{ substr($l->jam_mulai,0,5) }}–{{ substr($l->jam_selesai,0,5) }}</small></td>
      <td><span class="badge text-bg-{{ $l->warna() }}">{{ $l->status }}</span>@if($l->catatan)<br><small class="text-muted">{{ $l->catatan }}</small>@endif</td>
      <td>@if($l->status === 'disetujui')<a class="btn btn-sm btn-outline-dark" href="{{ route('surat.pdf', $l) }}">Unduh PDF</a>@endif</td>
    </tr>
  @empty
    <tr><td colspan="7" class="text-muted">
      {{ auth()->user()->role === 'pengurus' ? 'Belum ada surat masuk dari anggota.' : 'Belum ada surat. Isi formulir di atas untuk mengajukan peminjaman.' }}
    </td></tr>
  @endforelse
  </tbody></table></div></div>
@endsection
