<?php
require_once "../config/database.php";

// Mengambil seluruh kendaraan yang sudah keluar
$sql = "SELECT * FROM kendaraan
        WHERE status = 'selesai'
        ORDER BY waktu_keluar DESC";

$stmt = $koneksi->prepare($sql);
$stmt->execute();

$dataRiwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);

$jumlahRiwayat = count($dataRiwayat);

// Menghitung total pendapatan parkir
$queryPendapatan = $koneksi->query(
    "SELECT COALESCE(SUM(biaya), 0)
     FROM kendaraan
     WHERE status = 'selesai'"
);

$totalPendapatan = $queryPendapatan->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Parkir | ParkirKu</title>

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

            <a href="data_parkir.php" class="menu-link">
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

            <a href="riwayat.php" class="menu-link active">
                <i class="bi bi-clock-history"></i>
                Riwayat Parkir
            </a>

        </aside>


        <!-- KONTEN UTAMA -->
        <main class="main-content">

            <!-- HEADER -->
            <header class="topbar">
                <div>
                    <h4>Riwayat Parkir</h4>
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
                        <h3>Riwayat Kendaraan</h3>
                        <p>Lihat seluruh transaksi kendaraan yang telah keluar dari area parkir.</p>
                    </div>
                </div>


                <!-- RINGKASAN -->
                <div class="row g-4 mb-4">

                    <div class="col-md-4">
                        <div class="stat-card">

                            <div class="stat-icon blue">
                                <i class="bi bi-clock-history"></i>
                            </div>

                            <div>
                                <p>Total Kendaraan Keluar</p>
                                <h3><?= $jumlahRiwayat; ?></h3>
                            </div>

                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="stat-card">

                            <div class="stat-icon green">
                                <i class="bi bi-cash-stack"></i>
                            </div>

                            <div>
                                <p>Total Pendapatan</p>
                                <h3>
                                    Rp<?= number_format($totalPendapatan, 0, ',', '.'); ?>
                                </h3>
                            </div>

                        </div>
                    </div>

                </div>


                <!-- TABEL RIWAYAT -->
                <div class="table-card">

                    <div class="table-heading">
                        <div>
                            <h5>Daftar Riwayat Parkir</h5>
                            <p>Data transaksi kendaraan yang sudah selesai.</p>
                        </div>

                        <span class="badge bg-primary">
                            <?= $jumlahRiwayat; ?> Transaksi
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
                                    <th>Waktu Keluar</th>
                                    <th>Durasi</th>
                                    <th>Biaya</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($jumlahRiwayat > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($dataRiwayat as $mobil): ?>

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
                                                <?= date(
                                                    'd-m-Y H:i',
                                                    strtotime($mobil['waktu_keluar'])
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= (int) $mobil['durasi']; ?> jam
                                            </td>

                                            <td class="fw-semibold">
                                                Rp<?= number_format(
                                                        $mobil['biaya'],
                                                        0,
                                                        ',',
                                                        '.'
                                                    ); ?>
                                            </td>

                                            <td>
                                                <span class="badge bg-success">
                                                    Selesai
                                                </span>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="bi bi-clock-history display-6 text-secondary"></i>

                                            <p class="mt-2 mb-0">
                                                Belum ada riwayat kendaraan.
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