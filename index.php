<?php
require_once "config/database.php";
require_once "classes/Parkir.php";

$parkir = new Parkir($koneksi);

// Mengambil kendaraan yang masih parkir
$dataParkir = $parkir->getDataParkir();

// Menghitung total seluruh kendaraan
$queryTotal = $koneksi->query("SELECT COUNT(*) FROM kendaraan");
$totalKendaraan = $queryTotal->fetchColumn();

// Menghitung kendaraan yang sedang parkir
$sedangParkir = count($dataParkir);

// Menghitung kendaraan yang sudah keluar
$sudahKeluar = $totalKendaraan - $sedangParkir;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ParkirKu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS buatan sendiri -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="d-flex">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="brand">
                <i class="bi bi-car-front-fill"></i>
                <span>ParkirKu</span>
            </div>

            <p class="menu-title">MENU UTAMA</p>

            <a href="index.php" class="menu-link active">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a href="pages/data_parkir.php" class="menu-link">
                <i class="bi bi-car-front"></i>
                Data Parkir
            </a>

            <a href="pages/masuk.php" class="menu-link">
                <i class="bi bi-box-arrow-in-right"></i>
                Mobil Masuk
            </a>

            <a href="pages/keluar.php" class="menu-link">
                <i class="bi bi-box-arrow-right"></i>
                Mobil Keluar
            </a>

            <a href="pages/riwayat.php" class="menu-link">
                <i class="bi bi-clock-history"></i>
                Riwayat Parkir
            </a>
        </aside>


        <!-- KONTEN UTAMA -->
        <main class="main-content">

            <!-- HEADER -->
            <header class="topbar">
                <div>
                    <h4>Dashboard</h4>
                    <p>Sistem Pengelolaan Parkir Mobil</p>
                </div>

                <div class="admin-profile">
                    <div class="admin-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div>
                        <strong>Administrator</strong>
                        <small>Admin ParkirKu</small>
                    </div>
                </div>
            </header>


            <!-- ISI DASHBOARD -->
            <section class="dashboard-content">

                <div class="welcome-section">
                    <div>
                        <h3>Selamat Datang di ParkirKu!</h3>
                        <p>Pantau dan kelola aktivitas parkir kendaraan dengan mudah.</p>
                    </div>

                    <a href="pages/data_parkir.php" class="btn btn-primary">
                        <i class="bi bi-car-front-fill me-2"></i>
                        Lihat Kendaraan
                    </a>
                </div>


                <!-- KARTU STATISTIK -->
                <div class="row g-4 mb-4">

                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon blue">
                                <i class="bi bi-car-front-fill"></i>
                            </div>

                            <div>
                                <p>Total Kendaraan</p>
                                <h3><?= $totalKendaraan; ?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <i class="bi bi-p-circle-fill"></i>
                            </div>

                            <div>
                                <p>Sedang Parkir</p>
                                <h3><?= $sedangParkir; ?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon orange">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>

                            <div>
                                <p>Sudah Keluar</p>
                                <h3><?= $sudahKeluar; ?></h3>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- TABEL KENDARAAN -->
                <div class="table-card">

                    <div class="table-heading">
                        <div>
                            <h5>Mobil Sedang Parkir</h5>
                            <p>Daftar kendaraan yang masih berada di area parkir.</p>
                        </div>

                        <span class="badge bg-primary">
                            <?= $sedangParkir; ?> Kendaraan
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Polisi</th>
                                    <th>Jenis Mobil</th>
                                    <th>Waktu Masuk</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (count($dataParkir) > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($dataParkir as $mobil): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars($mobil['no_polisi']); ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($mobil['jenis_mobil']); ?>
                                            </td>

                                            <td>
                                                <?= date('d-m-Y H:i', strtotime($mobil['waktu_masuk'])); ?>
                                            </td>

                                            <td>
                                                <span class="badge bg-success">
                                                    Sedang Parkir
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            Belum ada kendaraan yang sedang parkir.
                                        </td>
                                    </tr>

                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>


                <!-- FOOTER -->
                <footer>
                    © 2026 ParkirKu. Sistem Pengelolaan Parkir Mobil.
                </footer>

            </section>

        </main>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>