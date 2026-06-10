<?php

include 'koneksi.php';

$judul = $_POST['judul'];
$penulis = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun'];

mysqli_query($conn,
"INSERT INTO buku
(judul,penulis,penerbit,tahun_terbit)
VALUES
('$judul','$penulis','$penerbit','$tahun')");

header("location:index.php");

?>