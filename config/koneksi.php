<?php 

$servername = "localhost";
$username = "root";
$password = "";
$database = "db_ruang_muslimah";

// membuat koneksi
$conn = mysqli_connect($servername, $username, $password, $database);

if(!$conn){
    die("Koneksi Gagal: ". mysqli_connect_error());
}


?>