<?php
include 'koneksi.php';
if (isset($_POST['register'])) {
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password', '$nama')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo '<script>alert("Register Berhasil")</script>';
        echo '<script>window.location="login.php"</script>';
    } else {
        echo 'Gagal Register';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER PAGE</title>
    <link rel="stylesheet" href="users.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <br>
    <h1><b>REGISTER</b></h1>
    <br>
    <form method="post">
        <fieldset id="form">
            <legend><b>Input Register Credentials</b></legend>
            <table border="5" id="table">
                <tr>
                    <td><input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required></td>
                </tr>
                <tr>
                    <td><input type="text" name="username" placeholder="Username" required></td>
                </tr>
                <tr>
                    <td><input type="password" name="password" placeholder="Password" required></td>
                </tr>
                <tr>
                    <td><input type="submit" name="register" value="REGISTER"></td>
                </tr>
            </table>
        </fieldset>
    </form>

    <br>
    <h3>Sudah punya akun? <a href="login.php"><b>Login disini</b></a></h3>
    
</body>
</html>