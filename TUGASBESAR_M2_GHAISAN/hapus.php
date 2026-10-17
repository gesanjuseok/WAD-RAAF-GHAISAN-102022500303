<?php

include 'koneksi.php';

$id = $_GET['id'];

$query = "delete FROM menu WHERE id = $id";

mysqli_query($conn, $query);

header("Location: index.php");
exit;

?>