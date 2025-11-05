<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT DATA MAHASISWA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php"><h2><b>BACK to INDEX</b></h2></a>
    <h2>Form Mahasiswa</h2>
    <br>
    <?php
        include 'koneksi.php';
        $kode_mahasiswa = $_GET['kode_mahasiswa'];
        $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE kode_mahasiswa='$kode_mahasiswa'");
        while($d = mysqli_fetch_array($data)){
    ?>
    <form action="editcode.php" method="post">
        <fieldset id="form">
            <legend><b>Edit Data Mahasiswa</b></legend>
            <table border="5" id="table">
                <tr>
                    <td>KODE MAHASISWA</td> 
                    <input type="hidden" name="kode_mahasiswa" value="<?php echo $d['kode_mahasiswa']; ?>">
                    <td><input type="text" name="kode_mahasiswa" value="<?php echo $d['kode_mahasiswa']; ?>"></td>
                </tr>
                <tr>
                    <td>NAMA</td>
                    <td><input type="text" name="nama" value="<?php echo $d['nama'];?>"></td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td><input type="text" name="nim" value="<?php echo $d['nim'];?>"></td>
                </tr>
                <tr>
                    <td>JURUSAN</td>
                    <td><input type="text" name="jurusan" value="<?php echo $d['jurusan'];?>"></td>
                </tr>
                <tr>
                    <td>ALAMAT</td>
                    <td><input type="text" name="alamat" value="<?php echo $d['alamat'];?>"></td>
                </tr>
                <tr>
                    <td><input type="submit" name="submit" value="SUBMIT"></td>
                </tr>
            </table>
        </fieldset>
    </form>
    <?php 
    }
    ?>
</body>
</html>