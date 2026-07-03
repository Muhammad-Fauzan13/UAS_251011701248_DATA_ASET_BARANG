<?php
require_once '../controller/AuthController.php';
require_once '../controller/AssetController.php';
// Pastikan path ke fpdf.php ini benar sesuai letak folder fpdf Anda
require_once '../fpdf/fpdf.php'; 

AuthController::checkSession();

$assetCtrl = new AssetController();

// Ambil parameter filter agar PDF yang dicetak sesuai dengan filter di layar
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

// Mulai Instansiasi FPDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Membuat Judul Laporan
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'LAPORAN DATA ASET BARANG', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Sistem Aplikasi Manajemen Inventaris Aset UAS PWEB2', 0, 1, 'C');
$pdf->Cell(0, 5, 'Tanggal Unduh: ' . date('d-m-Y'), 0, 1, 'C');
$pdf->Ln(10);

// Membuat Header Tabel PDF
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230); // Warna abu-abu background header
$pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Kode/ID Aset', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Nama Barang', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Kategori', 1, 0, 'C', true);
$pdf->Cell(15, 8, 'Qty', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Status', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Tgl Masuk', 1, 1, 'C', true);

// Mengisi Data ke Tabel PDF
$pdf->SetFont('Arial', '', 9);
$no = 1;
if (count($assets_data) > 0) {
    foreach ($assets_data as $row) {
        $pdf->Cell(10, 8, $no++, 1, 0, 'C');
        $pdf->Cell(35, 8, $row['id'], 1, 0, 'L');
        $pdf->Cell(50, 8, $row['nama_barang'], 1, 0, 'L');
        $pdf->Cell(35, 8, $row['kategori'], 1, 0, 'L');
        $pdf->Cell(15, 8, $row['jumlah'], 1, 0, 'C');
        $pdf->Cell(20, 8, $row['status'], 1, 0, 'C');
        $pdf->Cell(25, 8, date('d-m-Y', strtotime($row['tgl_daftar'] ?? date('Y-m-d'))), 1, 1, 'C');
    }
} else {
    $pdf->Cell(190, 8, 'Tidak ada data aset ditemukan.', 1, 1, 'C');
}

// Output file langsung mendownload otomatis
$pdf->Output('D', 'Laporan_Aset_Barang_' . date('Ymd') . '.pdf');
exit();
?>