<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') – Sekret</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--maroon:#7a1531;--maroon-d:#5c0f25;--blush:#fdf3f1;--line:#f0dedb;--ink:#2a1a1e;--mute:#8a7377}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:var(--blush);color:var(--ink)}
.side{width:250px;background:#fff;border-right:1px solid var(--line);position:sticky;top:0;height:100vh}
.nav-l{display:flex;align-items:center;gap:.7rem;margin:.15rem .9rem;padding:.65rem .9rem;border-radius:10px;color:var(--mute);text-decoration:none;font-weight:500}
.nav-l:hover{background:var(--blush);color:var(--maroon)}
.nav-l.on{background:var(--maroon);color:#fff}
.brand{width:36px;height:36px;border-radius:10px;background:var(--maroon);color:#fff;display:grid;place-items:center;font-weight:700}
.card{border:1px solid var(--line);border-radius:14px;box-shadow:0 1px 2px #7a153108}
.btn-accent{background:var(--maroon);color:#fff;border:0}.btn-accent:hover{background:var(--maroon-d);color:#fff}
.form-control:focus,.form-select:focus{border-color:var(--maroon);box-shadow:0 0 0 .2rem #7a153122}
.table thead th{background:var(--blush);color:var(--mute);font-size:.72rem;text-transform:uppercase;letter-spacing:.04em;font-weight:600;border-bottom:1px solid var(--line)}
.card-header{background:#fff!important;border-bottom:1px solid var(--line);border-radius:14px 14px 0 0!important}
.hero{background:linear-gradient(135deg,#7a1531,#4f0c20);color:#fff;border-radius:16px;padding:1.5rem 1.75rem}
.stat-i{width:44px;height:44px;border-radius:12px;background:#f9e4e4;color:var(--maroon);display:grid;place-items:center;font-size:1.25rem}
.badge-soft{background:#f9e4e4;color:var(--maroon);font-weight:600}
.avatar{border-radius:50%;background:#f3d3d6;color:var(--maroon);display:inline-grid;place-items:center;font-weight:700}
.chip{border:1px solid var(--line);background:#fff;border-radius:999px;padding:.3rem .9rem;font-size:.85rem;color:var(--mute)}
.chip.on{background:var(--maroon);border-color:var(--maroon);color:#fff}
@media(max-width:768px){.shell{flex-direction:column}.side{width:100%;height:auto;position:static}}
</style>
</head>
<body>
@php
$pengurus = auth()->user()->role === 'pengurus';
$menu = $pengurus
  ? [['dashboard','bi-house','Beranda'],['persetujuan','bi-patch-check','Persetujuan'],['inventaris','bi-box-seam','Kelola Inventaris'],['log','bi-arrow-left-right','Log Transaksi'],['profil','bi-person','Profil']]
  : [['dashboard','bi-house','Beranda'],['inventaris','bi-box-seam','Inventaris'],['surat','bi-building','Peminjaman'],['profil','bi-person','Profil']];
$menunggu = $pengurus ? \App\Models\BookingLetter::where('status','diajukan')->count() : 0;
@endphp
<div class="d-flex shell min-vh-100">
  <nav class="side flex-shrink-0 d-flex flex-column py-4">
    <div class="d-flex align-items-center gap-2 px-4 mb-4">
      <div class="brand">S</div><div><div class="fw-bold lh-1">Sekret</div><small class="text-muted">Sekretariat Hub</small></div>
    </div>
    @foreach($menu as [$rt,$ic,$lb])
      <a href="{{ route($rt) }}" class="nav-l {{ request()->routeIs($rt) ? 'on' : '' }}">
        <i class="bi {{ $ic }}"></i>{{ $lb }}
        @if($rt === 'persetujuan' && $menunggu)<span class="badge rounded-pill bg-danger ms-auto">{{ $menunggu }}</span>@endif
      </a>
    @endforeach
    <form method="POST" action="{{ route('logout') }}" class="mt-auto px-3">@csrf
      <button class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right"></i> Keluar akun</button>
    </form>
  </nav>

  <main class="flex-grow-1 p-4" style="min-width:0">
    <div class="d-flex justify-content-end mb-3">
      <a href="{{ route('profil') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
        <div class="text-end lh-sm"><div class="fw-semibold small">{{ auth()->user()->name }}</div><small class="text-muted">{{ auth()->user()->role }}</small></div>
        @include('partials.avatar', ['u' => auth()->user(), 'size' => 40])
      </a>
    </div>
    @if(session('ok'))<div class="alert alert-success py-2">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger py-2">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
  </main>
</div>
@stack('scripts')
</body>
</html>
