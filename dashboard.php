<?php
require_once '../controller/AuthController.php';
require_once '../controller/AssetController.php';
AuthController::checkSession();

$assetCtrl = new AssetController();
$search = isset($_GET['search']) ? $_GET['search'] : "";
$assets_data = $assetCtrl->index($search);

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $assetCtrl->destroy($_GET['id']);
}

// Menghitung data Array dengan aman menggunakan count()
$total_aset = is_array($assets_data) ? count($assets_data) : 0;

// Menghitung data kondisi Bagus dan Rusak otomatis secara real-time dari database
$total_bagus = 0;
$total_rusak = 0;
if (is_array($assets_data)) {
    foreach ($assets_data as $item) {
        if (isset($item['status']) && $item['status'] == 'Bagus') {
            $total_bagus++;
        } else {
            $total_rusak++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Manajemen Aset</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f6f9;
            display: flex;
        }
        /* --- SIDEBAR STYLE (Warna ungu gradasi) --- */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #5b58de, #804fb3);
            color: white;
            min-height: 100vh;
            padding: 20px 0;
            box-sizing: border-box;
        }
        .sidebar .brand {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .user-info {
            padding: 15px 25px;
            font-size: 13px;
            opacity: 0.9;
        }
        .sidebar a {
            display: block;
            color: rgba(255,255,255,0.8);
            padding: 12px 25px;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left: 4px solid #fff;
        }
        
        /* --- MAIN CONTENT STYLE --- */
        .main-content {
            flex: 1;
            padding: 25px 30px;
            box-sizing: border-box;
        }
        .main-content h2 { margin-top: 0; color: #333; font-size: 28px; }
        .main-content .subtitle { color: #777; font-size: 14px; }
        
        /* Alert Sukses / Welcome Banner Hijau */
        .alert-welcome {
            background-color: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* --- CARDS STATISTIK GRID (4 Box Atas) --- */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .card-stat {
            color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            position: relative;
        }
        .card-blue { background: #007bff; }
        .card-green { background: #28a745; }
        .card-yellow { background: #ffc107; color: #333; }
        .card-teal { background: #17a2b8; }
        .card-stat h3 { margin: 0; font-size: 36px; font-weight: bold; }
        .card-stat p { margin: 5px 0 0 0; font-size: 14px; opacity: 0.9; }

        /* --- TABLE & ACTION BAR STYLE --- */
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }
        .table-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .search-box input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            width: 200px;
        }
        .search-box button {
            padding: 8px 12px;
            background: #f1f1f1;
            border: 1px solid #ddd;
            cursor: pointer;
            border-radius: 6px;
        }
        .btn-tambah {
            background: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #edf2f7;
            font-size: 14px;
        }
        table th {
            background-color: #f8f9fa;
            color: #555;
            font-weight: 600;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-bagus { background: #d4edda; color: #155724; }
        .status-rusak { background: #f8d7da; color: #721c24; }
        
        .action-btn {
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 12px;
            margin-right: 5px;
        }
        .btn-edit { background: #ffc107; color: black; }
        .btn-delete { background: #dc3545; }
    </style>
</head>
<body>

    <!-- SIDEBAR MENU -->
    <div class="sidebar">
        <div class="brand">Manajemen Aset</div>
        <div class="user-info">Welcome, <?= htmlspecialchars($_SESSION['user']); ?></div>
        <a href="dashboard.php" class="active">⬜ Dashboard</a>
        <a href="tambah.php">➕ Tambah Aset</a>
        <a href="laporan.php">📄 Laporan</a>
        <a href="logout.php" style="margin-top: 50px; color: #ffbcbc;">🚪 Logout</a>
    </div>

    <!-- MAIN KONTEN UTAMA -->
    <div class="main-content">
        <h2>Dashboard</h2>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: -10px; margin-bottom: 20px;">
            <div class="subtitle">Selamat datang di sistem manajemen data aset barang</div>
            <div style="font-weight: bold; color: #555; background: #fff; padding: 6px 14px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); font-size: 14px;">
                📅 <?= date('d F Y'); ?>
            </div>
        </div>
        
        <div class="alert-welcome">
            <span>Selamat datang, <b><?= htmlspecialchars($_SESSION['user']); ?></b>!</span>
            <b style="cursor:pointer;" onclick="this.parentElement.style.display='none';">X</b>
        </div>

        <!-- BOX KARTU STATISTIK -->
        <div class="cards-grid">
            <div class="card-stat card-blue">
                <h3><?= $total_aset; ?></h3>
                <p>Total Aset</p>
            </div>
            <div class="card-stat card-green">
                <h3><?= $total_bagus; ?></h3>
                <p>Kondisi Bagus</p>
            </div>
            <div class="card-stat card-yellow">
                <h3><?= $total_rusak; ?></h3>
                <p>Kondisi Rusak</p>
            </div>
            <div class="card-stat card-teal">
                <h3>New</h3>
                <p>Baru Bulan Ini</p>
            </div>
        </div>

        <!-- TABEL DATA UTAMA -->
        <div class="table-container">
            <div class="table-title">
                <span>📋 Data Aset Barang</span>
                <div class="search-box">
                    <form method="GET" style="display:inline;">
                        <input type="text" name="search" placeholder="Cari aset..." value="<?= htmlspecialchars($search); ?>">
                        <button type="submit">🔍</button>
                    </form>
                    <a href="tambah.php" class="btn-tambah">+ Tambah</a>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th># Kode/ID</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tgl Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_aset > 0): ?>
                        <?php foreach ($assets_data as $row): ?>
                        <tr>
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
                            <td>
                                <a href="edit.php?id=<?= $row['id']; ?>" class="action-btn btn-edit">📝</a>
                                <a href="dashboard.php?action=delete&id=<?= $row['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Yakin ingin menghapus aset ini?')">🗑️</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <!-- Colspan disesuaikan menjadi 7 karena kolom foto dihapus -->
                            <td colspan="7" style="text-align:center; color:#999;">Belum ada data aset terinput. Silakan tambah data minimal 5 baris dengan baris ke-1 diisi NIM Anda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>