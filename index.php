<?php
include_once("db.php");

$result = pg_query($conn, "SELECT id, name, email, phone FROM users ORDER BY id DESC");
if (!$result) {
    die("Query gagal: " . pg_last_error($conn));
}
?>

<html>
<head>
    <title>CRUD PHP</title>
</head>
<body>
    <a href="add.php">Tambah Pengguna Baru</a><br/><br/>

    <table width='40%' border="1">
        <tr>
            <th>Nama</th> <th>Email</th> <th>Phone</th> <th>Aksi</th>
        </tr>
        <?php
        while($user_data = pg_fetch_array($result)) {
            echo "<tr>";
            echo "<td>".$user_data['name']."</td>";
            echo "<td>".$user_data['email']."</td>";
            echo "<td>".$user_data['phone']."</td>";
            echo "<td><a href='edit.php?id=$user_data[id]'>Edit</a> | <a href='delete.php?id=$user_data[id]'>Hapus</a></td></tr>";
        }
        ?>
    </table>
</body>
</html>