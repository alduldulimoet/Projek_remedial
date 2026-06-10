<?php

include 'koneksi.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$penulis = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun'];

mysqli_query($conn,
"UPDATE buku SET
judul='$judul',
penulis='$penulis',
penerbit='$penerbit',
tahun_terbit='$tahun'
WHERE id='$id'");

header("location:index.php");

?>