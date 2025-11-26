<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$query = "DELETE FROM users WHERE id = $id";
mysqli_query($conn, $query);

header("Location: index.php");
exit;

