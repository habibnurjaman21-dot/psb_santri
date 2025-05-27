<?php
/**
 * Halaman Tentang Kami - DAR EL RASYID
 * Galeri Foto dan Profil Singkat
 */

// Include file konfigurasi dengan error handling
try {
    require_once '../config/koneksi.php';
} catch (Exception $e) {
    // Optional: Bisa jalan tanpa database untuk halaman statis
}

// Start session
session_start();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tentang Kami - DAR EL RASYID, Profil dan Galeri Foto Kegiatan">
    <title>Tentang Kami - DAR EL RASYID</title>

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

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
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

        /* Gallery hover effects */
        .gallery-item {
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
            overflow: hidden;
            border-radius: 20px;
            position: relative;
        }

        .gallery-item:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2) !important;
        }

        .gallery-item img {
            transition: all 0.4s ease;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(45, 90, 39, 0.8), rgba(74, 124, 89, 0.6));
            opacity: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        /* Modal styling */
        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: none;
            border-radius: 25px;
        }

        .modal-header {
            border: none;
            background: linear-gradient(135deg, #2d5a27, #4a7c59);
            color: white;
            border-radius: 25px 25px 0 0;
        }

        .modal-body img {
            border-radius: 15px;
            max-height: 70vh;
            object-fit: contain;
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
            <p style="color: #666; font-weight: 600; font-size: 16px; margin: 0;">Memuat Galeri...</p>
        </div>
    </div>

    <!-- Navbar -->
    <?php include('../_partials/user/navbar.php'); ?>

    <!-- Main Container -->
    <div style="
        max-width: 1400px;
        margin: 0 auto;
        padding: 100px 20px 40px;
    ">

        <!-- Hero Section -->
        <div style="
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.95));
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 60px 40px;
            margin-bottom: 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease;
            position: relative;
            overflow: hidden;
        ">
            <!-- Decorative Elements -->
            <div style="
                position: absolute;
                top: -100px;
                right: -100px;
                width: 300px;
                height: 300px;
                background: linear-gradient(135deg, rgba(45, 90, 39, 0.1), rgba(74, 124, 89, 0.05));
                border-radius: 50%;
                z-index: 0;
            "></div>
            <div style="
                position: absolute;
                bottom: -50px;
                left: -50px;
                width: 200px;
                height: 200px;
                background: linear-gradient(135deg, rgba(45, 90, 39, 0.05), rgba(74, 124, 89, 0.1));
                border-radius: 50%;
                z-index: 0;
            "></div>

            <div style="position: relative; z-index: 1;">
                <!-- Logo -->
                <div style="
                    width: 120px;
                    height: 120px;
                    background: linear-gradient(135deg, rgba(45, 90, 39, 0.1), rgba(74, 124, 89, 0.1));
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 30px;
                    border: 3px solid rgba(45, 90, 39, 0.2);
                    box-shadow: 0 15px 30px rgba(45, 90, 39, 0.2);
                ">
                    <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png"
                        alt="Logo DAR EL RASYID" style="
                        width: 80px;
                        height: 80px;
                        object-fit: contain;
                    " onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <i class="bi bi-mortarboard-fill" style="
                        font-size: 3.5rem;
                        color: #4a7c59;
                        display: none;
                    "></i>
                </div>

                <h1 style="
                    font-family: 'Poppins', sans-serif;
                    font-size: 3rem;
                    font-weight: 700;
                    margin: 0 0 20px 0;
                    background: linear-gradient(135deg, #2d5a27, #4a7c59);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    background-clip: text;
                ">DAR EL RASYID</h1>

                <p style="
                    font-size: 1.3rem;
                    color: #6c757d;
                    margin: 0 0 30px 0;
                    font-weight: 500;
                    max-width: 600px;
                    margin-left: auto;
                    margin-right: auto;
                    line-height: 1.6;
                ">Mengenal Lebih Dekat Melalui Foto dan Kegiatan Kami</p>

                <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
                    <span style="
                        background: linear-gradient(135deg, #2d5a27, #4a7c59);
                        color: white;
                        padding: 12px 25px;
                        border-radius: 50px;
                        font-weight: 600;
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        box-shadow: 0 8px 20px rgba(45, 90, 39, 0.3);
                    ">
                        <i class="bi bi-images"></i>
                        Galeri Foto
                    </span>
                    <span style="
                        background: rgba(108, 117, 125, 0.1);
                        color: #495057;
                        padding: 12px 25px;
                        border-radius: 50px;
                        font-weight: 600;
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        border: 2px solid rgba(108, 117, 125, 0.2);
                    ">
                        <i class="bi bi-people"></i>
                        Komunitas Santri
                    </span>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div style="
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
            animation: fadeInUp 1s ease 0.2s both;
        ">
            <div style="
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(15px);
                border-radius: 20px;
                padding: 35px 25px;
                text-align: center;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                transition: all 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="
                    width: 70px;
                    height: 70px;
                    background: linear-gradient(135deg, #28a745, #20c997);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 20px;
                    box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
                ">
                    <i class="bi bi-people-fill" style="color: white; font-size: 2rem;"></i>
                </div>
                <h3 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 700;
                    font-size: 2.5rem;
                    margin: 0 0 10px 0;
                    color: #2d3748;
                ">500+</h3>
                <p style="color: #6c757d; margin: 0; font-weight: 500;">Santri Aktif</p>
            </div>

            <div style="
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(15px);
                border-radius: 20px;
                padding: 35px 25px;
                text-align: center;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                transition: all 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="
                    width: 70px;
                    height: 70px;
                    background: linear-gradient(135deg, #2d5a27, #4a7c59);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 20px;
                    box-shadow: 0 10px 20px rgba(45, 90, 39, 0.3);
                ">
                    <i class="bi bi-award-fill" style="color: white; font-size: 2rem;"></i>
                </div>
                <h3 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 700;
                    font-size: 2.5rem;
                    margin: 0 0 10px 0;
                    color: #2d3748;
                ">15+</h3>
                <p style="color: #6c757d; margin: 0; font-weight: 500;">Tahun Berpengalaman</p>
            </div>

            <div style="
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(15px);
                border-radius: 20px;
                padding: 35px 25px;
                text-align: center;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                transition: all 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="
                    width: 70px;
                    height: 70px;
                    background: linear-gradient(135deg, #ffc107, #fd7e14);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 20px;
                    box-shadow: 0 10px 20px rgba(255, 193, 7, 0.3);
                ">
                    <i class="bi bi-building" style="color: white; font-size: 2rem;"></i>
                </div>
                <h3 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 700;
                    font-size: 2.5rem;
                    margin: 0 0 10px 0;
                    color: #2d3748;
                ">20+</h3>
                <p style="color: #6c757d; margin: 0; font-weight: 500;">Fasilitas Lengkap</p>
            </div>

            <div style="
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(15px);
                border-radius: 20px;
                padding: 35px 25px;
                text-align: center;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                transition: all 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="
                    width: 70px;
                    height: 70px;
                    background: linear-gradient(135deg, #dc3545, #c82333);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 20px;
                    box-shadow: 0 10px 20px rgba(220, 53, 69, 0.3);
                ">
                    <i class="bi bi-trophy-fill" style="color: white; font-size: 2rem;"></i>
                </div>
                <h3 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 700;
                    font-size: 2.5rem;
                    margin: 0 0 10px 0;
                    color: #2d3748;
                ">100+</h3>
                <p style="color: #6c757d; margin: 0; font-weight: 500;">Prestasi Diraih</p>
            </div>
        </div>

        <!-- Gallery Header -->
        <div style="
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px 30px;
            margin-bottom: 40px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 1.2s ease 0.4s both;
        ">
            <h2 style="
                font-family: 'Poppins', sans-serif;
                font-weight: 700;
                font-size: 2.5rem;
                margin: 0 0 15px 0;
                background: linear-gradient(135deg, #2d5a27, #4a7c59);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            ">
                <i class="bi bi-camera-fill" style="color: #4a7c59; margin-right: 15px;"></i>
                Galeri Foto Kegiatan
            </h2>
            <p style="
                color: #6c757d;
                font-size: 1.1rem;
                margin: 0;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
                line-height: 1.6;
            ">Momen-momen berharga dalam perjalanan pendidikan dan pembinaan karakter santri</p>
        </div>

        <!-- Photo Gallery -->
        <div style="animation: fadeInUp 1.4s ease 0.6s both;">

            <!-- Kegiatan Belajar -->
            <div style="margin-bottom: 50px;">
                <h3 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 600;
                    color: white;
                    font-size: 1.8rem;
                    margin-bottom: 25px;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                ">
                    <i class="bi bi-book-fill" style="color: #ffc107;"></i>
                    Kegiatan Belajar Mengajar
                </h3>
                <div style="
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                    gap: 25px;
                    margin-bottom: 20px;
                ">
                    <div class="gallery-item" style="
                        height: 250px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://res.cloudinary.com/dogk4myr7/image/upload/v1748337527/IMG-20250526-WA0008_bal0xz.jpg', 'Suasana Kelas Al-Quran', 'Santri sedang belajar membaca Al-Quran dengan khusyuk bersama ustadz')">
                        <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748337527/IMG-20250526-WA0008_bal0xz.jpg"
                            alt="Kegiatan Belajar Al-Quran" style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Suasana Kelas Al-Quran</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Santri sedang belajar membaca
                                Al-Quran</p>
                        </div>
                    </div>

                    <div class="gallery-item" style="
                        height: 250px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://res.cloudinary.com/dogk4myr7/image/upload/v1748337528/IMG-20250526-WA0003_nyhwlf.jpg', 'Diskusi Kelompok', 'Santri berdiskusi dalam kelompok belajar')">
                        <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748337528/IMG-20250526-WA0003_nyhwlf.jpg"
                            alt="Diskusi Kelompok" style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Diskusi Kelompok</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Santri berdiskusi dalam kelompok
                                belajar</p>
                        </div>
                    </div>

                    <div class="gallery-item" style="
                        height: 250px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800', 'Perpustakaan', 'Suasana tenang di perpustakaan pondok')">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800" alt="Perpustakaan"
                            style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Perpustakaan</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Suasana tenang di perpustakaan pondok
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kegiatan Ibadah -->
            <div style="margin-bottom: 50px;">
                <h3 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 600;
                    color: white;
                    font-size: 1.8rem;
                    margin-bottom: 25px;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                ">
                    <i class="bi bi-moon-stars-fill" style="color: #20c997;"></i>
                    Kegiatan Ibadah
                </h3>
                <div style="
                    display: grid;
                    grid-template-columns: 2fr 1fr 1fr;
                    gap: 25px;
                    margin-bottom: 20px;
                ">
                    <div class="gallery-item" style="
                        height: 350px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?w=800', 'Sholat Berjamaah', 'Santri melaksanakan sholat berjamaah di masjid pondok')">
                        <img src="https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?w=800"
                            alt="Sholat Berjamaah" style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Sholat Berjamaah</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Santri melaksanakan sholat berjamaah
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 25px;">
                        <div class="gallery-item" style="
                            height: 160px;
                            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                            position: relative;
                        "
                            onclick="openModal('https://res.cloudinary.com/dogk4myr7/image/upload/v1748337528/WhatsApp_Image_2025-05-26_at_20.19.40_c21af625_zueib8.jpg', 'Tahfidz Al-Quran', 'Kegiatan menghafal Al-Quran')">
                            <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748337528/WhatsApp_Image_2025-05-26_at_20.19.40_c21af625_zueib8.jpg"
                                alt="Tahfidz" style="border-radius: 20px;">
                            <div class="gallery-overlay">
                                <h5 style="font-weight: 600; margin-bottom: 10px;">Tahfidz Al-Quran</h5>
                                <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Kegiatan menghafal Al-Quran</p>
                            </div>
                        </div>

                        <div class="gallery-item" style="
                            height: 160px;
                            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                            position: relative;
                        "
                            onclick="openModal('https://res.cloudinary.com/dogk4myr7/image/upload/v1748337528/IMG-20250526-WA0006_xbqkaz.jpg', 'Kajian Kitab', 'Santri mengkaji kitab kuning bersama ustadz')">
                            <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748337528/IMG-20250526-WA0006_xbqkaz.jpg"
                                alt="Kajian Kitab" style="border-radius: 20px;">
                            <div class="gallery-overlay">
                                <h5 style="font-weight: 600; margin-bottom: 10px;">Kajian Kitab</h5>
                                <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Mengkaji kitab kuning bersama
                                    ustadz</p>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-item" style="
                        height: 350px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://res.cloudinary.com/dogk4myr7/image/upload/v1748337528/IMG-20250526-WA0004_qhqrcc.jpg', 'Dzikir Bersama', 'Kegiatan dzikir dan doa bersama setelah sholat')">
                        <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748337528/IMG-20250526-WA0004_qhqrcc.jpg"
                            alt="Dzikir Bersama" style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Dzikir Bersama</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Dzikir dan doa bersama setelah sholat
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fasilitas -->
            <div style="margin-bottom: 50px;">
                <h3 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 600;
                    color: white;
                    font-size: 1.8rem;
                    margin-bottom: 25px;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                ">
                    <i class="bi bi-building-fill" style="color: #fd7e14;"></i>
                    Fasilitas Pondok
                </h3>
                <div style="
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                    gap: 25px;
                    margin-bottom: 20px;
                ">
                    <div class="gallery-item" style="
                        height: 220px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://res.cloudinary.com/dogk4myr7/image/upload/v1748337526/IMG-20250526-WA0009_zbdctr.jpg', 'Asrama Santri', 'Kamar asrama yang nyaman dan bersih')">
                        <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748337526/IMG-20250526-WA0009_zbdctr.jpg"
                            alt="Asrama" style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Asrama Santri</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Kamar asrama yang nyaman dan bersih
                            </p>
                        </div>
                    </div>

                    <div class="gallery-item" style="
                        height: 220px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800', 'Ruang Makan', 'Ruang makan bersama untuk santri')">
                        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800" alt="Ruang Makan"
                            style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Ruang Makan</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Ruang makan bersama untuk santri</p>
                        </div>
                    </div>

                    <div class="gallery-item" style="
                        height: 220px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://res.cloudinary.com/dogk4myr7/image/upload/v1748337526/IMG-20250526-WA0011_fferzp.jpg', 'Lapangan Olahraga', 'Lapangan untuk kegiatan olahraga santri')">
                        <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748337526/IMG-20250526-WA0011_fferzp.jpg"
                            alt="Lapangan" style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Lapangan Olahraga</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Lapangan untuk kegiatan olahraga</p>
                        </div>
                    </div>

                    <div class="gallery-item" style="
                        height: 220px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://res.cloudinary.com/dogk4myr7/image/upload/v1748337526/IMG-20250526-WA0010_sdmsxp.jpg', 'Taman Pondok', 'Taman hijau yang asri di lingkungan pondok')">
                        <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748337526/IMG-20250526-WA0010_sdmsxp.jpg"
                            alt="Taman" style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Taman Pondok</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Taman hijau yang asri</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kegiatan Ekstrakurikuler -->
            <div style="margin-bottom: 50px;">
                <h3 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 600;
                    color: white;
                    font-size: 1.8rem;
                    margin-bottom: 25px;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                ">
                    <i class="bi bi-palette-fill" style="color: #e91e63;"></i>
                    Kegiatan Ekstrakurikuler
                </h3>
                <div style="
                    display: grid;
                    grid-template-columns: 1fr 1fr 1fr;
                    gap: 25px;
                    margin-bottom: 20px;
                ">
                    <div class="gallery-item" style="
                        height: 280px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800', 'Seni Kaligrafi', 'Santri berlatih seni kaligrafi Arab')">
                        <img src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800" alt="Kaligrafi"
                            style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Seni Kaligrafi</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Berlatih seni kaligrafi Arab</p>
                        </div>
                    </div>

                    <div class="gallery-item" style="
                        height: 280px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800', 'Kegiatan Olahraga', 'Santri bermain sepak bola di lapangan')">
                        <img src="https://images.unsplash.com/photo-1574680096145-d05b474e2155?w=800" alt="Olahraga"
                            style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Kegiatan Olahraga</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Bermain sepak bola di lapangan</p>
                        </div>
                    </div>

                    <div class="gallery-item" style="
                        height: 280px;
                        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                        position: relative;
                    "
                        onclick="openModal('https://images.unsplash.com/photo-1493612276216-ee3925520721?w=800', 'Seni Musik', 'Latihan grup musik islami')">
                        <img src="https://images.unsplash.com/photo-1493612276216-ee3925520721?w=800" alt="Musik"
                            style="border-radius: 20px;">
                        <div class="gallery-overlay">
                            <h5 style="font-weight: 600; margin-bottom: 10px;">Seni Musik</h5>
                            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Latihan grup musik islami</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div style="
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px 30px;
            text-align: center;
            margin-top: 50px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 1.6s ease 0.8s both;
        ">
            <h4 style="
                font-family: 'Poppins', sans-serif;
                font-weight: 600;
                margin: 0 0 20px 0;
                color: #2d3748;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                font-size: 1.5rem;
            ">
                <i class="bi bi-geo-alt-fill" style="color: #dc3545;"></i>
                Kunjungi Kami
            </h4>
            <p style="
                color: #6c757d;
                margin: 0 0 25px 0;
                font-size: 1.1rem;
                line-height: 1.6;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            ">
                Kami terbuka untuk kunjungan dan siap menyambut calon santri serta orang tua yang ingin melihat langsung
                fasilitas dan kegiatan kami.
            </p>
            <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                <a href="https://wa.me/6281234567890" style="
                    background: linear-gradient(135deg, #25d366, #128c7e);
                    color: white;
                    padding: 12px 25px;
                    border-radius: 25px;
                    text-decoration: none;
                    font-weight: 600;
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    transition: all 0.3s ease;
                    box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
                " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 12px 30px rgba(37, 211, 102, 0.4)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(37, 211, 102, 0.3)';">
                    <i class="bi bi-whatsapp" style="font-size: 1.1rem;"></i>
                    Hubungi Kami
                </a>
                <a href="mailto:info@darelrasyid.com" style="
                    background: rgba(45, 90, 39, 0.1);
                    color: #2d5a27;
                    border: 2px solid #2d5a27;
                    padding: 12px 25px;
                    border-radius: 25px;
                    text-decoration: none;
                    font-weight: 600;
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    transition: all 0.3s ease;
                " onmouseover="this.style.background='#2d5a27'; this.style.color='white'; this.style.transform='translateY(-2px)';"
                    onmouseout="this.style.background='rgba(45, 90, 39, 0.1)'; this.style.color='#2d5a27'; this.style.transform='translateY(0)';">
                    <i class="bi bi-envelope" style="font-size: 1.1rem;"></i>
                    Email Kami
                </a>
            </div>
        </div>
    </div>

    <!-- Modal untuk preview foto -->
    <div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="photoModalLabel">
                        <i class="bi bi-image" style="margin-right: 10px;"></i>
                        <span id="modalTitle">Preview Foto</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Preview" class="img-fluid"
                        style="max-width: 100%; border-radius: 15px;">
                    <p id="modalDescription" class="mt-3 text-muted"></p>
                </div>
            </div>
        </div>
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

        // Function to open modal with image
        function openModal(imageSrc, title, description) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalDescription').textContent = description;

            const modal = new bootstrap.Modal(document.getElementById('photoModal'));
            modal.show();
        }

        // Responsive grid adjustment
        function adjustLayout() {
            const grids = document.querySelectorAll('[style*="grid-template-columns"]');
            grids.forEach(grid => {
                if (window.innerWidth <= 768) {
                    if (grid.style.gridTemplateColumns.includes('2fr 1fr 1fr')) {
                        grid.style.gridTemplateColumns = '1fr';
                    }
                    if (grid.style.gridTemplateColumns.includes('1fr 350px')) {
                        grid.style.gridTemplateColumns = '1fr';
                    }
                }
            });
        }

        window.addEventListener('resize', adjustLayout);
        adjustLayout(); // Call on load

        // Lazy loading for images
        const images = document.querySelectorAll('img');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        observer.unobserve(img);
                    }
                }
            });
        });

        // Add animation on scroll
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('[style*="animation"]');
            elements.forEach(el => {
                const elementTop = el.getBoundingClientRect().top;
                const elementVisible = 150;

                if (elementTop < window.innerHeight - elementVisible) {
                    el.style.animationPlayState = 'running';
                }
            });
        };

        window.addEventListener('scroll', animateOnScroll);
        animateOnScroll(); // Call on load

        // Add smooth scrolling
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

        // Add loading effect to external links
        const externalLinks = document.querySelectorAll('a[href^="http"], a[href^="mailto"], a[href^="tel"]');
        externalLinks.forEach(link => {
            link.addEventListener('click', function () {
                const icon = this.querySelector('i');
                if (icon && !icon.classList.contains('bi-arrow-repeat')) {
                    const originalClass = icon.className;
                    icon.className = 'bi bi-arrow-repeat';
                    icon.style.animation = 'spin 1s linear infinite';

                    setTimeout(() => {
                        icon.className = originalClass;
                        icon.style.animation = '';
                    }, 1000);
                }
            });
        });
    </script>
</body>

</html>