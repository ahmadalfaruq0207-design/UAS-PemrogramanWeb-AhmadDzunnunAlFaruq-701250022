<?php

class Parkir
{

    private $koneksi;
    private $tarifAwal = 5000;
    private $tarifBerikutnya = 3000;
    private $maksimalTarif = 25000;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function mobilMasuk($noPolisi, $jenisMobil)
    {

        if (empty($noPolisi) || empty($jenisMobil)) {
            return "Nomor polisi dan jenis mobil wajib diisi!";
        }

        $cek = $this->koneksi->prepare(
            "SELECT id FROM kendaraan
             WHERE no_polisi = ? AND status = 'parkir'"
        );

        $cek->execute([$noPolisi]);

        if ($cek->rowCount() > 0) {
            return "Mobil tersebut masih berada di area parkir!";
        }

        $sql = "INSERT INTO kendaraan
                (no_polisi, jenis_mobil, waktu_masuk, status)
                VALUES (?, ?, NOW(), 'parkir')";

        $stmt = $this->koneksi->prepare($sql);
        $stmt->execute([$noPolisi, $jenisMobil]);

        return "Mobil berhasil dicatat!";
    }

    public function hitungBiaya($waktuMasuk, $waktuKeluar)
    {

        $masuk = strtotime($waktuMasuk);
        $keluar = strtotime($waktuKeluar);

        if ($keluar < $masuk) {
            return 0;
        }

        $durasiDetik = $keluar - $masuk;

        $durasiJam = max(1, ceil($durasiDetik / 3600));

        if ($durasiJam == 1) {
            $biaya = $this->tarifAwal;
        } else {
            $biaya = $this->tarifAwal +
                (($durasiJam - 1) * $this->tarifBerikutnya);
        }

        return min($biaya, $this->maksimalTarif);
    }

    public function getDataParkir()
    {

        $sql = "SELECT * FROM kendaraan
                WHERE status = 'parkir'
                ORDER BY id DESC";

        $stmt = $this->koneksi->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mobilKeluar($noPolisi)
    {

        if (empty($noPolisi)) {
            return [
                "berhasil" => false,
                "pesan" => "Nomor polisi wajib diisi!"
            ];
        }

        $sql = "SELECT * FROM kendaraan
                WHERE no_polisi = ? AND status = 'parkir'";

        $stmt = $this->koneksi->prepare($sql);
        $stmt->execute([$noPolisi]);

        $mobil = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$mobil) {
            return [
                "berhasil" => false,
                "pesan" => "Kendaraan tidak ditemukan atau sudah keluar!"
            ];
        }

        $waktuKeluar = date("Y-m-d H:i:s");

        $durasiJam = max(
            1,
            ceil((strtotime($waktuKeluar) - strtotime($mobil['waktu_masuk'])) / 3600)
        );

        $biaya = $this->hitungBiaya(
            $mobil['waktu_masuk'],
            $waktuKeluar
        );

        $sqlUpdate = "UPDATE kendaraan
                      SET waktu_keluar = ?,
                          durasi = ?,
                          biaya = ?,
                          status = 'selesai'
                      WHERE id = ?";

        $update = $this->koneksi->prepare($sqlUpdate);

        $update->execute([
            $waktuKeluar,
            $durasiJam,
            $biaya,
            $mobil['id']
        ]);

        return [
            "berhasil" => true,
            "pesan" => "Kendaraan berhasil keluar!",
            "no_polisi" => $mobil['no_polisi'],
            "jenis_mobil" => $mobil['jenis_mobil'],
            "waktu_masuk" => $mobil['waktu_masuk'],
            "waktu_keluar" => $waktuKeluar,
            "durasi" => $durasiJam,
            "biaya" => $biaya
        ];
    }
}
