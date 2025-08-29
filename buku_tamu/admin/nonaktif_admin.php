<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];

  $query = "SELECT status FROM admin WHERE id = $id";
  $result = mysqli_query($conn, $query);

  if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $status_baru = ($row['status'] == 'aktif') ? 'nonaktif' : 'aktif';

    $update = "UPDATE admin SET status = '$status_baru' WHERE id = $id";
    if (mysqli_query($conn, $update)) {
      echo "berhasil";
    } else {
      echo "gagal update";
    }
  } else {
    echo "data tidak ditemukan";
  }
} else {
  echo "id tidak diberikan";
}
?>
