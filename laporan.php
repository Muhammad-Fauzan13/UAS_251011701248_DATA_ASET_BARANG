<?php
require_once '../controller/AuthController.php';
require_once '../controller/AssetController.php';
AuthController::checkSession();

$assetCtrl = new AssetController();

// Mengambil parameter filter
$search = isset($_GET['search']) ? $_GET['search'] : "";
$filter_status = isset($_GET['status']) ? $_GET['status'] : "";
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : "";
$filter_tahun = isset($_GET['tahun']) ? $_GET['tahun'] : "";

// Mengambil semua data terlebih dahulu
$all_assets = $assetCtrl->index($search);
$assets_data = [];

// Proses filtering manual pada array data agar aman dan fleksibel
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

$total_laporan = count($assets_data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aset - Manajemen Aset</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f6f9; display: flex; }
        .sidebar { width: 260px; background: linear-gradient(180deg, #5b58de, #804fb3); color: white; min-height: 100vh; padding: 20px 0; box-sizing: border-box; }
        .sidebar .brand { text-align: center; font-size: 20px; font-weight: bold; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .user-info { padding: 15px 25px; font-size: 13px; opacity: 0.9; }
        .sidebar a { display: block; color: rgba(255,255,255,0.8); padding: 12px 25px; text-decoration: none; font-size: 15px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.15); color: white; border-left: 4px solid #fff; }
        .main-content { flex: 1; padding: 25px 30px; box-sizing: border-box; }
        .main-content h2 { margin-top: 0; color: #333; font-size: 28px; }
        .main-content .subtitle { color: #777; margin-top: -10px; margin-bottom: 20px; font-size: 14px; }
        .table-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); }
        
        /* --- Style Area Filter & Tombol Ekspor --- */
        .filter-card { background: #fff; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .filter-grid { display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
        .filter-group { display: flex; flex-direction: column; gap: 5px; }
        .filter-group label { font-size: 12px; font-weight: bold; color: #555; }
        .filter-group select, .filter-group input { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; min-width: 140px; }
        .btn-filter { background: #5b58de; color: white; border: none; padding: 9px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        
        .btn-export-pdf { background: #dc3545; color: white; border: none; padding: 9px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-export-excel { background: #28a745; color: white; border: none; padding: 9px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th, table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #edf2f7; font-size: 14px; }
        table th { background-color: #f8f9fa; color: #555; font-weight: 600; }
        .status-badge { padding: 4px 8px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-bagus { background: #d4edda; color: #155724; }
        .status-rusak { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">Manajemen Aset</div>
        <div class="user-info">Welcome, <?= htmlspecialchars($_SESSION['user']); ?></div>
        <a href="dashboard.php">⬜ Dashboard</a>
        <a href="tambah.php">➕ Tambah Aset</a>
        <a href="laporan.php" class="active">📄 Laporan</a>
        <a href="logout.php" style="margin-top: 50px; color: #ffbcbc;">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h2>Laporan Data Aset Barang</h2>
        <div class="subtitle">Halaman rekapitulasi inventaris data aset barang uas pweb2</div>
        
        <!-- Form Filter Sesuai Halaman 4 PDF -->
        <div class="filter-card">
            <form method="GET" class="filter-grid">
                <div class="filter-group">
                    <label>Status Kondisi</label>
                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="Bagus" <?= $filter_status == 'Bagus' ? 'selected' : ''; ?>>Bagus</option>
                        <option value="Rusak" <?= $filter_status == 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Bulan Masuk</label>
                    <select name="bulan">
                        <option value="">Semua Bulan</option>
                        <?php
                        for ($m = 1; $m <= 12; $m++) {
                            $month_num = str_pad($m, 2, '0', STR_PAD_LEFT);
                            $month_name = date('F', mktime(0, 0, 0, $m, 1));
                            echo "<option value='$month_num' ".($filter_bulan == $month_num ? 'selected' : '').">$month_name</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Tahun</label>
                    <select name="tahun">
                        <option value="">Semua Tahun</option>
                        <option value="2026" <?= $filter_tahun == '2026' ? 'selected' : ''; ?>>2026</option>
                        <option value="2025" <?= $filter_tahun == '2025' ? 'selected' : ''; ?>>2025</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Pencarian</label>
                    <input type="text" name="search" placeholder="Cari nama barang..." value="<?= htmlspecialchars($search); ?>">
                </div>
                
                <button type="submit" class="btn-filter">🔍 Filter</button>
                
                <!-- LINK ACTION EXPORT LANGSUNG MENGARAH KE FILE GENERATOR MASING-MASING -->
                <a href="export_pdf.php?status=<?= $filter_status; ?>&bulan=<?= $filter_bulan; ?>&tahun=<?= $filter_tahun; ?>&search=<?= urlencode($search); ?>" class="btn-export-pdf">📕 Export PDF</a>
                <a href="export_excel.php?status=<?= $filter_status; ?>&bulan=<?= $filter_bulan; ?>&tahun=<?= $filter_tahun; ?>&search=<?= urlencode($search); ?>" class="btn-export-excel">🟩 Export Excel</a>
            </form>
        </div>

        <div class="table-container">
            <div style="font-size: 16px; font-weight: bold; margin-bottom: 15px; color: #333;">
                📋 Data Aset (<?= $total_laporan; ?> records)
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode/ID Aset</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_laporan > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($assets_data as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= htmlspecialchars($row['id']); ?></b></td>
                            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                            <td><?= htmlspecialchars($row['kategori']); ?></td>
                            <td><?= htmlspecialchars($row['jumlah']); ?></td>
                            <td>
                                <span class="status-badge <?= ($row['status'] == 'Bagus') ? 'status-bagus' : 'status-rusak'; ?>">
                                    <?= htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                            <td><?= isset($row['tgl_daftar']) ? date('d-m-Y', strtotime($row['tgl_daftar'])) : date('d-m-Y'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center; color:#999;">Belum ada data aset yang cocok dengan filter.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>