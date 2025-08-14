<?php
include_once("db.php");

if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $result = pg_query($conn, "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id=$id");

    header("Location: index.php");
}
?>