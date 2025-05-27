<?php
// Mengkaitkan file koneksi.php untuk menghubungkan database MySQL
include '../config/koneksi.php';

// Membuat session start agar sessionnya berjalan
session_start();

$nama_user = isset($_SESSION['nama']);
$id_pendaftaran = isset($_SESSION['id']);
$email = isset($_SESSION['email']);
$get_pendaftar = mysqli_query($conn, "SELECT * FROM tb_pendaftaran WHERE id_pendaftaran='$id_pendaftaran'");
$row = mysqli_fetch_array($get_pendaftar);
$get_pembayaran = mysqli_query($conn, "SELECT * FROM tb_pembayaran WHERE id_pendaftaran='$id_pendaftaran'");
$bayar = mysqli_fetch_array($get_pembayaran);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran DAR EL RASYID</title>
    <!-- My Icon -->
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png" />
    <!-- My Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <!-- My CSS -->
    <link rel="stylesheet" href="../css/style.css">

    <!-- Custom CSS untuk Alur Pendaftaran -->
    <style>
        .alur-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .alur-header {
            background: linear-gradient(135deg, #2E8B57 0%, #20B2AA 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .alur-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>') repeat;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            100% {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        .alur-logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 2;
        }

        .alur-logo i {
            font-size: 2.5rem;
            color: #2E8B57;
        }

        .alur-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }

        .alur-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .steps-container {
            padding: 40px 20px;
        }

        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 30px;
            position: relative;
            opacity: 0;
            transform: translateX(-50px);
            animation: slideIn 0.6s ease forwards;
        }

        .step:nth-child(1) {
            animation-delay: 0.1s;
        }

        .step:nth-child(2) {
            animation-delay: 0.2s;
        }

        .step:nth-child(3) {
            animation-delay: 0.3s;
        }

        .step:nth-child(4) {
            animation-delay: 0.4s;
        }

        .step:nth-child(5) {
            animation-delay: 0.5s;
        }

        .step:nth-child(6) {
            animation-delay: 0.6s;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .step-number {
            background: linear-gradient(135deg, #2E8B57 0%, #20B2AA 100%);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin-right: 20px;
            flex-shrink: 0;
            box-shadow: 0 8px 16px rgba(46, 139, 87, 0.3);
            position: relative;
            z-index: 2;
        }

        .step-number::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: inherit;
            animation: pulse 2s infinite;
            z-index: -1;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.7;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .step-content {
            flex: 1;
            padding-top: 8px;
        }

        .step-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .step-description {
            color: #7f8c8d;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .connector {
            position: absolute;
            left: 29px;
            top: 60px;
            width: 2px;
            height: 30px;
            background: linear-gradient(to bottom, #2E8B57, #20B2AA);
            z-index: 1;
        }

        .step:last-child .connector {
            display: none;
        }

        .footer-section {
            background: #f8f9fa;
            padding: 30px 20px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }

        .footer-image {
            width: 100%;
            max-width: 400px;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .footer-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><polygon points="50,10 90,90 10,90" fill="rgba(255,255,255,0.1)"/></svg>') center/cover;
            opacity: 0.3;
        }

        .footer-text {
            color: #6c757d;
            font-size: 1.1rem;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .alur-header {
                padding: 20px 15px;
            }

            .alur-header h1 {
                font-size: 1.5rem;
            }

            .steps-container {
                padding: 30px 15px;
            }

            .step {
                margin-bottom: 25px;
            }

            .step-number {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
                margin-right: 15px;
            }

            .connector {
                left: 24px;
                top: 50px;
            }
        }
    </style>
</head>

<body>

    <?php include('../_partials/user/navbar.php'); ?>

    <section class="container mb-3 pt-5 mt-5">
        <div class="row g-0 p-4">
            <div class="col-12">
                <div class="alur-container">
                    <div class="alur-header">
                        <div class="alur-logo">
                            <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png"
                                alt="Logo DAR EL RASYID" style="width: 50px; height: 50px; object-fit: contain;">
                        </div>
                        <h1>Alur Pendaftaran Santri (Online)</h1>
                        <p>DAR EL RASYID</p>
                    </div>

                    <div class="steps-container">
                        <div class="step">
                            <div class="step-number">01</div>
                            <div class="step-content">
                                <div class="step-title">Calon Peserta menyiapkan berkas persyaratan</div>
                                <div class="step-description">Siapkan semua dokumen yang diperlukan seperti fotokopi
                                    kartu identitas, pas foto, dan berkas pendukung lainnya sesuai ketentuan yang
                                    berlaku.</div>
                            </div>
                            <div class="connector"></div>
                        </div>

                        <div class="step">
                            <div class="step-number">02</div>
                            <div class="step-content">
                                <div class="step-title">Registrasi di situs Pendaftaran Santri DAR EL RASYID</div>
                                <div class="step-description">Buat akun baru dengan mengisi formulir registrasi online.
                                    Pastikan data yang dimasukkan sesuai dengan identitas resmi Anda.</div>
                            </div>
                            <div class="connector"></div>
                        </div>

                        <div class="step">
                            <div class="step-number">03</div>
                            <div class="step-content">
                                <div class="step-title">Verifikasi Email, isi data diri, dan kelengkapan berkas</div>
                                <div class="step-description">Cek email untuk verifikasi akun, kemudian lengkapi profil
                                    dengan data pribadi dan upload semua berkas yang telah disiapkan.</div>
                            </div>
                            <div class="connector"></div>
                        </div>

                        <div class="step">
                            <div class="step-number">04</div>
                            <div class="step-content">
                                <div class="step-title">Menunggu Review dan dinyatakan lolos seleksi</div>
                                <div class="step-description">Tim admin akan melakukan review terhadap berkas dan data
                                    yang telah Anda kirimkan. Tunggu pemberitahuan hasil seleksi melalui email atau
                                    sistem.</div>
                            </div>
                            <div class="connector"></div>
                        </div>

                        <div class="step">
                            <div class="step-number">05</div>
                            <div class="step-content">
                                <div class="step-title">Setelah dinyatakan lolos peserta melakukan Pembayaran, dan
                                    Upload Bukti Pembayaran</div>
                                <div class="step-description">Lakukan pembayaran sesuai nominal yang telah ditentukan
                                    dan upload bukti pembayaran ke dalam sistem untuk verifikasi.</div>
                            </div>
                            <div class="connector"></div>
                        </div>

                        <div class="step">
                            <div class="step-number">06</div>
                            <div class="step-content">
                                <div class="step-title">Peserta mencetak bukti pendaftaran</div>
                                <div class="step-description">Setelah pembayaran terverifikasi, cetak bukti pendaftaran
                                    sebagai tanda telah terdaftar resmi sebagai santri DAR EL RASYID.</div>
                            </div>
                        </div>
                    </div>

                    <div class="footer-section">
                        <div class="footer-image">
                            <span>PENDAFTARAN SANTRI<br>DAR EL RASYID</span>
                        </div>
                        <div class="footer-text">
                            Bersama kami membangun kesadaran<br>
                            beragama menuju generasi islami.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('../_partials/user/footer.php'); ?>

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="../js/bootstrap.bundle.min.js"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <script src="../js/bootstrap.min.js"></script>

</body>

</html>