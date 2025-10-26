 <?php
    session_start();
    require_once '../../config/database.php';

    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit();
    }

    // Query untuk mendapatkan data siswa
    $query = "SELECT s.*, g.nama_guru FROM siswa s LEFT JOIN guru g ON s.id_guru = g.id_guru ORDER BY s.nama_siswa";
    $result = $conn->query($query);
    ?>

 <!DOCTYPE html>
 <html lang="id">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Data Siswa - Sistem Manajemen Sekolah</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="../../assets/css/style.css">
     <link rel="stylesheet" href="../../assets/css/animation.css">
 </head>

 <body>
     <div class="dashboard-container">
         <!-- Sidebar -->
         <div class="sidebar">
             <div class="sidebar-header">
                 <img src="../../assets/images/logo_smk5.jpeg" alt="Logo SMKN 5" class="sidebar-logo">
                 <h2 class="sidebar-title">SMKN 5</h2>
             </div>

             <ul class="sidebar-menu">
                 <li>
                     <a href="../dashboard.php">
                         <i class="fas fa-tachometer-alt"></i>
                         <span>Dashboard</span>
                     </a>
                 </li>
                 <li>
                     <a href="list.php" class="active">
                         <i class="fas fa-graduation-cap"></i>
                         <span>Data Siswa</span>
                     </a>
                 </li>
                 <li>
                     <a href="../guru/list.php">
                         <i class="fas fa-chalkboard-teacher"></i>
                         <span>Data Guru</span>
                     </a>
                 </li>
                 <li>
                     <a href="../profile.php">
                         <i class="fas fa-user"></i>
                         <span>Profil</span>
                     </a>
                 </li>
                 <li>
                     <a href="../logout.php">
                         <i class="fas fa-sign-out-alt"></i>
                         <span>Logout</span>
                     </a>
                 </li>
             </ul>
         </div>

         <!-- Main Content -->
         <div class="main-content">
             <div class="content-header">
                 <h1 class="page-title">Data Siswa</h1>
                 <div class="user-info">
                     <div class="user-details">
                         <div class="user-name"><?php echo $_SESSION['nama']; ?></div>
                         <div class="user-role"><?php echo ucfirst($_SESSION['role']); ?></div>
                     </div>
                     <img src="../../assets/images/default-avatar.png" alt="User Avatar" class="user-avatar">
                 </div>
             </div>

             <!-- Table Container -->
             <div class="data-table-container fade-in">
                 <div class="table-header">
                     <h2 class="table-title">Daftar Siswa</h2>
                     <div class="table-actions">
                         <div class="search-box">
                             <i class="fas fa-search search-icon"></i>
                             <input type="text" id="search-siswa" class="search-input" placeholder="Cari siswa...">
                         </div>
                         <a href="add.php" class="btn btn-primary glow-effect">
                             <i class="fas fa-plus"></i> Tambah Siswa
                         </a>
                     </div>
                 </div>

                 <div class="table-responsive">
                     <table class="data-table" id="siswa-table">
                         <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Nama Siswa</th>
                                 <th>Kelas</th>
                                 <th>Wali Kelas</th>
                                 <th>Jurusan</th>
                                 <th>Aksi</th>
                             </tr>
                         </thead>
                         <tbody>
                             <?php
                                $no = 1;
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $no++ . "</td>";
                                        echo "<td>" . $row['nama_siswa'] . "</td>";
                                        echo "<td>" . ($row['kelas'] ? $row['kelas'] : '-') . "</td>";
                                        echo "<td>" . ($row['nama_guru'] ? $row['nama_guru'] : '-') . "</td>";
                                        echo "<td>" . ($row['jurusan'] ? $row['jurusan'] : '-') . "</td>";
                                        echo "<td>
                                            <div class='action-buttons'>
                                                <a href='edit.php?id=" . $row['id_siswa'] . "' class='btn btn-info btn-sm'>
                                                    <i class='fas fa-edit'></i> Edit
                                                </a>
                                                <a href='delete.php?id=" . $row['id_siswa'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>
                                                    <i class='fas fa-trash'></i> Hapus
                                                </a>
                                            </div>
                                          </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' style='text-align: center; color: rgba(255, 255, 255, 0.6);'>Tidak ada data siswa</td></tr>";
                                }
                                ?>
                         </tbody>
                     </table>
                 </div>
             </div>

             <!-- Footer -->
             <div class="footer">
                 Developed by Kelompok 11 — Rafka, Fahri, Sri | © 2025 SMKN 5 Kota Tangerang
             </div>
         </div>
     </div>

     <script src="../../assets/js/main.js"></script>
     <script src="../../assets/js/menu.js"></script>
 </body>

 </html>