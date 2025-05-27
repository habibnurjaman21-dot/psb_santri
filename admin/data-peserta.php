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
    <title>DAR EL RASYID - Data Peserta</title>

    <!-- My Icon -->
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png" />

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="../css/dataTables.bootstrap5.min.css">

    <!-- SweetAlert -->
    <link rel="stylesheet" href="../swalert/sweetalert2.min.css">
    <script src="../swalert/sweetalert2.min.js"></script>
    <script src="../swalert/sweetalert2.all.min.js"></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Bootstrap CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

    <?php include('../_partials/admin/navbar.php'); ?>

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
                            <i class="bi bi-people-fill fs-3"></i>
                        </div>
                        <div>
                            <h2 class="display-6 fw-bold mb-1" style="color: #2d5a27;">Data Peserta</h2>
                            <p class="text-muted mb-0">Kelola dan pantau data pendaftaran peserta DAR EL RASYID</p>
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
                                <i class="bi bi-person-check-fill text-success me-2 fs-4"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Total Peserta</h6>
                                    <span class="text-muted small">
                                        <?php
                                        $total_peserta = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pendaftaran");
                                        $total = mysqli_fetch_assoc($total_peserta);
                                        echo $total['total'];
                                        ?> Terdaftar
                                    </span>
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
                        <!-- Action Buttons -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="cetak/cetak-peserta.php" target="_blank"
                                    class="btn btn-lg rounded-pill px-4 fw-semibold" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%); 
                                          border: none; color: white; 
                                          box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
                                          transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; 
                                               this.style.boxShadow='0 8px 25px rgba(108, 117, 125, 0.4)'" onmouseout="this.style.transform='translateY(0)'; 
                                              this.style.boxShadow='0 4px 15px rgba(108, 117, 125, 0.3)'">
                                    <i class="bi bi-printer-fill me-2"></i>Print
                                </a>

                                <a href="cetak/cetak-peserta-pdf.php" target="_blank"
                                    class="btn btn-lg rounded-pill px-4 fw-semibold" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); 
                                          border: none; color: white; 
                                          box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
                                          transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; 
                                               this.style.boxShadow='0 8px 25px rgba(220, 53, 69, 0.4)'" onmouseout="this.style.transform='translateY(0)'; 
                                              this.style.boxShadow='0 4px 15px rgba(220, 53, 69, 0.3)'">
                                    <i class="bi bi-file-earmark-pdf-fill me-2"></i>Export PDF
                                </a>
                            </div>
                        </div>

                        <!-- Search Form -->
                        <div class="col-md-6">
                            <form method="GET" action="data-peserta.php" class="d-flex gap-2">
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                                 color: white; border-radius: 15px 0 0 15px;">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" class="form-control border-0 shadow-sm"
                                        placeholder="Cari nama peserta..." id="search" name="search" autocomplete="off"
                                        style="border-radius: 0 15px 15px 0; 
                                                  padding: 12px 16px; 
                                                  font-size: 14px;" <?php if (isset($_GET['search'])) { ?>
                                            value="<?= $_GET['search'] ?>" <?php } ?> />
                                </div>

                                <button class="btn btn-lg rounded-pill px-4" type="submit" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                                               border: none; color: white; 
                                               box-shadow: 0 4px 15px rgba(45, 90, 39, 0.3);
                                               transition: all 0.3s ease;"
                                    onmouseover="this.style.transform='translateY(-2px)'"
                                    onmouseout="this.style.transform='translateY(0)'">
                                    <i class="bi bi-search"></i>
                                </button>

                                <?php if (isset($_GET['search'])) { ?>
                                    <a href="data-peserta.php" class="btn btn-lg rounded-pill px-4" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); 
                                              border: none; color: white; 
                                              box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
                                              transition: all 0.3s ease;"
                                        onmouseover="this.style.transform='translateY(-2px)'"
                                        onmouseout="this.style.transform='translateY(0)'">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </a>
                                <?php } ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table Section -->
        <div class="container">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; 
                        background: rgba(255, 255, 255, 0.95); 
                        backdrop-filter: blur(15px);">

                <!-- Table Header -->
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
                            border-radius: 20px 20px 0 0; 
                            color: white;">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-table me-2"></i>Daftar Peserta Terdaftar
                        </h5>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-database-fill me-2"></i>
                            <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                                Live Data
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Table Content -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="example" class="table table-hover mb-0"
                            style="border-radius: 0 0 20px 20px; overflow: hidden;">
                            <thead style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                <tr>
                                    <th class="text-center py-3 fw-bold" style="color: #2d5a27; border: none;">
                                        <i class="bi bi-hash"></i> No
                                    </th>
                                    <th class="py-3 fw-bold" style="color: #2d5a27; border: none;">
                                        <i class="bi bi-card-text me-1"></i>ID Pendaftaran
                                    </th>
                                    <th class="py-3 fw-bold" style="color: #2d5a27; border: none;">
                                        <i class="bi bi-person-fill me-1"></i>Nama Peserta
                                    </th>
                                    <th class="py-3 fw-bold" style="color: #2d5a27; border: none;">
                                        <i class="bi bi-award me-1"></i>Nilai
                                    </th>
                                    <th class="py-3 fw-bold" style="color: #2d5a27; border: none;">
                                        <i class="bi bi-gender-ambiguous me-1"></i>Jenis Kelamin
                                    </th>
                                    <th class="py-3 fw-bold" style="color: #2d5a27; border: none;">
                                        <i class="bi bi-check-circle me-1"></i>Status
                                    </th>
                                    <th class="py-3 fw-bold" style="color: #2d5a27; border: none;">
                                        <i class="bi bi-gear-fill me-1"></i>Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (isset($_GET['search'])) {
                                    $time_start = microtime(true);
                                    usleep(100);
                                    $string = '';
                                    $search = $_GET['search'];
                                    $query = mysqli_query($conn, "SELECT nm_peserta FROM tb_pendaftaran order by nm_peserta ASC");

                                    while (($data = mysqli_fetch_assoc($query))) {
                                        $string .= ' ';
                                        $string .= $data['nm_peserta'];
                                    }

                                    $index = BoyerMoore($string, $search);
                                    $list_peserta = mysqli_query($conn, "SELECT * FROM tb_pendaftaran WHERE nm_peserta LIKE '%$search%' ORDER BY nm_peserta ASC");
                                    $jml_data = mysqli_num_rows($list_peserta);

                                    $time_end = microtime(true);
                                    $time = $time_end - $time_start;
                                } else {
                                    $list_peserta = mysqli_query($conn, "SELECT * FROM tb_pendaftaran ORDER BY id_pendaftaran DESC");
                                }

                                // Membuat perulangan while untuk menginputkan table data dan menampilkannya dalam satu list data
                                while ($row = mysqli_fetch_array($list_peserta)) {
                                    ?>
                                    <tr style="transition: all 0.3s ease;"
                                        onmouseover="this.style.backgroundColor='rgba(45, 90, 39, 0.05)'"
                                        onmouseout="this.style.backgroundColor='transparent'">

                                        <td class="text-center py-3" style="border: none;">
                                            <span class="badge rounded-pill px-3 py-2"
                                                style="background: linear-gradient(135deg, #2d5a27, #1a5f3f); color: white;">
                                                <?php echo $no++ ?>
                                            </span>
                                        </td>

                                        <td class="py-3 fw-semibold" style="border: none; color: #495057;">
                                            <i class="bi bi-bookmark-fill text-primary me-2"></i>
                                            <?php echo $row['id_pendaftaran'] ?>
                                        </td>

                                        <td class="py-3" style="border: none;">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px; 
                                                            background: linear-gradient(135deg, #e9ecef, #f8f9fa);
                                                            color: #2d5a27; border: 2px solid #2d5a27;">
                                                    <i class="bi bi-person-fill"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold" style="color: #2d5a27;">
                                                        <?php echo $row['nm_peserta'] ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="py-3" style="border: none;">
                                            <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #ffd700, #ffed4e); 
                                                         color: #2d5a27; font-weight: bold;">
                                                <i class="bi bi-star-fill me-1"></i>
                                                <?php echo $row['nilai_ijazah_sd'] ?>
                                            </span>
                                        </td>

                                        <td class="py-3" style="border: none;">
                                            <?php if ($row['jk'] == 'Perempuan') { ?>
                                                <span class="badge rounded-pill px-3 py-2"
                                                    style="background: linear-gradient(135deg, #e83e8c, #d91a72); color: white;">
                                                    <i class="bi bi-gender-female me-1"></i>Perempuan
                                                </span>
                                            <?php } else { ?>
                                                <span class="badge rounded-pill px-3 py-2"
                                                    style="background: linear-gradient(135deg, #007bff, #0056b3); color: white;">
                                                    <i class="bi bi-gender-male me-1"></i>Laki-laki
                                                </span>
                                            <?php } ?>
                                        </td>

                                        <td class="py-3" style="border: none;">
                                            <?php if ($row['status_terima'] == "Sedang direview") { ?>
                                                <span class="badge rounded-pill px-3 py-2"
                                                    style="background: linear-gradient(135deg, #ffc107, #e0a800); color: white;">
                                                    <i class="bi bi-clock-fill me-1"></i>Sedang direview
                                                </span>
                                            <?php } else if ($row['status_terima'] == "Diterima") { ?>
                                                    <span class="badge rounded-pill px-3 py-2"
                                                        style="background: linear-gradient(135deg, #28a745, #1e7e34); color: white;">
                                                        <i class="bi bi-check-circle-fill me-1"></i>Diterima
                                                    </span>
                                            <?php } else { ?>
                                                    <span class="badge rounded-pill px-3 py-2"
                                                        style="background: linear-gradient(135deg, #dc3545, #c82333); color: white;">
                                                        <i class="bi bi-x-circle-fill me-1"></i>Tidak Diterima
                                                    </span>
                                            <?php } ?>
                                        </td>

                                        <td class="py-3" style="border: none;">
                                            <div class="d-flex gap-2">
                                                <a class="btn btn-sm rounded-pill px-3 fw-semibold"
                                                    href="detail-peserta.php?id=<?php echo $row['id_pendaftaran'] ?>" style="background: linear-gradient(135deg, #ffc107, #e0a800); 
                                                          border: none; color: white; 
                                                          transition: all 0.3s ease;"
                                                    onmouseover="this.style.transform='translateY(-2px)'; 
                                                               this.style.boxShadow='0 4px 15px rgba(255, 193, 7, 0.3)'" onmouseout="this.style.transform='translateY(0)'; 
                                                              this.style.boxShadow='none'">
                                                    <i class="bi bi-eye-fill me-1"></i>Detail
                                                </a>

                                                <a class="btn btn-sm rounded-pill px-3 fw-semibold"
                                                    href="hapus-peserta.php?id=<?php echo $row['id_pendaftaran'] ?>" style="background: linear-gradient(135deg, #dc3545, #c82333); 
                                                          border: none; color: white; 
                                                          transition: all 0.3s ease;"
                                                    onmouseover="this.style.transform='translateY(-2px)'; 
                                                               this.style.boxShadow='0 4px 15px rgba(220, 53, 69, 0.3)'" onmouseout="this.style.transform='translateY(0)'; 
                                                              this.style.boxShadow='none'"
                                                    onclick="return confirmDelete(event)">
                                                    <i class="bi bi-trash-fill me-1"></i>Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Search Results Info -->
            <?php if (isset($_GET['search'])) { ?>
                <div class="row mt-4">
                    <div class="col-md-8">
                        <?php if ($jml_data > 0) { ?>
                            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); 
                                        border-radius: 15px; 
                                        border-left: 5px solid #28a745;">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
                                        <h6 class="mb-0 fw-bold text-success">Pencarian Berhasil!</h6>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <i class="bi bi-search text-success me-2"></i>
                                                <strong>Data ditemukan pada index:</strong> <?= $index ?>
                                            </p>
                                            <p class="mb-2">
                                                <i class="bi bi-people-fill text-success me-2"></i>
                                                <strong>Jumlah data ditemukan:</strong> <?= $jml_data ?> peserta
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-0">
                                                <i class="bi bi-stopwatch text-success me-2"></i>
                                                <strong>Waktu pencarian:</strong> <?= number_format($time, 6) ?> detik
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%); 
                                        border-radius: 15px; 
                                        border-left: 5px solid #dc3545;">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="bi bi-exclamation-triangle-fill text-danger me-3 fs-4"></i>
                                        <h6 class="mb-0 fw-bold text-danger">Data Tidak Ditemukan</h6>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <i class="bi bi-search text-danger me-2"></i>
                                                <strong>Kata kunci:</strong> "<?= htmlspecialchars($_GET['search']) ?>"
                                            </p>
                                            <p class="mb-2">
                                                <i class="bi bi-people-fill text-danger me-2"></i>
                                                <strong>Jumlah data ditemukan:</strong> 0 peserta
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-0">
                                                <i class="bi bi-stopwatch text-danger me-2"></i>
                                                <strong>Waktu pencarian:</strong> <?= number_format($time, 6) ?> detik
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <?php include('../_partials/admin/footer.php'); ?>

    <!-- Scripts -->
    <script src="../js/jquery-3.5.1.js"></script>
    <script src="../js/jquery.dataTables.min.js"></script>
    <script src="../js/dataTables.bootstrap5.min.js"></script>
    <script src="../js/data-tables.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>

    <!-- Custom Scripts -->
    <script>
        // Enhanced delete confirmation
        function confirmDelete(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Konfirmasi Hapus Data',
                text: 'Apakah Anda yakin ingin menghapus data peserta ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'animate__animated animate__zoomIn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Sedang memproses permintaan Anda',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Redirect to delete page
                    setTimeout(() => {
                        window.location.href = event.target.closest('a').href;
                    }, 1000);
                }
            });

            return false;
        }

        // Enhanced search functionality
        document.getElementById('search').addEventListener('input', function () {
            const searchValue = this.value;
            if (searchValue.length > 0) {
                this.style.borderColor = '#2d5a27';
                this.style.boxShadow = '0 0 0 0.2rem rgba(45, 90, 39, 0.25)';
            } else {
                this.style.borderColor = '#ced4da';
                this.style.boxShadow = 'none';
            }
        });

        // Apply custom styling after DataTable initialization
        $(document).ready(function () {
            // Wait for DataTable to be initialized by data-tables.js
            setTimeout(function () {
                // Apply custom styling to pagination buttons
                $('.paginate_button').addClass('btn btn-outline-primary btn-sm mx-1');
                $('.paginate_button.current').removeClass('btn-outline-primary').addClass('btn-primary');

                // Apply styling on page changes
                $(document).on('draw.dt', '#example', function () {
                    $('.paginate_button').addClass('btn btn-outline-primary btn-sm mx-1');
                    $('.paginate_button.current').removeClass('btn-outline-primary').addClass('btn-primary');
                });
            }, 500);
        });
    </script>
</body>

</html>

<?php
function BoyerMoore($text, $pattern)
{
    $patlen = strlen($pattern);
    $textlen = strlen($text);
    $table = makeCharTable($pattern);

    for ($i = $patlen - 1; $i < $textlen; ) {
        $t = $i;
        for ($j = $patlen - 1; $pattern[$j] == $text[$i]; $j--, $i--) {
            if ($j == 0)
                return $i;
        }
        $i = $t;
        if (array_key_exists($text[$i], $table))
            $i = $i + max($table[$text[$i]], 1);
        else
            $i += $patlen;
    }
    return -1;
}

function makeCharTable($string)
{
    $len = strlen($string);
    $table = array();
    for ($i = 0; $i < $len; $i++) {
        $table[$string[$i]] = $len - $i - 1;
    }
    return $table;
}
?>