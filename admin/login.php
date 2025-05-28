<?php
// Mengkaitkan file koneksi.php untuk menghubungkan database MySQL
include '../config/koneksi.php';

// Membuat session start agar sessionnya berjalan
session_start();

if (isset($_SESSION["stat_login"])) {
    header("Location: beranda.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAR EL RASYID - Login Admin</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <!-- My CSS -->
    <link rel="stylesheet" href="../css/style.css">

    <!-- Enhanced Auth CSS -->
    <link rel="stylesheet" href="../css/auth.css">

    <!-- My Icon -->
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

    <!-- SweetAlert -->
    <link rel="stylesheet" href="../swalert/sweetalert2.min.css">
    <script src="../swalert/sweetalert2.min.js"></script>
    <script src="../swalert/sweetalert2.all.min.js"></script>
</head>

<body>

    <?php
    // Ketika tombol input dari name login ditekan
    if (isset($_POST['login'])) {
        // Mengecek akun admin tersedia atau tidak dan mencari username dari tb_admin yang telah di inputkan kedalam text box user dan password
        // Menggunakan htmlspecialchars untuk mencegah user yang jahil
        $cek = mysqli_query($conn, "SELECT * FROM  tb_admin WHERE username = '" . htmlspecialchars($_POST['user']) . "' AND password = '" . MD5(htmlspecialchars($_POST['pass'])) . "' ");

        // Jika akunnya tersedia maka akan masuk kedalam file halaman beranda.php
        if (mysqli_num_rows($cek) > 0) {

            // Menyimpan data admin yang masuk kedalam object mysqli_fetch_object
            $a = mysqli_fetch_object($cek);

            // Membuat session ketika login berhasil
            $_SESSION['stat_login'] = true;
            $_SESSION['id'] = $a->id_admin;
            $_SESSION['nama'] = $a->nm_admin;

            echo '<script>
                Swal.fire({
                    title: "Login Berhasil!",
                    text: "Selamat datang, ' . $a->nm_admin . '",
                    icon: "success",
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location="beranda.php";
                });
            </script>';

            // Jika akunnya tidak tersedia maka akan mencetak Login Gagal
        } else {
            echo '<script>
                Swal.fire({
                    title: "Login Gagal!",
                    text: "Username atau password Anda salah",
                    icon: "error",
                    confirmButtonColor: "#2d5a27"
                });
            </script>';
        }
    }
    ?>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png"
                    alt="" width="30" height="24" class="d-inline-block align-text-top">
                DAR EL RASYID
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="btn btn-primary bi bi-window rounded-pill" href="../index.php">
                            <i class="bi bi-house-door"></i> Halaman Utama
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Login Section -->
    <section class="container">
        <div class="row justify-content-center">
            <div class="col-sm-9 col-md-7 col-lg-5">
                <div class="card shadow">
                    <div class="card-body p-4 p-sm-5">
                        <div class="text-center mb-4">
                            <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png"
                                alt="DAR EL RASYID" width="60" height="60" class="mb-3">
                            <h4 class="card-title">Login Admin</h4>
                            <p class="text-muted">Masuk ke sistem administrasi DAR EL RASYID</p>
                        </div>

                        <form method="post" id="loginForm">
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="bi bi-person-circle"></i> Username
                                </label>
                                <input type="text" class="form-control" name="user" id="username"
                                    placeholder="Masukkan username Anda" autocomplete="off" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock"></i> Password
                                </label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" name="pass" id="password"
                                        placeholder="Masukkan password Anda" autocomplete="off" required>
                                    <button type="button"
                                        class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3"
                                        id="togglePassword" style="border: none; background: none; color: #6b7280;">
                                        <i class="bi bi-eye" id="eyeIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group">
                                <button class="btn btn-primary w-100" name="login" value="Login" type="submit"
                                    id="loginBtn">
                                    <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <i class="bi bi-shield-check"></i>
                                Sistem aman dan terpercaya
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white p-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <h6 class="text-uppercase mb-3" style="color: #ffd700;">Layanan Aplikasi</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Pusat Pendaftaran</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Cara Pendaftaran</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Informasi</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <h6 class="text-uppercase mb-3" style="color: #ffd700;">Tentang Aplikasi</h6>
                        <p class="small">
                            Sistem pembelajaran elektronik atau e-pembelajaran dapat didefinisikan sebagai sebuah bentuk
                            teknologi
                            informasi yang diterapkan di bidang pendidikan berupa situs web yang dapat diakses di mana
                            saja.
                        </p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <h6 class="text-uppercase mb-3" style="color: #ffd700;">Mitra Kerja Sama</h6>
                        <ul class="list-unstyled">
                            <li class="mb-1">• Baznas Baziz</li>
                            <li class="mb-1">• AL-Fauz</li>
                            <li class="mb-1">• Assalafy</li>
                            <li class="mb-1">• As-Syafiiyah</li>
                            <li class="mb-1">• PonPes Al-'Itqon</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <h6 class="text-uppercase mb-3" style="color: #ffd700;">Hubungi Kami</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-telephone"></i> 0813-8456-6778
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-envelope"></i> darelrasyid@gmail.com
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="bg-dark text-white text-center py-3">
        <div class="container">
            <small>&copy; DAR EL RASYID © 2025
                . All rights reserved.</small>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="../js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        // Toggle Password Visibility
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
        });

        // Form Validation Enhancement
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            const loginBtn = document.getElementById('loginBtn');

            // Add loading state
            loginBtn.classList.add('loading');
            loginBtn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Memproses...';

            // Basic validation
            if (username.value.trim() === '') {
                e.preventDefault();
                username.classList.add('is-invalid');
                loginBtn.classList.remove('loading');
                loginBtn.innerHTML = '<i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem';
                return;
            } else {
                username.classList.remove('is-invalid');
                username.classList.add('is-valid');
            }

            if (password.value.trim() === '') {
                e.preventDefault();
                password.classList.add('is-invalid');
                loginBtn.classList.remove('loading');
                loginBtn.innerHTML = '<i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem';
                return;
            } else {
                password.classList.remove('is-invalid');
                password.classList.add('is-valid');
            }
        });

        // Input focus enhancement
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function () {
                this.parentElement.classList.add('focused');
            });

            input.addEventListener('blur', function () {
                this.parentElement.classList.remove('focused');
                if (this.value.trim() !== '') {
                    this.classList.add('is-valid');
                }
            });
        });
    </script>

</body>

</html>