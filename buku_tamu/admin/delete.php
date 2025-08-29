<?php
include '../koneksi.php';

// Hapus semua admin yang status-nya nonaktif
$query = "DELETE FROM admin WHERE status = 'nonaktif'";
if (mysqli_query($conn, $query)) {
  echo "berhasil";
} else {
  echo "gagal";
}
?>
