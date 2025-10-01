<?php
//class manusia
class manusia{
    //menentukan property dengan protected
    protected $nama = "Ardi";
    var $kelas = "SI 2";

    //method protected
    protected function nama(): string{
        return "Nama : " . $this->nama;
    }

    public function tampilkan_nama(): string{
        return $this->nama();
    }

    // PERBAIKAN DI SINI: Mengubah dari 'protected' menjadi 'public'
    public function tampilkan_kelas(): string{
        return "Kelas : " . $this->kelas;
    }
}

//instansiasi class manusia
$manusia = new manusia();

//memanggil method public tampilkan_nama dari class manusia
echo $manusia->tampilkan_nama() . "<br />";
echo $manusia->tampilkan_kelas(); // Line 27 sekarang berjalan karena method sudah public
?>