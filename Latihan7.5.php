<?php
// 1. class abstract (abstract class) didefinisikan sebagai class yang tidak bisa diinstansiasi menjadi object.
// 2. Sebuah class abstract setidaknya memiliki satu method abstract (abstract method)
// 3. Untuk menggunakan sebuah class abstract, kita harus membuat class turunan dari class abstract tersebut.
// 4. Tujuan dari dibuat abstract class adalah agar setiap class turunan menggunakan method abstract pada class induk secara fleksibel.
// 5. Jadi pada method abstrak di class induk hanya terdapat signature saja tanpa isi (koskrit).

abstract class Hewan {
    abstract public function Makan();
    abstract public function Bergerak();
    abstract public function Beranak();
}

class Burung extends Hewan {
    public function Makan() {
        return "Burung makan biji-bijian<br />";
    }

    public function Bergerak() {
        return "Burung bergerak dengan berjalan, terbang dan melompat<br />";
    }

    public function Beranak() {
        return "Burung beranak dengan bertelur<br />";
    }
}

class Kambing extends Hewan {
    public function Makan() {
        return "Kambing makan rumput<br />";
    }

    public function Bergerak() {
        return "Kambing bergerak dengan berjalan dan berlari<br />";
    }

    public function Beranak() {
        return "Kambing beranak dengan melahirkan<br />";
    }
}

$burung = new Burung();
$kambing = new Kambing();

echo "<b>Perilaku Burung :</b><br />";
echo $burung->Makan();
echo $burung->Bergerak();
echo $burung->Beranak();

echo "<br />";

echo "<b>Perilaku Kambing :</b><br />";
echo $kambing->Makan();
echo $kambing->Bergerak();
echo $kambing->Beranak();
?>