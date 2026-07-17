<!--Looping di PHP-->

<?php

for($i = 10; $i > 0; $i--) {
    echo "Perulangan ke-$i <br>"; // perulangan for 
}

$i = 9;

$j = 1;
while ($j <= 10) {
    echo "Perulangan ke-$j <br>"; //perulangan while
    $j++;
}

$k = 1;
do {
    echo "Perulangan ke-$k <br>"; // perulangan do while
    $k++;
} while ($k <= 10);

// tipe data array
$buah = array ("Apel", "Mangga", "Jeruk");
// 0, 1, 2
$buah [] ="Pisang"; // menambahkan data array
foreach ($buah as $key => $item) {
    echo "Index: $key, Nilai: $item <br>";
} 

