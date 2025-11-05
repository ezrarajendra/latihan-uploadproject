<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TABEL MAHASISWA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <br>
    <a href="main.php"><b><h2>TAMBAH</h2></b></a>

    <h1>DATA MAHASISWA</h1>
    <table border="5" id="table">
        <tr>
            <th>KODE MAHASISWA</th>
            <th>NAMA</th>
            <th>NIM</th>
            <th>JURUSAN</th>
            <th>ALAMAT</th>
            <th>AKSI</th>
        </tr>
    <?php
        include 'koneksi.php';
        $data = mysqli_query($koneksi,"select * from mahasiswa");
        while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $d['kode_mahasiswa']; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['nim']; ?></td>
                <td><?php echo $d['jurusan']; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td>
                    <a href="edit.php?kode_mahasiswa=<?php echo $d['kode_mahasiswa']; ?>">EDIT</a>
                    <a href="delete.php?kode_mahasiswa=<?php echo $d['kode_mahasiswa']; ?>">HAPUS</a>
                </td>
            </tr>
            <?php 
        }
        ?>
    </table>
    <br>
    <br>
    <br>
    <a href="login.php"><b>LOGIN PAGE</b></a>
</body>
</html>