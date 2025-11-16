<?php
// Mengkaitkan file koneksi.php untuk menghubungkan database MySQL
include '../../config/koneksi.php';

// Membuat session start agar sessionnya berjalan
session_start();

// Jika session status login tidak sama dengan true / tidak benar
if ($_SESSION['stat_login'] != true) {
    // Maka akan dialihkan ke halaman login kembali
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cetak Peserta</title>

    <!-- My Icon -->
    <link rel="shortcut icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='50' font-size='12' fill='%23000'%3EDAR EL RASYID%3C/text%3E%3C/svg%3E" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../../css/bootstrap.min.css" />

    <style>
        /* Table layout fixed agar kolom tidak melebar berlebihan */
        table {
            table-layout: fixed;
            width: 100%;
            border-collapse: collapse;
            word-wrap: break-word;
        }

        /* Style header dan sel */
        th, td {
            padding: 8px 6px;
            font-size: 12px;
            vertical-align: middle;
            border: 1px solid #ddd;
            text-align: left;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        /* Lebar kolom disesuaikan agar proporsional */
        th:nth-child(1), td:nth-child(1) { width: 30px; }      /* No */
        th:nth-child(2), td:nth-child(2) { width: 90px; }      /* ID Pendaftaran */
        th:nth-child(3), td:nth-child(3) { width: 80px; }      /* Tahun Ajaran */
        th:nth-child(4), td:nth-child(4) { width: 160px; }     /* Nama Lengkap */
        th:nth-child(5), td:nth-child(5) { width: 70px; }      /* Nilai Ijazah SD */
        th:nth-child(6), td:nth-child(6) { width: 70px; }      /* Nilai Ijazah SMP */
        th:nth-child(7), td:nth-child(7) { width: 140px; }     /* Tempat, Tanggal Lahir */
        th:nth-child(8), td:nth-child(8) { width: 80px; }      /* Jenis Kelamin */
        th:nth-child(9), td:nth-child(9) { width: 70px; }      /* Agama */
        th:nth-child(10), td:nth-child(10) { width: 180px; }   /* Alamat */
        th:nth-child(11), td:nth-child(11) { width: 90px; }    /* Status */

        /* Navbar (logo) */
        nav img {
            width: 100px;
            height: auto;
        }

        /* Print-header (logo + nama DAR EL RASYID) - awalnya disembunyikan */
        .print-header {
            display: none;
        }

        /* Nama DAR EL RASYID di print-header */
        .print-header span {
            font-weight: bold;
            font-size: 24px;
            color: #333;
            user-select: none;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            /* Sembunyikan navbar saat print */
            nav {
                display: none !important;
            }

            /* Tampilkan print-header saat print */
            .print-header {
                display: flex !important;
                align-items: center;
                gap: 15px;
                margin-bottom: 15px;
                page-break-after: avoid;
            }

            /* Buat tabel full width dan layout auto */
            table {
                width: 100% !important;
                table-layout: auto !important;
                font-size: 10pt;
                border-collapse: collapse;
                margin-top: 0;
            }

            th, td {
                border: 1px solid #000 !important;
                padding: 4px !important;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
                max-width: none !important;
                word-wrap: break-word !important;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid !important;
            }

            @page {
                size: A4 landscape;
                margin: 10mm 10mm 10mm 10mm;
            }

            /* Hilangkan elemen yang tidak penting */
            script, .btn, .label-header {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-light bg-light mb-3">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png"
                    alt="DAR EL RASYID Logo" class="d-inline-block align-text-top" />
            </a>
        </div>
    </nav>

    <!-- Header print: Logo dan nama DAR EL RASYID di atas tabel, hanya tampil saat print -->
    <div class="print-header">
        <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png" alt="Logo" width="80" />
        <span>DAR EL RASYID</span>
    </div>

    <h2 class="text-center mb-4">Laporan Calon Peserta</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>ID Pendaftaran</th>
                    <th>Tahun Ajaran</th>
                    <th>Nama Lengkap</th>
                    <th>Nilai Ijazah SD</th>
                    <th>Nilai Ijazah SMP</th>
                    <th>Tempat, Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Agama</th>
                    <th>Alamat</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;
                // Query ambil data lengkap
                $list_peserta = mysqli_query($conn, "SELECT * FROM tb_pendaftaran ORDER BY id_pendaftaran ASC");
                while ($row = mysqli_fetch_assoc($list_peserta)) {
                    // Gabungkan tempat dan tanggal lahir
                    $tempat_tgl_lahir = htmlspecialchars($row['tmp_lahir']) . ', ' . htmlspecialchars($row['tgl_lahir']);
                    // Gabungkan alamat secara rapi
                    $alamat = trim(
                        $row['alamat_jld'] . ' ' .
                        $row['alamat_keldeskec'] . ' ' .
                        $row['alamat_kab_kota'] . ' ' .
                        $row['alamat_provinsi']
                    );
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['id_pendaftaran']) ?></td>
                        <td><?= htmlspecialchars($row['th_ajaran']) ?></td>
                        <td><?= htmlspecialchars($row['nm_peserta']) ?></td>
                        <td><?= ($row['nilai_ijazah_sd'] != null && $row['nilai_ijazah_sd'] != 0) ? htmlspecialchars($row['nilai_ijazah_sd']) : '' ?></td>
                        <td><?= ($row['nilai_ijazah_smp'] != null && $row['nilai_ijazah_smp'] != 0) ? htmlspecialchars($row['nilai_ijazah_smp']) : '' ?></td>
                        <td><?= $tempat_tgl_lahir ?></td>
                        <td><?= htmlspecialchars($row['jk']) ?></td>
                        <td><?= htmlspecialchars($row['agama']) ?></td>
                        <td><?= htmlspecialchars($alamat) ?></td>
                        <td>
                            <span class="badge rounded-pill
                            <?= strtolower($row['status_terima']) == 'diterima' ? 'bg-success' : 'bg-warning' ?>">
                                <?= htmlspecialchars($row['status_terima']) ?>
                            </span>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="../../js/bootstrap.bundle.min.js"></script>

    <script>
      window.onload = function() {
        window.print();
      };
    </script>
</body>

</html>
