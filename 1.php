<?php

// bahasa pemrograman berbasis server-side scripting
// digunakan untuk pengembangan web dan dapat disisipkan ke dalam HTML
// PHP awalnya dibuat oleh Rasmus Lerdrof pada tahun 1994,  PHP adalah singkatan dari "PHP: Hypertext Preprocessor".

// echo ''; //string :admin@gmail.com
// echo ""; //string

echo "Hello World";

// variable: penampung data yang dapat berubah-ubah selama program berjalan.

$variable = "ini adalah variable"; //string
echo"<br>";
$nama = "Budi Sudarsono"; //string
echo $nama; ///output : Budi Sudarsono
echo "<br>";
echo $variable; //output ini adalah variable
echo "<br>";

$namaDepan = "Budi"; //string
$namaBelakang = "Sudarsono"; //string
//concatination :penggabungan dua string atau lebih menjadi satu string.
echo $namaDepan ." ".$namaBelakang; //output: Budi Sudarsono
echo "<br>";
echo $namaDepan . "<br>" . $namaBelakang; //output: Budi Sudarsono

$umur = 25; //integer
$tinggi = 175.5; //float
echo "<br>";
echo " Umur saya adalah ".$umur. "tahun";
echo "<br>";
echo "Tinggi saya adalah" .$tinggi . "cm";
