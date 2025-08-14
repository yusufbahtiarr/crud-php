<?php
include_once("db.php");

$id = $_GET['id'];

$result = pg_query($conn, "DELETE FROM users WHERE id=$id");

header("Location:index.php");
?>