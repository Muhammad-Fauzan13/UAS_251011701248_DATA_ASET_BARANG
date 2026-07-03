<?php
require_once __DIR__ . '/../model/AssetModel.php';

class AssetController {
    private $model;

    public function __construct() {
        $this->model = new AssetModel();
    }

    public function index($search = "") {
        return $this->model->getAllAssets($search);
    }

    public function show($id) {
        return $this->model->getAssetById($id);
    }

    public function store() {
        if (isset($_POST['tambah'])) {
            $id = $_POST['id_aset']; 
            $nama = $_POST['nama_barang'];
            $kategori = $_POST['kategori'];
            $jumlah = $_POST['jumlah'];
            $status = $_POST['status'];
            
            $foto = $_FILES['foto']['name'];
            $tmp = $_FILES['foto']['tmp_name'];
            $ext = pathinfo($foto, PATHINFO_EXTENSION);
            
            if (!in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                echo "<script>alert('Format file harus JPG/JPEG/PNG!'); window.location.href='tambah.php';</script>";
                return;
            }

            $nama_foto_baru = time() . "_" . $foto;
            if (move_uploaded_file($tmp, "../uploads/" . $nama_foto_baru)) {
                $this->model->create($id, $nama, $kategori, $jumlah, $status, $nama_foto_baru);
                echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='dashboard.php';</script>";
                exit;
            }
        }
    }

    public function edit($id) {
        if (isset($_POST['update'])) {
            $nama = $_POST['nama_barang'];
            $kategori = $_POST['kategori'];
            $jumlah = $_POST['jumlah'];
            $status = $_POST['status'];
            
            $foto = $_FILES['foto']['name'];
            $tmp = $_FILES['foto']['tmp_name'];

            if ($foto != "") {
                $ext = pathinfo($foto, PATHINFO_EXTENSION);
                if (!in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                    echo "<script>alert('Format file harus JPG/JPEG/PNG!');</script>";
                    return;
                }
                $nama_foto_baru = time() . "_" . $foto;
                move_uploaded_file($tmp, "../uploads/" . $nama_foto_baru);
                $this->model->update($id, $nama, $kategori, $jumlah, $status, $nama_foto_baru);
            } else {
                $this->model->update($id, $nama, $kategori, $jumlah, $status, "");
            }
            echo "<script>alert('Data berhasil diperbarui!'); window.location.href='dashboard.php';</script>";
            exit;
        }
    }

    public function destroy($id) {
        $this->model->delete($id);
        echo "<script>alert('Data berhasil dihapus!'); window.location.href='dashboard.php';</script>";
        exit;
    }
}
?>