<?php
// Mengkaitkan file koneksi.php untuk menghubungkan database MySQL
include '../config/koneksi.php';

// Membuat session start agar sessionnya berjalan
session_start();

if (isset($_SESSION["user_login"]) == false) {
    header("Location: ../user/login.php");
    exit;
}

$nama_user = $_SESSION['nama'];
$id_pendaftaran = $_SESSION['id'];
$email = $_SESSION['email'];
$get_pendaftar = mysqli_query($conn, "SELECT * FROM tb_pendaftaran WHERE id_pendaftaran='$id_pendaftaran'");
$row = mysqli_fetch_array($get_pendaftar);

// Jika tombol submit ditekan
if (isset($_POST['submit'])) {
    // photo
    $rand = rand();
    $ekstensi = array('png', 'jpg', 'jpeg');
    $filename = $_FILES['foto']['name'];
    $ukuran = $_FILES['foto']['size'];
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $photo = $rand . '_' . $filename;

    // ijazah SD
    $rand2 = rand();
    $ekstensi2 = array('pdf');
    $filename2 = $_FILES['ijazah_sd']['name'];
    $ukuran2 = $_FILES['ijazah_sd']['size'];
    $ext2 = pathinfo($filename2, PATHINFO_EXTENSION);
    $berkas_ijazah_sd = $rand2 . '_' . $filename2;
    $nilai_ijazah_sd = $_POST['nilai_sd'];

    // ijazah SMP
    $rand3 = rand();
    $ekstensi3 = array('pdf');
    $filename3 = $_FILES['ijazah_smp']['name'];
    $ukuran3 = $_FILES['ijazah_smp']['size'];
    $ext3 = pathinfo($filename3, PATHINFO_EXTENSION);
    $berkas_ijazah_smp = $rand3 . '_' . $filename3;
    $nilai_ijazah_smp = $_POST['nilai_smp'];

    // ijazah SMK
    $rand4 = rand();
    $ekstensi4 = array('pdf');
    $filename4 = $_FILES['ijazah_smk']['name'];
    $ukuran4 = $_FILES['ijazah_smk']['size'];
    $ext4 = pathinfo($filename4, PATHINFO_EXTENSION);
    $berkas_ijazah_smk = $rand4 . '_' . $filename4;
    $nilai_ijazah_smk = $_POST['nilai_smk'];

    if ($_FILES['ijazah_sd']['name'] != NULL && $_FILES['ijazah_smp']['name'] != NULL && $_FILES['ijazah_smk']['name'] != NULL) {
        // Jika Isi data Lengkap
        //insert data ke database
        $sql = "UPDATE tb_pendaftaran SET photo='$photo', berkas_ijazah_sd='$berkas_ijazah_sd', nilai_ijazah_sd='$nilai_ijazah_sd', berkas_ijazah_smp='$berkas_ijazah_smp', nilai_ijazah_smp='$nilai_ijazah_smp', berkas_ijazah_smk='$berkas_ijazah_smk', nilai_ijazah_smk='$nilai_ijazah_smk' WHERE id_pendaftaran='$id_pendaftaran'";
        $input = mysqli_query($conn, $sql);
        // Jika berhasil menginsert data siswa maka akan masuk kedalam file halaman berhasil.php dan menampilkan generate id yang dibuat
        if ($input):
            move_uploaded_file($_FILES['foto']['tmp_name'], '../foto/' . $rand . '_' . $filename);
            move_uploaded_file($_FILES['ijazah_sd']['tmp_name'], '../ijazah/' . $rand2 . '_' . $filename2);
            move_uploaded_file($_FILES['ijazah_smp']['tmp_name'], '../ijazah/' . $rand3 . '_' . $filename3);
            move_uploaded_file($_FILES['ijazah_smk']['tmp_name'], '../ijazah/' . $rand4 . '_' . $filename4);
            echo '<script>alert("Berhasil Mengupload File");</script>';
            echo '<script>window.location="index.php"</script>';
            // Jika gagal menginsert data siswa maka tampilkan kata huft, dan tampilkan errornya kenapa
        else:
            echo 'Huft ' . mysqli_error($conn);
        endif;

    } elseif ($_FILES['ijazah_sd']['name'] != NULL && $_FILES['ijazah_smp']['name'] == NULL && $_FILES['ijazah_smk']['name'] == NULL) {
        // Jika yang di isi ijazah sd saja 
        //insert data ke database
        $sql = "UPDATE tb_pendaftaran SET photo='$photo', berkas_ijazah_sd='$berkas_ijazah_sd', nilai_ijazah_sd='$nilai_ijazah_sd' WHERE id_pendaftaran='$id_pendaftaran'";
        $input = mysqli_query($conn, $sql);
        // Jika berhasil menginsert data siswa maka akan masuk kedalam file halaman berhasil.php dan menampilkan generate id yang dibuat
        if ($input):
            move_uploaded_file($_FILES['foto']['tmp_name'], '../foto/' . $rand . '_' . $filename);
            move_uploaded_file($_FILES['ijazah_sd']['tmp_name'], '../ijazah/' . $rand2 . '_' . $filename2);
            echo '<script>alert("Berhasil Mengupload File");</script>';
            echo '<script>window.location="index.php"</script>';
            // Jika gagal menginsert data siswa maka tampilkan kata huft, dan tampilkan errornya kenapa
        else:
            echo 'Huft ' . mysqli_error($conn);
        endif;
    } elseif ($_FILES['ijazah_sd']['name'] != NULL && $_FILES['ijazah_smp']['name'] != NULL && $_FILES['ijazah_smk']['name'] == NULL) {
        // Jika yang di isi ijazah sd dan smp saja 
        //insert data ke database
        $sql = "UPDATE tb_pendaftaran SET photo='$photo', berkas_ijazah_sd='$berkas_ijazah_sd', berkas_ijazah_smp='$berkas_ijazah_smp', nilai_ijazah_sd='$nilai_ijazah_sd' WHERE id_pendaftaran='$id_pendaftaran'";
        $input = mysqli_query($conn, $sql);
        // Jika berhasil menginsert data siswa maka akan masuk kedalam file halaman berhasil.php dan menampilkan generate id yang dibuat
        if ($input):
            move_uploaded_file($_FILES['foto']['tmp_name'], '../foto/' . $rand . '_' . $filename);
            move_uploaded_file($_FILES['ijazah_sd']['tmp_name'], '../ijazah/' . $rand2 . '_' . $filename2);
            move_uploaded_file($_FILES['ijazah_smp']['tmp_name'], '../ijazah/' . $rand2 . '_' . $filename3);
            echo '<script>alert("Berhasil Mengupload File");</script>';
            echo '<script>window.location="index.php"</script>';
            // Jika gagal menginsert data siswa maka tampilkan kata huft, dan tampilkan errornya kenapa
        else:
            echo 'Huft ' . mysqli_error($conn);
        endif;
    }


}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berkas Persyaratan Peserta Santri TPA</title>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"
        integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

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

        /* Custom styles */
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

        .btn-submit {
            background: linear-gradient(135deg, #2d5a27, #4a7c59);
            border: none;
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(45, 90, 39, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(45, 90, 39, 0.4);
        }

        .btn-reset {
            background: linear-gradient(135deg, #dc3545, #c82333);
            border: none;
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
        }

        .btn-reset:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(220, 53, 69, 0.4);
        }

        .custom-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .custom-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, rgba(45, 90, 39, 0.1), rgba(74, 124, 89, 0.05));
            border-radius: 50%;
            z-index: 0;
        }

        .custom-card .card-content {
            position: relative;
            z-index: 1;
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
            <p style="color: #666; font-weight: 600; font-size: 16px; margin: 0;">Memuat Form...</p>
        </div>
    </div>

    <?php include('../_partials/user/navbar.php'); ?>

    <!-- Bagian box formulir -->
    <section style="padding-top: 100px; padding-bottom: 50px; animation: fadeInUp 0.8s ease;">
        <div class="container" style="max-width: 900px;">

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
                    <i class="bi bi-file-earmark-arrow-up" style="color: white; font-size: 2.5rem;"></i>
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
                ">Formulir Berkas Persyaratan</h2>
                <p style="color: #6c757d; margin: 0; font-size: 1.1rem; font-weight: 500;">
                    Lengkapi berkas persyaratan pendaftaran santri DAR EL RASYID
                </p>
            </div>

            <!-- Bagian form -->
            <form action="" method="post" enctype="multipart/form-data">
                <div class="custom-card"
                    style="padding: 40px; margin-bottom: 30px; animation: fadeInUp 1s ease 0.2s both;">
                    <div class="card-content">

                        <!-- Pas Foto Section -->
                        <div style="margin-bottom: 40px;">
                            <div style="
                                background: linear-gradient(135deg, rgba(45, 90, 39, 0.1), rgba(74, 124, 89, 0.05));
                                border-radius: 20px;
                                padding: 30px;
                                margin-bottom: 30px;
                                border: 1px solid rgba(45, 90, 39, 0.1);
                            ">
                                <h5 style="
                                    color: #2d5a27;
                                    font-family: 'Poppins', sans-serif;
                                    font-weight: 600;
                                    margin: 0 0 20px 0;
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                    font-size: 1.3rem;
                                ">
                                    <i class="bi bi-camera-fill" style="color: #4a7c59;"></i>
                                    Pas Foto
                                </h5>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="foto" style="
                                            font-weight: 600;
                                            color: #2d5a27;
                                            margin-bottom: 10px;
                                            display: block;
                                        ">Upload Pas Foto <span style="color: #dc3545;">*</span></label>
                                        <input type="file" name="foto" class="form-control" autocomplete="on" required
                                            id="foto" onchange="return validasiEkstensi()" style="
                                            padding: 15px;
                                            font-size: 1rem;
                                        ">
                                        <div style="
                                            color: #dc3545;
                                            font-size: 0.875rem;
                                            margin-top: 8px;
                                            display: flex;
                                            align-items: center;
                                            gap: 5px;
                                        ">
                                            <i class="bi bi-info-circle"></i>
                                            Format yang diterima: JPG, JPEG, PNG (Maksimal 2MB)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ijazah SD Section -->
                        <div style="margin-bottom: 40px;">
                            <div style="
                                background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(32, 201, 151, 0.05));
                                border-radius: 20px;
                                padding: 30px;
                                border: 1px solid rgba(40, 167, 69, 0.1);
                            ">
                                <h5 style="
                                    color: #28a745;
                                    font-family: 'Poppins', sans-serif;
                                    font-weight: 600;
                                    margin: 0 0 20px 0;
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                    font-size: 1.3rem;
                                ">
                                    <i class="bi bi-file-earmark-text-fill" style="color: #28a745;"></i>
                                    Ijazah SD/MI <span style="color: #dc3545; font-size: 0.9rem;">(Wajib)</span>
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="ijazah_sd" style="
                                            font-weight: 600;
                                            color: #28a745;
                                            margin-bottom: 10px;
                                            display: block;
                                        ">Berkas Ijazah SD/MI <span style="color: #dc3545;">*</span></label>
                                        <input type="file" name="ijazah_sd" class="form-control berkas"
                                            autocomplete="on" id="berkas_sd"
                                            onchange="return validasiEkstensiIjazahSD()" style="
                                            padding: 15px;
                                            font-size: 1rem;
                                        ">
                                        <div style="
                                            color: #dc3545;
                                            font-size: 0.875rem;
                                            margin-top: 8px;
                                            display: flex;
                                            align-items: center;
                                            gap: 5px;
                                        ">
                                            <i class="bi bi-info-circle"></i>
                                            Format: PDF (Maksimal 5MB)
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nilai_sd" style="
                                            font-weight: 600;
                                            color: #28a745;
                                            margin-bottom: 10px;
                                            display: block;
                                        ">Nilai Ijazah SD/MI <span style="color: #dc3545;">*</span></label>
                                        <input type="number" name="nilai_sd" class="form-control" min="75" max="100"
                                            autocomplete="on" id="txtNumber" style="
                                            padding: 15px;
                                            font-size: 1rem;
                                        ">
                                        <div style="
                                            color: #dc3545;
                                            font-size: 0.875rem;
                                            margin-top: 8px;
                                            display: flex;
                                            align-items: center;
                                            gap: 5px;
                                        ">
                                            <i class="bi bi-info-circle"></i>
                                            Nilai minimal 75, maksimal 100
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ijazah SMP Section -->
                        <div style="margin-bottom: 40px;">
                            <div style="
                                background: linear-gradient(135deg, rgba(0, 123, 255, 0.1), rgba(0, 86, 179, 0.05));
                                border-radius: 20px;
                                padding: 30px;
                                border: 1px solid rgba(0, 123, 255, 0.1);
                            ">
                                <h5 style="
                                    color: #007bff;
                                    font-family: 'Poppins', sans-serif;
                                    font-weight: 600;
                                    margin: 0 0 20px 0;
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                    font-size: 1.3rem;
                                ">
                                    <i class="bi bi-file-earmark-text-fill" style="color: #007bff;"></i>
                                    Ijazah SMP/MTS <span style="color: #6c757d; font-size: 0.9rem;">(Opsional)</span>
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="ijazah_smp" style="
                                            font-weight: 600;
                                            color: #007bff;
                                            margin-bottom: 10px;
                                            display: block;
                                        ">Berkas Ijazah SMP/MTS</label>
                                        <input type="file" name="ijazah_smp" class="form-control berkas"
                                            autocomplete="on" id="berkas_smp"
                                            onchange="return validasiEkstensiIjazahSMP()" style="
                                            padding: 15px;
                                            font-size: 1rem;
                                        ">
                                        <div style="
                                            color: #6c757d;
                                            font-size: 0.875rem;
                                            margin-top: 8px;
                                            display: flex;
                                            align-items: center;
                                            gap: 5px;
                                        ">
                                            <i class="bi bi-info-circle"></i>
                                            Format: PDF (Maksimal 5MB)
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nilai_smp" style="
                                            font-weight: 600;
                                            color: #007bff;
                                            margin-bottom: 10px;
                                            display: block;
                                        ">Nilai Ijazah SMP/MTS</label>
                                        <input type="number" name="nilai_smp" class="form-control" min="75" max="100"
                                            autocomplete="on" style="
                                            padding: 15px;
                                            font-size: 1rem;
                                        ">
                                        <div style="
                                            color: #6c757d;
                                            font-size: 0.875rem;
                                            margin-top: 8px;
                                            display: flex;
                                            align-items: center;
                                            gap: 5px;
                                        ">
                                            <i class="bi bi-info-circle"></i>
                                            Nilai minimal 75, maksimal 100
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ijazah SMK Section -->
                        <div style="margin-bottom: 40px;">
                            <div style="
                                background: linear-gradient(135deg, rgba(23, 162, 184, 0.1), rgba(19, 132, 150, 0.05));
                                border-radius: 20px;
                                padding: 30px;
                                border: 1px solid rgba(23, 162, 184, 0.1);
                            ">
                                <h5 style="
                                    color: #17a2b8;
                                    font-family: 'Poppins', sans-serif;
                                    font-weight: 600;
                                    margin: 0 0 20px 0;
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                    font-size: 1.3rem;
                                ">
                                    <i class="bi bi-file-earmark-text-fill" style="color: #17a2b8;"></i>
                                    Ijazah SMA/SMK <span style="color: #6c757d; font-size: 0.9rem;">(Opsional)</span>
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="ijazah_smk" style="
                                            font-weight: 600;
                                            color: #17a2b8;
                                            margin-bottom: 10px;
                                            display: block;
                                        ">Berkas Ijazah SMA/SMK</label>
                                        <input type="file" name="ijazah_smk" class="form-control berkas"
                                            autocomplete="on" id="berkas_smk"
                                            onchange="return validasiEkstensiIjazahSMK()" style="
                                            padding: 15px;
                                            font-size: 1rem;
                                        ">
                                        <div style="
                                            color: #6c757d;
                                            font-size: 0.875rem;
                                            margin-top: 8px;
                                            display: flex;
                                            align-items: center;
                                            gap: 5px;
                                        ">
                                            <i class="bi bi-info-circle"></i>
                                            Format: PDF (Maksimal 5MB)
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nilai_smk" style="
                                            font-weight: 600;
                                            color: #17a2b8;
                                            margin-bottom: 10px;
                                            display: block;
                                        ">Nilai Ijazah SMA/SMK</label>
                                        <input type="number" name="nilai_smk" class="form-control" min="75" max="100"
                                            autocomplete="on" style="
                                            padding: 15px;
                                            font-size: 1rem;
                                        ">
                                        <div style="
                                            color: #6c757d;
                                            font-size: 0.875rem;
                                            margin-top: 8px;
                                            display: flex;
                                            align-items: center;
                                            gap: 5px;
                                        ">
                                            <i class="bi bi-info-circle"></i>
                                            Nilai minimal 75, maksimal 100
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Button Section -->
                        <div style="
                            display: flex;
                            gap: 15px;
                            justify-content: center;
                            flex-wrap: wrap;
                            margin-top: 40px;
                            padding-top: 30px;
                            border-top: 2px solid #f8f9fa;
                        ">
                            <button type="submit" name="submit" class="btn btn-primary btn-submit" value="Submit" style="
                                display: flex;
                                align-items: center;
                                gap: 10px;
                                font-size: 1.1rem;
                                min-width: 160px;
                                justify-content: center;
                            ">
                                <i class="bi bi-check-circle-fill"></i>
                                Submit Berkas
                            </button>
                            <button type="reset" class="btn btn-danger btn-reset" value="Ulangi" style="
                                display: flex;
                                align-items: center;
                                gap: 10px;
                                font-size: 1.1rem;
                                min-width: 160px;
                                justify-content: center;
                            ">
                                <i class="bi bi-arrow-clockwise"></i>
                                Reset Form
                            </button>
                        </div>

                    </div>
                </div>
            </form>

            <!-- Preview Section -->
            <div id="preview" style="margin-top: 30px; animation: fadeInUp 1.2s ease 0.4s both;"></div>

        </div>
    </section>

    <?php include('../_partials/user/footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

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

        // Responsive adjustment
        function adjustLayout() {
            if (window.innerWidth <= 768) {
                const buttons = document.querySelectorAll('.btn-submit, .btn-reset');
                buttons.forEach(btn => {
                    btn.style.width = '100%';
                    btn.style.marginBottom = '10px';
                });
            }
        }

        window.addEventListener('resize', adjustLayout);
        adjustLayout();
    </script>

</body>

</html>

<script type="text/javascript">
    function validasiEkstensi() {
        var inputFile = document.getElementById('foto');
        var pathFile = inputFile.value;
        var ekstensiOk = /(\.jpg|\.jpeg|\.png)$/i;
        if (!ekstensiOk.exec(pathFile)) {
            alert('Silakan upload file yang memiliki ekstensi .jpeg/.jpg/.png');
            inputFile.value = '';
            return false;
        } else {
            // Preview photo
            if (inputFile.files && inputFile.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('preview').innerHTML = '<div style="background: rgba(255,255,255,0.95); border-radius: 20px; padding: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);"><h5 style="color: #2d5a27; margin-bottom: 15px;">Preview Pas Foto</h5><img src="' + e.target.result + '" style="max-width: 300px; max-height: 400px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);"/></div>';
                };
                reader.readAsDataURL(inputFile.files[0]);
            }
        }
    }
</script>
<script type="text/javascript">

    function validasiEkstensiIjazahSD() {
        var inputFile = document.getElementById('berkas_sd');
        var pathFile = inputFile.value;
        var ekstensiOk = /(\.pdf)$/i;
        if (!ekstensiOk.exec(pathFile)) {
            alert('Silakan upload file yang memiliki ekstensi .pdf');
            inputFile.value = '';
            return false;
        } else {
            // Preview PDF info
            if (inputFile.files && inputFile.files[0]) {
                document.getElementById('preview').innerHTML = '<div style="background: linear-gradient(135deg, #d4edda, #c3e6cb); border-radius: 20px; padding: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);"><h5 style="color: #155724; margin-bottom: 10px;"><i class="bi bi-file-pdf"></i> File PDF berhasil dipilih</h5><p style="color: #155724; margin: 0;">' + inputFile.files[0].name + '</p></div>';
            }
        }
    }

    function validasiEkstensiIjazahSMP() {
        var inputFile = document.getElementById('berkas_smp');
        var pathFile = inputFile.value;
        var ekstensiOk = /(\.pdf)$/i;
        if (!ekstensiOk.exec(pathFile)) {
            alert('Silakan upload file yang memiliki ekstensi .pdf');
            inputFile.value = '';
            return false;
        } else {
            // Preview PDF info
            if (inputFile.files && inputFile.files[0]) {
                document.getElementById('preview').innerHTML = '<div style="background: linear-gradient(135deg, #cce5ff, #b3d9ff); border-radius: 20px; padding: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);"><h5 style="color: #004085; margin-bottom: 10px;"><i class="bi bi-file-pdf"></i> File PDF berhasil dipilih</h5><p style="color: #004085; margin: 0;">' + inputFile.files[0].name + '</p></div>';
            }
        }
    }

    function validasiEkstensiIjazahSMK() {
        var inputFile = document.getElementById('berkas_smk');
        var pathFile = inputFile.value;
        var ekstensiOk = /(\.pdf)$/i;
        if (!ekstensiOk.exec(pathFile)) {
            alert('Silakan upload file yang memiliki ekstensi .pdf');
            inputFile.value = '';
            return false;
        } else {
            // Preview PDF info
            if (inputFile.files && inputFile.files[0]) {
                document.getElementById('preview').innerHTML = '<div style="background: linear-gradient(135deg, #d1ecf1, #bee5eb); border-radius: 20px; padding: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);"><h5 style="color: #0c5460; margin-bottom: 10px;"><i class="bi bi-file-pdf"></i> File PDF berhasil dipilih</h5><p style="color: #0c5460; margin: 0;">' + inputFile.files[0].name + '</p></div>';
            }
        }
    }

    $("#txtNumber").keyup(function () {
        var nilai = $('#txtNumber').val();
        console.log(nilai)
        if (nilai) {
            if ($('#txtNumber').val() < 75 || $('#txtNumber').val() > 100) {
                $('#errorMsg').show();
                alert("Nilai ijazah minimal harus 75 dan maximal 100");
            } else {
                $('#errorMsg').hide();
            }
        }
    });
</script>