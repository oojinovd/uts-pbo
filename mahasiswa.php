<?php
if(isset($_POST['tambah_mhs'])){
    $_SESSION['mahasiswa'][$_POST['nim']] =
    serialize(new Mahasiswa($_POST['nim'],$_POST['nama'],$_POST['status']));
}

if(isset($_POST['edit_mhs'])){
    $mhs = unserialize($_SESSION['mahasiswa'][$_POST['nim']]);
    $mhs->setNama($_POST['nama']);
    $mhs->setStatus($_POST['status']);
    $_SESSION['mahasiswa'][$_POST['nim']] = serialize($mhs);
}

if(isset($_GET['hapus_mhs'])){
    unset($_SESSION['mahasiswa'][$_GET['hapus_mhs']]);
}
