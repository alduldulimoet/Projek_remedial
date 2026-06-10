<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM buku WHERE id='$id'");

$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Buku</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<form action="update.php" method="POST">

<input type="hidden" name="id"
value="<?= $d['id']; ?>">

<input type="text" name="judul"
value="<?= $d['judul']; ?>">

<input type="text" name="penulis"
value="<?= $d['penulis']; ?>">

<input type="text" name="penerbit"
value="<?= $d['penerbit']; ?>">

<input type="number" name="tahun"
value="<?= $d['tahun_terbit']; ?>">

<button type="submit">
Update
</button>

</form>

</body>
</html>