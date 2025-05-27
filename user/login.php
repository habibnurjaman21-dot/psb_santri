<?php
// Mengkaitkan file koneksi.php untuk menghubungkan database MySQL
include '../config/koneksi.php';

// Membuat session start agar sessionnya berjalan
session_start();

if (isset($_SESSION["user_login"])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DAR EL RASYID</title>

    <!-- Favicon -->
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Auth CSS -->
    <link rel="stylesheet" href="../css/auth.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php
    // Ketika tombol input dari name login ditekan
    if (isset($_POST['login'])) {
        // Mengecek akun peserta tersedia atau tidak
        $email = htmlspecialchars($_POST['email']);
        $password = MD5($_POST['password']);

        $cek = mysqli_query($conn, "SELECT * FROM tb_pendaftaran WHERE email = '$email' AND password = '$password'");

        // Jika akunnya tersedia maka akan masuk ke halaman user
        if (mysqli_num_rows($cek) > 0) {
            $a = mysqli_fetch_object($cek);

            // Membuat session ketika login berhasil
            $_SESSION['user_login'] = TRUE;
            $_SESSION['id'] = $a->id_pendaftaran;
            $_SESSION['nama'] = $a->nm_peserta;
            $_SESSION['email'] = $a->email;
            $_SESSION['status_email'] = $a->status_email;

            echo '<script>
                Swal.fire({
                    title: "Login Berhasil!",
                    text: "Selamat datang ' . $a->nm_peserta . '",
                    icon: "success",
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "../user/index.php";
                });
            </script>';
        } else {
            echo '<script>
                Swal.fire({
                    title: "Login Gagal!",
                    text: "Email atau password Anda salah",
                    icon: "error",
                    confirmButtonColor: "#2d5a27"
                });
            </script>';
        }
    }
    ?>

    <?php include('../_partials/user/navbar2.php'); ?>

    <section class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <div class="bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 80px; height: 80px; background: linear-gradient(135deg, #2d5a27, #1a5f3f);">
                                    <i class="bi bi-mortarboard-fill text-white" style="font-size: 2rem;"></i>
                                </div>
                                <h2 class="card-title">Selamat Datang</h2>
                                <p class="text-muted">Masuk ke akun DAR EL RASYID Anda</p>
                            </div>

                            <form method="post" id="loginForm">
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="bi bi-envelope me-2"></i>Alamat Email
                                    </label>
                                    <input type="email" class="form-control" name="email" id="email"
                                        placeholder="Masukkan email Anda" autocomplete="email" required>
                                </div>

                                <div class="mb-3 position-relative">
                                    <label for="password" class="form-label">
                                        <i class="bi bi-lock me-2"></i>Password
                                    </label>
                                    <input type="password" class="form-control" name="password" id="password"
                                        placeholder="Masukkan password Anda" autocomplete="current-password" required>
                                    <button type="button" class="btn btn-sm position-absolute"
                                        style="right: 10px; top: 38px; border: none; background: none; color: #718096;"
                                        id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>

                                <div class="d-grid mb-3">
                                    <button class="btn btn-primary" name="login" type="submit" id="loginBtn">
                                        <i class="bi bi-arrow-right-circle me-2"></i>Masuk
                                    </button>
                                </div>
                            </form>

                            <div class="text-center">
                                <hr class="my-4">
                                <p class="text-muted mb-3">Belum punya akun?</p>
                                <a class="btn btn-outline-secondary w-100" href="../user/register.php">
                                    <i class="bi bi-person-plus me-2"></i>Daftar Sebagai Peserta Baru
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('../_partials/user/footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Password Toggle
        document.getElementById('togglePassword').addEventListener('click', function () {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        // Loading state
        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
            btn.innerHTML = '<i class="bi bi-arrow-clockwise me-2"></i>Memproses...';
        });
    </script>
</body>

</html>