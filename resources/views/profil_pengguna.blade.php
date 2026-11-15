@extends('layout')
@section('title', 'Profil')
@section('content')
@php $u = auth()->user(); @endphp
<h1 class="h4 mb-4">Profil saya</h1>

<form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
<div class="row g-4 mb-4">
  <div class="col-lg-4"><div class="card p-4 text-center">
    <div class="mb-3 position-relative d-inline-block mx-auto">
      <div id="pv">@include('partials.avatar', ['u' => $u, 'size' => 120])</div>
      <label for="foto" class="position-absolute bottom-0 end-0 d-grid"
             style="width:36px;height:36px;border-radius:50%;background:var(--maroon);color:#fff;place-items:center;cursor:pointer;border:3px solid #fff">
        <i class="bi bi-camera-fill"></i>
      </label>
      <input type="file" name="foto" id="foto" accept="image/png,image/jpeg,image/webp" hidden>
    </div>
    <div class="h5 mb-0">{{ $u->name }}</div>
    <div class="text-muted small mb-2">{{ $u->role === 'pengurus' ? 'Pengurus' : 'Anggota' }}@if($u->jabatan) · {{ $u->jabatan }}@endif</div>
    @if($u->foto)
      <div class="form-check mt-2 d-inline-block text-start"><input type="checkbox" class="form-check-input" name="hapus_foto" value="1" id="hf">
      <label for="hf" class="form-check-label small">Hapus foto saat ini</label></div>
    @endif
    <div class="small text-muted mt-2">JPG, PNG, atau WebP. Maks. 2 MB.</div>
  </div></div>

  <div class="col-lg-8"><div class="card p-4">
    <div class="fw-semibold mb-3">Informasi pribadi</div>
    <div class="row g-3 mb-4">
      <div class="col-md-6"><label class="form-label small text-muted">Nama lengkap</label><input name="name" class="form-control" value="{{ old('name', $u->name) }}" required></div>
      <div class="col-md-6"><label class="form-label small text-muted">NIM</label><input name="nim" class="form-control" value="{{ old('nim', $u->nim) }}"></div>
      <div class="col-md-6"><label class="form-label small text-muted">Jabatan organisasi</label><input name="jabatan" class="form-control" value="{{ old('jabatan', $u->jabatan) }}"></div>
      <div class="col-md-6"><label class="form-label small text-muted">No. WhatsApp / HP</label><input name="no_hp" class="form-control" value="{{ old('no_hp', $u->no_hp) }}"></div>
      <div class="col-12"><label class="form-label small text-muted">Email</label><input class="form-control" value="{{ $u->email }}" disabled></div>
    </div>
    <div class="fw-semibold mb-3">Keamanan akun</div>
    <div class="row g-3 mb-4">
      <div class="col-md-6"><label class="form-label small text-muted">Kata sandi baru</label><input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti"></div>
      <div class="col-md-6"><label class="form-label small text-muted">Ulangi kata sandi baru</label><input type="password" name="password_confirmation" class="form-control"></div>
    </div>
    <div><button class="btn btn-accent px-4"><i class="bi bi-check2-square"></i> Simpan perubahan profil</button></div>
  </div></div>
</div>
</form>

@if($u->role === 'pengurus')
<h2 class="h5 mb-3">Data anggota organisasi</h2>
<form method="POST" action="{{ route('profil.anggota.store') }}" class="card p-3 mb-3">@csrf
  <div class="row g-2">
    <div class="col-md-3"><input name="name" class="form-control" placeholder="Nama" required></div>
    <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Kata sandi" required></div>
    <div class="col-md-1"><input name="nim" class="form-control" placeholder="NIM"></div>
    <div class="col-md-1"><select name="role" class="form-select"><option>anggota</option><option>pengurus</option></select></div>
    <div class="col-md-2"><button class="btn btn-accent w-100">Tambah anggota</button></div>
  </div>
</form>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Nama</th><th>Email</th><th>NIM</th><th>Peran</th><th>Jabatan</th><th></th></tr></thead>
  <tbody>
  @foreach($members as $m)
    <tr>
      <td><div class="d-flex align-items-center gap-2">@include('partials.avatar', ['u' => $m, 'size' => 32]) {{ $m->name }}</div></td>
      <td>{{ $m->email }}</td><td>{{ $m->nim }}</td><td>{{ $m->role }}</td><td>{{ $m->jabatan }}</td>
      <td>@if($m->id !== $u->id)<form method="POST" action="{{ route('profil.anggota.destroy', $m) }}" onsubmit="return confirm('Hapus {{ $m->name }}?')">@csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>@endif</td>
    </tr>
  @endforeach
  </tbody></table></div></div>
@endif
@endsection

@push('scripts')
<script>
foto.onchange = () => {
  const f = foto.files[0];
  if (!f) return;
  if (f.size > 2 * 1024 * 1024) { alert('Ukuran foto maksimal 2 MB.'); foto.value = ''; return; }
  pv.innerHTML = '<img src="' + URL.createObjectURL(f) + '" class="rounded-circle" style="width:120px;height:120px;object-fit:cover">';
};
</script>
@endpush
