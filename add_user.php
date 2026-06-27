<?php
session_start();
if (!isset($_SESSION['username']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'direktur_operasional')) {
    header("Location: index.php");
    exit();
}

require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['nama'];
    $email = $_POST['email'];
    $jabatan = $_POST['jabatan'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);  // Assuming MD5 hashing
    $role = $_POST['role'];
    $status = 'active';  // Assuming you want the user to be active upon creation

    $sql = "INSERT INTO users (nama, email, jabatan, username, password, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $name, $email, $jabatan, $username, $password, $role, $status);

    if ($stmt->execute()) {
        header("Location: user_info.php?message=User added successfully.");
    } else {
        header("Location: manage_users.php?message=Error adding user.");
    }
    $stmt->close();
    $conn->close();
}