<?php
$aktif=$cuti=$do=0;
foreach($_SESSION['mahasiswa'] as $data){
    $mhs=unserialize($data);
    if($mhs->getStatus()=='aktif') $aktif++;
    if($mhs->getStatus()=='cuti') $cuti++;
    if($mhs->getStatus()=='do') $do++;
}
