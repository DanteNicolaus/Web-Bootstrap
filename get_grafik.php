<?php
include("koneksi.php");

$data = [];
$query = mysqli_query($koneksi, "SELECT * FROM grafik1 ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($query)) {
  $data[] = [
    'produk' => $row['produk'],
    'jumlah' => (int)$row['jumlah']
  ];
}

header('Content-Type: application/json');
echo json_encode($data);
?>

