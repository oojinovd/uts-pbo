<?php
if(isset($_POST['tambah_dosen'])){
    $_SESSION['dosen'][$_POST['nidn']] =
    serialize(new Dosen($_POST['nidn'],$_POST['nama'],$_POST['matkul']));
}

if(isset($_POST['edit_dosen'])){
    $dsn = unserialize($_SESSION['dosen'][$_POST['nidn']]);
    $dsn->setNama($_POST['nama']);
    $dsn->setMatkul($_POST['matkul']);
    $_SESSION['dosen'][$_POST['nidn']] = serialize($dsn);
}

if(isset($_GET['hapus_dosen'])){
    unset($_SESSION['dosen'][$_GET['hapus_dosen']]);
}
