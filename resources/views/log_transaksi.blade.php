@extends('layout')
@section('title', 'Log transaksi')
@section('content')
<h1 class="h4 mb-3">Log barang masuk, keluar, dan hilang</h1>
@if(auth()->user()->role === 'pengurus')
<form method="POST" action="{{ route('log.store') }}" class="card p-3 mb-4">@csrf
  <div class="row g-2">
    <div class="col-12 col-md-3"><select name="item_id" class="form-select" required>
      <option value="">Pilih barang</option>
      @foreach($items as $i)<option value="{{ $i->id }}" @selected(old('item_id') == $i->id)>{{ $i->nama }} (stok {{ $i->stok }})</option>@endforeach
    </select></div>
    <div class="col-6 col-md-2"><select name="tipe" class="form-select" required>
      @foreach(['masuk','keluar','kembali','hilang'] as $t)<option @selected(old('tipe') === $t)>{{ $t }}</option>@endforeach
    </select></div>
    <div class="col-3 col-md-1"><input type="number" min="1" name="jumlah" class="form-control" placeholder="Jml" value="{{ old('jumlah', 1) }}" required></div>
    <div class="col-3 col-md-2"><input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', now()->toDateString()) }}" required></div>
    <div class="col-6 col-md-2"><input name="peminjam" class="form-control" placeholder="Peminjam (opsional)" value="{{ old('peminjam') }}"></div>
    <div class="col-6 col-md-2"><input name="keterangan" class="form-control" placeholder="Keterangan" value="{{ old('keterangan') }}"></div>
    <div class="col-12"><button class="btn btn-accent">Catat transaksi</button></div>
  </div>
</form>
@endif
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Peminjam</th><th>Keterangan</th><th>Dicatat oleh</th></tr></thead>
  <tbody>
  @forelse($logs as $l)
    @php $w = ['masuk'=>'success','kembali'=>'info','keluar'=>'warning','hilang'=>'danger'][$l->tipe]; @endphp
    <tr><td>{{ $l->tanggal->format('d/m/Y') }}</td><td>{{ $l->item->nama }}</td>
        <td><span class="badge text-bg-{{ $w }}">{{ $l->tipe }}</span></td><td>{{ $l->jumlah }}</td>
        <td>{{ $l->peminjam }}</td><td>{{ $l->keterangan }}</td><td>{{ $l->user->name }}</td></tr>
  @empty
    <tr><td colspan="7" class="text-muted">Belum ada transaksi tercatat.</td></tr>
  @endforelse
  </tbody></table></div></div>
@endsection
