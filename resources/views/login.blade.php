<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk – Sekret</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--maroon:#7a1531;--maroon-d:#5c0f25;--blush:#fdf3f1;--line:#f0dedb;--ink:#2a1a1e;--mute:#8a7377}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:var(--blush);color:var(--ink)}
.brand{width:56px;height:56px;border-radius:16px;background:var(--maroon);color:#fff;display:grid;place-items:center;font-size:1.6rem;font-weight:700}
.card{border:1px solid var(--line);border-radius:16px;box-shadow:0 4px 20px #7a153112}
.form-control{padding:.7rem .9rem;border-radius:10px}
.form-control:focus{border-color:var(--maroon);box-shadow:0 0 0 .2rem #7a153122}
.input-group .form-control{border-right:0}
.input-group .btn-eye{border:1px solid var(--bs-border-color);border-left:0;background:#fff;color:var(--mute);border-radius:0 10px 10px 0}
.form-check-input:checked{background-color:var(--maroon);border-color:var(--maroon)}
.btn-accent{background:var(--maroon);color:#fff;border:0;padding:.75rem;border-radius:10px;font-weight:600}
.btn-accent:hover{background:var(--maroon-d);color:#fff}
</style>
</head>
<body>
<div class="container d-flex flex-column justify-content-center align-items-center min-vh-100 py-4">

  <div class="text-center mb-4">
    <div class="brand mx-auto mb-3">S</div>
    <h1 class="h4 fw-bold mb-1">Sekret Hub</h1>
    <div class="text-muted small">Inventaris &amp; peminjaman ruangan sekretariat</div>
  </div>

  <div class="card p-4 w-100" style="max-width:400px">
    <h2 class="h5 fw-semibold mb-3">Masuk ke akun</h2>

    @if($errors->any())
      <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <label for="email" class="form-label small text-muted">Email</label>
      <div class="input-group mb-3">
        <span class="input-group-text bg-white" style="border-radius:10px 0 0 10px"><i class="bi bi-envelope"></i></span>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" style="border-left:0;border-right:1px solid var(--bs-border-color);border-radius:0 10px 10px 0" placeholder="nama@email.com" required autofocus>
      </div>

      <label for="password" class="form-label small text-muted">Kata sandi</label>
      <div class="input-group mb-3">
        <span class="input-group-text bg-white" style="border-radius:10px 0 0 10px"><i class="bi bi-lock"></i></span>
        <input type="password" id="password" name="password" class="form-control" style="border-left:0" placeholder="Masukkan kata sandi" required>
        <button type="button" id="eye" class="btn btn-eye" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label small" for="remember">Ingat saya</label>
      </div>

      <button class="btn btn-accent w-100"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
    </form>
  </div>

  <div class="text-muted small mt-4">Lupa kata sandi? Hubungi pengurus sekretariat.</div>
</div>

<script>
document.getElementById('eye').onclick = function () {
  const p = document.getElementById('password');
  const tampil = p.type === 'password';
  p.type = tampil ? 'text' : 'password';
  this.innerHTML = '<i class="bi bi-' + (tampil ? 'eye-slash' : 'eye') + '"></i>';
};
</script>
</body>
</html>