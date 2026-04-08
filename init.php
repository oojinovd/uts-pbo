<?php
session_start();

$akun = ['admin' => '123'];

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if(isset($akun[$user]) && $akun[$user] == $pass){
        $_SESSION['login'] = true;
        $_SESSION['user'] = $user;
        header("Location: ?");
        exit;
    } else {
        $error = "Username / Password salah!";
    }
}

if(isset($_GET['logout'])){
    session_destroy();
    header("Location: ?");
    exit;
}

if(!isset($_SESSION['mahasiswa'])) $_SESSION['mahasiswa']=[];
if(!isset($_SESSION['dosen'])) $_SESSION['dosen']=[];

$page = $_GET['page'] ?? 'dashboard';
