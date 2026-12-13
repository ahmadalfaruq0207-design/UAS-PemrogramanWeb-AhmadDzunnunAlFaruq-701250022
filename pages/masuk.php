<?php
require_once "../config/database.php";
require_once "../classes/Parkir.php";

$parkir = new Parkir($koneksi);
$pesan = "";
$jenisPesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $noPolisi = strtoupper(trim($_POST["no_polisi"]));
    $jenisMobil = $_POST["jenis_mobil"];

    $hasil = $parkir->mobilMasuk($noPolisi, $jenisMobil);

    if ($hasil == "Mobil berhasil dicatat!") {
        $pesan = $hasil;
        $jenisPesan = "success";
    } else {
        $pesan = $hasil;
        $jenisPesan = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobil Masuk | ParkirKu</title>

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

            <a href="masuk.php" class="menu-link active">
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


        <!-- KONTEN -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <h4>Mobil Masuk</h4>
                    <p>Sistem Pengelolaan Parkir Mobil</p>
                </div>
            </header>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <div>
                        <h3>Tambah Kendaraan</h3>
                        <p>Masukkan data kendaraan yang akan memasuki area parkir.</p>
                    </div>
                </div>


                <div class="table-card">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-car-front-fill me-2 text-primary"></i>
                        Formulir Kendaraan Masuk
                    </h5>

                    <?php if ($pesan != ""): ?>
                        <div class="alert alert-<?= $jenisPesan; ?> alert-dismissible fade show">
                            <?= htmlspecialchars($pesan); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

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


                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Jenis Mobil
                            </label>

                            <select name="jenis_mobil" class="form-select" required>
                                <option value="">-- Pilih Jenis Mobil --</option>
                                <option value="Sedan">Sedan</option>
                                <option value="SUV">SUV</option>
                                <option value="MPV">MPV</option>
                                <option value="Hatchback">Hatchback</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>


                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>
                                Simpan Kendaraan
                            </button>

                            <a href="../index.php" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>

            </section>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>