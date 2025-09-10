<?php include "koneksi.php"; 
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM data_bus WHERE id_bus=$id");
$row = $data->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal Bus</title>
</head>
<body>
    <h2>Edit Jadwal Bus</h2>
    <form method="post">
        Nama Bus: <input type="text" name="nama_bus" value="<?php echo $row['nama_bus']; ?>" required><br><br>
        Tujuan: <input type="text" name="tujuan" value="<?php echo $row['tujuan']; ?>" required><br><br>
        Jam Berangkat: <input type="time" name="jam_berangkat" value="<?php echo $row['jam_berangkat']; ?>" required><br><br>
        Harga Tiket: <input type="number" name="harga_tiket" value="<?php echo $row['harga_tiket']; ?>" required><br><br>
        <input type="submit" name="update" value="Update">
    </form>

    <?php
    if(isset($_POST['update'])){
        $nama = $_POST['nama_bus'];
        $tujuan = $_POST['tujuan'];
        $jam = $_POST['jam_berangkat'];
        $harga = $_POST['harga_tiket'];

        $koneksi->query("UPDATE data_bus SET 
                         nama_bus='$nama', 
                         tujuan='$tujuan', 
                         jam_berangkat='$jam', 
                         harga_tiket='$harga' 
                         WHERE id_bus=$id");
        header("Location: index.php");
    }
    ?>
</body>
</html>
