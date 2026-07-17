<?php
$peserta = [
    [
        'nama' => 'Reza Ibrahim',
        'umur' => 29,
        'tinggi' => 100.2,
        'alamat' => 'semper',
    ],
    [
        'nama' => 'Rudi',
        'umur' => 30 ,
        'tinggi' =>110.5,
        'alamat' => 'jln za',
    ],
    [
        'nama' => 'Roy',
        'umur' => 28,
        'tinggi' => 110.2,
        'alamat' =>'sukun',
    ],
    [
        'nama' => 'Redi',
        'umur' => 22 ,
        'tinggi' =>125.5,
        'alamat' => 'alur',
    ],
    [
        'nama' => 'Reni',
        'umur' => 25 ,
        'tinggi' =>119.5,
        'alamat' => 'lontar',
    ],
    [
        'nama' => 'Romeo',
        'umur' => 27 ,
        'tinggi' =>121.5,
        'alamat' => 'gereja tugu',
    ],
];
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
                <td><?= $p['alamat'] ?></td>
            </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</body>
</html>