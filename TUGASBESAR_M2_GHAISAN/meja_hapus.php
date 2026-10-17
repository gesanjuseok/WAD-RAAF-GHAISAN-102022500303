<?php
require 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: meja.php'); exit; }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { header('Location: meja.php'); exit; }
$stmt = mysqli_prepare($conn, 'DELETE FROM meja WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
header('Location: meja.php');
exit;
