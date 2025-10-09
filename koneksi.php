<?php
$host = "localhost";  
$user = "user20232024";        
$pass = "aSO1Xz";            
$db   = "user20232024";  

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());

}
?>
