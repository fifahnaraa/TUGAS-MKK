<?php
include '../koneksi.php'; // sesuaikan path
$message = '';
$show_password_form = false;
$show_back_to_login = false;

// Cek email saat tombol "Cek Email" ditekan
if (isset($_POST['cek_email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $query = "SELECT * FROM admin WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $show_password_form = true;
        $message = "<div class='alert success'>Email ditemukan! Silakan masukkan password baru.</div>";
    } else {
        $message = "<div class='alert error'>Email tidak ditemukan!</div>";
    }
}

// Update password saat tombol "Simpan Password" ditekan
if (isset($_POST['simpan_password'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password_baru = mysqli_real_escape_string($conn, $_POST['password_baru']);

    $update = "UPDATE admin SET password = '$password_baru' WHERE email = '$email'";
    if (mysqli_query($conn, $update)) {
        $message = "<div class='alert success'>Password berhasil diperbarui!</div>";
        $show_back_to_login = true;
    } else {
        $message = "<div class='alert error'>Gagal memperbarui password!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ganti Password</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, rgb(228, 226, 230));
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .container {
      background: #fff;
      padding: 40px;
      width: 100%;
      max-width: 400px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    input:focus {
      border-color: #3498db;
      outline: none;
      box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    }

    button {
      width: 100%;
      padding: 12px;
      border: none;
      background: #3498db;
      color: white;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    button:hover {
      background: #2980b9;
    }

    .back-button {
      display: block;
      text-align: center;
      margin-top: 10px;
      padding: 10px;
      background-color: #95a5a6;
      color: white;
      text-decoration: none;
      border-radius: 6px;
    }

    .back-button:hover {
      background-color: #2980b9;
    }

    .alert {
      margin-top: 20px;
      padding: 12px;
      border-radius: 6px;
      text-align: center;
      font-size: 15px;
    }

    .success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Ganti Password Admin</h2>

  <?php if (!$show_password_form && !isset($_POST['simpan_password'])): ?>
    <form method="POST" action="">
      <input type="email" name="email" placeholder="Masukkan email anda" required>
      <button type="submit" name="cek_email">Cek Email</button>
      <a href="index.php" class="back-button">Kembali</a>
    </form>
  <?php elseif ($show_password_form): ?>
    <form method="POST" action="">
      <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
      <input type="text" name="password_baru" placeholder="Masukkan password baru" required>
      <button type="submit" name="simpan_password">Simpan Password</button>
      <a href="index.php" class="back-button">Kembali</a>
    </form>
  <?php endif; ?>

  <?= $message ?>

  <?php if ($show_back_to_login): ?>
    <a href="index.php" class="back-button">Kembali ke Login</a>
  <?php endif; ?>
</div>

</body>
</html>