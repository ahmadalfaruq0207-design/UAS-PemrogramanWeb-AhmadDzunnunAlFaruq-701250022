<?php
require_once "../config/database.php";
require_once "../classes/Parkir.php";

$parkir = new Parkir($koneksi);

$hasil = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $noPolisi = strtoupper(trim($_POST["no_polisi"]));
    $hasil = $parkir->mobilKeluar($noPolisi);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobil Keluar | ParkirKu</title>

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

            <a href="keluar.php" class="menu-link active">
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

            <header class="topbar">
                <div>
                    <h4>Mobil Keluar</h4>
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


            <section class="dashboard-content">

                <div class="welcome-section">
                    <div>
                        <h3>Proses Kendaraan Keluar</h3>
                        <p>Masukkan nomor polisi untuk menghitung biaya parkir.</p>
                    </div>
                </div>


                <div class="table-card">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-box-arrow-right text-primary me-2"></i>
                        Formulir Mobil Keluar
                    </h5>

                    <form method="POST">

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Nomor Polisi
                            </label>

                            <input
                                type="text"
                                name="no_polisi"
                                class="form-control"
                                placeholder="Contoh: BH 1234 AB"
                                maxlength="15"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-calculator me-2"></i>
                            Proses Kendaraan Keluar
                        </button>

                    </form>


                    <?php if ($hasil !== null): ?>

                        <hr class="my-4">

                        <?php if ($hasil["berhasil"]): ?>

                            <div class="alert alert-success">
                                <?= htmlspecialchars($hasil["pesan"]); ?>
                            </div>

                            <h5 class="fw-bold mb-3">Rincian Biaya Parkir</h5>

                            <table class="table table-bordered">
                                <tr>
                                    <th>Nomor Polisi</th>
                                    <td><?= htmlspecialchars($hasil["no_polisi"]); ?></td>
                                </tr>

                                <tr>
                                    <th>Jenis Mobil</th>
                                    <td><?= htmlspecialchars($hasil["jenis_mobil"]); ?></td>
                                </tr>

                                <tr>
                                    <th>Waktu Masuk</th>
                                    <td><?= date("d-m-Y H:i:s", strtotime($hasil["waktu_masuk"])); ?></td>
                                </tr>

                                <tr>
                                    <th>Waktu Keluar</th>
                                    <td><?= date("d-m-Y H:i:s", strtotime($hasil["waktu_keluar"])); ?></td>
                                </tr>

                                <tr>
                                    <th>Durasi Parkir</th>
                                    <td><?= $hasil["durasi"]; ?> jam</td>
                                </tr>

                                <tr>
                                    <th>Total Biaya</th>
                                    <td class="fw-bold text-primary">
                                        Rp<?= number_format($hasil["biaya"], 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            </table>

                        <?php else: ?>

                            <div class="alert alert-danger">
                                <?= htmlspecialchars($hasil["pesan"]); ?>
                            </div>

                        <?php endif; ?>

                    <?php endif; ?>

                </div>

            </section>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>