 <?php
    session_start();
    require_once '../../config/database.php';

    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit();
    }

    // Query untuk mendapatkan data guru
    $query = "SELECT * FROM guru ORDER BY nama_guru";
    $result = $conn->query($query);
    ?>

 <!DOCTYPE html>
 <html lang="id">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Data Guru - Sistem Manajemen Sekolah</title>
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
                     <a href="../siswa/list.php">
                         <i class="fas fa-graduation-cap"></i>
                         <span>Data Siswa</span>
                     </a>
                 </li>
                 <li>
                     <a href="list.php" class="active">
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
                 <h1 class="page-title">Data Guru</h1>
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
                     <h2 class="table-title">Daftar Guru</h2>
                     <div class="table-actions">
                         <div class="search-box">
                             <i class="fas fa-search search-icon"></i>
                             <input type="text" id="search-guru" class="search-input" placeholder="Cari guru...">
                         </div>
                         <a href="add.php" class="btn btn-primary glow-effect">
                             <i class="fas fa-plus"></i> Tambah Guru
                         </a>
                     </div>
                 </div>

                 <div class="table-responsive">
                     <table class="data-table" id="guru-table">
                         <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Nama Guru</th>
                                 <th>Mata Pelajaran</th>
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
                                        echo "<td>" . $row['nama_guru'] . "</td>";
                                        echo "<td>" . $row['mata_pelajaran'] . "</td>";
                                        echo "<td>
                                            <div class='action-buttons'>
                                                <a href='edit.php?id=" . $row['id_guru'] . "' class='btn btn-info btn-sm'>
                                                    <i class='fas fa-edit'></i> Edit
                                                </a>
                                                <a href='delete.php?id=" . $row['id_guru'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>
                                                    <i class='fas fa-trash'></i> Hapus
                                                </a>
                                            </div>
                                          </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' style='text-align: center; color: rgba(255, 255, 255, 0.6);'>Tidak ada data guru</td></tr>";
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