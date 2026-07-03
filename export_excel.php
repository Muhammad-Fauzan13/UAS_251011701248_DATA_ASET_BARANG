<?php
require_once '../controller/AuthController.php';
require_once '../controller/AssetController.php';
AuthController::checkSession();

$assetCtrl = new AssetController();

// Ambil parameter filter
$search = isset($_GET['search']) ? $_GET['search'] : "";
$filter_status = isset($_GET['status']) ? $_GET['status'] : "";
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : "";
$filter_tahun = isset($_GET['tahun']) ? $_GET['tahun'] : "";

$all_assets = $assetCtrl->index($search);
$assets_data = [];

if (is_array($all_assets)) {
    foreach ($all_assets as $row) {
        $match = true;
        if ($filter_status != "" && $row['status'] != $filter_status) {
            $match = false;
        }
        $db_bulan = date('m', strtotime($row['tgl_daftar'] ?? date('Y-m-d')));
        if ($filter_bulan != "" && $db_bulan != $filter_bulan) {
            $match = false;
        }
        $db_tahun = date('Y', strtotime($row['tgl_daftar'] ?? date('Y-m-d')));
        if ($filter_tahun != "" && $db_tahun != $filter_tahun) {
            $match = false;
        }
        if ($match) {
            $assets_data[] = $row;
        }
    }
}

// Membuka gerbang unduhan dokumen Excel ke browser
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Aset_Barang_" . date('Ymd') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<h3>LAPORAN DATA ASET BARANG</h3>
<p>Tanggal Unduh: <?= date('d-m-Y H:i'); ?></p>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th>No</th>
            <th>Kode/ID Aset</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Status Kondisi</th>
            <th>Tanggal Daftar</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        if (count($assets_data) > 0) {
            foreach ($assets_data as $row) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>'" . htmlspecialchars($row['id']) . "</td>"; // Tanda petik tunggal mencegah ID panjang berubah jadi format rumus di Excel
                echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                echo "<td>" . htmlspecialchars($row['kategori']) . "</td>";
                echo "<td>" . htmlspecialchars($row['jumlah']) . "</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td>" . date('d-m-Y', strtotime($row['tgl_daftar'] ?? date('Y-m-d'))) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Tidak ada data ditemukan.</td></tr>";
        }
        ?>
    </tbody>
</table>