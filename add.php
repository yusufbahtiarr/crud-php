<html>
<head>
    <title>Tambah Pengguna</title>
</head>
<body>
    <a href="index.php">Kembali ke Beranda</a>
    <br/><br/>
    <form action="add_process.php" method="post">
        <table width="25%">
            <tr>
                <td>Nama</td>
                <td><input type="text" name="name"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="email"></td>
            </tr>
            <tr>
                <td>Phone</td>
                <td><input type="text" name="phone"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body>
</html>