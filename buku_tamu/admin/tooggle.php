<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $res = mysqli_query($conn, "SELECT level FROM admin WHERE id = $id");
  $row = mysqli_fetch_assoc($res);

  if ($row) {
    $current = strtolower($row['level']);
    $new = ($current == 'on' || $current == 'on') ? 'off' : 'on';
    mysqli_query($conn, "UPDATE admin SET level = '$new' WHERE id = $id");
    echo $new;
  }
}
