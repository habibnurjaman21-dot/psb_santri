<?php
// Membuat session start agar sessionnya berjalan
session_start();

// Jika tombol keluar tidak di klik, maka arahkan ke halaman beranda
if (isset($_SESSION["stat_login"])) {
    header("Location: admin/beranda.php");
    exit;
}
$userlogin = isset($_SESSION['user_login']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Pendaftaran Pesantren DAR EL RASYID</title>
    <!-- My Icon -->
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png" />

    <!-- My Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

    <!-- Google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="assets/css/styles.css" rel="stylesheet" />
</head>

<body id="page-top">
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand" href="#page-top">Pendaftaran Pesantren DAR EL RASYID</a>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false"
                aria-label="Toggle navigation">
                Menu
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link bi bi-layout-text-sidebar" href="user/daftar-peserta.php">
                            Daftar Peserta</a></li>
                    <li class="nav-item"><a class="nav-link bi bi-info-circle" href="user/informasi-pendaftaran.php">
                            Informasi Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link bi bi-bullseye" href="#visi-misi"> Visi & Misi</a></li>
                    <li class="nav-item"><a class="nav-link bi bi-file-person-fill" target="_blank"
                            href="./user/tentang.php"> Tentang Kami</a></li>
                    <?php if ($userlogin == true): ; ?>
                        <li class="nav-item"><a class="nav-link bi bi-person-circle" href="user/index.php"> Dashboard
                                Peserta</a></li>
                    <?php elseif ($userlogin == false): ?>
                        <li class="nav-item"><a class="nav-link bi bi-arrow-right-circle" href="user/login.php"> Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Masthead-->
    <header class="masthead">
        <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
            <div class="d-flex justify-content-center">
                <div class="text-center">
                    <h1 class="mx-auto my-0 text-uppercase">Pendaftaran Pesantren DAR EL RASYID</h1>
                    <h2 class="text-white-50 mx-auto mt-2 mb-5">Bersama kami membangun kesadaran beragama menuju
                        generasi islami.</h2>
                    <a class="btn btn-primary rounded-pill" href="user/register.php">Gabung</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Visi & Misi Section-->
    <section class="visi-misi-section" id="visi-misi"
        style="background: linear-gradient(135deg, #1a1a1a 0%, #2d3436 50%, #0d0d0d 100%); padding: 80px 0; position: relative; overflow: hidden;">
        <!-- Animated Background Pattern -->
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: 
        radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 2px, transparent 2px), 
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.05) 2px, transparent 2px),
        radial-gradient(circle at 40% 80%, rgba(0, 123, 255, 0.1) 3px, transparent 3px); 
        background-size: 80px 80px, 120px 120px, 60px 60px; 
        animation: float 20s ease-in-out infinite;">
        </div>

        <!-- Floating Elements -->
        <div
            style="position: absolute; top: 10%; left: 5%; width: 100px; height: 100px; background: linear-gradient(45deg, rgba(0, 123, 255, 0.1), rgba(220, 53, 69, 0.1)); border-radius: 50%; animation: float 15s ease-in-out infinite;">
        </div>
        <div
            style="position: absolute; top: 60%; right: 8%; width: 150px; height: 150px; background: linear-gradient(45deg, rgba(220, 53, 69, 0.08), rgba(0, 123, 255, 0.08)); border-radius: 30px; transform: rotate(45deg); animation: float 18s ease-in-out infinite reverse;">
        </div>

        <div class="container px-4 px-lg-5" style="position: relative; z-index: 2;">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-lg-10">
                    <!-- Header Section -->
                    <div style="text-align: center; margin-bottom: 60px;">
                        <div
                            style="display: inline-block; background: linear-gradient(45deg, #007bff, #6f42c1); padding: 15px 30px; border-radius: 50px; margin-bottom: 25px; box-shadow: 0 15px 35px rgba(0, 123, 255, 0.3);">
                            <h2
                                style="color: white; font-weight: 700; font-size: 2.8rem; margin: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); letter-spacing: 2px;">
                                VISI & MISI
                            </h2>
                        </div>
                        <p
                            style="color: rgba(255,255,255,0.9); font-size: 1.2rem; font-weight: 400; margin: 0; max-width: 600px; margin: 0 auto; line-height: 1.6;">
                            Landasan dan tujuan kami dalam mendidik generasi islami yang berkarakter dan berintegritas
                            tinggi
                        </p>
                    </div>

                    <!-- Visi Section -->
                    <div class="row mb-5">
                        <div class="col-12">
                            <div style="background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,249,250,0.95) 100%); 
                            backdrop-filter: blur(20px); 
                            border: 1px solid rgba(255,255,255,0.2); 
                            border-radius: 25px; 
                            box-shadow: 0 25px 50px rgba(0,0,0,0.15); 
                            transform: translateY(0); 
                            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); 
                            overflow: hidden; 
                            position: relative;"
                                onmouseover="this.style.transform='translateY(-15px) scale(1.02)'; this.style.boxShadow='0 35px 70px rgba(0,0,0,0.25)'"
                                onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 25px 50px rgba(0,0,0,0.15)'">

                                <!-- Card Glow Effect -->
                                <div
                                    style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #007bff, #6f42c1, #e83e8c, #fd7e14, #20c997, #007bff); background-size: 300% 100%; animation: gradientShift 3s ease infinite;">
                                </div>

                                <div style="padding: 50px 40px;">
                                    <div style="text-align: center; margin-bottom: 30px;">
                                        <div style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); 
                                        width: 100px; height: 100px; 
                                        border-radius: 50%; 
                                        display: flex; align-items: center; justify-content: center; 
                                        margin: 0 auto; 
                                        box-shadow: 0 15px 40px rgba(0, 123, 255, 0.4); 
                                        position: relative;
                                        animation: pulse 2s ease-in-out infinite;">
                                            <i class="bi bi-eye" style="font-size: 3rem; color: white;"></i>
                                            <!-- Ripple Effect -->
                                            <div
                                                style="position: absolute; top: -10px; left: -10px; right: -10px; bottom: -10px; border: 2px solid rgba(0, 123, 255, 0.3); border-radius: 50%; animation: ripple 2s ease-out infinite;">
                                            </div>
                                        </div>
                                        <h3
                                            style="color: #2c3e50; font-weight: 700; font-size: 2.2rem; margin: 20px 0 0 0; letter-spacing: 1px;">
                                            VISI</h3>
                                    </div>
                                    <div
                                        style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 30px; border-radius: 20px; border-left: 5px solid #007bff;">
                                        <p
                                            style="text-align: justify; color: #495057; line-height: 1.9; font-size: 1.1rem; margin: 0; font-weight: 500;">
                                            Menjadi pusat lembaga pendidikan Islam dalam pengkaderan Da'i (Ulama) dan
                                            Kepemimpinan Umat (Leadership) yang berlandaskan Al Quran dan As-sunnah
                                            serta ilmu yang bersanad sebagai landasan Ahlussunnah wal Jama'ah dalam
                                            kehidupan beragama, berbangsa dan bernegara dalam bingkai NKRI (Negara
                                            Kesatuan Republik Indonesia)
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Misi Section -->
                    <div class="row">
                        <div class="col-12">
                            <div style="background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,249,250,0.95) 100%); 
                            backdrop-filter: blur(20px); 
                            border: 1px solid rgba(255,255,255,0.2); 
                            border-radius: 25px; 
                            box-shadow: 0 25px 50px rgba(0,0,0,0.15); 
                            transform: translateY(0); 
                            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); 
                            overflow: hidden; 
                            position: relative;"
                                onmouseover="this.style.transform='translateY(-15px) scale(1.02)'; this.style.boxShadow='0 35px 70px rgba(0,0,0,0.25)'"
                                onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 25px 50px rgba(0,0,0,0.15)'">

                                <!-- Card Glow Effect -->
                                <div
                                    style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #dc3545, #fd7e14, #ffc107, #28a745, #17a2b8, #dc3545); background-size: 300% 100%; animation: gradientShift 3s ease infinite reverse;">
                                </div>

                                <div style="padding: 50px 40px;">
                                    <div style="text-align: center; margin-bottom: 40px;">
                                        <div style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); 
                                        width: 100px; height: 100px; 
                                        border-radius: 50%; 
                                        display: flex; align-items: center; justify-content: center; 
                                        margin: 0 auto; 
                                        box-shadow: 0 15px 40px rgba(220, 53, 69, 0.4); 
                                        position: relative;
                                        animation: pulse 2s ease-in-out infinite;">
                                            <i class="bi bi-compass" style="font-size: 3rem; color: white;"></i>


                                            <!-- Ripple Effect -->
                                            <div
                                                style="position: absolute; top: -10px; left: -10px; right: -10px; bottom: -10px; border: 2px solid rgba(220, 53, 69, 0.3); border-radius: 50%; animation: ripple 2s ease-out infinite;">
                                            </div>
                                        </div>
                                        <h3
                                            style="color: #2c3e50; font-weight: 700; font-size: 2.2rem; margin: 20px 0 0 0; letter-spacing: 1px;">
                                            MISI</h3>
                                    </div>

                                    <div class="row">
                                        <!-- Column 1 -->
                                        <div class="col-lg-6">
                                            <div
                                                style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 25px; border-radius: 20px; height: 100%; border-left: 5px solid #dc3545;">
                                                <div style="margin-bottom: 20px;">
                                                    <div style="display: flex; align-items: flex-start; margin-bottom: 20px; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;"
                                                        onmouseover="this.style.transform='translateX(10px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                                                        onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)'">
                                                        <div
                                                            style="background: linear-gradient(45deg, #28a745, #20c997); width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; margin-top: 2px; box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4); flex-shrink: 0;">
                                                            <i class="bi bi-check"
                                                                style="font-size: 16px; color: white; font-weight: bold;"></i>
                                                        </div>
                                                        <span
                                                            style="color: #495057; line-height: 1.7; font-size: 1rem; font-weight: 500;">Mendidik
                                                            generasi Islam yang berakhlaqul karimah</span>
                                                    </div>

                                                    <div style="display: flex; align-items: flex-start; margin-bottom: 20px; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;"
                                                        onmouseover="this.style.transform='translateX(10px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                                                        onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)'">
                                                        <div
                                                            style="background: linear-gradient(45deg, #17a2b8, #138496); width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; margin-top: 2px; box-shadow: 0 6px 20px rgba(23, 162, 184, 0.4); flex-shrink: 0;">
                                                            <i class="bi bi-check"
                                                                style="font-size: 16px; color: white; font-weight: bold;"></i>
                                                        </div>
                                                        <span
                                                            style="color: #495057; line-height: 1.7; font-size: 1rem; font-weight: 500;">Mengajarkan
                                                            santri untuk mahir dalam membaca kitab-kitab dalam bahasa
                                                            Arab (Kitab Kuning)</span>
                                                    </div>

                                                    <div style="display: flex; align-items: flex-start; margin-bottom: 20px; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;"
                                                        onmouseover="this.style.transform='translateX(10px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                                                        onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)'">
                                                        <div
                                                            style="background: linear-gradient(45deg, #6f42c1, #563d7c); width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; margin-top: 2px; box-shadow: 0 6px 20px rgba(111, 66, 193, 0.4); flex-shrink: 0;">
                                                            <i class="bi bi-check"
                                                                style="font-size: 16px; color: white; font-weight: bold;"></i>
                                                        </div>
                                                        <span
                                                            style="color: #495057; line-height: 1.7; font-size: 1rem; font-weight: 500;">Mendidik
                                                            santri untuk Tahfiz Al Quran (Penghafal Al Quran)</span>
                                                    </div>

                                                    <div style="display: flex; align-items: flex-start; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;"
                                                        onmouseover="this.style.transform='translateX(10px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                                                        onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)'">
                                                        <div
                                                            style="background: linear-gradient(45deg, #fd7e14, #e55a00); width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; margin-top: 2px; box-shadow: 0 6px 20px rgba(253, 126, 20, 0.4); flex-shrink: 0;">
                                                            <i class="bi bi-check"
                                                                style="font-size: 16px; color: white; font-weight: bold;"></i>
                                                        </div>
                                                        <span
                                                            style="color: #495057; line-height: 1.7; font-size: 1rem; font-weight: 500;">Meningkatkan
                                                            kemampuan santri dalam berbahasa Arab dan Inggris</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Column 2 -->
                                        <div class="col-lg-6">
                                            <div
                                                style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 25px; border-radius: 20px; height: 100%; border-left: 5px solid #28a745;">
                                                <div style="margin-bottom: 20px;">
                                                    <div style="display: flex; align-items: flex-start; margin-bottom: 20px; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;"
                                                        onmouseover="this.style.transform='translateX(10px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                                                        onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)'">
                                                        <div
                                                            style="background: linear-gradient(45deg, #e83e8c, #d91a72); width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; margin-top: 2px; box-shadow: 0 6px 20px rgba(232, 62, 140, 0.4); flex-shrink: 0;">
                                                            <i class="bi bi-check"
                                                                style="font-size: 16px; color: white; font-weight: bold;"></i>
                                                        </div>
                                                        <span
                                                            style="color: #495057; line-height: 1.7; font-size: 1rem; font-weight: 500;">Membentuk
                                                            pribadi santri yang sehat jasmani dan rohani</span>
                                                    </div>

                                                    <div style="display: flex; align-items: flex-start; margin-bottom: 20px; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;"
                                                        onmouseover="this.style.transform='translateX(10px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                                                        onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)'">
                                                        <div
                                                            style="background: linear-gradient(45deg, #ffc107, #e0a800); width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; margin-top: 2px; box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4); flex-shrink: 0;">
                                                            <i class="bi bi-check"
                                                                style="font-size: 16px; color: white; font-weight: bold;"></i>
                                                        </div>
                                                        <span
                                                            style="color: #495057; line-height: 1.7; font-size: 1rem; font-weight: 500;">Membekali
                                                            santri dengan pengetahuan agama dan pengetahuan umum yang
                                                            relevan dengan kebutuhan zaman</span>
                                                    </div>

                                                    <div style="display: flex; align-items: flex-start; margin-bottom: 20px; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;"
                                                        onmouseover="this.style.transform='translateX(10px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                                                        onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)'">
                                                        <div
                                                            style="background: linear-gradient(45deg, #20c997, #1ea079); width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; margin-top: 2px; box-shadow: 0 6px 20px rgba(32, 201, 151, 0.4); flex-shrink: 0;">
                                                            <i class="bi bi-check"
                                                                style="font-size: 16px; color: white; font-weight: bold;"></i>
                                                        </div>
                                                        <span
                                                            style="color: #495057; line-height: 1.7; font-size: 1rem; font-weight: 500;">Menumbuh
                                                            kembangkan kemampuan santri di bidang kepemimpinan umat
                                                            (Leadership) dan kader Da'i (Ulama)</span>
                                                    </div>

                                                    <div style="display: flex; align-items: flex-start; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;"
                                                        onmouseover="this.style.transform='translateX(10px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                                                        onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)'">
                                                        <div
                                                            style="background: linear-gradient(45deg, #007bff, #0056b3); width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; margin-top: 2px; box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4); flex-shrink: 0;">
                                                            <i class="bi bi-check"
                                                                style="font-size: 16px; color: white; font-weight: bold;"></i>
                                                        </div>
                                                        <span
                                                            style="color: #495057; line-height: 1.7; font-size: 1rem; font-weight: 500;">Menumbuh
                                                            kembangkan jiwa wirausaha (Entrepreneurship)</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CSS Animations untuk Visi & Misi -->
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            25% {
                transform: translateY(-20px) rotate(2deg);
            }

            50% {
                transform: translateY(-10px) rotate(-1deg);
            }

            75% {
                transform: translateY(-15px) rotate(1deg);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        @keyframes ripple {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @media (max-width: 768px) {
            .visi-misi-section h2 {
                font-size: 2.2rem !important;
            }

            .visi-misi-section h3 {
                font-size: 1.8rem !important;
            }

            .visi-misi-section p {
                font-size: 1rem !important;
            }

            .visi-misi-section .col-lg-6 {
                margin-bottom: 20px;
            }
        }
    </style>

    <!-- Contact-->
    <section class="contact-section bg-black">
        <div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card py-4 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-card-text text-primary mb-2"></i>
                            <h4 class="text-uppercase m-0">Alamat</h4>
                            <hr class="my-4 mx-auto" />
                            <div class="small text-black-50">Jl.Balimatraman Rt/11 Rw/07 No.06</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card py-4 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-card-list text-primary mb-2"></i>
                            <h4 class="text-uppercase m-0">Email</h4>
                            <hr class="my-4 mx-auto" />
                            <div class="small text-black-50"><a href="#!">Darel@gmail.com</a></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card py-4 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-phone-vibrate-fill text-primary mb-2"></i>
                            <h4 class="text-uppercase m-0">Telepon</h4>
                            <hr class="my-4 mx-auto" />
                            <div class="small text-black-50">+62 813 8456 6778</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="social d-flex justify-content-center">
                <a class="mx-2" href="https://www.instagram.com/bhrlanwar/"><i class="bi bi-instagram"></i></a>
                <a class="mx-2" href="https://www.facebook.com/rifki.ramadhan.359778/"><i
                        class="bi bi-facebook"></i></a>
            </div>
    </section>

    <!-- Footer-->
    <footer class="footer bg-black small text-center text-white-50">
        <div class="container px-4 px-lg-5">Copyright &copy; DAR EL RASYID 2025</div>
    </footer>

    <!-- Bootstrap core JS-->
    <script src="js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="assets/js/scripts.js"></script>

</body>

</html>