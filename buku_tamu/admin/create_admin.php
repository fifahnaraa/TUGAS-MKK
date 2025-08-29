<?php
include '../koneksi.php';

$error = "";
$message = ""; // buat menampung pesan info/error dari cek email

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = $_POST['email'];
  $username = $_POST['username'];
  $password = $_POST['password'];

  if (!empty($email) && !empty($username) && !empty($password)) {
    // Cek apakah email sudah terdaftar
    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
      $message = "<div class='alert alert-danger mt-3'>Email <strong>" . htmlspecialchars($email) . "</strong> sudah terdaftar. Silakan gunakan email lain.</div>";
    } else {
      // Tambahkan status default = 'nonaktif'
      $query = "INSERT INTO admin (email, username, password, status) 
                VALUES ('$email', '$username', '$password', 'nonaktif')";

      if (mysqli_query($conn, $query)) {
        header("Location: t_admin.php?success=1");
        exit;
      } else {
        $error = "Gagal menambahkan admin: " . mysqli_error($conn);
      }
    }
  } else {
    $error = "Semua field wajib diisi.";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #83a4d4, #b6fbff);
      padding: 30px;
      font-family: Arial, sans-serif;
    }
    .form-container {
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      max-width: 600px;
      margin: auto;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body>

<div class="form-container">
  <h4 class="mb-4">Tambah Admin</h4>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <!-- Pesan khusus cek email -->
  <?= $message ?>

  <form method="POST">
    <div class="mb-3">
      <label for="email" class="form-label">Email:</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
      <label for="username" class="form-label">Username:</label>
      <input type="text" class="form-control" id="username" name="username" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password:</label>
      <input type="text" class="form-control" id="password" name="password" required>
    </div>

    <div class="d-flex justify-content-between">
      <a href="t_admin.php" class="btn btn-secondary">Kembali</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>

</body>
</html>
