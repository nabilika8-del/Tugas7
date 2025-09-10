<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Jadwal Bus</title>
</head>
<body>
    <h2>Data Jadwal Bus</h2>
    <a href="tambah.php">+ Tambah Jadwal</a>
    <br><br>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama Bus</th>
            <th>Tujuan</th>
            <th>Jam Berangkat</th>
            <th>Harga Tiket</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = $koneksi->query("SELECT * FROM data_bus");
        while($row = $data->fetch_assoc()) {
            echo "<tr>
                <td>".$row['id_bus']."</td>
                <td>".$row['nama_bus']."</td>
                <td>".$row['tujuan']."</td>
                <td>".$row['jam_berangkat']."</td>
                <td>".$row['harga_tiket']."</td>
                <td>
                    <a href='edit.php?id=".$row['id_bus']."'>Edit</a> | 
                    <a href='hapus.php?id=".$row['id_bus']."' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
