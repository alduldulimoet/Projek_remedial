<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Data Buku Perpustakaan</h1>

<a href="tambah.php" class="btn">Tambah Buku</a>

<table>
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM buku");

while($d = mysqli_fetch_array($data)){
?>

<tr>
    <td><?= $d['id']; ?></td>
    <td><?= $d['judul']; ?></td>
    <td><?= $d['penulis']; ?></td>
    <td><?= $d['penerbit']; ?></td>
    <td><?= $d['tahun_terbit']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id']; ?>">Edit</a>
        |
        <a href="hapus.php?id=<?= $d['id']; ?>">Hapus</a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>