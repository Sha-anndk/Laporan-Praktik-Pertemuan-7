<?php

// Class Induk: Tabungan (Uang Tabungan)
class Tabungan {
    // Protected: Hanya dapat diakses oleh class ini dan class turunannya.
    // Ini mengontrol akses langsung ke saldo dari luar.
    protected $saldo;

    // Constructor: Menetapkan saldo awal
    public function __construct($saldoAwal) {
        $this->saldo = $saldoAwal;
    }

    // Method Public: Getter untuk menampilkan saldo
    public function getSaldo() {
        return $this->saldo;
    }

    // Method Setor Tunai
    public function setorTunai($jumlah) {
        if ($jumlah > 0) {
            $this->saldo += $jumlah;
            return true;
        }
        return false;
    }

    // Method Tarik Tunai (dengan percabangan)
    public function tarikTunai($jumlah) {
        // Percabangan: memastikan saldo cukup
        if ($jumlah > 0 && $this->saldo >= $jumlah) {
            $this->saldo -= $jumlah;
            return true;
        }
        return false;
    }
}

// Class Anak: Siswa (Siswa 1, Siswa 2, Siswa 3)
class Siswa extends Tabungan {
    // Private: Hanya dapat diakses di dalam class Siswa.
    private $nama;
    
    // Constructor
    public function __construct($nama, $saldoAwal) {
        parent::__construct($saldoAwal); // Panggil constructor class induk
        $this->nama = $nama;
    }

    // Method Public: Getter untuk nama
    public function getNama() {
        return $this->nama;
    }
    
    // Method untuk menampilkan info
    public function info() {
        return "<b>{$this->nama}</b> | Saldo: Rp " . number_format($this->getSaldo(), 0, ',', '.');
    }
    
    // Konfirmasi Setor
    public function konfirmasiSetor($jumlah) {
        if ($this->setorTunai($jumlah)) {
            echo "Setor Rp " . number_format($jumlah) . " berhasil. Saldo saat ini: " . $this->info() . "<br>";
        }
    }
    
    // Konfirmasi Tarik
    public function konfirmasiTarik($jumlah) {
        if ($this->tarikTunai($jumlah)) {
            echo "Tarik Rp " . number_format($jumlah) . " berhasil. Saldo saat ini: " . $this->info() . "<br>";
        } else {
            echo "Tarik Rp " . number_format($jumlah) . " GAGAL. Saldo tidak cukup. Saldo: Rp " . number_format($this->getSaldo()) . "<br>";
        }
    }
}

// ----------------------------------------------------
// INSTANSIASI DAN EKSEKUSI
// ----------------------------------------------------

// F. Gunakan Array
$siswaData = [
    // Siswa 1
    new Siswa('Ardi', 50000), 
    // Siswa 2
    new Siswa('Budi', 75000),
    // Siswa 3
    new Siswa('Caca', 100000)
];

echo "<h2>1. Saldo Awal Masing-Masing Siswa</h2>";
foreach ($siswaData as $siswa) {
    echo $siswa->info() . "<br>";
}

echo "<hr>";

echo "<h2>2. Operasi Setor dan Tarik</h2>";

// Operasi Siswa 1 (Setor dan Tarik)
$siswa1 = $siswaData[0];
echo "<h3>[Operasi {$siswa1->getNama()}]</h3>";
$siswa1->konfirmasiSetor(25000); // Setor
$siswa1->konfirmasiTarik(10000); // Tarik

// Operasi Siswa 2 (Setor dan Tarik Gagal)
$siswa2 = $siswaData[1];
echo "<h3>[Operasi {$siswa2->getNama()}]</h3>";
$siswa2->konfirmasiSetor(5000); // Setor
$siswa2->konfirmasiTarik(100000); // Tarik (Gagal karena saldo tidak cukup - Percabangan)

echo "<hr>";

echo "<h2>3. Saldo Akhir Semua Siswa</h2>";
// F. Gunakan Perulangan
foreach ($siswaData as $siswa) {
    echo $siswa->info() . "<br>";
}

?>