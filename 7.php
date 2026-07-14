<!--
function: sekumpulan kode yang dapat digunakan berulang kali
--->

<?php

function salam($nama = "Budi")
{
    return "Haloo $nama, selamat datang di PHP <br>";
}

echo salam ("Rudi"); //memanggil function salam
echo salam ("Ales"); //memanggil function salam
echo salam ("Arif"); //memanggil function salam
echo salam ("Ida"); //memanggil function salam


