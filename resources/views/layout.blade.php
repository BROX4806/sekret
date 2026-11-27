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
html{font-size:14px}
:root{--maroon:#7a1531;--maroon-d:#5c0f25;--blush:#fdf3f1;--line:#f0dedb;--ink:#2a1a1e;--mute:#8a7377}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:var(--blush);color:var(--ink)}
h1,.h1{font-size:1.5rem}
h2,.h2{font-size:1.25rem}
.h3{font-size:1.5rem;font-weight:700}
.h4{font-size:1.2rem}
.h5{font-size:1.05rem}
.side{width:230px;background:#fff;border-right:1px solid var(--line);position:sticky;top:0;height:100vh}
.nav-l{display:flex;align-items:center;gap:.65rem;margin:.1rem .8rem;padding:.55rem .8rem;border-radius:10px;color:var(--mute);text-decoration:none;font-weight:500;font-size:.93rem}
.nav-l:hover{background:var(--blush);color:var(--maroon)}
.nav-l.on{background:var(--maroon);color:#fff}
.brand{width:34px;height:34px;border-radius:10px;background:var(--maroon);color:#fff;display:grid;place-items:center;font-weight:700}
.card{border:1px solid var(--line);border-radius:14px;box-shadow:0 1px 2px #7a153108}
.btn-accent{background:var(--maroon);color:#fff;border:0}.btn-accent:hover{background:var(--maroon-d);color:#fff}
.form-control:focus,.form-select:focus{border-color:var(--maroon);box-shadow:0 0 0 .2rem #7a153122}
.table thead th{background:var(--blush);color:var(--mute);font-size:.72rem;text-transform:uppercase;letter-spacing:.04em;font-weight:600;border-bottom:1px solid var(--line)}
.card-header{background:#fff!important;border-bottom:1px solid var(--line);border-radius:14px 14px 0 0!important}
.hero{background:linear-gradient(135deg,#7a1531,#4f0c20);color:#fff;border-radius:16px;padding:1.25rem 1.5rem}
.stat-i{width:40px;height:40px;border-radius:12px;background:#f9e4e4;color:var(--maroon);display:grid;place-items:center;font-size:1.15rem}
.badge-soft{background:#f9e4e4;color:var(--maroon);font-weight:600}
.avatar{border-radius:50%;background:#f3d3d6;color:var(--maroon);display:inline-grid;place-items:center;font-weight:700}
.chip{border:1px solid var(--line);background:#fff;border-radius:999px;padding:.25rem .85rem;font-size:.85rem;color:var(--mute)}
.chip.on{background:var(--maroon);border-color:var(--maroon);color:#fff}
@media(max-width:768px)