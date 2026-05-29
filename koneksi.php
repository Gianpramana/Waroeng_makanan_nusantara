<?php
$conn = mysqli_connect("localhost", "root", "", "Waroeng_makanan_nusantara");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>