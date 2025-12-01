<?php
session_start();
$page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KTP Scanner - OCR Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h4><i class="fas fa-id-card"></i> KTP Scanner</h4>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="?page=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?page=upload" class="nav-link <?= $page == 'upload' ? 'active' : '' ?>">
                        <i class="fas fa-upload"></i> Upload File
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?page=camera" class="nav-link <?= $page == 'camera' ? 'active' : '' ?>">
                        <i class="fas fa-camera"></i> Scan Kamera
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?page=history" class="nav-link <?= $page == 'history' ? 'active' : '' ?>">
                        <i class="fas fa-history"></i> Riwayat
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            <nav class="top-navbar">
                <div class="navbar-content">
                    <h5 class="page-title">
                        <?php
                        $titles = [
                            'dashboard' => 'Dashboard',
                            'upload' => 'Upload File KTP',
                            'camera' => 'Scan dengan Kamera',
                            'history' => 'Riwayat Scan'
                        ];
                        echo $titles[$page] ?? 'KTP Scanner';
                        ?>
                    </h5>
                    <span class="navbar-time">
                        <i class="fas fa-clock"></i> <?= date('d M Y, H:i') ?>
                    </span>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="page-content">
                <?php
                $file = "pages/{$page}.php";
                if (file_exists($file)) {
                    include $file;
                } else {
                    include "pages/dashboard.php";
                }
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
