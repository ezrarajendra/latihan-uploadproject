<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM MAHASISWA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php"><h2><b>BACK to INDEX</b></h2></a>
    <h2>Form Mahasiswa</h2>
    <br>
    <form action="codemain.php" method="post">
        <fieldset id="form">
            <legend><b>Input Data Mahasiswa</b></legend>
            <table border="5" id="table">
                <tr>
                    <td>KODE MAHASISWA</td>
                    <td><input type="text" name="kode_mahasiswa"></td>
                </tr>
                <tr>
                    <td>NAMA</td>
                    <td><input type="text" name="nama"></td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td><input type="text" name="nim"></td>
                </tr>
                <tr>
                    <td>JURUSAN</td>
                    <td><input type="text" name="jurusan"></td>
                </tr>
                <tr>
                    <td>ALAMAT</td>
                    <td><input type="text" name="alamat"></td>
                </tr>
                <tr>
                    <td><input type="submit" name="submit" value="SUBMIT"></td>
                </tr>
            </table>
        </fieldset>
    </form>
</body>
</html>