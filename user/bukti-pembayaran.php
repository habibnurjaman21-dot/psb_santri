<?php
// Mengkaitkan file koneksi.php untuk menghubungkan database MySQL
include '../config/koneksi.php';

// Membuat session start agar sessionnya berjalan
session_start();

// Jika session status login tidak sama dengan true / tidak benar
if ($_SESSION['user_login'] != true) {
    // Maka akan dialihkan ke halaman login kembali
    header("Location: login.php");
    exit;
}

$nama_user = $_SESSION['nama'];
$id_pendaftaran = $_SESSION['id'];
$email = $_SESSION['email'];
$get_pendaftar = mysqli_query($conn, "SELECT * FROM tb_pendaftaran WHERE id_pendaftaran='$id_pendaftaran'");
$row = mysqli_fetch_array($get_pendaftar);
$verifkasi_email = $row['status_email'];
$get_pembayaran = mysqli_query($conn, "SELECT * FROM tb_pembayaran WHERE id_pendaftaran='$id_pendaftaran'");
$bayar = mysqli_fetch_array($get_pembayaran);

// Cegah undefined index jika belum ada data pembayaran
if ($bayar && isset($bayar['status_pembayaran'])) {
    $sts_pembayaran = $bayar['status_pembayaran'];
} else {
    $sts_pembayaran = 0;
    $bayar = [];
}

if ($sts_pembayaran == 0) {
    $status_pembayaran = 'Belum terverifikasi';
} else {
    $status_pembayaran = 'Selesai';
}

// Fungsi cek apakah bukti pembayaran sudah ada di database
function cek_bukti_pembayaran($id_pendaftaran, $conn)
{
    $id = mysqli_real_escape_string($conn, $id_pendaftaran);
    $query = "SELECT * FROM tb_pembayaran WHERE id_pendaftaran = '$id'";
    if ($result = mysqli_query($conn, $query)) {
        return mysqli_num_rows($result);
    }
    return 0;
}

// Jika tombol submit ditekan
if (isset($_POST['submit'])) {

    $rand = rand();
    $ekstensi = array('png', 'jpg', 'jpeg');
    $filename = $_FILES['bukti_pembayaran']['name'];
    $ukuran = $_FILES['bukti_pembayaran']['size'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $bukti_pembayaran = $rand . '_' . $filename;

    // Validasi ekstensi file
    if (!in_array($ext, $ekstensi)) {
        echo '<script>alert("Format file tidak didukung. Hanya JPG, JPEG, PNG yang diizinkan.");history.back();</script>';
        exit;
    }

    // Validasi ukuran file maksimal 5MB
    if ($ukuran > 5 * 1024 * 1024) {
        echo '<script>alert("Ukuran file terlalu besar. Maksimal 5MB.");history.back();</script>';
        exit;
    }

    if (cek_bukti_pembayaran($id_pendaftaran, $conn) == 0) {
        // Insert data baru
        $sql = "INSERT INTO tb_pembayaran (id_pendaftaran,bukti_pembayaran,status_pembayaran)
                VALUES ('$id_pendaftaran', '$bukti_pembayaran', '0')";

        $input = mysqli_query($conn, $sql);
        if ($input) {
            // Tidak perlu hapus file lama saat insert pertama kali
            move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], '../user/bukti_pembayaran/' . $bukti_pembayaran);
            echo '<script>alert("Berhasil Mengupload File");</script>';
            echo '<script>window.location="bukti-pembayaran.php"</script>';
        } else {
            echo 'Huft ' . mysqli_error($conn);
        }
    } else {
        // Update data yang sudah ada
        // Cek file lama ada sebelum hapus supaya tidak error
        if (!empty($bayar['bukti_pembayaran']) && file_exists('../user/bukti_pembayaran/' . $bayar['bukti_pembayaran'])) {
            unlink('../user/bukti_pembayaran/' . $bayar['bukti_pembayaran']);
        }

        $sql = "UPDATE tb_pembayaran SET bukti_pembayaran='$bukti_pembayaran' WHERE id_pendaftaran='$id_pendaftaran'";
        $input = mysqli_query($conn, $sql);
        if ($input) {
            move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], '../user/bukti_pembayaran/' . $bukti_pembayaran);
            echo '<script>alert("Berhasil Mengupload File");</script>';
            echo '<script>window.location="bukti-pembayaran.php"</script>';
        } else {
            echo 'Huft ' . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran - DAR EL RASYID</title>
    <!-- My Swalert -->
    <link rel="../stylesheet" href="swalert/sweetalert2.min.css">
    <script src="../swalert/sweetalert2.min.js"></script>
    <script src="../swalert/sweetalert2.all.min.js"></script>
    <!-- My Icon -->
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png" />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        /* Global Animations */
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

        .form-control:focus {
            border-color: #4a7c59;
            box-shadow: 0 0 0 0.25rem rgba(74, 124, 89, 0.25);
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:hover {
            border-color: #4a7c59;
        }

        .btn-upload {
            background: linear-gradient(135deg, #2d5a27, #4a7c59);
            border: none;
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(45, 90, 39, 0.3);
        }

        .btn-upload:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(45, 90, 39, 0.4);
        }

        .btn-back {
            background: rgba(45, 90, 39, 0.1);
            color: #2d5a27;
            border: 2px solid #2d5a27;
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: #2d5a27;
            color: white;
            transform: translateY(-3px);
        }

        .status-badge {
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status-pending {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
            color: #212529;
        }

        .status-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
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
            <p style="color: #666; font-weight: 600; font-size: 16px; margin: 0;">Memuat Halaman...</p>
        </div>
    </div>

    <?php include('../_partials/user/navbar.php'); ?>

    <section style="padding-top: 100px; padding-bottom: 50px; animation: fadeInUp 0.8s ease;">
        <div class="container" style="max-width: 1200px;">

            <!-- Header Section -->
            <div style="
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.95));
                backdrop-filter: blur(20px);
                border-radius: 25px;
                padding: 40px 30px;
                margin-bottom: 30px;
                text-align: center;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.3);
                animation: slideInLeft 0.8s ease;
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
                    <i class="bi bi-credit-card-2-front" style="color: white; font-size: 2.5rem;"></i>
                </div>
                <h2 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 700;
                    margin: 0 0 10px 0;
                    background: linear-gradient(135deg, #2d5a27, #4a7c59);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    background-clip: text;
                    font-size: 2rem;
                ">Bukti Pembayaran</h2>
                <p style="color: #6c757d; margin: 0; font-size: 1.1rem; font-weight: 500;">
                    Upload dan kelola bukti pembayaran pendaftaran santri
                </p>
            </div>

            <!-- Main Content -->
            <div style="
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                border-radius: 25px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.3);
                overflow: hidden;
                animation: fadeInUp 1s ease 0.2s both;
            ">
                <div class="row g-0">
                    <!-- Left Panel - Info -->
                    <div class="col-lg-4" style="
                        background: linear-gradient(135deg, rgba(45, 90, 39, 0.05), rgba(74, 124, 89, 0.03));
                        padding: 40px 30px;
                        border-right: 1px solid rgba(45, 90, 39, 0.1);
                    ">

                        <!-- Info Card -->
                        <div style="margin-bottom: 30px;">
                            <h5 style="
                                color: #2d5a27;
                                font-family: 'Poppins', sans-serif;
                                font-weight: 600;
                                margin: 0 0 20px 0;
                                display: flex;
                                align-items: center;
                                gap: 10px;
                                font-size: 1.2rem;
                            ">
                                <i class="bi bi-info-circle-fill" style="color: #4a7c59;"></i>
                                Informasi Pendaftaran
                            </h5>

                            <div style="margin-bottom: 20px;">
                                <label style="
                                    font-weight: 600;
                                    color: #4a5568;
                                    font-size: 0.9rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.5px;
                                    margin-bottom: 8px;
                                    display: block;
                                ">Kode Pendaftaran</label>
                                <div style="
                                    background: white;
                                    padding: 15px 20px;
                                    border-radius: 12px;
                                    border: 2px solid rgba(45, 90, 39, 0.1);
                                    font-weight: 600;
                                    color: #2d5a27;
                                    font-size: 1.1rem;
                                "><?php echo $row['id_pendaftaran']; ?></div>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <label style="
                                    font-weight: 600;
                                    color: #4a5568;
                                    font-size: 0.9rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.5px;
                                    margin-bottom: 8px;
                                    display: block;
                                ">Nama Peserta</label>
                                <div style="
                                    background: white;
                                    padding: 15px 20px;
                                    border-radius: 12px;
                                    border: 2px solid rgba(45, 90, 39, 0.1);
                                    font-weight: 600;
                                    color: #2d3748;
                                "><?php echo $row['nm_peserta']; ?></div>
                            </div>

                            <div style="margin-bottom: 30px;">
                                <label style="
                                    font-weight: 600;
                                    color: #4a5568;
                                    font-size: 0.9rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.5px;
                                    margin-bottom: 8px;
                                    display: block;
                                ">Status Pembayaran</label>
                                <div
                                    class="status-badge <?php echo ($sts_pembayaran == 0) ? 'status-pending' : 'status-success'; ?>">
                                    <i class="bi bi-<?php echo ($sts_pembayaran == 0) ? 'clock' : 'check-circle'; ?>-fill"
                                        style="margin-right: 8px;"></i>
                                    <?php echo $status_pembayaran; ?>
                                </div>
                            </div>

                            <?php if ($row['status_email'] == 0): ?>
                                <div style="
                                    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
                                    border: 1px solid #ffc107;
                                    border-radius: 15px;
                                    padding: 20px;
                                    margin-bottom: 20px;
                                ">
                                    <div style="
                                        display: flex;
                                        align-items: flex-start;
                                        gap: 12px;
                                    ">
                                        <i class="bi bi-envelope-exclamation"
                                            style="color: #856404; font-size: 1.5rem; margin-top: 2px;"></i>
                                        <div>
                                            <h6 style="color: #856404; margin: 0 0 8px 0; font-weight: 600;">Verifikasi
                                                Email Diperlukan</h6>
                                            <p style="color: #856404; margin: 0; font-size: 0.9rem; opacity: 0.9;">
                                                Mohon cek dan verifikasi email: <?php echo $row['email']; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Current Image -->
                        <?php if (!empty($bayar['bukti_pembayaran'])): ?>
                            <div>
                                <h6 style="
                                    color: #2d5a27;
                                    font-family: 'Poppins', sans-serif;
                                    font-weight: 600;
                                    margin: 0 0 15px 0;
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                ">
                                    <i class="bi bi-image" style="color: #4a7c59;"></i>
                                    Bukti Saat Ini
                                </h6>
                                <div style="
                                    border-radius: 15px;
                                    overflow: hidden;
                                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                                    border: 3px solid rgba(45, 90, 39, 0.1);
                                ">
                                    <img class="img-fluid" src="bukti_pembayaran/<?php echo $bayar['bukti_pembayaran']; ?>"
                                        alt="<?php echo $bayar['bukti_pembayaran']; ?>"
                                        style="width: 100%; height: auto; display: block;">
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Right Panel - Upload Form -->
                    <div class="col-lg-8" style="padding: 40px;">
                        <div style="
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            margin-bottom: 8px;
                        ">
                            <small style="color: #6c757d; font-weight: 500;">
                                <i class="bi bi-clock"></i>
                                Waktu: <?= date("d M Y, H:i:s"); ?> WIB
                            </small>
                        </div>

                        <?php if ($sts_pembayaran == 0 && $row['status_terima'] == 'Diterima'): ?>

                            <!-- Upload Form -->
                            <div style="margin-bottom: 30px;">
                                <h4 style="
                                    color: #2d5a27;
                                    font-family: 'Poppins', sans-serif;
                                    font-weight: 600;
                                    margin: 0 0 10px 0;
                                    font-size: 1.8rem;
                                ">Upload Bukti Pembayaran</h4>
                                <p style="color: #6c757d; margin: 0 0 30px 0; font-size: 1.1rem;">
                                    Upload bukti pembayaran pada form berikut ini untuk melengkapi proses pendaftaran.
                                </p>

                                <form action="" method="POST" enctype="multipart/form-data">

                                    <!-- Preview Upload -->
                                    <div style="margin-bottom: 30px;">
                                        <div id="preview-container" style="
                                            background: rgba(45, 90, 39, 0.05);
                                            border: 2px dashed rgba(45, 90, 39, 0.3);
                                            border-radius: 20px;
                                            padding: 40px;
                                            text-align: center;
                                            margin-bottom: 20px;
                                            transition: all 0.3s ease;
                                        ">
                                            <img id="preview-upload" style="
                                                max-width: 100%;
                                                max-height: 300px;
                                                border-radius: 15px;
                                                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                                                display: none;
                                            " />
                                            <div id="upload-placeholder" style="
                                                color: #4a7c59;
                                                font-size: 1.1rem;
                                                font-weight: 500;
                                            ">
                                                <i class="bi bi-cloud-upload"
                                                    style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                                                Pilih file untuk melihat preview
                                            </div>
                                        </div>
                                    </div>

                                    <!-- File Input -->
                                    <div style="margin-bottom: 30px;">
                                        <label for="bukti_pembayaran" style="
                                            font-weight: 600;
                                            color: #2d5a27;
                                            margin-bottom: 12px;
                                            display: block;
                                            font-size: 1.1rem;
                                        ">Pilih Bukti Pembayaran <span style="color: #dc3545;">*</span></label>
                                        <input type="file" name="bukti_pembayaran" class="form-control bukti-upload"
                                            autocomplete="on" required id="bukti_pembayaran" accept="image/*"
                                            onchange="previewImage(event)" style="
                                                   padding: 15px;
                                                   font-size: 1rem;
                                               ">
                                        <div style="
                                            color: #dc3545;
                                            font-size: 0.9rem;
                                            margin-top: 8px;
                                            display: flex;
                                            align-items: center;
                                            gap: 5px;
                                        ">
                                            <i class="bi bi-info-circle"></i>
                                            Format yang diterima: JPG, JPEG, PNG (Maksimal 5MB)
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <button class="btn btn-primary btn-upload" id="submit" name="submit" type="submit"
                                        style="
                                                display: flex;
                                                align-items: center;
                                                gap: 12px;
                                                font-size: 1.1rem;
                                                min-width: 200px;
                                                justify-content: center;
                                                margin-bottom: 20px;
                                            ">
                                        <i class="bi bi-cloud-arrow-up-fill"></i>
                                        Upload Bukti Pembayaran
                                    </button>
                                </form>

                                <!-- Info Text -->
                                <div style="
                                    background: linear-gradient(135deg, rgba(23, 162, 184, 0.1), rgba(19, 132, 150, 0.05));
                                    border-radius: 15px;
                                    padding: 20px;
                                    margin-top: 30px;
                                ">
                                    <div style="
                                        display: flex;
                                        align-items: flex-start;
                                        gap: 12px;
                                    ">
                                        <i class="bi bi-info-circle-fill"
                                            style="color: #17a2b8; font-size: 1.5rem; margin-top: 2px;"></i>
                                        <div>
                                            <h6 style="color: #0c5460; margin: 0 0 8px 0; font-weight: 600;">Informasi
                                                Penting</h6>
                                            <p style="color: #0c5460; margin: 0; font-size: 0.95rem; line-height: 1.5;">
                                                Setelah upload, hubungi kontak yang tertera untuk konfirmasi pembayaran atau
                                                tunggu 1x24 jam untuk proses verifikasi otomatis.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php else: ?>

                            <!-- Payment Complete -->
                            <div style="text-align: center; padding: 60px 20px;">
                                <div style="
                                    width: 100px;
                                    height: 100px;
                                    background: linear-gradient(135deg, #28a745, #20c997);
                                    border-radius: 50%;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin: 0 auto 30px;
                                    box-shadow: 0 15px 35px rgba(40, 167, 69, 0.3);
                                ">
                                    <i class="bi bi-check-circle-fill" style="color: white; font-size: 3rem;"></i>
                                </div>
                                <h3 style="
                                    color: #28a745;
                                    font-family: 'Poppins', sans-serif;
                                    font-weight: 600;
                                    margin: 0 0 15px 0;
                                    font-size: 2rem;
                                ">Pembayaran Selesai!</h3>
                                <p style="color: #6c757d; margin: 0 0 30px 0; font-size: 1.1rem;">
                                    Pembayaran Anda telah berhasil diverifikasi dan proses pendaftaran telah selesai.
                                </p>
                                <a class="btn btn-back" href="index.php" style="
                                       display: inline-flex;
                                       align-items: center;
                                       gap: 10px;
                                       font-size: 1.1rem;
                                       text-decoration: none;
                                   ">
                                    <i class="bi bi-arrow-left-circle"></i>
                                    Kembali ke Dashboard
                                </a>
                            </div>

                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('../_partials/user/footer.php'); ?>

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

        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById('preview-upload');
                    const placeholder = document.getElementById('upload-placeholder');
                    const container = document.getElementById('preview-container');

                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                    container.style.background = 'white';
                    container.style.border = '2px solid rgba(45, 90, 39, 0.3)';
                }
                reader.readAsDataURL(file);
            }
        }

        // Responsive adjustment
        function adjustLayout() {
            if (window.innerWidth <= 992) {
                const leftPanel = document.querySelector('.col-lg-4');
                const rightPanel = document.querySelector('.col-lg-8');
                if (leftPanel && rightPanel) {
                    leftPanel.style.borderRight = 'none';
                    leftPanel.style.borderBottom = '1px solid rgba(45, 90, 39, 0.1)';
                }
            }
        }

        window.addEventListener('resize', adjustLayout);
        adjustLayout();
    </script>

    <?php if ($row['status_email'] == 0): ?>
        <script>
            setTimeout(function () {
                Swal.fire({
                    title: 'Oops...',
                    text: 'Mohon Verifikasi Email terlebih dahulu, Cek email anda untuk memverifikasi akun!',
                    icon: 'error',
                    confirmButtonColor: '#2d5a27',
                }).then(function () {
                    window.location = "index.php";
                });
            });
        </script>
    <?php endif; ?>

    <?php if ($row['status_terima'] == 'Sedang direview'): ?>
        <script>
            setTimeout(function () {
                Swal.fire({
                    title: 'Oops...',
                    text: 'Akun anda sedang direview, belum bisa melanjutkan',
                    icon: 'error',
                    confirmButtonColor: '#2d5a27',
                }).then(function () {
                    window.location = "index.php";
                });
            });
        </script>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
