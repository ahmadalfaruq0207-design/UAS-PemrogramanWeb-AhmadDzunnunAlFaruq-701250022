<?php
require_once "../config/database.php";
require_once "../classes/Parkir.php";

$parkir = new Parkir($koneksi);

// Mengambil data kendaraan yang masih parkir
$dataParkir = $parkir->getDataParkir();

$jumlahParkir = count($dataParkir);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Parkir | ParkirKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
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

            <a href="../index.php" class="menu-link">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a href="data_parkir.php" class="menu-link active">
                <i class="bi bi-car-front"></i>
                Data Parkir
            </a>

            <a href="masuk.php" class="menu-link">
                <i class="bi bi-box-arrow-in-right"></i>
                Mobil Masuk
            </a>

            <a href="keluar.php" class="menu-link">
                <i class="bi bi-box-arrow-right"></i>
                Mobil Keluar
            </a>

            <a href="riwayat.php" class="menu-link">
                <i class="bi bi-clock-history"></i>
                Riwayat Parkir
            </a>

        </aside>


        <!-- KONTEN UTAMA -->
        <main class="main-content">

            <!-- HEADER -->
            <header class="topbar">
                <div>
                    <h4>Data Parkir</h4>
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


            <!-- ISI HALAMAN -->
            <section class="dashboard-content">

                <div class="welcome-section">
                    <div>
                        <h3>Data Kendaraan Parkir</h3>
                        <p>Kelola dan pantau kendaraan yang sedang berada di area parkir.</p>
                    </div>

                    <a href="masuk.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah Kendaraan
                    </a>
                </div>


                <!-- RINGKASAN -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <i class="bi bi-p-circle-fill"></i>
                            </div>

                            <div>
                                <p>Sedang Parkir</p>
                                <h3><?= $jumlahParkir; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- TABEL DATA -->
                <div class="table-card">

                    <div class="table-heading">
                        <div>
                            <h5>Daftar Kendaraan</h5>
                            <p>Data kendaraan yang belum melakukan proses keluar.</p>
                        </div>

                        <span class="badge bg-primary">
                            <?= $jumlahParkir; ?> Kendaraan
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

                                <?php if ($jumlahParkir > 0): ?>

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
                                                <?= date(
                                                    'd-m-Y H:i',
                                                    strtotime($mobil['waktu_masuk'])
                                                ); ?>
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
                                            <i class="bi bi-car-front display-6 text-secondary"></i>
                                            <p class="mt-2 mb-0">
                                                Belum ada kendaraan yang sedang parkir.
                                            </p>
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>


                <footer>
                    © 2026 ParkirKu. Sistem Pengelolaan Parkir Mobil.
                </footer>

            </section>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>