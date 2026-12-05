<!DOCTYPE html>
<html lang="id">
 
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Beasiswa — Edu.com</title>
 
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Patrick+Hand&display=swap" rel="stylesheet">
 
<style>
:root {
    --kuning: #FFE600;
    --oranye: #F7941D;
    --lime: #B8FF00;
    --ungu: #8A2BE2;
    --biru: #1E88E5;
    --krem: #FFFDF5;
    --blush: #FF8A80;
    --merah: #E53935;
}
* { box-sizing: border-box; margin: 0; }
::selection { background: var(--lime); color: #000; }
body {
    font-family: 'Patrick Hand', cursive;
    font-size: 18px;
    line-height: 1.35;
    color: #000;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    -webkit-font-smoothing: antialiased;
    background-color: var(--kuning);
    background-image: radial-gradient(circle, var(--oranye) 0 11px, transparent 11.5px);
    background-size: 96px 96px;
    background-position: 12px 12px;
}
h1, h2, .display { font-family: 'Baloo 2', cursive; }
nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding: 14px 32px;
    border-bottom: 3px solid #000;
    background: #fff;
}
.logo {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: #000;
    font-family: 'Baloo 2', cursive;
    font-weight: 800;
    font-size: 27px;
    letter-spacing: -.01em;
}
.logo svg { width: 44px; height: 44px; transition: transform .15s; }
.logo:hover svg { transform: rotate(-6deg); }
.logo b { color: var(--ungu); }
.menu { display: flex; gap: 10px; flex-wrap: wrap; }
.menu a {
    color: #000;
    text-decoration: underline;
    text-decoration-thickness: 2px;
    text-underline-offset: 4px;
    border-radius: 6px;
    padding: 2px 8px;
    font-size: 19px;
    transition: background .15s;
}
.menu a:hover { background: var(--lime); text-decoration: none; }
.menu a.aktif {
    background: var(--lime);
    text-decoration: none;
    box-shadow: 2px 2px 0 #000;
    outline: 2px solid #000;
}
.menu a:focus-visible, .btn:focus-visible, button:focus-visible {
    outline: 4px solid rgba(0,0,0,.35);
    outline-offset: 2px;
}
main { flex: 1; width: 100%; max-width: 860px; margin: 0 auto; padding: 28px 20px 48px; }
.badge {
    display: inline-block;
    border: 2px solid #000;
    border-radius: 6px;
    padding: 1px 12px;
    font-family: 'Baloo 2', cursive;
    font-weight: 800;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .05em;
    box-shadow: 2px 2px 0 #000;
}
.b-ungu { background: var(--ungu); color: #fff; }
h1 { margin-top: 12px; font-size: clamp(30px, 5vw, 40px); font-weight: 800; line-height: 1.1; }
.sub { margin: 8px 0 22px; color: rgba(0,0,0,.75); max-width: 62ch; }
.kartu { background: var(--krem); border: 3px solid #000; border-radius: 28px; box-shadow: 7px 7px 0 #000; }
.flash {
    margin-bottom: 20px;
    padding: 10px 16px;
    background: var(--lime);
    border: 3px solid #000;
    border-radius: 14px;
    box-shadow: 4px 4px 0 #000;
}
.error-umum {
    margin-bottom: 20px;
    padding: 12px 16px;
    background: #FFE3E0;
    border: 3px solid var(--merah);
    border-radius: 14px;
}
.btn, button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-family: 'Baloo 2', cursive;
    font-weight: 800;
    font-size: 16px;
    cursor: pointer;
    text-decoration: none;
    color: #fff;
    background: var(--biru);
    border: 3px solid #000;
    border-radius: 12px;
    padding: 8px 22px;
    box-shadow: 4px 4px 0 #000;
    transition: transform .15s, box-shadow .15s;
}
.btn:hover, button:hover { transform: translateY(-2px); box-shadow: 5px 6px 0 #000; }
.btn:active, button:active { transform: translateY(2px); box-shadow: 2px 2px 0 #000; }
.btn-ghost { background: #fff; color: #000; }
.btn-bahaya { background: #fff; color: var(--merah); }
.btn-kecil, button.btn-kecil { padding: 4px 14px; font-size: 14px; border-radius: 10px; box-shadow: 3px 3px 0 #000; }
footer {
    border-top: 3px solid #000;
    background: var(--krem);
    text-align: center;
    padding: 16px;
    font-size: 15px;
    color: rgba(0,0,0,.7);
}
footer b { font-family: 'Baloo 2', cursive; font-weight: 800; color: #000; }
.grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.penuh { grid-column: 1 / -1; }
.form { padding: 28px; max-width: 820px; margin: 0 auto; }
.kepala { margin-bottom: 22px; padding-bottom: 16px; border-bottom: 3px dashed #000; }
.kepala .sub { margin-bottom: 0; }
.f label {
    display: block;
    margin-bottom: 6px;
    font-family: 'Baloo 2', cursive;
    font-weight: 700;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: .04em;
}
input, textarea, select {
    width: 100%;
    font-family: 'Patrick Hand', cursive;
    font-size: 19px;
    color: #000;
    background: #fff;
    border: 3px solid #000;
    border-radius: 12px;
    padding: 10px 14px;
}
textarea { resize: vertical; }
input:focus, textarea:focus, select:focus { outline: none; box-shadow: 0 0 0 4px var(--lime); }
.f-err input, .f-err textarea, .f-err select { background: #FFE3E0; box-shadow: 3px 3px 0 var(--merah); }
.pesan {
    margin-top: 6px;
    display: inline-block;
    background: var(--blush);
    border: 2px solid #000;
    border-radius: 8px;
    padding: 1px 10px;
    font-size: 15px;
}
.bar { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 26px; padding-top: 20px; border-top: 3px dashed #000; }
@media (max-width: 640px) {
    nav { padding: 12px 16px; }
    main { padding: 20px 14px 36px; }
    .grid { grid-template-columns: 1fr; }
    .form { padding: 20px; }
    .penuh { grid-column: auto; }
}
@media (prefers-reduced-motion: reduce) {
    * { transition: none !important; }
}
</style>
</head>
 
<body>
 
<nav>
    <a href="{{ route('admin.dashboard') }}" class="logo">
        <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
            <rect x="1.5" y="1.5" width="45" height="45" rx="11" fill="#fff" stroke="#000" stroke-width="3"/>
            <path d="M11 20.5 24 14l13 6.5-13 6.5-13-6.5Z" fill="#B8FF00" stroke="#000" stroke-width="2.5" stroke-linejoin="round"/>
            <path d="M15.5 23.5V30c0 2.5 3.8 4.5 8.5 4.5s8.5-2 8.5-4.5v-6.5" stroke="#000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M37 21v8" stroke="#000" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
        <span>Edu<b>.</b>com</span>
    </a>
 
      <div class="menu">
        <a href="{{ route('admin.dashboard') }}">Pengajuan masuk</a>
        <a href="{{ route('admin.beasiswa.index') }}">Daftar beasiswa</a>
        <a href="{{ route('admin.beasiswa.create') }}">Tambah beasiswa</a>
        <a href="{{ route('admin.beasiswa.edit', $beasiswa) }}" class="aktif" aria-current="page">Edit beasiswa</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" class="btn btn-bahaya btn-kecil">Keluar</button>
        </form>
    </div>
</nav>
 
<main>
 
    @if (session('status'))
        <div class="flash" role="status">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="error-umum" role="alert">{{ session('error') }}</div>
    @endif
 
    @if ($errors->any())
        <div class="error-umum" role="alert">Periksa kembali isian yang ditandai.</div>
    @endif
 
    <form method="POST" action="{{ route('admin.beasiswa.update', $beasiswa) }}" class="kartu form" novalidate>
        @csrf
        @method('PUT')
 
        <div class="kepala">
            <span class="badge b-ungu">Admin</span>
            <h1>Edit beasiswa</h1>
            <p class="sub">
                Ubah data beasiswa. Status (Dibuka, Ditutup, Belum Dibuka, Kuota Penuh) dihitung otomatis dari tanggal dan kuota.
            </p>
        </div>
 
        <div class="grid">
            <div class="f penuh @error('Nama') f-err @enderror">
                <label for="Nama">Nama beasiswa</label>
                <input id="Nama" type="text" name="Nama" value="{{ old('Nama', $beasiswa->Nama) }}" maxlength="150" required>
                @error('Nama') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f penuh @error('Penyelenggara') f-err @enderror">
                <label for="Penyelenggara">Penyelenggara / kampus</label>
                <input id="Penyelenggara" type="text" name="Penyelenggara" value="{{ old('Penyelenggara', $beasiswa->Penyelenggara) }}" maxlength="150" required>
                @error('Penyelenggara') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f @error('Jenjang') f-err @enderror">
                <label for="Jenjang">Program / jenjang</label>
                <input id="Jenjang" type="text" name="Jenjang" value="{{ old('Jenjang', $beasiswa->Jenjang) }}" maxlength="50" required>
                @error('Jenjang') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f @error('Lokasi') f-err @enderror">
                <label for="Lokasi">Lokasi</label>
                <input id="Lokasi" type="text" name="Lokasi" value="{{ old('Lokasi', $beasiswa->Lokasi) }}" maxlength="100" required>
                @error('Lokasi') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f @error('MinSemester') f-err @enderror">
                <label for="MinSemester">Semester minimal</label>
                <input id="MinSemester" type="number" name="MinSemester" value="{{ old('MinSemester', $beasiswa->MinSemester) }}" min="1" max="14" required>
                @error('MinSemester') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f @error('MinIpk') f-err @enderror">
                <label for="MinIpk">IPK minimal</label>
                <input id="MinIpk" type="number" name="MinIpk" value="{{ old('MinIpk', $beasiswa->MinIpk) }}" min="0" max="4" step="0.01" required>
                @error('MinIpk') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f penuh @error('JumlahKursi') f-err @enderror">
                <label for="JumlahKursi">Kuota</label>
                <input id="JumlahKursi" type="number" name="JumlahKursi" value="{{ old('JumlahKursi', $beasiswa->JumlahKursi) }}" min="1" required>
                @error('JumlahKursi') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f @error('Dibuka') f-err @enderror">
                <label for="Dibuka">Dibuka</label>
                <input id="Dibuka" type="date" name="Dibuka" value="{{ old('Dibuka', $beasiswa->Dibuka ? \Carbon\Carbon::parse($beasiswa->Dibuka)->format('Y-m-d') : '') }}" required>
                @error('Dibuka') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f @error('Ditutup') f-err @enderror">
                <label for="Ditutup">Ditutup</label>
                <input id="Ditutup" type="date" name="Ditutup" value="{{ old('Ditutup', $beasiswa->Ditutup ? \Carbon\Carbon::parse($beasiswa->Ditutup)->format('Y-m-d') : '') }}" required>
                @error('Ditutup') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f penuh @error('status') f-err @enderror">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="dibuka" @selected(old('status', $beasiswa->status) === 'dibuka')>Dibuka</option>
                    <option value="ditutup" @selected(old('status', $beasiswa->status) === 'ditutup')>Ditutup</option>
                </select>
                @error('status') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f penuh @error('Deskripsi') f-err @enderror">
                <label for="Deskripsi">Deskripsi</label>
                <textarea id="Deskripsi" name="Deskripsi" rows="3" required>{{ old('Deskripsi', $beasiswa->Deskripsi) }}</textarea>
                @error('Deskripsi') <div class="pesan">{{ $message }}</div> @enderror
            </div>
            <div class="f penuh @error('SyaratUtama') f-err @enderror">
                <label for="SyaratUtama">Syarat utama</label>
                <textarea id="SyaratUtama" name="SyaratUtama" rows="3" required>{{ old('SyaratUtama', $beasiswa->SyaratUtama) }}</textarea>
                @error('SyaratUtama') <div class="pesan">{{ $message }}</div> @enderror
            </div>
        </div>
 
             <div class="bar">
            <button type="submit">Simpan perubahan</button>
            <a class="btn btn-ghost" href="{{ route('admin.beasiswa.index') }}">Batal</a>
        </div>
    </form>
 
</main>
 
<footer>
    ©2026 <b>Edu.com</b> — Beasiswa untuk semua.
</footer>
 
</body>
</html>
 