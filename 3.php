<!--
    Array : tipe data yang bisa menampun lebih dari satu nilai dalam satu variabel.
    Array dapat menampung berbagai tipe data, seperti string, integer, float, boolean,
>

<?php

$buah = array("apel", "jeruk", "mangga", "pisang");
$buah = ["apel", "jeruk", "mangga", "pisang"];
// index dimulai dari 0, 1, 2, 3
echo $buah [0] ."". $buah [1]."".$buah[2]."".$buah[3];

foreach($buah as $index=> $b){
    echo "<b>";
    echo $b;
}

// tidak pakai array
// $buah1 = "apel";
// $buah2 = "jeruk";

//array associative menggunakan string/kalimat sebagai index

$siswa = [
    "nama" => "Budi Sudarsono"
    "umur" => 25,
    "tinggi" => 175.5
    "alamat" => "Jl. Raya No.123"
 ];
$peserta = [
    [
        'nama' => 'Reza Ibrahim',
        'umur' => 25;
        'tinggi' => 100.2;
    ],
    [
        'nama' => 'Rudi',
        'umur' => 3 ;
        'tinggi' --175.5;
    ],
];


echo "Nama siswa:" .$siswa['nama'];
echo "<br>";
echo "Peserta 1:" .$peserta[0]['nama'];
echo "<br>"
echo "Peserta 2:".$peserta[1]['nama'];

foreach($peserta as $index => $value){
    echo "<br>";
    echo "Peserta ke-" .($index + 1) . ":".$value['nama'];
}