<?php
interface CetakLaporan {
    public function cetak();
}

abstract class User {
    protected $nama;
    public function __construct($nama){ $this->nama=$nama; }
    public function getNama(){ return $this->nama; }
    public function setNama($nama){ $this->nama=$nama; }
}

class Mahasiswa extends User implements CetakLaporan {
    private $nim;
    private $status;
    private $nilai=[];

    public function __construct($nim,$nama,$status='aktif'){
        parent::__construct($nama);
        $this->nim=$nim;
        $this->status=$status;
    }

    public function getNIM(){ return $this->nim; }
    public function getStatus(){ return $this->status; }
    public function setStatus($s){ $this->status=$s; }

    public function tambahNilai($m,$n,$sks){
        $this->nilai[]=['matkul'=>$m,'nilai'=>$n,'sks'=>$sks];
    }

    public function hapusNilai($i){ unset($this->nilai[$i]); }

    public function hitungIPK(){
        $t=0;$s=0;
        foreach($this->nilai as $n){
            $t+=$n['nilai']*$n['sks'];
            $s+=$n['sks'];
        }
        return $s>0?$t/$s:0;
    }

    public function cetak(){
        echo "<table class='table'>
        <tr><th>Mata Kuliah</th><th>Nilai</th><th>SKS</th><th>Aksi</th></tr>";

        foreach($this->nilai as $i=>$n){
            echo "<tr>";

            echo "<td>";
            $namaDosen = "";
            if(isset($_SESSION['dosen'])){
                foreach($_SESSION['dosen'] as $d){
                    $dsn = unserialize($d);
                    if($dsn->getMatkul() == $n['matkul']){
                        $namaDosen = $dsn->getNama();
                        break;
                    }
                }
            }
            echo $n['matkul']."<br><small>($namaDosen)</small>";
            echo "</td>";

            echo "<td>{$n['nilai']}</td>";
            echo "<td>{$n['sks']}</td>";
            echo "<td><a href='?page=nilai&hapus_nilai={$this->nim}&index={$i}'>Hapus</a></td>";
            echo "</tr>";
        }

        echo "</table>";
        echo "<p class='ipk'>IPK: ".number_format($this->hitungIPK(),2)."</p>";
    }
}

class Dosen extends User implements CetakLaporan {
    private $nidn;
    private $matkul;

    public function __construct($nidn,$nama,$matkul){
        parent::__construct($nama);
        $this->nidn=$nidn;
        $this->matkul=$matkul;
    }

    public function getNIDN(){ return $this->nidn; }
    public function getMatkul(){ return $this->matkul; }
    public function setMatkul($m){ $this->matkul=$m; }

    public function cetak(){
        echo "<p>Dosen: {$this->nama} ({$this->nidn}) - {$this->matkul}</p>";
    }
}
