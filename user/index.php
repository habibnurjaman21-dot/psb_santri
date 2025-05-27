<?php
/**
 * Dashboard Pendaftaran DAR EL RASYID - Modern Inline CSS Version
 * Enhanced with security and modern styling - Tema Hijau Santri
 */

// Error reporting (disable di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include file konfigurasi dengan error handling
try {
    require_once '../config/koneksi.php';
} catch (Exception $e) {
    die('<div style="background: linear-gradient(135deg, #ff6b6b, #ee5a24); color: white; padding: 20px; border-radius: 15px; margin: 20px; text-align: center; font-family: Arial, sans-serif;">Database connection failed: ' . htmlspecialchars($e->getMessage()) . '</div>');
}

// Start session dengan konfigurasi keamanan
session_start();
session_regenerate_id(true);

/**
 * Function untuk membersihkan input
 */
function sanitizeInput($data)
{
    if (is_null($data))
        return '';
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Function untuk validasi session
 */
function validateSession()
{
    if (!isset($_SESSION['user_login']) || $_SESSION['user_login'] !== true) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Function untuk mendapatkan data pendaftar dengan prepared statement
 */
function getPendaftarData($conn, $id_pendaftaran)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM tb_pendaftaran WHERE id_pendaftaran = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $id_pendaftaran);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $data;
}

/**
 * Function untuk mendapatkan data pembayaran
 */
function getPembayaranData($conn, $id_pendaftaran)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM tb_pembayaran WHERE id_pendaftaran = ?");
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, "s", $id_pendaftaran);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $data;
}

/**
 * Function untuk format tanggal Indonesia  
 */
function formatTanggalIndonesia($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $timestamp = strtotime($tanggal);
    $hari = date('d', $timestamp);
    $bulan_num = date('n', $timestamp);
    $tahun = date('Y', $timestamp);

    return $hari . ' ' . $bulan[$bulan_num] . ' ' . $tahun;
}

// Validasi session
validateSession();

// Sanitize session data
$nama_user = sanitizeInput($_SESSION['nama'] ?? '');
$id_pendaftaran = sanitizeInput($_SESSION['id'] ?? '');
$email = sanitizeInput($_SESSION['email'] ?? '');

// Validasi data session
if (empty($id_pendaftaran)) {
    header("Location: login.php");
    exit;
}

try {
    // Mendapatkan data dengan prepared statement
    $row = getPendaftarData($conn, $id_pendaftaran);
    $bayar = getPembayaranData($conn, $id_pendaftaran);

    if (!$row) {
        throw new Exception("Data pendaftaran tidak ditemukan");
    }

    $statusbayar = $bayar['status_pembayaran'] ?? 0;

} catch (Exception $e) {
    $error_message = "Terjadi kesalahan: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Pendaftaran DAR EL RASYID - Kelola pendaftaran dan berkas Anda">
    <title>Dashboard Pendaftaran - DAR EL RASYID</title>

    <!-- Favicon -->
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png"
        type="image/png" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Loading spinner */
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body style="
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: linear-gradient(135deg, #2d5a27 0%, #1e3a1e 100%);
    background-attachment: fixed;
    min-height: 100vh;
    margin: 0;
    padding: 0;
">

    <!-- Loading Overlay -->
    <div id="loadingOverlay" style="
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 0.3s ease;
    ">
        <div style="text-align: center;">
            <div style="
                width: 50px;
                height: 50px;
                border: 4px solid #e8f5e8;
                border-top: 4px solid #4a7c59;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 0 auto 20px;
            "></div>
            <p style="color: #666; font-weight: 600; font-size: 16px; margin: 0;">Memuat Dashboard...</p>
        </div>
    </div>

    <!-- Navbar -->
    <?php include('../_partials/user/navbar.php'); ?>

    <!-- Main Container -->
    <div style="
        max-width: 1400px;
        margin: 0 auto;
        padding: 100px 20px 40px;
        animation: fadeInUp 0.8s ease;
    ">

        <?php if (isset($error_message)): ?>
            <!-- Error Alert -->
            <div style="
                background: linear-gradient(135deg, #ff6b6b, #ee5a24);
                color: white;
                padding: 25px;
                border-radius: 20px;
                margin-bottom: 30px;
                display: flex;
                align-items: center;
                gap: 15px;
                box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3);
                animation: slideInLeft 0.6s ease;
            ">
                <i class="bi bi-exclamation-triangle-fill" style="font-size: 24px;"></i>
                <div>
                    <h5 style="margin: 0 0 8px 0; font-weight: 600;">Terjadi Kesalahan!</h5>
                    <p style="margin: 0; opacity: 0.9;"><?php echo $error_message; ?></p>
                </div>
            </div>
        <?php else: ?>

            <!-- Welcome Header -->
            <div style="
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.95));
                backdrop-filter: blur(20px);
                border-radius: 25px;
                padding: 40px 30px;
                margin-bottom: 30px;
                text-align: center;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.3);
                animation: fadeInUp 0.8s ease;
            ">
                <div style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 20px;">
                    <div style="flex: 1; min-width: 300px;">
                        <h1 style="
                            font-family: 'Poppins', sans-serif;
                            font-size: 2.5rem;
                            font-weight: 700;
                            margin: 0 0 15px 0;
                            background: linear-gradient(135deg, #2d5a27, #4a7c59);
                            -webkit-background-clip: text;
                            -webkit-text-fill-color: transparent;
                            background-clip: text;
                        ">
                            <i class="bi bi-person-check-fill" style="margin-right: 15px; color: #4a7c59;"></i>
                            Selamat Datang, <?php echo $nama_user; ?>!
                        </h1>
                        <p style="
                            font-size: 1.2rem;
                            color: #6c757d;
                            margin: 0 0 20px 0;
                            font-weight: 500;
                        ">Dashboard Pendaftaran DAR EL RASYID</p>

                        <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                            <span style="
                                background: linear-gradient(135deg, #2d5a27, #4a7c59);
                                color: white;
                                padding: 12px 25px;
                                border-radius: 50px;
                                font-weight: 600;
                                font-size: 0.95rem;
                                display: inline-flex;
                                align-items: center;
                                gap: 8px;
                                box-shadow: 0 8px 20px rgba(45, 90, 39, 0.3);
                            ">
                                <i class="bi bi-calendar-check"></i>
                                Kode: <?php echo $row['id_pendaftaran']; ?>
                            </span>
                            <span style="
                                background: rgba(108, 117, 125, 0.1);
                                color: #495057;
                                padding: 12px 25px;
                                border-radius: 50px;
                                font-weight: 600;
                                font-size: 0.95rem;
                                display: inline-flex;
                                align-items: center;
                                gap: 8px;
                                border: 2px solid rgba(108, 117, 125, 0.2);
                            ">
                                <i class="bi bi-clock"></i>
                                <?php echo formatTanggalIndonesia($row['tgl_daftar']); ?>
                            </span>
                        </div>
                    </div>
                    <div style="
                        width: 120px;
                        height: 120px;
                        background: linear-gradient(135deg, rgba(45, 90, 39, 0.1), rgba(74, 124, 89, 0.1));
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border: 3px solid rgba(45, 90, 39, 0.2);
                    ">
                        <i class="bi bi-mortarboard-fill" style="
                            font-size: 3rem;
                            color: #4a7c59;
                        "></i>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px; align-items: start;">

                <!-- Left Column - Main Content -->
                <div style="animation: fadeInUp 1s ease 0.2s both;">

                    <!-- Status Card -->
                    <div style="
                        background: rgba(255, 255, 255, 0.98);
                        backdrop-filter: blur(20px);
                        border-radius: 25px;
                        padding: 35px;
                        margin-bottom: 25px;
                        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                        border: 1px solid rgba(255, 255, 255, 0.3);
                        position: relative;
                        overflow: hidden;
                    ">
                        <!-- Decorative background -->
                        <div style="
                            position: absolute;
                            top: -50px;
                            right: -50px;
                            width: 200px;
                            height: 200px;
                            background: linear-gradient(135deg, rgba(45, 90, 39, 0.1), rgba(74, 124, 89, 0.05));
                            border-radius: 50%;
                            z-index: 0;
                        "></div>

                        <div style="position: relative; z-index: 1;">
                            <!-- Header -->
                            <div style="display: flex; align-items: center; margin-bottom: 30px;">
                                <div style="
                                    width: 60px;
                                    height: 60px;
                                    background: linear-gradient(135deg, #2d5a27, #4a7c59);
                                    border-radius: 50%;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin-right: 20px;
                                    box-shadow: 0 10px 20px rgba(45, 90, 39, 0.3);
                                ">
                                    <i class="bi bi-clipboard-check" style="color: white; font-size: 1.8rem;"></i>
                                </div>
                                <div>
                                    <h3 style="
                                        font-family: 'Poppins', sans-serif;
                                        font-weight: 600;
                                        margin: 0 0 5px 0;
                                        color: #2d3748;
                                        font-size: 1.5rem;
                                    ">Status Pendaftaran</h3>
                                    <p style="margin: 0; color: #718096; font-size: 0.95rem;">Informasi terkini mengenai
                                        pendaftaran Anda</p>
                                </div>
                            </div>

                            <!-- Status Alert -->
                            <?php if ($row['status_terima'] == 'Diterima'): ?>
                                <div style="
                                    background: linear-gradient(135deg, #d4edda, #c3e6cb);
                                    border-left: 5px solid #28a745;
                                    padding: 25px;
                                    border-radius: 15px;
                                    margin-bottom: 30px;
                                    display: flex;
                                    align-items: flex-start;
                                    gap: 15px;
                                    box-shadow: 0 10px 20px rgba(40, 167, 69, 0.1);
                                ">
                                    <i class="bi bi-check-circle-fill"
                                        style="color: #28a745; font-size: 2rem; margin-top: 2px;"></i>
                                    <div>
                                        <h5 style="color: #155724; margin: 0 0 8px 0; font-weight: 600; font-size: 1.2rem;">
                                            Selamat! Pendaftaran Diterima</h5>
                                        <p style="color: #155724; margin: 0; opacity: 0.8;">Pendaftaran Anda telah disetujui.
                                            Silakan lanjutkan ke tahap berikutnya.</p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div style="
                                    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
                                    border-left: 5px solid #ffc107;
                                    padding: 25px;
                                    border-radius: 15px;
                                    margin-bottom: 30px;
                                    display: flex;
                                    align-items: flex-start;
                                    gap: 15px;
                                    box-shadow: 0 10px 20px rgba(255, 193, 7, 0.1);
                                ">
                                    <i class="bi bi-clock-fill" style="color: #856404; font-size: 2rem; margin-top: 2px;"></i>
                                    <div>
                                        <h5 style="color: #856404; margin: 0 0 8px 0; font-weight: 600; font-size: 1.2rem;">
                                            Pendaftaran Sedang Direview</h5>
                                        <p style="color: #856404; margin: 0; opacity: 0.8;">Pendaftaran Anda sedang dalam proses
                                            peninjauan oleh admin. Mohon tunggu informasi lebih lanjut.</p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Information Table -->
                            <div style="
                                border-radius: 20px;
                                overflow: hidden;
                                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
                                border: 1px solid rgba(0, 0, 0, 0.05);
                            ">
                                <table style="width: 100%; border-collapse: collapse; background: white;">
                                    <thead>
                                        <tr style="background: linear-gradient(135deg, #2d5a27, #4a7c59);">
                                            <th style="
                                                color: white;
                                                padding: 20px 25px;
                                                text-align: left;
                                                font-weight: 600;
                                                font-size: 0.95rem;
                                                width: 35%;
                                                border: none;
                                            ">Informasi</th>
                                            <th style="
                                                color: white;
                                                padding: 20px 25px;
                                                text-align: left;
                                                font-weight: 600;
                                                font-size: 0.95rem;
                                                border: none;
                                            ">Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr style="transition: all 0.3s ease;">
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                font-weight: 600;
                                                color: #4a5568;
                                                vertical-align: middle;
                                            ">
                                                <i class="bi bi-person" style="color: #4a7c59; margin-right: 10px;"></i>
                                                Nama Peserta
                                            </td>
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                color: #2d3748;
                                                vertical-align: middle;
                                            "><?php echo sanitizeInput($row['nm_peserta']); ?></td>
                                        </tr>
                                        <tr style="transition: all 0.3s ease;">
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                font-weight: 600;
                                                color: #4a5568;
                                                vertical-align: middle;
                                            ">
                                                <i class="bi bi-envelope" style="color: #4a7c59; margin-right: 10px;"></i>
                                                Email
                                            </td>
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                color: #2d3748;
                                                vertical-align: middle;
                                            ">
                                                <?php echo sanitizeInput($row['email']); ?>
                                                <?php if ($row['status_email'] == 1): ?>
                                                    <span style="
                                                        background: linear-gradient(135deg, #d4edda, #c3e6cb);
                                                        color: #155724;
                                                        padding: 5px 12px;
                                                        border-radius: 25px;
                                                        font-size: 0.8rem;
                                                        font-weight: 600;
                                                        margin-left: 10px;
                                                        display: inline-flex;
                                                        align-items: center;
                                                        gap: 5px;
                                                    ">
                                                        <i class="bi bi-check-circle"></i> Terverifikasi
                                                    </span>
                                                <?php else: ?>
                                                    <span style="
                                                        background: linear-gradient(135deg, #f8d7da, #f5c6cb);
                                                        color: #721c24;
                                                        padding: 5px 12px;
                                                        border-radius: 25px;
                                                        font-size: 0.8rem;
                                                        font-weight: 600;
                                                        margin-left: 10px;
                                                        display: inline-flex;
                                                        align-items: center;
                                                        gap: 5px;
                                                    ">
                                                        <i class="bi bi-x-circle"></i> Belum Terverifikasi
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr style="transition: all 0.3s ease;">
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                font-weight: 600;
                                                color: #4a5568;
                                                vertical-align: middle;
                                            ">
                                                <i class="bi bi-calendar" style="color: #4a7c59; margin-right: 10px;"></i>
                                                Tanggal Daftar
                                            </td>
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                color: #2d3748;
                                                vertical-align: middle;
                                            "><?php echo formatTanggalIndonesia($row['tgl_daftar']); ?></td>
                                        </tr>
                                        <tr style="transition: all 0.3s ease;">
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                font-weight: 600;
                                                color: #4a5568;
                                                vertical-align: middle;
                                            ">
                                                <i class="bi bi-calendar3" style="color: #4a7c59; margin-right: 10px;"></i>
                                                Tahun Ajaran
                                            </td>
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                color: #2d3748;
                                                vertical-align: middle;
                                            "><?php echo sanitizeInput($row['th_ajaran']); ?></td>
                                        </tr>
                                        <tr style="transition: all 0.3s ease;">
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                font-weight: 600;
                                                color: #4a5568;
                                                vertical-align: middle;
                                            ">
                                                <i class="bi bi-book" style="color: #4a7c59; margin-right: 10px;"></i>
                                                Jurusan
                                            </td>
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                color: #2d3748;
                                                vertical-align: middle;
                                            "><?php echo sanitizeInput($row['jurusan']); ?></td>
                                        </tr>
                                        <tr style="transition: all 0.3s ease;">
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                font-weight: 600;
                                                color: #4a5568;
                                                vertical-align: middle;
                                            ">
                                                <i class="bi bi-files" style="color: #4a7c59; margin-right: 10px;"></i>
                                                Berkas Terkumpul
                                            </td>
                                            <td style="
                                                padding: 20px 25px;
                                                border-bottom: 1px solid #f8f9fa;
                                                vertical-align: middle;
                                            ">
                                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                                    <?php if (!empty($row['photo'])): ?>
                                                        <span style="
                                                            background: linear-gradient(135deg, #6c757d, #495057);
                                                            color: white;
                                                            padding: 6px 14px;
                                                            border-radius: 20px;
                                                            font-size: 0.8rem;
                                                            font-weight: 600;
                                                            display: inline-flex;
                                                            align-items: center;
                                                            gap: 5px;
                                                        ">
                                                            <i class="bi bi-camera"></i> Pas Foto
                                                        </span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($row['berkas_ijazah_sd'])): ?>
                                                        <span style="
                                                            background: linear-gradient(135deg, #dc3545, #c82333);
                                                            color: white;
                                                            padding: 6px 14px;
                                                            border-radius: 20px;
                                                            font-size: 0.8rem;
                                                            font-weight: 600;
                                                            display: inline-flex;
                                                            align-items: center;
                                                            gap: 5px;
                                                        ">
                                                            <i class="bi bi-file-earmark-text"></i> Ijazah SD
                                                        </span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($row['berkas_ijazah_smp'])): ?>
                                                        <span style="
                                                            background: linear-gradient(135deg, #007bff, #0056b3);
                                                            color: white;
                                                            padding: 6px 14px;
                                                            border-radius: 20px;
                                                            font-size: 0.8rem;
                                                            font-weight: 600;
                                                            display: inline-flex;
                                                            align-items: center;
                                                            gap: 5px;
                                                        ">
                                                            <i class="bi bi-file-earmark-text"></i> Ijazah SMP
                                                        </span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($row['berkas_ijazah_smk'])): ?>
                                                        <span style="
                                                            background: linear-gradient(135deg, #17a2b8, #138496);
                                                            color: white;
                                                            padding: 6px 14px;
                                                            border-radius: 20px;
                                                            font-size: 0.8rem;
                                                            font-weight: 600;
                                                            display: inline-flex;
                                                            align-items: center;
                                                            gap: 5px;
                                                        ">
                                                            <i class="bi bi-file-earmark-text"></i> Ijazah SMK
                                                        </span>
                                                    <?php endif; ?>

                                                    <?php
                                                    $total_berkas = 0;
                                                    if (!empty($row['photo']))
                                                        $total_berkas++;
                                                    if (!empty($row['berkas_ijazah_sd']))
                                                        $total_berkas++;
                                                    if (!empty($row['berkas_ijazah_smp']))
                                                        $total_berkas++;
                                                    if (!empty($row['berkas_ijazah_smk']))
                                                        $total_berkas++;

                                                    if ($total_berkas == 0): ?>
                                                        <span style="
                                                            color: #6c757d;
                                                            font-style: italic;
                                                            display: inline-flex;
                                                            align-items: center;
                                                            gap: 5px;
                                                        ">
                                                            <i class="bi bi-exclamation-circle"></i>
                                                            Belum ada berkas yang diupload
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr style="transition: all 0.3s ease;">
                                            <td style="
                                                padding: 20px 25px;
                                                font-weight: 600;
                                                color: #4a5568;
                                                vertical-align: middle;
                                            ">
                                                <i class="bi bi-check-circle"
                                                    style="color: #4a7c59; margin-right: 10px;"></i>
                                                Status
                                            </td>
                                            <td style="
                                                padding: 20px 25px;
                                                vertical-align: middle;
                                            ">
                                                <?php if ($row['status_terima'] == 'Diterima'): ?>
                                                    <span style="
                                                        background: linear-gradient(135deg, #28a745, #20c997);
                                                        color: white;
                                                        padding: 8px 20px;
                                                        border-radius: 25px;
                                                        font-weight: 600;
                                                        display: inline-flex;
                                                        align-items: center;
                                                        gap: 8px;
                                                    ">
                                                        <i class="bi bi-check-circle-fill"></i> Diterima
                                                    </span>
                                                <?php elseif ($row['status_terima'] == 'Ditolak'): ?>
                                                    <span style="
                                                        background: linear-gradient(135deg, #dc3545, #c82333);
                                                        color: white;
                                                        padding: 8px 20px;
                                                        border-radius: 25px;
                                                        font-weight: 600;
                                                        display: inline-flex;
                                                        align-items: center;
                                                        gap: 8px;
                                                    ">
                                                        <i class="bi bi-x-circle-fill"></i> Ditolak
                                                    </span>
                                                <?php else: ?>
                                                    <span style="
                                                        background: linear-gradient(135deg, #ffc107, #fd7e14);
                                                        color: #212529;
                                                        padding: 8px 20px;
                                                        border-radius: 25px;
                                                        font-weight: 600;
                                                        display: inline-flex;
                                                        align-items: center;
                                                        gap: 8px;
                                                    ">
                                                        <i class="bi bi-clock-fill"></i> Sedang Direview
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Email Verification Alert -->
                    <?php if ($row['status_email'] == 0): ?>
                        <div style="
                            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
                            border-left: 5px solid #ffc107;
                            padding: 25px;
                            border-radius: 20px;
                            margin-bottom: 25px;
                            display: flex;
                            align-items: flex-start;
                            gap: 15px;
                            box-shadow: 0 10px 20px rgba(255, 193, 7, 0.1);
                            animation: slideInLeft 0.8s ease;
                        ">
                            <i class="bi bi-envelope-exclamation" style="color: #856404; font-size: 2rem; margin-top: 2px;"></i>
                            <div style="flex: 1;">
                                <h5 style="color: #856404; margin: 0 0 12px 0; font-weight: 600; font-size: 1.2rem;">Verifikasi
                                    Email Diperlukan</h5>
                                <p style="color: #856404; margin: 0 0 15px 0; opacity: 0.8; line-height: 1.6;">
                                    Untuk mempermudah proses review, mohon verifikasi email Anda:
                                    <strong><?php echo sanitizeInput($row['email']); ?></strong>
                                </p>
                                <a href="verifikasi.php" style="
                                    background: linear-gradient(135deg, #ffc107, #fd7e14);
                                    color: #212529;
                                    padding: 12px 25px;
                                    border-radius: 25px;
                                    text-decoration: none;
                                    font-weight: 600;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    transition: all 0.3s ease;
                                    box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
                                "
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(255, 193, 7, 0.4)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(255, 193, 7, 0.3)';">
                                    <i class="bi bi-envelope-check"></i>
                                    Kirim Link Verifikasi
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- Right Column - Sidebar -->
                <div style="animation: fadeInUp 1s ease 0.4s both;">

                    <!-- Quick Actions Card -->
                    <div style="
                        background: rgba(255, 255, 255, 0.98);
                        backdrop-filter: blur(20px);
                        border-radius: 25px;
                        padding: 30px;
                        margin-bottom: 25px;
                        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                        border: 1px solid rgba(255, 255, 255, 0.3);
                    ">
                        <h5 style="
                            font-family: 'Poppins', sans-serif;
                            font-weight: 600;
                            margin: 0 0 25px 0;
                            color: #2d3748;
                            display: flex;
                            align-items: center;
                            font-size: 1.3rem;
                        ">
                            <i class="bi bi-lightning-charge"
                                style="color: #ffc107; margin-right: 10px; font-size: 1.5rem;"></i>
                            Aksi Cepat
                        </h5>

                        <div style="display: flex; flex-direction: column; gap: 15px;">
                            <!-- Print Bukti Pendaftaran -->
                            <a href="../user/cetak-bukti.php?id=<?php echo urlencode($row['id_pendaftaran']); ?>"
                                target="_blank" style="
                                    background: linear-gradient(135deg, #2d5a27, #4a7c59);
                                    color: white;
                                    padding: 15px 20px;
                                    border-radius: 15px;
                                    text-decoration: none;
                                    font-weight: 600;
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                                    transition: all 0.3s ease;
                                    box-shadow: 0 8px 20px rgba(45, 90, 39, 0.3);
                                    font-size: 0.95rem;
                                "
                                onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 30px rgba(45, 90, 39, 0.4)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(45, 90, 39, 0.3)';">
                                <i class="bi bi-printer-fill" style="font-size: 1.1rem;"></i>
                                Print Bukti Pendaftaran
                            </a>

                            <!-- Print Bukti Pembayaran (jika ada) -->
                            <?php if (isset($bayar['id_pendaftaran']) && $bayar['id_pendaftaran'] == $row['id_pendaftaran']): ?>
                                <a href="../user/cetak-pembayaran.php?id=<?php echo urlencode($row['id_pendaftaran']); ?>"
                                    target="_blank" style="
                                        background: linear-gradient(135deg, #28a745, #20c997);
                                        color: white;
                                        padding: 15px 20px;
                                        border-radius: 15px;
                                        text-decoration: none;
                                        font-weight: 600;
                                        display: flex;
                                        align-items: center;
                                        gap: 12px;
                                        transition: all 0.3s ease;
                                        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
                                        font-size: 0.95rem;
                                    "
                                    onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 30px rgba(40, 167, 69, 0.4)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(40, 167, 69, 0.3)';">
                                    <i class="bi bi-printer-fill" style="font-size: 1.1rem;"></i>
                                    Print Bukti Pembayaran
                                </a>
                            <?php endif; ?>

                            <!-- Lengkapi Berkas (jika belum diterima) -->
                            <?php if ($row['status_terima'] != 'Diterima'): ?>
                                <a href="form-berkas.php" style="
                                    background: rgba(45, 90, 39, 0.1);
                                    color: #2d5a27;
                                    border: 2px solid #2d5a27;
                                    padding: 15px 20px;
                                    border-radius: 15px;
                                    text-decoration: none;
                                    font-weight: 600;
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                                    transition: all 0.3s ease;
                                    font-size: 0.95rem;
                                "
                                    onmouseover="this.style.background='#2d5a27'; this.style.color='white'; this.style.transform='translateY(-3px)';"
                                    onmouseout="this.style.background='rgba(45, 90, 39, 0.1)'; this.style.color='#2d5a27'; this.style.transform='translateY(0)';">
                                    <i class="bi bi-paperclip" style="font-size: 1.1rem;"></i>
                                    Lengkapi Berkas
                                </a>
                            <?php endif; ?>

                            <!-- Upload Bukti Pembayaran (jika diterima) -->
                            <?php if ($row['status_terima'] == 'Diterima'): ?>
                                <a href="bukti-pembayaran.php" style="
                                    background: linear-gradient(135deg, #ffc107, #fd7e14);
                                    color: #212529;
                                    padding: 15px 20px;
                                    border-radius: 15px;
                                    text-decoration: none;
                                    font-weight: 600;
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                                    transition: all 0.3s ease;
                                    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
                                    font-size: 0.95rem;
                                "
                                    onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 30px rgba(255, 193, 7, 0.4)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(255, 193, 7, 0.3)';">
                                    <i class="bi bi-cloud-arrow-up-fill" style="font-size: 1.1rem;"></i>
                                    Upload Bukti Pembayaran
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Progress Card -->
                    <div style="
                        background: rgba(255, 255, 255, 0.98);
                        backdrop-filter: blur(20px);
                        border-radius: 25px;
                        padding: 30px;
                        margin-bottom: 25px;
                        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                        border: 1px solid rgba(255, 255, 255, 0.3);
                    ">
                        <h5 style="
                            font-family: 'Poppins', sans-serif;
                            font-weight: 600;
                            margin: 0 0 25px 0;
                            color: #2d3748;
                            display: flex;
                            align-items: center;
                            font-size: 1.3rem;
                        ">
                            <i class="bi bi-graph-up" style="color: #28a745; margin-right: 10px; font-size: 1.5rem;"></i>
                            Progress Pendaftaran
                        </h5>

                        <?php
                        $steps = [
                            'Pendaftaran' => true,
                            'Verifikasi Email' => $row['status_email'] == 1,
                            'Upload Berkas' => $total_berkas > 0,
                            'Review Admin' => !empty($row['status_terima']),
                            'Pembayaran' => isset($bayar['status_pembayaran']) && $bayar['status_pembayaran'] == 1
                        ];

                        $completed = array_sum($steps);
                        $total = count($steps);
                        $progress = ($completed / $total) * 100;
                        ?>

                        <div style="margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                <span style="color: #6c757d; font-weight: 500;">Progress Keseluruhan</span>
                                <span
                                    style="font-weight: 700; color: #4a7c59; font-size: 1.1rem;"><?php echo round($progress); ?>%</span>
                            </div>
                            <div style="
                                width: 100%;
                                height: 12px;
                                background: #e9ecef;
                                border-radius: 10px;
                                overflow: hidden;
                                position: relative;
                            ">
                                <div style="
                                    width: <?php echo $progress; ?>%;
                                    height: 100%;
                                    background: linear-gradient(135deg, #2d5a27, #4a7c59);
                                    border-radius: 10px;
                                    transition: width 1s ease;
                                    position: relative;
                                    overflow: hidden;
                                ">
                                </div>
                            </div>
                        </div>

                        <div style="font-size: 0.9rem;">
                            <?php foreach ($steps as $step => $completed): ?>
                                <div style="
                                    display: flex;
                                    align-items: center;
                                    margin-bottom: 12px;
                                    padding: 8px 0;
                                ">
                                    <?php if ($completed): ?>
                                        <i class="bi bi-check-circle-fill" style="
                                            color: #28a745;
                                            margin-right: 12px;
                                            font-size: 1.1rem;
                                        "></i>
                                        <span style="color: #28a745; font-weight: 600;">
                                        <?php else: ?>
                                            <i class="bi bi-circle" style="
                                            color: #6c757d;
                                            margin-right: 12px;
                                            font-size: 1.1rem;
                                        "></i>
                                            <span style="color: #6c757d; font-weight: 500;">
                                            <?php endif; ?>
                                            <?php echo $step; ?>
                                        </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Support Card -->
                    <div style="
                        background: linear-gradient(135deg, rgba(45, 90, 39, 0.05), rgba(74, 124, 89, 0.05));
                        backdrop-filter: blur(20px);
                        border-radius: 25px;
                        padding: 30px;
                        text-align: center;
                        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
                        border: 1px solid rgba(45, 90, 39, 0.1);
                    ">
                        <div style="
                            width: 80px;
                            height: 80px;
                            background: linear-gradient(135deg, #2d5a27, #4a7c59);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto 20px;
                            box-shadow: 0 10px 25px rgba(45, 90, 39, 0.3);
                        ">
                            <i class="bi bi-headset" style="color: white; font-size: 2rem;"></i>
                        </div>
                        <h5 style="
                            font-family: 'Poppins', sans-serif;
                            font-weight: 600;
                            margin: 0 0 10px 0;
                            color:rgb(103, 139, 200);
                            font-size: 1.2rem;
                        ">Butuh Bantuan?</h5>
                        <p style="color: #6c757d; margin: 0 0 20px 0; font-size: 0.9rem; line-height: 1.5;">
                            Tim support kami siap membantu Anda 24/7
                        </p>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <a href="mailto:support@tpa-assyifa.com" style="
                                background: rgba(45, 90, 39, 0.1);
                                color: #2d5a27;
                                border: 2px solid #2d5a27;
                                padding: 12px 20px;
                                border-radius: 12px;
                                text-decoration: none;
                                font-weight: 600;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                gap: 8px;
                                transition: all 0.3s ease;
                                font-size: 0.9rem;
                            " onmouseover="this.style.background='#2d5a27'; this.style.color='white';"
                                onmouseout="this.style.background='rgba(45, 90, 39, 0.1)'; this.style.color='#2d5a27';">
                                <i class="bi bi-envelope"></i>
                                Email Support
                            </a>
                            <a href="https://wa.me/6281234567890" style="
                                background: linear-gradient(135deg, #25d366, #128c7e);
                                color: white;
                                padding: 12px 20px;
                                border-radius: 12px;
                                text-decoration: none;
                                font-weight: 600;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                gap: 8px;
                                transition: all 0.3s ease;
                                box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
                                font-size: 0.9rem;
                            "
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(37, 211, 102, 0.4)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(37, 211, 102, 0.3)';">
                                <i class="bi bi-whatsapp"></i>
                                WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Motivational Footer Message -->
            <div style="
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(15px);
                border-radius: 25px;
                padding: 40px 30px;
                text-align: center;
                margin-top: 40px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.2);
                animation: fadeInUp 1.2s ease 0.6s both;
            ">
                <h5 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 600;
                    margin: 0 0 15px 0;
                    color: #2d3748;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 10px;
                    font-size: 1.3rem;
                ">
                    <i class="bi bi-heart-fill" style="color: #e91e63;"></i>
                    Terima Kasih Telah Bergabung
                </h5>
                <p style="
                    color: #6c757d;
                    margin: 0 0 20px 0;
                    font-size: 1.05rem;
                    line-height: 1.6;
                    max-width: 600px;
                    margin-left: auto;
                    margin-right: auto;
                ">
                    Kehadiran Anda sangat berarti untuk meningkatkan Visi & Misi kami dalam membangun karakter yang lebih
                    baik.
                </p>
                <small style="
                    color: #9ca3af;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 5px;
                    font-size: 0.9rem;
                ">
                    <i class="bi bi-clock"></i>
                    Terakhir diperbarui: <?php echo date("d M Y, H:i"); ?> WIB
                </small>
            </div>

        <?php endif; ?>
    </div>

    <!-- Footer -->
    <?php include('../_partials/user/footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        // Hide loading overlay when page is loaded
        window.addEventListener('load', function () {
            const loading = document.getElementById('loadingOverlay');
            if (loading) {
                loading.style.opacity = '0';
                setTimeout(() => {
                    loading.style.display = 'none';
                }, 300);
            }
        });

        // Add hover effects for table rows
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function () {
                this.style.backgroundColor = 'rgba(45, 90, 39, 0.05)';
                this.style.transform = 'scale(1.01)';
            });

            row.addEventListener('mouseleave', function () {
                this.style.backgroundColor = '';
                this.style.transform = 'scale(1)';
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Responsive grid adjustment
        function adjustLayout() {
            const mainContainer = document.querySelector('[style*="grid-template-columns"]');
            if (mainContainer && window.innerWidth <= 768) {
                mainContainer.style.gridTemplateColumns = '1fr';
                mainContainer.style.gap = '20px';
            } else if (mainContainer) {
                mainContainer.style.gridTemplateColumns = '1fr 350px';
                mainContainer.style.gap = '30px';
            }
        }

        window.addEventListener('resize', adjustLayout);
        adjustLayout(); // Call on load

        // Add loading state to buttons
        const actionButtons = document.querySelectorAll('a[href*=".php"]');
        actionButtons.forEach(button => {
            button.addEventListener('click', function () {
                if (!this.target || this.target !== '_blank') {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="bi bi-arrow-repeat" style="animation: spin 1s linear infinite;"></i> Loading...';
                    this.style.pointerEvents = 'none';

                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.style.pointerEvents = 'auto';
                    }, 2000);
                }
            });
        });
    </script>
</body>

</html>