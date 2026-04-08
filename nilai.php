<?php
if(isset($_POST['tambah_nilai'])){
    $mhs = unserialize($_SESSION['mahasiswa'][$_POST['nim']]);
    $mhs->tambahNilai($_POST['matkul'],$_POST['nilai'],$_POST['sks']);
    $_SESSION['mahasiswa'][$_POST['nim']] = serialize($mhs);
}

if(isset($_GET['hapus_nilai'])){
    $mhs = unserialize($_SESSION['mahasiswa'][$_GET['hapus_nilai']]);
    $mhs->hapusNilai($_GET['index']);
    $_SESSION['mahasiswa'][$_GET['hapus_nilai']] = serialize($mhs);
}
