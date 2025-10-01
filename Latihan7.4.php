<?php
// Analisis kemungkinan ERROR yang ada pada contoh dibawah ini

// buat class komputer
class komputer{

    // property dengan hak akses protected
    // PERBAIKAN: Mengubah dari 'private' menjadi 'protected' (Line 8)
    protected $jenis_processor = "Intel Core i7-4790 3.6Ghz"; 
    protected $jenis_RAM = "DDR 4";
    public $jenis_VGA = "PCI Express";

    public function tampilkan_processor(){
        return $this->jenis_processor;
    }

    public function tampilkan_jenisprocessor(){
        return $this->jenis_processor;
    }

    // PERBAIKAN: Mengubah dari 'private' menjadi 'protected' (Line 20)
    protected function tampilkan_ram(){ 
        return $this->jenis_RAM;
    }

    protected function tampilkan_vga(){
        return $this->jenis_VGA;
    }

    public function tampilkan_vga2(){
        return $this->jenis_VGA;
    }
}

// buat class laptop
class laptop extends komputer{

    public function display_processor(){
        // Line 37 sekarang benar karena $jenis_processor adalah protected
        return $this->jenis_processor;
    }

    public function display_processor2(){
        return $this->tampilkan_processor();
    }

    public function display_ram(){
        return $this->jenis_RAM;
    }

    public function display_ram2(){
        // Line 49 sekarang benar karena tampilkan_ram() adalah protected
        return $this->tampilkan_ram();
    }

    public function display_vga(){
        return $this->tampilkan_vga();
    }

    // PERBAIKAN: Mengubah dari 'private' menjadi 'public' (Line 56)
    public function display_processorkomputer(){ 
        // Line 57 sekarang benar karena $jenis_processor adalah protected
        return $this->jenis_processor;
    }
}

// buat objek dari class laptop (instansiasi)
$komputer = new komputer();
$laptop = new laptop();

// jalankan method dari class komputer
echo "Line 66 : ".$komputer->tampilkan_processor()."<br />";
echo "Line 67 : ".$laptop->display_processor()."<br />";
echo "Line 68 : ".$laptop->display_processor2()."<br />";
echo "Line 69 : ".$laptop->tampilkan_jenisprocessor()."<br />";
echo "Line 70 : ".$laptop->display_ram()."<br />";
echo "Line 71 : ".$laptop->display_vga()."<br />";
// Line 72 sekarang benar karena display_processorkomputer() adalah public
echo "Line 72 : ".$laptop->display_processorkomputer()."<br />";
?>