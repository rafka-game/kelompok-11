    <?php
    session_start();
    require_once '../config/database.php';

    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }

    // Ambil data statistik
    $totalSiswaQuery = "SELECT COUNT(*) as total FROM siswa";
    $totalSiswaResult = $conn->query($totalSiswaQuery);
    $totalSiswa = $totalSiswaResult->fetch_assoc()['total'];

    $totalGuruQuery = "SELECT COUNT(*) as total FROM guru";
    $totalGuruResult = $conn->query($totalGuruQuery);
    $totalGuru = $totalGuruResult->fetch_assoc()['total'];

    $totalUserQuery = "SELECT COUNT(*) as total FROM users";
    $totalUserResult = $conn->query($totalUserQuery);
    $totalUser = $totalUserResult->fetch_assoc()['total'];

    $userRole = $_SESSION['role'];

    // Ambil data user untuk profil
    $query = "SELECT * FROM users WHERE id_user = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    ?>

    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard - Sistem Manajemen Sekolah</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="../assets/css/style.css">
        <link rel="stylesheet" href="../assets/css/animation.css">
        <style>
            /* Profile Dropdown */
            .profile-dropdown {
                position: relative;
            }

            .profile-avatar {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                object-fit: cover;
                border: 2px solid var(--accent-color);
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .profile-avatar:hover {
                transform: scale(1.1);
                box-shadow: 0 0 10px rgba(3, 218, 198, 0.5);
            }

            .profile-menu {
                position: absolute;
                top: 60px;
                right: 0;
                width: 300px;
                background: var(--glass-bg);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-radius: 15px;
                border: 1px solid var(--glass-border);
                box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
                padding: 1.5rem;
                z-index: 1000;
                opacity: 0;
                visibility: hidden;
                transform: translateY(-10px);
                transition: all 0.3s ease;
            }

            .profile-menu.active {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }

            .profile-header {
                display: flex;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1.5rem;
                padding-bottom: 1rem;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .profile-avatar-large {
                width: 60px;
                height: 60px;
                border-radius: 50%;
                object-fit: cover;
                border: 2px solid var(--accent-color);
            }

            .profile-info h3 {
                color: white;
                font-size: 1.1rem;
                margin-bottom: 0.25rem;
            }

            .profile-info p {
                color: rgba(255, 255, 255, 0.7);
                font-size: 0.9rem;
            }

            .profile-details {
                margin-bottom: 1.5rem;
            }

            .profile-item {
                display: flex;
                justify-content: space-between;
                margin-bottom: 0.75rem;
                color: rgba(255, 255, 255, 0.8);
            }

            .profile-item strong {
                color: white;
            }

            .profile-actions {
                display: flex;
                gap: 0.5rem;
            }

            .profile-actions button {
                flex: 1;
                padding: 0.5rem;
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 8px;
                color: white;
                cursor: pointer;
                transition: all 0.3s ease;
                font-size: 0.9rem;
            }

            .profile-actions button:hover {
                background: rgba(255, 255, 255, 0.2);
            }

            .profile-actions button.primary {
                background: rgba(3, 218, 198, 0.2);
                border-color: var(--accent-color);
            }

            .profile-actions button.primary:hover {
                background: rgba(3, 218, 198, 0.3);
            }

            /* Modal untuk pengaturan akun */
            .modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 2000;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }

            .modal.active {
                opacity: 1;
                visibility: visible;
            }

            .modal-content {
                background: var(--glass-bg);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-radius: 20px;
                border: 1px solid var(--glass-border);
                box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
                padding: 2rem;
                width: 90%;
                max-width: 500px;
                transform: scale(0.9);
                transition: all 0.3s ease;
            }

            .modal.active .modal-content {
                transform: scale(1);
            }

            .modal-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1.5rem;
            }

            .modal-title {
                color: white;
                font-size: 1.5rem;
                font-weight: 600;
            }

            .modal-close {
                background: none;
                border: none;
                color: rgba(255, 255, 255, 0.7);
                font-size: 1.5rem;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .modal-close:hover {
                color: white;
                transform: rotate(90deg);
            }

            .profile-picture-container {
                text-align: center;
                margin-bottom: 1.5rem;
            }

            .profile-picture-preview {
                width: 120px;
                height: 120px;
                border-radius: 50%;
                object-fit: cover;
                border: 3px solid var(--accent-color);
                margin-bottom: 1rem;
            }

            .upload-btn {
                padding: 0.5rem 1rem;
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 8px;
                color: white;
                cursor: pointer;
                transition: all 0.3s ease;
                font-size: 0.9rem;
            }

            .upload-btn:hover {
                background: rgba(255, 255, 255, 0.2);
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            .form-label {
                display: block;
                color: white;
                margin-bottom: 0.5rem;
                font-weight: 500;
            }

            .form-control {
                width: 100%;
                padding: 0.75rem 1rem;
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 10px;
                color: white;
                font-size: 1rem;
                transition: all 0.3s ease;
            }

            .form-control:focus {
                outline: none;
                background: rgba(255, 255, 255, 0.15);
                border-color: var(--accent-color);
                box-shadow: 0 0 0 3px rgba(3, 218, 198, 0.2);
            }

            .form-control::placeholder {
                color: rgba(255, 255, 255, 0.6);
            }

            .form-actions {
                display: flex;
                gap: 1rem;
                justify-content: flex-end;
            }

            .btn {
                padding: 0.75rem 1.5rem;
                border: none;
                border-radius: 10px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
            }

            .btn-secondary {
                background: rgba(255, 255, 255, 0.1);
                color: white;
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .btn-secondary:hover {
                background: rgba(255, 255, 255, 0.2);
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
                color: white;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(26, 115, 232, 0.3);
            }
        </style>
    </head>

    <body>
        <div class="dashboard-container">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-header">
                    <img src="../assets/images/logo_smk5.jpeg" alt="Logo SMKN 5" class="sidebar-logo">
                    <h2 class="sidebar-title">SMKN 5</h2>
                </div>

                <ul class="sidebar-menu">
                    <li>
                        <a href="dashboard.php" class="active">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="siswa/list.php">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Data Siswa</span>
                        </a>
                    </li>
                    <li>
                        <a href="guru/list.php">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span>Data Guru</span>
                        </a>
                    </li>
                    <li>
                        <a href="profile.php">
                            <i class="fas fa-user"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                    <li>
                        <a href="logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="content-header">
                    <h1 class="page-title">Dashboard</h1>
                    <div class="user-info">
                        <div class="user-details">
                            <div class="user-name"><?php echo $_SESSION['nama']; ?></div>
                            <div class="user-role"><?php echo ucfirst($_SESSION['role']); ?></div>
                        </div>
                        <img src="../assets/images/default-avatar.png" alt="User Avatar" class="user-avatar">
                    </div>
                </div>


                <!-- Welcome Message -->
                <div class="glass-card fade-in">
                    <h2 class="section-title">
                        <i class="fas fa-hand-wave"></i> Selamat Datang, <?php echo $_SESSION['nama']; ?>!
                    </h2>
                    <p style="color: rgba(255, 255, 255, 0.8);">
                        Anda login sebagai <strong><?php echo ucfirst($userRole); ?></strong> di Sistem Manajemen Sekolah SMKN 5 Kota Tangerang.
                    </p>
                </div>

                <!-- Stats Cards -->
                <div class="stats-container">
                    <div class="stat-card slide-down" style="animation-delay: 0.1s;">
                        <div class="stat-icon primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $totalSiswa; ?></h3>
                            <p>Total Siswa</p>
                        </div>
                    </div>

                    <div class="stat-card slide-down" style="animation-delay: 0.2s;">
                        <div class="stat-icon success">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $totalGuru; ?></h3>
                            <p>Total Guru</p>
                        </div>
                    </div>

                    <div class="stat-card slide-down" style="animation-delay: 0.3s;">
                        <div class="stat-icon warning">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $totalUser; ?></h3>
                            <p>Total Pengguna</p>
                        </div>
                    </div>

                    <div class="stat-card slide-down" style="animation-delay: 0.4s;">
                        <div class="stat-icon info">
                            <i class="fas fa-user-tag"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo ucfirst($userRole); ?></h3>
                            <p>Role Anda</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Menu -->
                <div class="quick-menu">
                    <h2 class="section-title">
                        <i class="fas fa-rocket"></i> Menu Cepat
                    </h2>

                    <div class="quick-menu-container">
                        <!-- Menu Siswa -->
                        <div class="quick-menu-card zoom-in" style="animation-delay: 0.1s;">
                            <div class="quick-menu-header">
                                <div class="quick-menu-title">
                                    <i class="fas fa-graduation-cap"></i> Menu Siswa
                                </div>
                                <i class="fas fa-chevron-down quick-menu-toggle"></i>
                            </div>
                            <div class="quick-menu-content">
                                <ul class="quick-menu-list">
                                    <li>
                                        <a href="siswa/list.php">
                                            <i class="fas fa-list"></i> Lihat Daftar Siswa
                                        </a>
                                    </li>
                                    <li>
                                        <a href="siswa/add.php">
                                            <i class="fas fa-plus"></i> Tambah Siswa
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Menu Guru -->
                        <div class="quick-menu-card zoom-in" style="animation-delay: 0.2s;">
                            <div class="quick-menu-header">
                                <div class="quick-menu-title">
                                    <i class="fas fa-chalkboard-teacher"></i> Menu Guru
                                </div>
                                <i class="fas fa-chevron-down quick-menu-toggle"></i>
                            </div>
                            <div class="quick-menu-content">
                                <ul class="quick-menu-list">
                                    <li>
                                        <a href="guru/list.php">
                                            <i class="fas fa-list"></i> Lihat Daftar Guru
                                        </a>
                                    </li>
                                    <li>
                                        <a href="guru/add.php">
                                            <i class="fas fa-plus"></i> Tambah Guru
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Menu Akun -->
                        <div class="quick-menu-card zoom-in" style="animation-delay: 0.3s;">
                            <div class="quick-menu-header">
                                <div class="quick-menu-title">
                                    <i class="fas fa-user-cog"></i> Menu Akun
                                </div>
                                <i class="fas fa-chevron-down quick-menu-toggle"></i>
                            </div>
                            <div class="quick-menu-content">
                                <ul class="quick-menu-list">
                                    <li>
                                        <a href="profile.php">
                                            <i class="fas fa-user"></i> Lihat Profil
                                        </a>
                                    </li>
                                    <li>
                                        <a href="logout.php">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="footer">
                    Developed by Kelompok 11 — Rafka, Fahri, Sri | © 2025 SMKN 5 Kota Tangerang
                </div>
            </div>
        </div>

        <script src="../assets/js/main.js"></script>
        <script src="../assets/js/menu.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Profile dropdown
                const profileAvatar = document.getElementById('profile-avatar');
                const profileMenu = document.getElementById('profile-menu');

                profileAvatar.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileMenu.classList.toggle('active');
                });

                // Close profile menu when clicking outside
                document.addEventListener('click', function() {
                    profileMenu.classList.remove('active');
                });

                profileMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });

                // Settings modal
                const settingsBtn = document.getElementById('settings-btn');
                const settingsModal = document.getElementById('settings-modal');
                const modalClose = document.getElementById('modal-close');
                const cancelBtn = document.getElementById('cancel-btn');

                settingsBtn.addEventListener('click', function() {
                    settingsModal.classList.add('active');
                    profileMenu.classList.remove('active');
                });

                modalClose.addEventListener('click', function() {
                    settingsModal.classList.remove('active');
                });

                cancelBtn.addEventListener('click', function() {
                    settingsModal.classList.remove('active');
                });

                // Close modal when clicking outside
                settingsModal.addEventListener('click', function() {
                    settingsModal.classList.remove('active');
                });

                document.querySelector('.modal-content').addEventListener('click', function(e) {
                    e.stopPropagation();
                });

                // Profile picture upload
                const uploadBtn = document.getElementById('upload-btn');
                const profilePictureInput = document.getElementById('profile-picture');
                const profilePreview = document.getElementById('profile-preview');

                uploadBtn.addEventListener('click', function() {
                    profilePictureInput.click();
                });

                profilePictureInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            profilePreview.src = e.target.result;
                        };

                        reader.readAsDataURL(this.files[0]);
                    }
                });

                // Settings form submission
                const settingsForm = document.getElementById('settings-form');

                settingsForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);

                    // Add user ID to form data
                    formData.append('id_user', <?php echo $_SESSION['user_id']; ?>);

                    // Validate password if provided
                    const password = formData.get('password');
                    const confirmPassword = formData.get('confirm_password');

                    if (password && password !== confirmPassword) {
                        showToast('Password dan konfirmasi password tidak cocok!', 'error');
                        return;
                    }

                    // Submit form using AJAX
                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', 'update_profile.php', true);

                    xhr.onload = function() {
                        if (xhr.status === 200) {
                            const response = JSON.parse(xhr.responseText);

                            if (response.success) {
                                showToast(response.message, 'success');

                                // Update session name if changed
                                if (response.nama) {
                                    document.querySelector('.user-name').textContent = response.nama;
                                    document.querySelector('.profile-info h3').textContent = response.nama;
                                }

                                // Update profile picture if changed
                                if (response.profile_picture) {
                                    const newProfilePic = '../assets/images/' + response.profile_picture;
                                    document.getElementById('profile-avatar').src = newProfilePic;
                                    document.querySelector('.profile-avatar-large').src = newProfilePic;
                                }

                                // Close modal
                                settingsModal.classList.remove('active');

                                // Reset form
                                settingsForm.reset();
                                document.getElementById('username').value = '<?php echo $user['username']; ?>';
                                document.getElementById('nama').value = '<?php echo $user['nama']; ?>';
                                profilePreview.src = '<?php echo $user['profile_picture'] ? '../assets/images/' . $user['profile_picture'] : '../assets/images/default-avatar.png'; ?>';
                            } else {
                                showToast(response.message, 'error');
                            }
                        } else {
                            showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
                        }
                    };

                    xhr.send(formData);
                });

                // Logout button
                document.getElementById('logout-btn').addEventListener('click', function() {
                    window.location.href = 'logout.php';
                });
            });
        </script>
    </body>

    </html>