<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username'])) {
  header("Location: ../login.php");
  exit();
}

$admin_id = $_SESSION['id'] ?? 0;  // Ambil id admin login, pastikan disimpan saat login

// Pagination setup
$limit = 10; // jumlah data per halaman
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Ambil data admin kecuali admin yang sedang login
$query = "SELECT * FROM admin WHERE id != $admin_id ORDER BY id ASC LIMIT $start, $limit";
$result = mysqli_query($conn, $query);
if (!$result) {
  die("Gagal ambil data admin: " . mysqli_error($conn));
}

// Hitung total data admin (kecuali admin yang login)
$total_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM admin WHERE id != $admin_id");
if (!$total_result) {
  die("Gagal hitung data: " . mysqli_error($conn));
}
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_page = ceil($total_data / $limit);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      font-family: 'Segoe UI', sans-serif;
    }
    .container {
      animation: fadeIn 0.7s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    h2 {
      color: #333;
      font-weight: bold;
    }
    .btn-status {
      border: none;
      border-radius: 20px;
      padding: 6px 16px;
      font-weight: 500;
      transition: background 0.3s;
      color: white;
    }
    .btn-status[data-status="aktif"] {
      background-color: #28a745;
    }
    .btn-status[data-status="nonaktif"] {
      background-color: #6c757d;
    }
    .btn-status:hover {
      filter: brightness(1.1);
      cursor: pointer;
    }
    .btn-custom {
      border-radius: 25px;
      padding: 8px 20px;
      font-weight: bold;
    }
    .table th, .table td {
      vertical-align: middle !important;
    }
    .shadow-rounded {
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
      border-radius: 20px;
    }
    .table th {
      background-color: #f8f9fa;
      color: #333;
    }
    .pagination {
      justify-content: center;
    }
  </style>
</head>
<body>

  <div class="container mt-5 p-4 bg-white shadow-rounded">
    <h2 class="text-center mb-4">Manajemen Admin</h2>

    <div class="d-flex justify-content-end gap-2 mb-4">
      <a href="create_admin.php" class="btn btn-success btn-custom">+ Tambah Admin</a>
      <a href="dashboard1.php" class="btn btn-primary btn-custom">Kembali ke Dashboard</a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered text-center align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Email</th>
            <th>Username</th>
            <th>Password</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = $start + 1; // nomor urut per halaman
          while ($row = mysqli_fetch_assoc($result)) {
          ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['username']); ?></td>
            <td><?= htmlspecialchars($row['password']); ?></td>
            <td>
              <button class="btn-status"
                      data-id="<?= $row['id']; ?>"
                      data-status="<?= $row['status']; ?>"
                      >
                <?= ucfirst($row['status']); ?>
              </button>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav>
      <ul class="pagination">
        <?php for ($i=1; $i <= $total_page; $i++): ?>
          <li class="page-item <?= $i === $page ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>

  </div>

  <script>
    // Auto delete tiap 10 detik (biarkan tetap ada agar otomatis berjalan)
    setInterval(() => {
      fetch('delete.php')
        .then(res => res.text())
        .then(data => {
          if (data.trim() === 'berhasil') {
            location.reload();
          }
        });
    }, 10000);

    document.querySelectorAll('.btn-status').forEach(function(button) {
      const status = button.getAttribute('data-status');
      button.classList.add(status === 'aktif' ? 'bg-success' : 'bg-secondary');

      button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        fetch('nonaktif_admin.php?id=' + id)
          .then(res => res.text())
          .then(data => {
            if (data.trim() === 'berhasil') {
              location.reload();
            } else {
              alert('Gagal mengubah status');
            }
          });
      });
    });
  </script>

</body>
</html>
