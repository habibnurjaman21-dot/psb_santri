<?php 
require_once __DIR__ . '../../../vendor/autoload.php';
require '../../config/koneksi.php';
session_start();

if ($_SESSION['stat_login'] != true) {
    header("Location: ../login.php");
    exit;
}

$list_peserta = mysqli_query($conn, "SELECT * FROM tb_pendaftaran ORDER BY id_pendaftaran ASC");

$mpdf = new \Mpdf\Mpdf([
    'format' => 'A4-L', // Landscape A4
    'margin_top' => 40,
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_bottom' => 10,
]);

// URL logo (ganti sesuai logo kamu)
$logoUrl = 'https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png';

// Header dengan logo dan teks DAR EL RASYID
$headerHtml = '
<table width="100%" style="border-bottom: 1px solid #000; font-family: Arial, sans-serif; font-size: 14pt; color: #333;">
    <tr>
        <td style="width: 50px;">
            <img src="'. $logoUrl .'" style="width: 40px; height: auto;" />
        </td>
        <td style="text-align: left; font-weight: bold; vertical-align: middle;">
            DAR EL RASYID
        </td>
    </tr>
</table>
';

$mpdf->SetHTMLHeader($headerHtml, 'O'); // odd pages
$mpdf->SetHTMLHeader($headerHtml, 'E'); // even pages

// Isi laporan
$html = '
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Laporan Calon Peserta</title>
<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 10pt;
        margin: 0;
        padding: 0;
    }
    h2 {
        text-align: center;
        margin-top: 10px;
        margin-bottom: 15px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        word-wrap: break-word;
        word-break: break-word;
    }
    th, td {
        border: 1px solid #000;
        padding: 6px 5px;
        text-align: left;
        vertical-align: middle;
        white-space: normal;
        font-size: 9pt;
    }
    thead {
        background-color: #f0f0f0;
    }
    tr {
        page-break-inside: avoid;
    }
    th.no, td.no {
        width: 3%;
        text-align: center;
    }
    th.id, td.id {
        width: 8%;
    }
    th.th_ajaran, td.th_ajaran {
        width: 8%;
        text-align: center;
    }
    th.nama, td.nama {
        width: 15%;
    }
    th.nilai, td.nilai {
        width: 6%;
        text-align: center;
    }
    th.ttl, td.ttl {
        width: 12%;
    }
    th.jk, td.jk, th.agama, td.agama {
        width: 6%;
        text-align: center;
    }
    th.alamat, td.alamat {
        width: 20%;
        white-space: normal;
    }
    th.status, td.status {
        width: 8%;
        text-align: center;
    }
    .status-diterima {
        background-color: #28a745;
        color: white;
        padding: 3px 8px;
        border-radius: 10px;
        display: inline-block;
        font-size: 9pt;
    }
    .status-lainnya {
        background-color: #ffc107;
        color: black;
        padding: 3px 8px;
        border-radius: 10px;
        display: inline-block;
        font-size: 9pt;
    }
</style>
</head>
<body>

<h2>Laporan Calon Peserta</h2>

<table>
    <thead>
        <tr>
            <th class="no">No</th>
            <th class="id">ID Pendaftaran</th>
            <th class="th_ajaran">Tahun Ajaran</th>
            <th class="nama">Nama Lengkap</th>
            <th class="nilai">Nilai SD</th>
            <th class="nilai">Nilai SMP</th>
            <th class="nilai">Nilai SMK</th>
            <th class="ttl">Tempat, Tanggal Lahir</th>
            <th class="jk">JK</th>
            <th class="agama">Agama</th>
            <th class="alamat">Alamat</th>
            <th class="status">Status</th>
        </tr>
    </thead>
    <tbody>';

$i = 1;
while ($row = mysqli_fetch_assoc($list_peserta)) {
    $alamat = trim($row['alamat_jld'].' '.$row['alamat_keldeskec'].' '.$row['alamat_kab_kota'].' '.$row['alamat_provinsi']);
    $tempatTgl = htmlspecialchars($row['tmp_lahir']) . ', ' . htmlspecialchars($row['tgl_lahir']);
    $statusLower = strtolower($row['status_terima']);
    $statusClass = ($statusLower == 'diterima') ? 'status-diterima' : 'status-lainnya';

    $html .= '
    <tr>
        <td class="no">'. $i++ .'</td>
        <td class="id">'. htmlspecialchars($row['id_pendaftaran']) .'</td>
        <td class="th_ajaran">'. htmlspecialchars($row['th_ajaran']) .'</td>
        <td class="nama">'. htmlspecialchars($row['nm_peserta']) .'</td>
        <td class="nilai">'. htmlspecialchars($row['nilai_ijazah_sd']) .'</td>
        <td class="nilai">'. htmlspecialchars($row['nilai_ijazah_smp']) .'</td>
        <td class="nilai">'. htmlspecialchars($row['nilai_ijazah_smk']) .'</td>
        <td class="ttl">'. $tempatTgl .'</td>
        <td class="jk">'. htmlspecialchars($row['jk']) .'</td>
        <td class="agama">'. htmlspecialchars($row['agama']) .'</td>
        <td class="alamat">'. $alamat .'</td>
        <td class="status"><span class="'. $statusClass .'">'. htmlspecialchars($row['status_terima']) .'</span></td>
    </tr>';
}

$html .= '
    </tbody>
</table>

</body>
</html>
';

$mpdf->WriteHTML($html);
$mpdf->Output('laporan_calon_peserta.pdf', \Mpdf\Output\Destination::INLINE);
