<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Tambah Buku</h2>

<form action="simpan.php" method="POST">

<input type="text" name="judul" placeholder="Judul Buku" required>

<input type="text" name="penulis" placeholder="Penulis" required>

<input type="text" name="penerbit" placeholder="Penerbit" required>

<input type="number" name="tahun" placeholder="Tahun Terbit" required>

<button type="submit">Simpan</button>

</form>

</body>
</html>