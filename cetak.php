<?php
if($page=='print' && isset($_GET['nim'])){
    $mhs = unserialize($_SESSION['mahasiswa'][$_GET['nim']]);

    echo "<html><head><title>Cetak KHS</title>
    <style>
    body{font-family:Arial;padding:20px}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #000;padding:8px;text-align:center}
    </style>
    </head>
    <body onload='window.print()'>
    <h2>KHS Mahasiswa</h2>
    <p>Nama: {$mhs->getNama()}</p>
    <p>NIM: {$mhs->getNIM()}</p>
    <p>Status: {$mhs->getStatus()}</p>";
    $mhs->cetak();
    echo "</body></html>";
    exit;
}
