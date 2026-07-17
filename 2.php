<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar PHP</title>
</head>
<body>
    <h1> Belajar PHP</h1>
    <?php
        $namaDepan = "Budi";
        $namaBelakang = "Sudarsono";\
        $umur = 25;
        $tinggi = 175.5;

        echo "<p>Nama Depan : " .$namaDepan."</p>";
        echo "<p>Nama Belakang : ".$namaBelakang."</p>";
        echo "<p>Umur : ".$umur."</p>";
        echo "<p>Tinggi : ".$tinggi."</p>";
    ?>
    <p>Nama Depan : <?php echo $namaDepan ?></p>
    <p>Nama namaBelakang</p>
    <p>Umur : <?php echo $umur ?></p>
    <p>Tinggi : <?php echo $tinggi ?></p><

   
</body>
</html>