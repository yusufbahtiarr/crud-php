<?php
include_once("db.php");

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $result = pg_query($conn, "INSERT INTO users(name,email,phone) VALUES('$name','$email','$phone')");

    echo "Pengguna berhasil ditambahkan. <br><a href='index.php'>Lihat Data</a>";
}
?>