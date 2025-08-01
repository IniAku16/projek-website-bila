<?php

$host     = "localhost";
$user     = "root";
$password = "";
$db       = "db_lamansekolah";

// Create connection
$kon = mysqli_connect($host, $user, $password, $db);

// Check connection
if (!$kon) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>
