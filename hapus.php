<?php
include "koneksi.php";
$id = $_GET['id'];
$koneksi->query("DELETE FROM data_bus WHERE id_bus=$id");
header("Location: index.php");
?>
