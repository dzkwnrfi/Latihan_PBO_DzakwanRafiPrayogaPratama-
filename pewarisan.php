<?php

require_once 'tiket.php';

class TiketRegular extends Tiket {
    
    private $tipeAudio;
    private $lokasiBaris;

    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $hargaDasarTiket, $tipeAudio, $lokasiBaris) {
        
        parent::__construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $hargaDasarTiket);
        $this->tipeAudio = $tipeAudio;
        $this->lokasiBaris = $lokasiBaris;
    }

        public function hitungTotalHarga() {
        return $this->hargaDasarTiket * $this->jumlah_kursi;
    }

    // Implementasi Method Abstrak: Menampilkan fasilitas standar
    public function tampilkanInfoFasilitas() {
        return "Fasilitas Regular: Kursi Standard, Audio: " . $this->tipeAudio . ", Baris: " . $this->lokasiBaris;
    }
}
class TiketIMAX extends Tiket {
        private $kacamata3dId;
    private $efekGerakFitur;


    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $hargaDasarTiket, $tipeAudio, $lokasiBaris, $kacamata3dId, $efekGerakFitur) {
        
        parent::__construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $hargaDasarTiket);
        $this->kacamata3dId = $kacamata3dId;
        $this->efekGerakFitur = $efekGerakFitur;
    }

    
    public function hitungTotalHarga() {
        $biayaTambahanIMAX = 25000;
        return ($this->hargaDasarTiket + $biayaTambahanIMAX) * $this->jumlah_kursi;
    }

    public function tampilkanInfoFasilitas() {
        $info3d = $this->kacamata3dId ? "Ya (ID: " . $this->kacamata3dId . ")" : "Tidak";
        return "Fasilitas IMAX: Layar Lebar, Efek Gerak: " . $this->efekGerakFitur . ", Kacamata 3D: " . $info3d;
    }
}

class TiketVelvet extends Tiket {
    
    private $bantalSelimutPack;
    private $layananButler;

    
    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $hargaDasarTiket, $bantalSelimutPack, $layananButler) {
        parent::__construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $hargaDasarTiket);
        $this->bantalSelimutPack = $bantalSelimutPack;
        $this->layananButler = $layananButler;
    }

    
    public function hitungTotalHarga() {
        $biayaSurchargeVelvet = 50000;
        return ($this->hargaDasarTiket + $biayaSurchargeVelvet) * $this->jumlah_kursi;
    }

    public function tampilkanInfoFasilitas() {
        return "Fasilitas Velvet: Sofa Bed, Fasilitas: " . $this->bantalSelimutPack . ", Layanan: " . $this->layananButler;
    }
}