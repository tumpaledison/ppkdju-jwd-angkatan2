<?php


//if: logika percabangan yan digunakan untuk menentukan alur program berdasarkan kondisi tertentu

$nama = "Reza";
if ($nama == "Reza"){
    echo "Nama saya adalah Reza";   
} else {
    echo "Nama saya bukan Reza";
}

$nilai = 75 ;    
if ($nilai >=75){
    echo "<br>";
    echo "Selamat, Anda lulus";
} else {
    echo "<br>";
    echo "Maaf, Anda tidak lulus";
}

// >  : lebih besar
// <  : lebih keci
// >= : lebih besar atau sama dengan
// <= : lebih kecil atau sama dengan
// == : sama dengan
// != : tidak sama dengan
$peserta = [
    [
        'nama' => 'Reza Ibrahim',
        'umur' => 29,
        'tinggi' => 100.2,
        'kelas' => "A",
        'alamat' => 'semper',
    ],
    [
        'nama' => 'Rudi',
        'umur' => 15 ,
        'tinggi' =>110.5,
        'kelas' => "B",
        'alamat' => 'jln za',
    ],
    [
        'nama' => 'Roy',
        'umur' => 28,
        'tinggi' => 110.2,
        'kelas' => "C",
        'alamat' =>'sukun',
    ],
    [
        'nama' => 'Redi',
        'umur' => 14,
        'tinggi' =>"D",
        'alamat' => 'alur',
    ],
    [
        'nama' => 'Reni',
        'umur' => 25 ,
        'tinggi' =>119.5,
        'kelas' => "E",
        'alamat' => 'lontar',
    ],
    [
        'nama' => 'Romeo',
        'umur' => 27 ,
        'tinggi' =>121.5,
        'kelas' => "F",
        'alamat' => 'gereja tugu',
    ],
];
echo "<br>";

$hari = "Kamis";
switch ($hari) {
    case "Senin":
        echo "Hari ini adalah hari Senin";
        break;
    case "Selasa":
        echo "Hari ini adalah hari Selasa";
        break;
    default:
        echo "Hari ini bukan hari Senin atau Selasa";
        break;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar PHP</title>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>Table Data Peserta</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Tinggi</th>
                <th>Keterangan</th>
                <th>Kelas</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($peserta as $index =>$p): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= $p['nama'] ?></td>
                <td><?= $p['umur']?></td>
                <td><?= $p['tinggi']?></td>
                <td>
                    <?php if($p['umur']>=17):?>
                        Sudah memiliki KTP
                    <?php else: ?>
                        Belum memiliki KTP
                        <?php endif?>

                    <!-- <?php echo ($p['umur'] >=17) ? 'Sudah memiliki KTP' : 'Belum memiliki KTP'?> ----cara lain yg lebih cepat-->

                </td>
                <td>
                    <?php 
                    switch ( $p ['kelas']) {       
                        case "A":
                            echo "Desain Grafis";
                            break;
                        case "B":
                            echo "Junior Web Developer";
                            break;
                        case "C":
                            echo "Cyber Security";
                            break;
                        case "D":
                            echo "Bahasa Inggris";
                            break;
                        case "E":
                            echo "Sysm Data";
                            break;
                         case "F":
                            echo "AC Central";    
                            break;
                        default:
                             echo "Jurusan/Kelas tidak terdaftar";
                        }
                        ?>
                </td>

                <td><?= $p['alamat'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>