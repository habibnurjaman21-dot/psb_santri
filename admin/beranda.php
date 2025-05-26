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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAR EL RASYID - Dashboard Admin</title>

    <!-- My Icon -->
    <link rel="shortcut icon" href="../img/Logo Assyifa2021.png" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <!-- Highcharts -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script src="https://code.highcharts.com/modules/data.js"></script>
    <script src="https://code.highcharts.com/modules/drilldown.js"></script>
</head>

<body style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

    <?php include('../_partials/admin/navbar.php'); ?>

    <!-- Enhanced Content Section -->
    <div class="mt-5 pt-5">
        <!-- Welcome Section -->
        <div class="container mb-5">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <img src="../img/img3.svg" class="img-fluid" style="filter: drop-shadow(0 10px 20px rgba(0,0,0,0.1)); 
                                border-radius: 20px;">
                </div>
                <div class="col-md-7">
                    <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                border-radius: 20px; 
                                color: white;">
                        <div class="card-body p-5">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; 
                                            background: rgba(255, 215, 0, 0.2);
                                            border: 2px solid #ffd700;">
                                    <i class="bi bi-person-workspace fs-3" style="color: #ffd700;"></i>
                                </div>
                                <div>
                                    <h4 class="card-title mb-1 fw-bold">
                                        Assalamu'alaikum, <?php echo $_SESSION['nama'] ?>!
                                    </h4>
                                    <p class="mb-0 opacity-75">Selamat datang di Dashboard Admin DAR EL RASYID</p>
                                </div>
                            </div>

                            <p class="lead mb-4 opacity-90">
                                <i class="bi bi-info-circle me-2"></i>
                                Kelola sistem pendaftaran dan pantau statistik peserta dengan mudah.
                                Bila ada kendala, jangan ragu untuk menghubungi pengembang.
                            </p>

                            <a class="btn btn-light btn-lg rounded-pill px-4 fw-semibold" target="_blank"
                                href="https://api.whatsapp.com/send?phone=6281384566778&text=Permisi%20Kak%20Saya%20butuh%20bantuan%20nih%20..."
                                style="background: linear-gradient(135deg, #25d366 0%, #128c7e 100%); 
                                      border: none; 
                                      color: white; 
                                      transition: all 0.3s ease;
                                      box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);" onmouseover="this.style.transform='translateY(-3px)'; 
                                           this.style.boxShadow='0 8px 25px rgba(37, 211, 102, 0.4)'" onmouseout="this.style.transform='translateY(0)'; 
                                          this.style.boxShadow='0 5px 15px rgba(37, 211, 102, 0.3)'">
                                <i class="bi bi-whatsapp me-2"></i> Hubungi Pengembang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="container mb-5">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold mb-3" style="color: #2d5a27;">
                    <i class="bi bi-bar-chart-fill me-3"></i>
                    Statistik Penerimaan Pendaftaran
                </h2>
                <p class="lead text-muted">Data analitik lengkap untuk memantau perkembangan pendaftaran</p>
                <div style="width: 100px; height: 4px; 
                           background: linear-gradient(90deg, #2d5a27, #ffd700); 
                           margin: 0 auto; 
                           border-radius: 2px;"></div>
            </div>

            <!-- Charts Row -->
            <div class="row g-4">
                <!-- Chart 1: Berdasarkan Jurusan -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg h-100" style="border-radius: 20px; 
                                transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; 
                                     this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; 
                                    this.style.boxShadow='0 5px 20px rgba(0,0,0,0.08)'">
                        <div class="card-header border-0 text-center py-4" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="bi bi-book-fill me-2"></i>Berdasarkan Jurusan
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <figure class="highcharts-figure">
                                <div id="container2"></div>
                            </figure>
                        </div>
                    </div>
                </div>

                <!-- Chart 2: Berdasarkan Jenis Kelamin -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg h-100" style="border-radius: 20px; 
                                transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; 
                                     this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; 
                                    this.style.boxShadow='0 5px 20px rgba(0,0,0,0.08)'">
                        <div class="card-header border-0 text-center py-4" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="bi bi-people-fill me-2"></i>Berdasarkan Jenis Kelamin
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <figure class="highcharts-figure">
                                <div id="container"></div>
                            </figure>
                        </div>
                    </div>
                </div>

                <!-- Chart 3: Berdasarkan Status Penerimaan -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg h-100" style="border-radius: 20px; 
                                transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; 
                                     this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; 
                                    this.style.boxShadow='0 5px 20px rgba(0,0,0,0.08)'">
                        <div class="card-header border-0 text-center py-4" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                    border-radius: 20px 20px 0 0; 
                                    color: white;">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="bi bi-clipboard-check-fill me-2"></i>Status Penerimaan
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <figure class="highcharts-figure">
                                <div id="container3"></div>
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Health Protocol Section -->
        <div class="container mb-5">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); 
                                border-radius: 20px; 
                                border-left: 5px solid #ffd700;">
                        <div class="card-body p-5">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; 
                                            background: linear-gradient(135deg, #dc3545, #c82333);
                                            color: white;">
                                    <i class="bi bi-shield-check fs-4"></i>
                                </div>
                                <h5 class="mb-0 fw-bold" style="color: #2d5a27;">
                                    Hai <?php echo $_SESSION['nama'] ?>, Tetap Jaga Kesehatan!
                                </h5>
                            </div>

                            <p class="text-muted mb-4 lh-lg">
                                Meskipun situasi sudah membaik, tetap patuhi protokol kesehatan untuk
                                keselamatan dan kenyamanan dalam bekerja. Gunakan masker, jaga jarak,
                                dan selalu cuci tangan.
                            </p>

                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <small class="text-muted">Protokol kesehatan tetap dijalankan</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <img src="../img/img2.svg" class="img-fluid" style="filter: drop-shadow(0 10px 20px rgba(0,0,0,0.1)); 
                                border-radius: 20px;">
                </div>
            </div>
        </div>
    </div>

    <?php include('../_partials/admin/footer.php'); ?>

    <!-- Bootstrap Bundle JS -->
    <script src="../js/bootstrap.bundle.min.js"></script>
</body>

<?php
// Database queries for statistics
$totalData = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran`";
$totalData2 = mysqli_query($conn, $totalData);
$fixTotal = mysqli_fetch_object($totalData2);

$perempuan = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where jk='Perempuan'";
$resultPerempuan = mysqli_query($conn, $perempuan);
$rowPerempuan = mysqli_fetch_object($resultPerempuan);
$persentaseP = ($fixTotal->total > 0) ? ($rowPerempuan->total / $fixTotal->total) * 100 : 0;

$laki = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where jk='Laki-laki'";
$resultLaki = mysqli_query($conn, $laki);
$rowLaki = mysqli_fetch_object($resultLaki);
$persentaseL = ($fixTotal->total > 0) ? ($rowLaki->total / $fixTotal->total) * 100 : 0;

// Status penerimaan
$terima = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where status_terima='Diterima'";
$terimaHasil = mysqli_query($conn, $terima);
$fixTerima = mysqli_fetch_object($terimaHasil);

$tolak = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where status_terima='Tidak Diterima'";
$tolakHasil = mysqli_query($conn, $tolak);
$fixTolak = mysqli_fetch_object($tolakHasil);

$review = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where status_terima='Sedang direview'";
$reviewHasil = mysqli_query($conn, $review);
$fixReview = mysqli_fetch_object($reviewHasil);

// Jurusan data
$f = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where jurusan='Fiqih'";
$fi = mysqli_query($conn, $f);
$fiq = mysqli_fetch_object($fi);

$t = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where jurusan='Tauhid'";
$ta = mysqli_query($conn, $t);
$tau = mysqli_fetch_object($ta);

$a = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where jurusan='Al-Quran'";
$al = mysqli_query($conn, $a);
$alq = mysqli_fetch_object($al);

$h = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where jurusan='Hadist'";
$ha = mysqli_query($conn, $h);
$had = mysqli_fetch_object($ha);

$i = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where jurusan='Ijtihad'";
$ij = mysqli_query($conn, $i);
$ijt = mysqli_fetch_object($ij);

$w = "SELECT COUNT(`id_pendaftaran`) AS total FROM `tb_pendaftaran` where jurusan='Tawasuf'";
$wa = mysqli_query($conn, $w);
$was = mysqli_fetch_object($wa);
?>

</html>

<!-- Enhanced Charts Scripts -->
<script>
    // Set theme colors for DAR EL RASYID
    Highcharts.setOptions({
        colors: ['#2d5a27', '#1a5f3f', '#ffd700', '#28a745', '#17a2b8', '#6f42c1', '#e83e8c', '#fd7e14'],
        chart: {
            backgroundColor: 'transparent',
            style: {
                fontFamily: 'Arial, sans-serif'
            }
        },
        title: {
            style: {
                color: '#2d5a27',
                fontWeight: 'bold'
            }
        }
    });

    // Chart 1: Jenis Kelamin (Pie Chart)
    Highcharts.chart('container', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie',
            backgroundColor: 'transparent'
        },
        title: {
            text: '',
            style: { fontSize: '16px', fontWeight: 'bold', color: '#2d5a27' }
        },
        tooltip: {
            pointFormat: '<b>{point.percentage:.1f}%</b><br/>Total: {point.y} orang'
        },
        accessibility: {
            point: { valueSuffix: '%' }
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b><br>{point.percentage:.1f}%',
                    style: { fontSize: '12px', fontWeight: 'bold' }
                },
                showInLegend: true
            }
        },
        series: [{
            name: 'Jenis Kelamin',
            colorByPoint: true,
            data: [{
                name: 'Perempuan',
                y: <?= $rowPerempuan->total ?>,
                color: '#e83e8c'
            }, {
                name: 'Laki-Laki',
                y: <?= $rowLaki->total ?>,
                color: '#2d5a27'
            }]
        }]
    });

    // Chart 2: Jurusan (Column Chart)
    Highcharts.chart('container2', {
        chart: {
            type: 'column',
            backgroundColor: 'transparent'
        },
        title: {
            text: '',
            style: { fontSize: '16px', fontWeight: 'bold', color: '#2d5a27' }
        },
        xAxis: {
            type: 'category',
            labels: {
                rotation: -45,
                style: { fontSize: '11px', fontFamily: 'Arial, sans-serif' }
            }
        },
        yAxis: {
            min: 0,
            title: { text: 'Jumlah Pendaftar', style: { color: '#2d5a27' } }
        },
        legend: { enabled: false },
        tooltip: {
            pointFormat: '<b>{point.y} Pendaftar</b>'
        },
        plotOptions: {
            column: {
                colorByPoint: true,
                dataLabels: {
                    enabled: true,
                    style: { fontSize: '11px', fontWeight: 'bold', color: 'white' }
                }
            }
        },
        series: [{
            name: 'Jurusan',
            data: [
                ['Fiqih', <?= $fiq->total ?>],
                ['Tauhid', <?= $tau->total ?>],
                ['Al-Quran', <?= $alq->total ?>],
                ['Hadist', <?= $had->total ?>],
                ['Ijtihad', <?= $ijt->total ?>],
                ['Tawasuf', <?= $was->total ?>]
            ]
        }]
    });

    // Chart 3: Status Penerimaan (Column Chart)
    Highcharts.chart('container3', {
        chart: {
            type: 'column',
            backgroundColor: 'transparent'
        },
        title: {
            text: '',
            style: { fontSize: '16px', fontWeight: 'bold', color: '#2d5a27' }
        },
        xAxis: { type: 'category' },
        yAxis: {
            title: { text: 'Jumlah Pendaftar', style: { color: '#2d5a27' } }
        },
        legend: { enabled: false },
        plotOptions: {
            series: {
                borderWidth: 0,
                dataLabels: {
                    enabled: true,
                    format: '{point.y}',
                    style: { fontSize: '12px', fontWeight: 'bold', color: 'white' }
                }
            }
        },
        tooltip: {
            headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
            pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y} orang</b><br/>'
        },
        series: [{
            name: "Status Penerimaan",
            colorByPoint: true,
            data: [{
                name: "Diterima",
                y: <?= $fixTerima->total ?>,
                color: '#28a745'
            }, {
                name: "Tidak Diterima",
                y: <?= $fixTolak->total ?>,
                color: '#dc3545'
            }, {
                name: "Sedang direview",
                y: <?= $fixReview->total ?>,
                color: '#ffc107'
            }]
        }]
    });
</script>