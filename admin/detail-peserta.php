<?php
// Mengkaitkan file koneksi.php untuk menghubungkan database MySQL
include '../config/koneksi.php';

// Membuat session start agar sessionnya berjalan
session_start();

// Jika session status login tidak sama dengan true / tidak benar
if ($_SESSION['stat_login'] != true) {
    // Maka akan dialihkan ke halaman login kembali
    header("Location: login.php");
    exit;
}

// Menyeleksi data peserta yang telah didapatkan dari tb_pendaftaran
$peserta = mysqli_query($conn, "SELECT * FROM tb_pendaftaran WHERE id_pendaftaran = '" . $_GET['id'] . "' ");

// Kemudian menyimpannya dalam bentuk object mysqli_fetch_object
$p = mysqli_fetch_object($peserta);

// Check if data exists
if (!$p) {
    header("Location: data-peserta.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAR EL RASYID - Detail Peserta</title>

    <!-- My Icon -->
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <!-- SweetAlert -->
    <link rel="stylesheet" href="../swalert/sweetalert2.min.css">
    <script src="../swalert/sweetalert2.min.js"></script>
    <script src="../swalert/sweetalert2.all.min.js"></script>
</head>

<body style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

    <!-- Enhanced Navbar (gunakan navbar yang sudah diperbaiki) -->
    <?php
    $current_page = basename($_SERVER['PHP_SELF']);
    include('../_partials/admin/navbar.php');
    ?>

    <!-- Enhanced Content Section -->
    <section class="mt-5 pt-5" style="min-height: 100vh;">
        <!-- Header Section -->
        <div class="container mb-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; 
                                    background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%);
                                    color: white; box-shadow: 0 5px 15px rgba(45, 90, 39, 0.3);">
                            <i class="bi bi-person-lines-fill fs-3"></i>
                        </div>
                        <div>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-1">
                                    <li class="breadcrumb-item">
                                        <a href="beranda.php" class="text-decoration-none" style="color: #2d5a27;">
                                            <i class="bi bi-house-door-fill"></i> Beranda
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="data-peserta.php" class="text-decoration-none" style="color: #2d5a27;">
                                            Data Peserta
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Detail Peserta</li>
                                </ol>
                            </nav>
                            <h2 class="display-6 fw-bold mb-1" style="color: #2d5a27;">Detail Peserta</h2>
                            <p class="text-muted mb-0">Informasi lengkap data pendaftaran peserta</p>
                        </div>
                    </div>
                    <div style="width: 120px; height: 4px; 
                               background: linear-gradient(90deg, #2d5a27, #ffd700); 
                               border-radius: 2px;"></div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="card border-0 shadow-sm" style="background: rgba(255, 255, 255, 0.9); 
                                backdrop-filter: blur(10px); 
                                border-radius: 15px;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="bi bi-card-text text-primary me-2 fs-4"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">ID Pendaftaran</h6>
                                    <span class="text-muted small"><?php echo $p->id_pendaftaran; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="container mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; 
                        background: rgba(255, 255, 255, 0.95); 
                        backdrop-filter: blur(15px);">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex gap-2 flex-wrap">
                                <!-- Print Button -->
                                <a href="../user/cetak-bukti.php?id=<?php echo $_GET['id'] ?>" target="_blank"
                                    class="btn btn-lg rounded-pill px-4 fw-semibold" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%); 
                                          border: none; color: white; 
                                          box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
                                          transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; 
                                               this.style.boxShadow='0 8px 25px rgba(108, 117, 125, 0.4)'" onmouseout="this.style.transform='translateY(0)'; 
                                              this.style.boxShadow='0 4px 15px rgba(108, 117, 125, 0.3)'">
                                    <i class="bi bi-printer-fill me-2"></i>Print Bukti
                                </a>

                                <!-- Accept Button -->
                                <button onclick="confirmAccept()" class="btn btn-lg rounded-pill px-4 fw-semibold"
                                    style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); 
                                               border: none; color: white; 
                                               box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
                                               transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; 
                                                    this.style.boxShadow='0 8px 25px rgba(40, 167, 69, 0.4)'"
                                    onmouseout="this.style.transform='translateY(0)'; 
                                                   this.style.boxShadow='0 4px 15px rgba(40, 167, 69, 0.3)'">
                                    <i class="bi bi-check-circle-fill me-2"></i>Terima Pendaftaran
                                </button>

                                <!-- Reject Button -->
                                <button onclick="confirmReject()" class="btn btn-lg rounded-pill px-4 fw-semibold"
                                    style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); 
                                               border: none; color: white; 
                                               box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
                                               transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; 
                                                    this.style.boxShadow='0 8px 25px rgba(220, 53, 69, 0.4)'"
                                    onmouseout="this.style.transform='translateY(0)'; 
                                                   this.style.boxShadow='0 4px 15px rgba(220, 53, 69, 0.3)'">
                                    <i class="bi bi-x-circle-fill me-2"></i>Tolak Pendaftaran
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <!-- Status Badge -->
                            <div class="mt-3 mt-md-0">
                                <?php if ($p->status_terima == "Sedang direview") { ?>
                                    <span class="badge rounded-pill px-4 py-3 fs-6 fw-bold"
                                        style="background: linear-gradient(135deg, #ffc107, #e0a800); color: white;">
                                        <i class="bi bi-clock-fill me-2"></i>Sedang direview
                                    </span>
                                <?php } else if ($p->status_terima == "Diterima") { ?>
                                        <span class="badge rounded-pill px-4 py-3 fs-6 fw-bold"
                                            style="background: linear-gradient(135deg, #28a745, #1e7e34); color: white;">
                                            <i class="bi bi-check-circle-fill me-2"></i>Diterima
                                        </span>
                                <?php } else { ?>
                                        <span class="badge rounded-pill px-4 py-3 fs-6 fw-bold"
                                            style="background: linear-gradient(135deg, #dc3545, #c82333); color: white;">
                                            <i class="bi bi-x-circle-fill me-2"></i>Tidak Diterima
                                        </span>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Content -->
        <div class="container">
            <div class="row">
                <!-- Left Column - Personal Info -->
                <div class="col-lg-8">
                    <!-- Personal Information Card -->
                    <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px; 
                                background: rgba(255, 255, 255, 0.95); 
                                backdrop-filter: blur(15px);">
                        <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-person-fill me-2"></i>Informasi Personal
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <!-- Basic Info -->
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">NAMA LENGKAP</label>
                                        <p class="mb-0 fw-bold fs-5" style="color: #2d5a27;">
                                            <?php echo $p->nm_peserta ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">TAHUN AJARAN</label>
                                        <p class="mb-0 fw-bold fs-5" style="color: #2d5a27;"><?php echo $p->th_ajaran ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">JURUSAN</label>
                                        <p class="mb-0 fw-bold fs-5" style="color: #2d5a27;"><?php echo $p->jurusan ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">TEMPAT, TANGGAL LAHIR</label>
                                        <p class="mb-0 fw-bold fs-5" style="color: #2d5a27;">
                                            <?php echo $p->tmp_lahir . ', ' . date('d F Y', strtotime($p->tgl_lahir)) ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">JENIS KELAMIN</label>
                                        <p class="mb-0">
                                            <?php if ($p->jk == 'Perempuan') { ?>
                                                <span class="badge rounded-pill px-3 py-2"
                                                    style="background: linear-gradient(135deg, #e83e8c, #d91a72); color: white;">
                                                    <i class="bi bi-gender-female me-1"></i>Perempuan
                                                </span>
                                            <?php } else { ?>
                                                <span class="badge rounded-pill px-3 py-2"
                                                    style="background: linear-gradient(135deg, #007bff, #0056b3); color: white;">
                                                    <i class="bi bi-gender-male me-1"></i>Laki-laki
                                                </span>
                                            <?php } ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">AGAMA</label>
                                        <p class="mb-0 fw-bold fs-5" style="color: #2d5a27;"><?php echo $p->agama ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information Card -->
                    <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px; 
                                background: rgba(255, 255, 255, 0.95); 
                                backdrop-filter: blur(15px);">
                        <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-geo-alt-fill me-2"></i>Alamat Lengkap
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">JALAN / LINGKUNGAN / DUSUN</label>
                                        <p class="mb-0 fw-semibold"><?php echo $p->alamat_jld ?></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">KELURAHAN / DESA / KECAMATAN</label>
                                        <p class="mb-0 fw-semibold"><?php echo $p->alamat_keldeskec ?></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">KABUPATEN / KOTA</label>
                                        <p class="mb-0 fw-semibold"><?php echo $p->alamat_kab_kota ?></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label class="fw-semibold text-muted small">PROVINSI</label>
                                        <p class="mb-0 fw-semibold"><?php echo $p->alamat_provinsi ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Records Card -->
                    <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px; 
                                background: rgba(255, 255, 255, 0.95); 
                                backdrop-filter: blur(15px);">
                        <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-mortarboard-fill me-2"></i>Riwayat Pendidikan
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- SD/MI -->
                            <div class="education-item mb-4 p-3 rounded-3"
                                style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); border-left: 4px solid #ffd700;">
                                <h6 class="fw-bold mb-3" style="color: #2d5a27;">
                                    <i class="bi bi-building me-2"></i>SD/MI
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="fw-semibold text-muted small">NILAI IJAZAH</label>
                                        <p class="mb-2">
                                            <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #ffd700, #ffed4e); 
                                                         color: #2d5a27; font-weight: bold; font-size: 14px;">
                                                <i class="bi bi-star-fill me-1"></i><?php echo $p->nilai_ijazah_sd ?>
                                            </span>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-semibold text-muted small">BERKAS IJAZAH</label>
                                        <p class="mb-0">
                                            <?php if ($p->berkas_ijazah_sd != NULL): ?>
                                                <a href="../ijazah/<?= $p->berkas_ijazah_sd ?>"
                                                    class="btn btn-sm rounded-pill px-3" target="_blank" style="background: linear-gradient(135deg, #28a745, #1e7e34); 
                                                          border: none; color: white;">
                                                    <i class="bi bi-download me-1"></i>Download
                                                </a>
                                            <?php else: ?>
                                                <span class="badge rounded-pill px-3 py-2"
                                                    style="background: linear-gradient(135deg, #dc3545, #c82333); color: white;">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Belum Upload
                                                </span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- SMP/MTS -->
                            <div class="education-item mb-4 p-3 rounded-3"
                                style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); border-left: 4px solid #17a2b8;">
                                <h6 class="fw-bold mb-3" style="color: #2d5a27;">
                                    <i class="bi bi-building me-2"></i>SMP/MTS
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="fw-semibold text-muted small">NILAI IJAZAH</label>
                                        <p class="mb-2">
                                            <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #17a2b8, #138496); 
                                                         color: white; font-weight: bold; font-size: 14px;">
                                                <i class="bi bi-star-fill me-1"></i><?php echo $p->nilai_ijazah_smp ?>
                                            </span>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-semibold text-muted small">BERKAS IJAZAH</label>
                                        <p class="mb-0">
                                            <?php if ($p->berkas_ijazah_smp != NULL): ?>
                                                <a href="../ijazah/<?= $p->berkas_ijazah_smp ?>"
                                                    class="btn btn-sm rounded-pill px-3" target="_blank" style="background: linear-gradient(135deg, #28a745, #1e7e34); 
                                                          border: none; color: white;">
                                                    <i class="bi bi-download me-1"></i>Download
                                                </a>
                                            <?php else: ?>
                                                <span class="badge rounded-pill px-3 py-2"
                                                    style="background: linear-gradient(135deg, #dc3545, #c82333); color: white;">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Belum Upload
                                                </span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- SMA/SMK -->
                            <div class="education-item p-3 rounded-3"
                                style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); border-left: 4px solid #6f42c1;">
                                <h6 class="fw-bold mb-3" style="color: #2d5a27;">
                                    <i class="bi bi-building me-2"></i>SMA/SMK
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="fw-semibold text-muted small">NILAI IJAZAH</label>
                                        <p class="mb-2">
                                            <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #6f42c1, #59359a); 
                                                         color: white; font-weight: bold; font-size: 14px;">
                                                <i class="bi bi-star-fill me-1"></i><?php echo $p->nilai_ijazah_smk ?>
                                            </span>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-semibold text-muted small">BERKAS IJAZAH</label>
                                        <p class="mb-0">
                                            <?php if ($p->berkas_ijazah_smk != NULL): ?>
                                                <a href="../ijazah/<?= $p->berkas_ijazah_smk ?>"
                                                    class="btn btn-sm rounded-pill px-3" target="_blank" style="background: linear-gradient(135deg, #28a745, #1e7e34); 
                                                          border: none; color: white;">
                                                    <i class="bi bi-download me-1"></i>Download
                                                </a>
                                            <?php else: ?>
                                                <span class="badge rounded-pill px-3 py-2"
                                                    style="background: linear-gradient(135deg, #dc3545, #c82333); color: white;">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Belum Upload
                                                </span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Photo & Quick Actions -->
                <div class="col-lg-4">
                    <!-- Photo Card -->
                    <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px; 
                                background: rgba(255, 255, 255, 0.95); 
                                backdrop-filter: blur(15px);">
                        <div class="card-header border-0 py-4 text-center" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-camera-fill me-2"></i>Foto Peserta
                            </h5>
                        </div>
                        <div class="card-body p-4 text-center">
                            <?php if ($p->photo != NULL): ?>
                                <div class="position-relative d-inline-block">
                                    <img src="../foto/<?= $p->photo ?>" class="img-fluid rounded-3 shadow"
                                        style="max-width: 100%; height: auto; max-height: 300px; object-fit: cover;"
                                        alt="Foto <?= $p->nm_peserta ?>" />
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge rounded-pill px-2 py-1"
                                            style="background: linear-gradient(135deg, #28a745, #1e7e34); color: white;">
                                            <i class="bi bi-check-circle-fill"></i>
                                        </span>
                                    </div>
                                </div>
                                <p class="mt-3 mb-0 text-muted small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Foto telah diupload dengan benar
                                </p>
                            <?php else: ?>
                                <div class="p-5 text-center" style="background: linear-gradient(135deg, #f8d7da, #f5c6cb); 
                                            border-radius: 15px; 
                                            border: 2px dashed #dc3545;">
                                    <i class="bi bi-image fs-1 text-danger mb-3"></i>
                                    <h6 class="text-danger fw-bold">Belum Upload Foto</h6>
                                    <p class="text-muted small mb-0">Peserta belum mengupload foto</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Quick Info Card -->
                    <div class="card border-0 shadow-lg" style="border-radius: 20px; 
                                background: rgba(255, 255, 255, 0.95); 
                                backdrop-filter: blur(15px);">
                        <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-info-circle-fill me-2"></i>Ringkasan
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3"
                                        style="background: linear-gradient(135deg, #e3f2fd, #bbdefb);">
                                        <span class="fw-semibold">Berkas Lengkap</span>
                                        <?php
                                        $berkas_count = 0;
                                        if ($p->berkas_ijazah_sd != NULL)
                                            $berkas_count++;
                                        if ($p->berkas_ijazah_smp != NULL)
                                            $berkas_count++;
                                        if ($p->berkas_ijazah_smk != NULL)
                                            $berkas_count++;

                                        $percentage = ($berkas_count / 3) * 100;
                                        ?>
                                        <span class="badge rounded-pill px-3 py-2"
                                            style="background: linear-gradient(135deg, #2d5a27, #1a5f3f); color: white;">
                                            <?= $berkas_count ?>/3 Berkas
                                        </span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3"
                                        style="background: linear-gradient(135deg, #f3e5f5, #e1bee7);">
                                        <span class="fw-semibold">Foto Peserta</span>
                                        <?php if ($p->photo != NULL): ?>
                                            <span class="badge rounded-pill px-3 py-2"
                                                style="background: linear-gradient(135deg, #28a745, #1e7e34); color: white;">
                                                <i class="bi bi-check-circle-fill me-1"></i>Tersedia
                                            </span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill px-3 py-2"
                                                style="background: linear-gradient(135deg, #dc3545, #c82333); color: white;">
                                                <i class="bi bi-x-circle-fill me-1"></i>Belum Ada
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3"
                                        style="background: linear-gradient(135deg, #fff3e0, #ffe0b2);">
                                        <span class="fw-semibold">Data Lengkap</span>
                                        <?php
                                        $data_complete = true;
                                        if (
                                            empty($p->nm_peserta) || empty($p->tmp_lahir) || empty($p->tgl_lahir) ||
                                            empty($p->jk) || empty($p->agama) || empty($p->alamat_jld)
                                        ) {
                                            $data_complete = false;
                                        }
                                        ?>
                                        <?php if ($data_complete): ?>
                                            <span class="badge rounded-pill px-3 py-2"
                                                style="background: linear-gradient(135deg, #28a745, #1e7e34); color: white;">
                                                <i class="bi bi-check-circle-fill me-1"></i>Lengkap
                                            </span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill px-3 py-2"
                                                style="background: linear-gradient(135deg, #ffc107, #e0a800); color: white;">
                                                <i class="bi bi-exclamation-triangle-fill me-1"></i>Belum Lengkap
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mt-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-semibold small text-muted">KELENGKAPAN BERKAS</span>
                                    <span class="fw-bold small"
                                        style="color: #2d5a27;"><?= round($percentage) ?>%</span>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 10px;">
                                    <div class="progress-bar" role="progressbar" style="width: <?= $percentage ?>%; 
                                                background: linear-gradient(90deg, #2d5a27, #1a5f3f); 
                                                border-radius: 10px;" aria-valuenow="<?= $percentage ?>"
                                        aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('../_partials/admin/footer.php'); ?>

    <!-- Bootstrap Bundle JS -->
    <script src="../js/bootstrap.bundle.min.js"></script>

    <!-- Custom Scripts -->
    <script>
        function confirmAccept() {
            Swal.fire({
                title: 'Terima Pendaftaran?',
                text: 'Apakah Anda yakin ingin menerima pendaftaran peserta ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Terima!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'animate__animated animate__zoomIn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang memproses penerimaan pendaftaran',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Redirect to accept page
                    setTimeout(() => {
                        window.location.href = '../admin/terima.php?id=<?php echo $_GET['id'] ?>';
                    }, 1500);
                }
            });
        }

        function confirmReject() {
            Swal.fire({
                title: 'Tolak Pendaftaran?',
                text: 'Apakah Anda yakin ingin menolak pendaftaran peserta ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'animate__animated animate__zoomIn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang memproses penolakan pendaftaran',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Redirect to reject page
                    setTimeout(() => {
                        window.location.href = '../admin/tolak.php?id=<?php echo $_GET['id'] ?>';
                    }, 1500);
                }
            });
        }

        // Enhanced hover effects for buttons
        document.addEventListener('DOMContentLoaded', function () {
            // Add smooth scroll to top when page loads
            window.scrollTo({ top: 0, behavior: 'smooth' });

            // Add animation to cards on scroll
            const cards = document.querySelectorAll('.card');

            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -100px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                    }
                });
            }, observerOptions);

            cards.forEach(card => {
                observer.observe(card);
            });
        });

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .info-item {
                transition: all 0.3s ease;
                padding: 0.5rem;
                border-radius: 8px;
            }
            
            .info-item:hover {
                background: rgba(45, 90, 39, 0.05);
            }
            
            .education-item {
                transition: all 0.3s ease;
            }
            
            .education-item:hover {
                transform: translateX(5px);
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>