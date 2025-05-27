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
$peserta = mysqli_query($conn, "SELECT * FROM tb_pendaftaran JOIN tb_pembayaran ON tb_pendaftaran.id_pendaftaran = tb_pembayaran.id_pendaftaran WHERE tb_pendaftaran.id_pendaftaran = '" . $_GET['id'] . "' ");

// Kemudian menyimpannya dalam bentuk object mysqli_fetch_object
$p = mysqli_fetch_object($peserta);

// Check if data exists
if (!$p) {
    header("Location: data-pembayaran.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAR EL RASYID - Detail Pembayaran</title>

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
                            <i class="bi bi-credit-card-2-front-fill fs-3"></i>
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
                                        <a href="data-pembayaran.php" class="text-decoration-none"
                                            style="color: #2d5a27;">
                                            Data Pembayaran
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Detail Pembayaran</li>
                                </ol>
                            </nav>
                            <h2 class="display-6 fw-bold mb-1" style="color: #2d5a27;">Detail Pembayaran</h2>
                            <p class="text-muted mb-0">Informasi lengkap data pembayaran peserta</p>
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
                                <a href="../user/cetak-pembayaran.php?id=<?php echo $_GET['id'] ?>" target="_blank"
                                    class="btn btn-lg rounded-pill px-4 fw-semibold" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%); 
                                          border: none; color: white; 
                                          box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
                                          transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; 
                                               this.style.boxShadow='0 8px 25px rgba(108, 117, 125, 0.4)'" onmouseout="this.style.transform='translateY(0)'; 
                                              this.style.boxShadow='0 4px 15px rgba(108, 117, 125, 0.3)'">
                                    <i class="bi bi-printer-fill me-2"></i>Print Pembayaran
                                </a>

                                <!-- Confirm Payment Button -->
                                <button onclick="confirmPayment()" class="btn btn-lg rounded-pill px-4 fw-semibold"
                                    style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); 
                                               border: none; color: white; 
                                               box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
                                               transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; 
                                                    this.style.boxShadow='0 8px 25px rgba(40, 167, 69, 0.4)'"
                                    onmouseout="this.style.transform='translateY(0)'; 
                                                   this.style.boxShadow='0 4px 15px rgba(40, 167, 69, 0.3)'">
                                    <i class="bi bi-check-circle-fill me-2"></i>Terima Pembayaran
                                </button>

                                <!-- Reject Payment Button -->
                                <button onclick="rejectPayment()" class="btn btn-lg rounded-pill px-4 fw-semibold"
                                    style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); 
                                               border: none; color: white; 
                                               box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
                                               transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; 
                                                    this.style.boxShadow='0 8px 25px rgba(220, 53, 69, 0.4)'"
                                    onmouseout="this.style.transform='translateY(0)'; 
                                                   this.style.boxShadow='0 4px 15px rgba(220, 53, 69, 0.3)'">
                                    <i class="bi bi-x-circle-fill me-2"></i>Tolak Pembayaran
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <!-- Status Badge -->
                            <div class="mt-3 mt-md-0">
                                <?php if ($p->status_pembayaran == 1): ?>
                                    <span class="badge rounded-pill px-4 py-3 fs-6 fw-bold"
                                        style="background: linear-gradient(135deg, #28a745, #1e7e34); color: white;">
                                        <i class="bi bi-check-circle-fill me-2"></i>Pembayaran Dikonfirmasi
                                    </span>
                                <?php else: ?>
                                    <span class="badge rounded-pill px-4 py-3 fs-6 fw-bold"
                                        style="background: linear-gradient(135deg, #dc3545, #c82333); color: white;">
                                        <i class="bi bi-x-circle-fill me-2"></i>Belum Dikonfirmasi
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Content -->
        <div class="container">
            <div class="row">
                <!-- Left Column - Payment Info -->
                <div class="col-lg-8">
                    <!-- Payment Information Card -->
                    <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px; 
                                background: rgba(255, 255, 255, 0.95); 
                                backdrop-filter: blur(15px);">
                        <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-credit-card-fill me-2"></i>Informasi Pembayaran
                            </h5>
                        </div>
                        <div class="card-body p-5">
                            <div class="row g-4">
                                <!-- Payment ID -->
                                <div class="col-md-6">
                                    <div class="info-item p-3 rounded-3" style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); 
                                                border-left: 4px solid #2d5a27;">
                                        <label class="fw-semibold text-muted small mb-2">KODE PENDAFTARAN</label>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-bookmark-fill text-primary me-2 fs-5"></i>
                                            <h5 class="mb-0 fw-bold" style="color: #2d5a27;">
                                                <?php echo $p->id_pendaftaran ?>
                                            </h5>
                                        </div>
                                    </div>
                                </div>

                                <!-- Student Name -->
                                <div class="col-md-6">
                                    <div class="info-item p-3 rounded-3" style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); 
                                                border-left: 4px solid #ffd700;">
                                        <label class="fw-semibold text-muted small mb-2">NAMA PESERTA</label>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person-fill text-warning me-2 fs-5"></i>
                                            <h5 class="mb-0 fw-bold" style="color: #2d5a27;">
                                                <?php echo $p->nm_peserta ?>
                                            </h5>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Status -->
                                <div class="col-12">
                                    <div class="info-item p-4 rounded-3 text-center"
                                        style="background: linear-gradient(135deg, 
                                                <?php echo ($p->status_pembayaran == 1) ? '#d4edda, #c3e6cb' : '#f8d7da, #f5c6cb' ?>); 
                                                border: 2px solid <?php echo ($p->status_pembayaran == 1) ? '#28a745' : '#dc3545' ?>;">
                                        <label class="fw-semibold text-muted small mb-3 d-block">STATUS
                                            PEMBAYARAN</label>
                                        <?php if ($p->status_pembayaran == 1): ?>
                                            <div class="d-flex align-items-center justify-content-center">
                                                <div class="rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                    style="width: 60px; height: 60px; 
                                                            background: linear-gradient(135deg, #28a745, #1e7e34);
                                                            color: white;">
                                                    <i class="bi bi-check-circle-fill fs-3"></i>
                                                </div>
                                                <div class="text-start">
                                                    <h4 class="fw-bold mb-1 text-success">Pembayaran Dikonfirmasi</h4>
                                                    <p class="mb-0 text-muted">Pembayaran telah diverifikasi dan diterima
                                                    </p>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="d-flex align-items-center justify-content-center">
                                                <div class="rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                    style="width: 60px; height: 60px; 
                                                            background: linear-gradient(135deg, #dc3545, #c82333);
                                                            color: white;">
                                                    <i class="bi bi-x-circle-fill fs-3"></i>
                                                </div>
                                                <div class="text-start">
                                                    <h4 class="fw-bold mb-1 text-danger">Belum Dikonfirmasi</h4>
                                                    <p class="mb-0 text-muted">Pembayaran belum diverifikasi atau belum
                                                        disetujui</p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Payment Proof -->
                <div class="col-lg-4">
                    <!-- Payment Proof Card -->
                    <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px; 
                                background: rgba(255, 255, 255, 0.95); 
                                backdrop-filter: blur(15px);">
                        <div class="card-header border-0 py-4 text-center" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-image-fill me-2"></i>Bukti Pembayaran
                            </h5>
                        </div>
                        <div class="card-body p-4 text-center">
                            <?php if ($p->bukti_pembayaran != NULL): ?>
                                <div class="position-relative d-inline-block">
                                    <img src="../user/bukti_pembayaran/<?= $p->bukti_pembayaran ?>"
                                        class="img-fluid rounded-3 shadow"
                                        style="max-width: 100%; height: auto; max-height: 400px; object-fit: cover; cursor: pointer;"
                                        alt="Bukti Pembayaran <?= $p->nm_peserta ?>" onclick="showImageModal(this.src)" />
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge rounded-pill px-2 py-1"
                                            style="background: linear-gradient(135deg, #28a745, #1e7e34); color: white;">
                                            <i class="bi bi-check-circle-fill"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <p class="mb-2 text-muted small">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Bukti pembayaran telah diupload
                                    </p>
                                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                        onclick="showImageModal('../user/bukti_pembayaran/<?= $p->bukti_pembayaran ?>')">
                                        <i class="bi bi-zoom-in me-1"></i>Lihat Detail
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="p-5 text-center" style="background: linear-gradient(135deg, #f8d7da, #f5c6cb); 
                                            border-radius: 15px; 
                                            border: 2px dashed #dc3545;">
                                    <i class="bi bi-image-alt fs-1 text-danger mb-3"></i>
                                    <h6 class="text-danger fw-bold">Belum Upload Bukti</h6>
                                    <p class="text-muted small mb-0">Peserta belum mengupload bukti pembayaran</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Quick Actions Card -->
                    <div class="card border-0 shadow-lg" style="border-radius: 20px; 
                                background: rgba(255, 255, 255, 0.95); 
                                backdrop-filter: blur(15px);">
                        <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-lightning-charge-fill me-2"></i>Aksi Cepat
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-grid gap-3">
                                <a href="data-peserta.php" class="btn btn-outline-primary rounded-pill">
                                    <i class="bi bi-people-fill me-2"></i>Lihat Data Peserta
                                </a>
                                <a href="data-pembayaran.php" class="btn btn-outline-secondary rounded-pill">
                                    <i class="bi bi-credit-card me-2"></i>Kembali ke Data Pembayaran
                                </a>
                                <a href="beranda.php" class="btn btn-outline-success rounded-pill">
                                    <i class="bi bi-house-door me-2"></i>Ke Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                            border-radius: 20px 20px 0 0; 
                            color: white;">
                    <h5 class="modal-title fw-bold" id="imageModalLabel">
                        <i class="bi bi-image-fill me-2"></i>Bukti Pembayaran - <?= $p->nm_peserta ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 text-center">
                    <img id="modalImage" src="" class="img-fluid" style="max-height: 70vh; width: auto;" />
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php include('../_partials/admin/footer.php'); ?>

    <!-- Bootstrap Bundle JS -->
    <script src="../js/bootstrap.bundle.min.js"></script>

    <!-- Custom Scripts -->
    <script>
        function confirmPayment() {
            Swal.fire({
                title: 'Konfirmasi Pembayaran?',
                text: 'Apakah Anda yakin ingin mengkonfirmasi pembayaran ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Konfirmasi!',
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
                        text: 'Sedang mengkonfirmasi pembayaran',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Redirect to confirm page
                    setTimeout(() => {
                        window.location.href = '../admin/konfirmasi.php?id=<?php echo $_GET['id'] ?>';
                    }, 1500);
                }
            });
        }

        function rejectPayment() {
            Swal.fire({
                title: 'Tolak Pembayaran?',
                text: 'Apakah Anda yakin ingin menolak pembayaran ini?',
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
                        text: 'Sedang memproses penolakan pembayaran',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Redirect to reject page
                    setTimeout(() => {
                        window.location.href = '../admin/tolak_pembayaran.php?id=<?php echo $_GET['id'] ?>';
                    }, 1500);
                }
            });
        }

        function showImageModal(src) {
            document.getElementById('modalImage').src = src;
            var imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        }

        // Enhanced page animations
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
            }
            
            .info-item:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            }
            
            .card {
                transition: all 0.3s ease;
            }
            
            img {
                transition: all 0.3s ease;
            }
            
            img:hover {
                transform: scale(1.02);
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>