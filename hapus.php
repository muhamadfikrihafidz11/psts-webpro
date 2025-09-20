<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $query = "DELETE FROM students WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        $message = "Data siswa berhasil dihapus";
        $message_type = "success";
    } else {
        $message = "Error: " . mysqli_error($koneksi);
        $message_type = "danger";
    }
    
    header("Location: index.php?message=" . urlencode($message) . "&message_type=" . urlencode($message_type));
    exit();
} else {
    header("Location: index.php");
    exit();
}

mysqli_close($koneksi);
?>
