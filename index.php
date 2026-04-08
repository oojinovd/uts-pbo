<?php
require 'proses.php';
require 'login.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>SIAKAD</title>
<style>
body{margin:0;font-family:Segoe UI;background:#0f172a;color:white}
.sidebar{width:220px;height:100vh;position:fixed;background:#020617;padding:20px}
.sidebar a{display:block;color:#94a3b8;padding:10px;text-decoration:none}
.main{margin-left:240px;padding:20px}
.card{background:#1e293b;padding:20px;border-radius:10px;margin-top:20px}
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.green{background:#22c55e}
.yellow{background:#facc15;color:black}
.red{background:#f43f5e}
button{padding:8px;border:none;background:#38bdf8;border-radius:6px}
input,select{width:100%;padding:10px;margin:10px 0;border:none;border-radius:6px}
.table{width:100%;border-collapse:collapse}
.table th,.table td{padding:10px;border-bottom:1px solid #334155}
.ipk{color:#38bdf8;font-weight:bold}
a{color:#38bdf8}
</style>
</head>
<body>

<div class="sidebar">
<h2>SIAKAD</h2>
<p>👤 <?= $_SESSION['user'] ?></p>
<a href="?page=dashboard">Dashboard</a>
<a href="?page=mahasiswa">Mahasiswa</a>
<a href="?page=nilai">Nilai</a>
<a href="?page=dosen">Dosen</a>
<a href="?logout=true" style="color:red">Logout</a>
</div>

<div class="main">

<?php if($page=='dashboard'): ?>
<div class="cards">
<div class="card green">Aktif<br><?= $aktif ?></div>
<div class="card yellow">Cuti<br><?= $cuti ?></div>
<div class="card red">DO<br><?= $do ?></div>
</div>
<?php endif; ?>

<?php if($page=='mahasiswa'): ?>
<div class="card">
<h3>Tambah Mahasiswa</h3>
<form method="POST">
<input type="text" name="nim" placeholder="NIM" required>
<input type="text" name="nama" placeholder="Nama" required>
<select name="status">
<option value="aktif">Aktif</option>
<option value="cuti">Cuti</option>
<option value="do">DO</option>
</select>
<button name="tambah_mhs">Tambah</button>
</form>
</div>

<div class="card">
<h3>Daftar Mahasiswa</h3>
<?php foreach($_SESSION['mahasiswa'] as $nim=>$data):
$mhs=unserialize($data); ?>
<form method="POST">
<input type="hidden" name="nim" value="<?= $nim ?>">
<input type="text" name="nama" value="<?= $mhs->getNama() ?>">
<select name="status">
<option value="aktif" <?= $mhs->getStatus()=='aktif'?'selected':'' ?>>Aktif</option>
<option value="cuti" <?= $mhs->getStatus()=='cuti'?'selected':'' ?>>Cuti</option>
<option value="do" <?= $mhs->getStatus()=='do'?'selected':'' ?>>DO</option>
</select>
<button name="edit_mhs">Edit</button>
<a href="?page=mahasiswa&hapus_mhs=<?= $nim ?>">Hapus</a>
</form><hr>
<?php endforeach; ?>
</div>
<?php endif; ?>

<?php if($page=='dosen'): ?>
<div class="card">
<h3>Tambah Dosen</h3>
<form method="POST">
<input type="text" name="nidn" placeholder="NIDN" required>
<input type="text" name="nama" placeholder="Nama Dosen" required>
<input type="text" name="matkul" placeholder="Mata Kuliah" required>
<button name="tambah_dosen">Tambah</button>
</form>
</div>

<div class="card">
<h3>Data Dosen</h3>
<?php foreach($_SESSION['dosen'] as $nidn=>$data):
$dsn=unserialize($data); ?>
<form method="POST">
<input type="hidden" name="nidn" value="<?= $nidn ?>">
<input type="text" name="nama" value="<?= $dsn->getNama() ?>">
<input type="text" name="matkul" value="<?= $dsn->getMatkul() ?>">
<button name="edit_dosen">Edit</button>
<a href="?page=dosen&hapus_dosen=<?= $nidn ?>">Hapus</a>
</form><hr>
<?php endforeach; ?>
</div>
<?php endif; ?>

<?php if($page=='nilai'): ?>
<div class="card">
<h3>Input Nilai</h3>
<form method="POST">
<select name="nim">
<?php foreach($_SESSION['mahasiswa'] as $nim=>$data): ?>
<option value="<?= $nim ?>"><?= $nim ?></option>
<?php endforeach; ?>
</select>

<select name="matkul" required>
<option value="">-- Pilih Mata Kuliah --</option>
<?php foreach($_SESSION['dosen'] as $data):
$dsn=unserialize($data); ?>
<option value="<?= $dsn->getMatkul() ?>">
<?= $dsn->getMatkul() ?> (<?= $dsn->getNama() ?>)
</option>
<?php endforeach; ?>
</select>

<input type="number" name="nilai" placeholder="Nilai" required>
<input type="number" name="sks" placeholder="SKS" required>
<button name="tambah_nilai">Tambah</button>
</form>
</div>

<div class="card">
<h3>KHS Mahasiswa</h3>
<?php foreach($_SESSION['mahasiswa'] as $data):
$mhs=unserialize($data); ?>
<h4><?= $mhs->getNama() ?> (<?= $mhs->getNIM() ?>) - <?= $mhs->getStatus() ?></h4>

<a href="?page=print&nim=<?= $mhs->getNIM() ?>" target="_blank"
style="display:inline-block;margin-bottom:10px;padding:6px 12px;background:#22c55e;border-radius:6px;color:white;text-decoration:none;">
🖨 Cetak KHS
</a>

<?php $mhs->cetak(); ?>
<hr>
<?php endforeach; ?>
</div>
<?php endif; ?>

</div>
</body>
</html>
