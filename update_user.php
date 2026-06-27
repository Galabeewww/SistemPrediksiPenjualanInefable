<?php
session_start();
if (!isset($_SESSION['username']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'direktur_operasional')) {
    header("Location: index.php");
    exit();
}

require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET role='$role' WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "User role updated successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    header("Location: user_info.php");
    exit();
}