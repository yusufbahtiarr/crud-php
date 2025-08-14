<?php
include_once("db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    die("ID tidak ditemukan.");
}

$result = pg_query($conn, "SELECT * FROM users WHERE id=$id");
$user_data = pg_fetch_array($result);

if (!$user_data) {
    die("Data pengguna tidak ditemukan.");
}

$name = $user_data['name'];
$email = $user_data['email'];
$phone = $user_data['phone'];
?>

<html>
<head>
    <title>Edit Pengguna</title>
</head>
<body>
    <a href="index.php">Kembali ke Beranda</a>
    <br/><br/>

    <form name="update_user" method="post" action="edit_process.php">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="name" value="<?php echo $name;?>"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="text" name="email" value="<?php echo $email;?>"></td>
            </tr>
            <tr>
                <td>Phone</td>
                <td><input type="text" name="phone" value="<?php echo $phone;?>"></td>
            </tr>
            <tr>
                <td><input type="hidden" name="id" value=<?php echo $_GET['id'];?>></td>
                <td><input type="submit" name="update" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>