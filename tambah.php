<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal Bus</title>
</head>
<body>
    <h2>Tambah Jadwal Bus</h2>
    <form method="post">
        Nama Bus: <input type="text" name="nama_bus" required><br><br>
        Tujuan: <input type="text" name="tujuan" required><br><br>
        Jam Berangkat: <input type="time" name="jam_berangkat" required><br><br>
        Harga Tiket: <input type="number" name="harga_tiket" required><br><br>
        <input type="submit" name="simpan" value="Simpan">
    </form>

    <?php
    if(isset($_POST['simpan'])){
        $nama = $_POST['nama_bus'];
        $tujuan = $_POST['tujuan'];
        $jam = $_POST['jam_berangkat'];
        $harga = $_POST['harga_tiket'];

        $koneksi->query("INSERT INTO data_bus (nama_bus, tujuan, jam_berangkat, harga_tiket) 
                         VALUES ('$nama','$tujuan','$jam','$harga')");
        header("Location: index.php");
    }
    ?>
</body>
</html>
