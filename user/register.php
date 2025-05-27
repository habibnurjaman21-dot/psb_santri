<?php
// Mengkaitkan file koneksi.php untuk menghubungkan database MySQL
include '../config/koneksi.php';

// Membuat session start agar sessionnya berjalan
session_start();

// Initialize variables for error handling
$errors = [];
$success_message = '';
$debug_info = [];

// Debug: Log connection status
if ($conn) {
    $debug_info[] = "Database connection: SUCCESS";
} else {
    $debug_info[] = "Database connection: FAILED - " . mysqli_connect_error();
    $errors[] = "Gagal terhubung ke database";
}

if (isset($_SESSION["user_login"])) {
    header("Location: ../user/index.php");
    exit;
}

// PERBAIKAN: Debug POST method terlebih dahulu
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $debug_info[] = "POST METHOD DETECTED";
    $debug_info[] = "POST keys: " . implode(', ', array_keys($_POST));
    $debug_info[] = "Submit button isset: " . (isset($_POST['submit']) ? 'YES' : 'NO');
}

// PERBAIKAN: Gunakan kondisi yang lebih flexible
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['submit']) || !empty($_POST['nm_peserta']))) {
    $debug_info[] = "Form processing started at: " . date('Y-m-d H:i:s');

    try {
        // Validate required fields
        $required_fields = ['th_ajaran', 'jurusan', 'nm_peserta', 'tmp_lahir', 'tgl_lahir', 'jk', 'agama', 'alamat_jld', 'alamat_keldeskec', 'alamat_kab_kota', 'alamat_provinsi', 'email', 'password', 'repass'];

        $debug_info[] = "POST data received: " . json_encode($_POST, JSON_UNESCAPED_UNICODE);

        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $errors[] = "Field '$field' tidak boleh kosong";
            }
        }

        // Debug: Log received data
        foreach ($_POST as $key => $value) {
            if ($key !== 'password' && $key !== 'repass') {
                $debug_info[] = "$key: $value";
            } else {
                $debug_info[] = "$key: " . (strlen($value) > 0 ? "***" . strlen($value) . " chars***" : "EMPTY");
            }
        }

        if (empty($errors)) {
            // Generate ID dengan error handling yang lebih baik
            $getMaxId = mysqli_query($conn, "SELECT MAX(CAST(RIGHT(id_pendaftaran, 4) AS UNSIGNED)) AS id FROM tb_pendaftaran WHERE id_pendaftaran LIKE 'P" . date('Y') . "-%'");

            if (!$getMaxId) {
                throw new Exception("Query error: " . mysqli_error($conn));
            }

            $d = mysqli_fetch_object($getMaxId);
            $nextId = ($d->id ? $d->id + 1 : 1);
            $generateID = 'P' . date('Y') . '-' . sprintf("%04d", $nextId);
            $debug_info[] = "Generated ID: $generateID (Next ID: $nextId)";

            // Mengamankan dari SQL Injection
            $email = mysqli_real_escape_string($conn, trim($_POST['email']));
            $password = mysqli_real_escape_string($conn, $_POST['password']);
            $repass = mysqli_real_escape_string($conn, $_POST['repass']);

            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Format email tidak valid";
            }

            // Validate password length
            if (strlen($password) < 6) {
                $errors[] = "Password minimal 6 karakter";
            }

            // Pengecekan password dan konfirmasi password
            if ($password !== $repass) {
                $errors[] = "Password dan konfirmasi password tidak cocok";
            }

            if (empty($errors)) {
                // Hash password
                $pass = md5($password);

                // Function untuk cek email terdaftar atau tidak 
                $check_email_query = "SELECT COUNT(*) as count FROM tb_pendaftaran WHERE email = '$email'";
                $check_result = mysqli_query($conn, $check_email_query);

                if (!$check_result) {
                    throw new Exception("Email check query error: " . mysqli_error($conn));
                }

                $email_count = mysqli_fetch_assoc($check_result);
                $debug_info[] = "Email check result: " . $email_count['count'];

                if ($email_count['count'] == 0) {
                    // Prepare and sanitize all input data
                    $th_ajaran = mysqli_real_escape_string($conn, $_POST['th_ajaran']);
                    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
                    $nm_peserta = mysqli_real_escape_string($conn, $_POST['nm_peserta']);
                    $tmp_lahir = mysqli_real_escape_string($conn, $_POST['tmp_lahir']);
                    $tgl_lahir = mysqli_real_escape_string($conn, $_POST['tgl_lahir']);
                    $jk = mysqli_real_escape_string($conn, $_POST['jk']);
                    $agama = mysqli_real_escape_string($conn, $_POST['agama']);
                    $alamat_jld = mysqli_real_escape_string($conn, $_POST['alamat_jld']);
                    $alamat_keldeskec = mysqli_real_escape_string($conn, $_POST['alamat_keldeskec']);
                    $alamat_kab_kota = mysqli_real_escape_string($conn, $_POST['alamat_kab_kota']);
                    $alamat_provinsi = mysqli_real_escape_string($conn, $_POST['alamat_provinsi']);

                    // PERBAIKAN: Insert data ke database dengan semua field NULL yang optional
                    $sql = "INSERT INTO tb_pendaftaran (
                        id_pendaftaran, tgl_daftar, th_ajaran, jurusan, nm_peserta, 
                        email, status_email, password, tmp_lahir, tgl_lahir, jk, agama, 
                        alamat_jld, alamat_keldeskec, alamat_kab_kota, alamat_provinsi, 
                        photo, berkas_ijazah_sd, nilai_ijazah_sd, berkas_ijazah_smp, 
                        nilai_ijazah_smp, berkas_ijazah_smk, nilai_ijazah_smk, 
                        status_terima, token_verifikasi
                    ) VALUES (
                        '$generateID', '" . date('Y-m-d') . "', '$th_ajaran', '$jurusan', '$nm_peserta',
                        '$email', 0, '$pass', '$tmp_lahir', '$tgl_lahir', '$jk', '$agama',
                        '$alamat_jld', '$alamat_keldeskec', '$alamat_kab_kota', '$alamat_provinsi',
                        NULL, NULL, NULL, NULL, NULL, NULL, NULL,
                        'Sedang direview', NULL
                    )";

                    $debug_info[] = "SQL Query: " . $sql;

                    $input = mysqli_query($conn, $sql);

                    if ($input) {
                        $success_message = "Registrasi berhasil! ID Pendaftaran: $generateID";
                        $debug_info[] = "Insert successful - ID: $generateID";
                        $debug_info[] = "Affected rows: " . mysqli_affected_rows($conn);

                        // Verify the insert
                        $verify_query = "SELECT * FROM tb_pendaftaran WHERE id_pendaftaran = '$generateID'";
                        $verify_result = mysqli_query($conn, $verify_query);
                        if ($verify_result && mysqli_num_rows($verify_result) > 0) {
                            $debug_info[] = "Insert verified successfully";
                        } else {
                            $debug_info[] = "WARNING: Insert not verified";
                        }
                    } else {
                        throw new Exception("Insert query error: " . mysqli_error($conn));
                    }
                } else {
                    $errors[] = "Email telah terdaftar, silakan gunakan email lain";
                }
            }
        }
    } catch (Exception $e) {
        $errors[] = "Error: " . $e->getMessage();
        $debug_info[] = "Exception caught: " . $e->getMessage();
        $debug_info[] = "Stack trace: " . $e->getTraceAsString();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Santri DAR EL RASYID</title>

    <!-- My Icon -->
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png" />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body style="background: linear-gradient(135deg, #1a5f3f 0%, #2d5a27 30%, #1a5f3f 70%, #2d5a27 100%); 
             min-height: 100vh; 
             font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    <?php include('../_partials/user/navbar.php'); ?>

    <!-- Registration Form Section -->
    <section style="padding-top: 8rem; padding-bottom: 4rem;">
        <div class="container">
            <form action="" method="post" enctype="multipart/form-data" id="registrationForm">
                <!-- PERBAIKAN: Tambah hidden input sebagai fallback -->
                <input type="hidden" name="form_submitted" value="1">

                <div class="card shadow-lg" style="background: rgba(255, 255, 255, 0.95); 
                                                  backdrop-filter: blur(20px); 
                                                  border: 1px solid rgba(255, 255, 255, 0.3);
                                                  border-radius: 25px;
                                                  margin-top: 2rem;
                                                  margin-bottom: 3rem;">

                    <!-- Golden Header Line -->
                    <div style="height: 5px; 
                                background: linear-gradient(90deg, #ffd700, #ffed4e, #ffd700);
                                border-radius: 25px 25px 0 0;"></div>

                    <div class="card-body p-5">
                        <h2 class="text-center mb-4" style="color: #2d3748; font-weight: 700; font-size: 1.8rem;">
                            <i class="bi bi-person-plus-fill me-3" style="color: #ffd700;"></i>
                            Formulir Pendaftaran Santri
                        </h2>

                        <!-- Decorative line under title -->
                        <div class="text-center mb-4">
                            <div style="width: 80px; 
                                        height: 4px; 
                                        background: linear-gradient(90deg, #2d5a27, #ffd700, #2d5a27);
                                        margin: 0 auto;
                                        border-radius: 2px;"></div>
                        </div>

                        <!-- Basic Info Section -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-calendar-event me-2"></i>Tahun Ajaran
                                </label>
                                <input type="text" name="th_ajaran" class="form-control" value="2024/2025" readonly
                                    style="border-radius: 15px; 
                                              border: 2px solid rgba(45, 90, 39, 0.2);
                                              background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(45, 90, 39, 0.1));
                                              color: #2d5a27;
                                              font-weight: 600;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-book me-2"></i>Jurusan
                                </label>
                                <select name="jurusan" class="form-select" required style="border-radius: 15px; 
                                               border: 2px solid rgba(45, 90, 39, 0.2);
                                               background: rgba(248, 250, 252, 0.9);">
                                    <option value="">-- Pilih Jurusan --</option>
                                    <option value="Fiqih">Fiqih</option>
                                    <option value="Tauhid">Tauhid</option>
                                    <option value="Al-Quran">Al-Quran</option>
                                    <option value="Hadist">Hadist</option>
                                    <option value="Ijtihad">Ijtihad</option>
                                    <option value="Tawasuf">Tawasuf</option>
                                </select>
                            </div>
                        </div>

                        <!-- Personal Info Section -->
                        <h5 class="text-center mb-3" style="color: #2d5a27; font-weight: 700;">
                            <span style="border-bottom: 2px solid #ffd700;">Data Pribadi</span>
                        </h5>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-person me-2"></i>Nama Lengkap
                                </label>
                                <input type="text" name="nm_peserta" class="form-control"
                                    placeholder="Masukkan nama lengkap" required
                                    style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-geo-alt me-2"></i>Tempat Lahir
                                </label>
                                <input type="text" name="tmp_lahir" class="form-control" placeholder="Kota lahir"
                                    required style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-calendar me-2"></i>Tanggal Lahir
                                </label>
                                <input type="date" name="tgl_lahir" class="form-control" required
                                    style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-gender-ambiguous me-2"></i>Jenis Kelamin
                                </label>
                                <div class="mt-2">
                                    <div class="form-check mb-2 p-3" style="background: rgba(248, 250, 252, 0.8); 
                                                                            border-radius: 12px; 
                                                                            border: 2px solid transparent;
                                                                            transition: all 0.3s ease;">
                                        <input class="form-check-input" type="radio" name="jk" value="Laki-laki"
                                            id="laki" required>
                                        <label class="form-check-label fw-semibold" for="laki">
                                            <i class="bi bi-person-standing me-2"></i>Laki-laki
                                        </label>
                                    </div>
                                    <div class="form-check p-3" style="background: rgba(248, 250, 252, 0.8); 
                                                                       border-radius: 12px; 
                                                                       border: 2px solid transparent;
                                                                       transition: all 0.3s ease;">
                                        <input class="form-check-input" type="radio" name="jk" value="Perempuan"
                                            id="perempuan" required>
                                        <label class="form-check-label fw-semibold" for="perempuan">
                                            <i class="bi bi-person-dress me-2"></i>Perempuan
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-star-of-david me-2"></i>Agama
                                </label>
                                <input class="form-control" value="Islam" name="agama" readonly style="border-radius: 15px; 
                                              border: 2px solid rgba(45, 90, 39, 0.2);
                                              background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(45, 90, 39, 0.1));
                                              color: #2d5a27;
                                              font-weight: 600;">
                            </div>
                        </div>

                        <!-- Account Info Section -->
                        <h5 class="text-center mb-3" style="color: #2d5a27; font-weight: 700;">
                            <span style="border-bottom: 2px solid #ffd700;">Informasi Akun</span>
                        </h5>

                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-envelope me-2"></i>Email Aktif
                                </label>
                                <input type="email" name="email" class="form-control" placeholder="contoh@email.com"
                                    required style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-lock me-2"></i>Password
                                </label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Minimal 6 karakter" required
                                    style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-lock-fill me-2"></i>Konfirmasi Password
                                </label>
                                <input type="password" name="repass" class="form-control" placeholder="Ulangi password"
                                    required style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                        </div>

                        <!-- Address Section -->
                        <h5 class="text-center mb-3" style="color: #2d5a27; font-weight: 700;">
                            <span style="border-bottom: 2px solid #ffd700;">Alamat Lengkap</span>
                        </h5>

                        <div class="row mb-4">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-house me-2"></i>Jalan / Lingkungan / Dusun
                                </label>
                                <input class="form-control" type="text" name="alamat_jld"
                                    placeholder="Contoh: Jl. Masjid No. 123, RT 01/RW 02" required
                                    style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-building me-2"></i>Kelurahan / Desa / Kecamatan
                                </label>
                                <input class="form-control" type="text" name="alamat_keldeskec"
                                    placeholder="Contoh: Kelurahan Suka Maju, Kecamatan Sejahtera" required
                                    style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-map me-2"></i>Kabupaten / Kota
                                </label>
                                <input class="form-control" type="text" name="alamat_kab_kota"
                                    placeholder="Contoh: Kabupaten Bogor" required
                                    style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: #2d5a27;">
                                    <i class="bi bi-globe me-2"></i>Provinsi
                                </label>
                                <input class="form-control" type="text" name="alamat_provinsi"
                                    placeholder="Contoh: Jawa Barat" required
                                    style="border-radius: 15px; border: 2px solid rgba(45, 90, 39, 0.2);">
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="text-center mt-4"
                            style="padding-top: 2rem; border-top: 2px solid rgba(45, 90, 39, 0.1);">
                            <button type="submit" name="submit" class="btn me-3" id="submitBtn" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 50%, #ffd700 100%);
                                           border: none;
                                           border-radius: 15px;
                                           padding: 1rem 2.5rem;
                                           font-weight: 700;
                                           color: white;
                                           text-transform: uppercase;
                                           letter-spacing: 0.5px;
                                           transition: all 0.4s ease;">
                                <i class="bi bi-send-fill me-2"></i>
                                Daftar Sekarang
                            </button>
                            <button type="reset" class="btn" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                                           border: none;
                                           border-radius: 15px;
                                           padding: 1rem 2.5rem;
                                           font-weight: 700;
                                           color: white;
                                           text-transform: uppercase;
                                           letter-spacing: 0.5px;
                                           transition: all 0.4s ease;">
                                <i class="bi bi-arrow-clockwise me-2"></i>
                                Reset Form
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <?php include('../_partials/user/footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="../js/bootstrap.bundle.min.js"></script>

    <script>
        // Debug info and error handling
        console.log('=== PENDAFTARAN DEBUG INFO ===');
        console.log('Page loaded at: ' + new Date().toISOString());
        <?php foreach ($debug_info as $info): ?>
            console.log('<?php echo addslashes($info); ?>');
        <?php endforeach; ?>
        console.log('=== END DEBUG INFO ===');

        <?php if (!empty($errors)): ?>
            console.error('=== ERRORS FOUND ===');
            <?php foreach ($errors as $error): ?>
                console.error('<?php echo addslashes($error); ?>');
            <?php endforeach; ?>

            // Show error alert
            Swal.fire({
                icon: 'error',
                title: 'Pendaftaran Gagal!',
                html: '<?php echo implode("<br>", array_map("addslashes", $errors)); ?>',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'OK'
            });
        <?php endif; ?>

        <?php if ($success_message): ?>
            console.log('=== SUCCESS ===');
            console.log('<?php echo addslashes($success_message); ?>');

            // Show success alert
            Swal.fire({
                icon: 'success',
                title: 'Pendaftaran Berhasil!',
                text: '<?php echo addslashes($success_message); ?>',
                confirmButtonColor: '#2d5a27',
                confirmButtonText: 'Lanjutkan'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'berhasil.php?id=<?php echo $generateID ?? ''; ?>';
                }
            });
        <?php endif; ?>

        // PERBAIKAN: Form validation tanpa mengubah innerHTML
        document.getElementById('registrationForm').addEventListener('submit', function (e) {
            console.log('=== FORM SUBMIT ATTEMPT ===');
            console.log('Submit triggered at: ' + new Date().toISOString());

            const password = document.querySelector('input[name="password"]').value;
            const repass = document.querySelector('input[name="repass"]').value;
            const email = document.querySelector('input[name="email"]').value;
            const jurusan = document.querySelector('select[name="jurusan"]').value;
            const jk = document.querySelector('input[name="jk"]:checked');
            const nama = document.querySelector('input[name="nm_peserta"]').value;

            console.log('Form data check:');
            console.log('- Nama:', nama);
            console.log('- Email:', email);
            console.log('- Jurusan:', jurusan);
            console.log('- Jenis Kelamin:', jk ? jk.value : 'NOT SELECTED');
            console.log('- Password length:', password.length);

            let errors = [];

            // Check required fields
            if (!nama.trim()) errors.push('Nama lengkap harus diisi');
            if (!jurusan) errors.push('Silakan pilih jurusan');
            if (!jk) errors.push('Silakan pilih jenis kelamin');
            if (password.length < 6) errors.push('Password minimal 6 karakter');
            if (password !== repass) errors.push('Konfirmasi password tidak cocok');

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) errors.push('Format email tidak valid');

            console.log('Validation errors:', errors);

            if (errors.length > 0) {
                e.preventDefault();
                console.log('Form submission prevented due to validation errors');
                Swal.fire({
                    icon: 'warning',
                    title: 'Periksa Input Anda!',
                    html: errors.join('<br>'),
                    confirmButtonColor: '#ffc107',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            console.log('Form validation passed, submitting...');

            // PERBAIKAN: Gunakan SweetAlert untuk loading tanpa mengubah button
            Swal.fire({
                title: 'Memproses Pendaftaran...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });
        });

        // Add hover effects to buttons
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('button[type="submit"], button[type="reset"]');
            buttons.forEach(btn => {
                btn.addEventListener('mouseenter', function () {
                    this.style.transform = 'translateY(-3px)';
                    this.style.boxShadow = '0 10px 30px rgba(0,0,0,0.3)';
                });
                btn.addEventListener('mouseleave', function () {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });

            // Add hover effects to radio buttons
            const radioContainers = document.querySelectorAll('.form-check');
            radioContainers.forEach(container => {
                container.addEventListener('mouseenter', function () {
                    this.style.background = 'rgba(45, 90, 39, 0.1)';
                    this.style.transform = 'translateX(5px)';
                    this.style.borderColor = 'rgba(45, 90, 39, 0.3)';
                });
                container.addEventListener('mouseleave', function () {
                    this.style.background = 'rgba(248, 250, 252, 0.8)';
                    this.style.transform = 'translateX(0)';
                    this.style.borderColor = 'transparent';
                });
            });
        });
    </script>

</body>

</html>