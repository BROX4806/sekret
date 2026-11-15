@extends('layout')
@section('title', 'Inventaris')
@section('content')
@php $pengurus = auth()->user()->role === 'pengurus'; $kategori = $items->pluck('kategori')->unique()->sort()->values(); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <div>
    <h1 class="h4 mb-0">{{ $pengurus ? 'Kelola inventaris sekretariat' : 'Katalog inventaris' }}</h1>
    <small class="text-muted">{{ $items->count() }} jenis barang terdaftar</small>
  </div>
  @if($pengurus)<a href="{{ route('inventaris.pdf') }}" class="btn btn-outline-dark"><i class="bi bi-file-earmark-pdf"></i> Unduh laporan PDF</a>@endif
</div>

@if($pengurus)
<div class="row g-3 mb-3">
  @foreach([['Total aset',$totalAset],['Tersedia',$tersedia],['Dipinjam',$dipinjam],['Rusak / hilang',$rusakHilang]] as [$lb,$n])
    <div class="col-6 col-lg-3"><div class="card p-3"><small class="text-muted">{{ $lb }}</small><div class="h3 mb-0">{{ $n }}</div><small class="text-muted">unit</small></div></div>
  @endforeach
</div>

<details class="card p-3 mb-3" @if($errors->any()) open @endif>
  <summary class="fw-semibold" style="cursor:pointer"><i class="bi bi-plus-circle"></i> Tambah barang</summary>
  <form method="POST" action="{{ route('inventaris.store') }}" class="mt-3">@csrf
    <div class="row g-2">
      <div class="col-6 col-md-2"><input name="kode" class="form-control" placeholder="Kode" value="{{ old('kode') }}" required></div>
      <div class="col-6 col-md-3"><input name="nama" class="form-control" placeholder="Nama barang" value="{{ old('nama') }}" required></div>
      <div class="col-6 col-md-2"><input name="kategori" class="form-control" placeholder="Kategori" value="{{ old('kategori') }}" required></div>
      <div class="col-3 col-md-1"><input type="number" min="0" name="stok" class="form-control" value="{{ old('stok', 0) }}" required></div>
      <div class="col-3 col-md-2"><select name="kondisi" class="form-select"><option>baik</option><option>rusak ringan</option><option>rusak berat</option></select></div>
      <div class="col-6 col-md-2"><button class="btn btn-accent w-100">Tambah</button></div>
    </div>
  </form>
</details>
@endif

<div class="d-flex flex-wrap gap-3 align-items-center mb-3">
  <div class="input-group" style="max-width:340px">
    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
    <input id="cari" class="form-control" placeholder="Cari nama atau kode barang...">
  </div>
  <select id="kond" class="form-select w-auto">
    <option value="">Semua kondisi</option><option>baik</option><option>rusak ringan</option><option>rusak berat</option>
  </select>
  <div id="chips" class="d-flex flex-wrap gap-2">
    <button type="button" class="chip on" data-k="">Semua ({{ $items->count() }})</button>
    @foreach($kategori as $k)<button type="button" class="chip" data-k="{{ $k }}">{{ $k }}</button>@endforeach
  </div>
</div>

<div class="row g-3">
@forelse($items as $i)
  @php
    $w = ['baik'=>'success','rusak ringan'=>'warning','rusak berat'=>'danger'][$i->kondisi] ?? 'secondary';
    $p = $pinjam[$i->id] ?? 0; $total = $i->stok + $p; $persen = $total ? round($p / $total * 100) : 0;
  @endphp
  <div class="col-md-6 col-xl-4" data-k="{{ $i->kategori }}" data-c="{{ $i->kondisi }}" data-t="{{ strtolower($i->kode.' '.$i->nama) }}">
    <div class="card p-3 h-100">
      <div class="d-flex justify-content-between"><small class="text-muted">{{ $i->kode }}</small><span class="badge text-bg-{{ $w }}">{{ $i->kondisi }}</span></div>
      <div class="fw-semibold fs-5">{{ $i->nama }}</div>
      <div class="mb-2"><span class="badge badge-soft">{{ $i->kategori }}</span>
        <small class="text-muted ms-1"><i class="bi bi-geo-alt"></i> {{ $i->lokasi ?: '-' }}</small></div>
      <div class="d-flex justify-content-between small"><span>Tersedia <b>{{ $i->stok }}</b> unit</span><span class="text-muted">Dipinjam {{ $p }} dari {{ $total }}</span></div>
      <div class="progress my-2" style="height:6px"><div class="progress-bar" style="width:{{ $persen }}%;background:var(--maroon)"></div></div>
      @if($pengurus)
        <form method="POST" action="{{ route('inventaris.update', $i) }}" class="d-flex gap-2 mt-2">@csrf @method('PUT')
          <select name="kondisi" class="form-select form-select-sm">
            @foreach(['baik','rusak ringan','rusak berat'] as $k)<option @selected($i->kondisi === $k)>{{ $k }}</option>@endforeach
          </select>
          <input name="lokasi" value="{{ $i->lokasi }}" class="form-control form-control-sm" placeholder="Lokasi">
          <button class="btn btn-sm btn-outline-dark">Simpan</button>
        </form>
        <form method="POST" action="{{ route('inventaris.destroy', $i) }}" class="mt-2" onsubmit="return confirm('Hapus {{ $i->nama }} beserta riwayat transaksinya?')">@csrf @method('DELETE')
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
        </form>
      @endif
    </div>
  </div>
@empty
  <div class="col-12"><div class="card p-4 text-muted">Belum ada barang.</div></div>
@endforelse
</div>
@endsection

@push('scripts')
<script>
const cards=[...document.querySelectorAll('[data-k][data-t]')];let kat='';
const f=()=>{const q=cari.value.toLowerCase();cards.forEach(c=>c.hidden=!(c.dataset.t.includes(q)&&(!kat||c.dataset.k===kat)&&(!kond.value||c.dataset.c===kond.value)))};
cari.oninput=f;kond.onchange=f;
chips.onclick=e=>{const b=e.target.closest('.chip');if(!b)return;kat=b.dataset.k;chips.querySelectorAll('.chip').forEach(c=>c.classList.toggle('on',c===b));f()};
</script>
@endpush
