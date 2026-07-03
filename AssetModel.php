<?php
require_once __DIR__ . '/../config/database.php';

class AssetModel extends Database {

    // Mengambil semua data dari tabel aset
    public function getAllAssets($search = "") {
        $query = "SELECT * FROM aset"; // Sudah disesuaikan menjadi 'aset'
        if ($search != "") {
            $query .= " WHERE nama_barang LIKE ? OR kategori LIKE ?";
            $stmt = $this->conn->prepare($query);
            $search_term = "%" . $search . "%";
            $stmt->bind_param("ss", $search_term, $search_term);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            $result = $this->conn->query($query);
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    // Mengambil data berdasarkan ID dari tabel aset
    public function getAssetById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM aset WHERE id = ?"); // Sudah disesuaikan menjadi 'aset'
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Menambah data manual ke tabel aset
    public function create($id, $nama, $kategori, $jumlah, $status, $foto) {
        $stmt = $this->conn->prepare("INSERT INTO aset (id, nama_barang, kategori, jumlah, status, foto) VALUES (?, ?, ?, ?, ?, ?)"); // Sudah disesuaikan menjadi 'aset'
        $stmt->bind_param("sssiss", $id, $nama, $kategori, $jumlah, $status, $foto);
        return $stmt->execute();
    }

    // Mengubah data di tabel aset
    public function update($id, $nama, $kategori, $jumlah, $status, $foto = "") {
        if ($foto != "") {
            $stmt = $this->conn->prepare("UPDATE aset SET nama_barang = ?, kategori = ?, jumlah = ?, status = ?, foto = ? WHERE id = ?"); // Sudah disesuaikan menjadi 'aset'
            $stmt->bind_param("ssisss", $nama, $kategori, $jumlah, $status, $foto, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE aset SET nama_barang = ?, kategori = ?, jumlah = ?, status = ? WHERE id = ?"); // Sudah disesuaikan menjadi 'aset'
            $stmt->bind_param("ssiss", $nama, $kategori, $jumlah, $status, $id);
        }
        return $stmt->execute();
    }

    // Menghapus data dari tabel aset
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM aset WHERE id = ?"); // Sudah disesuaikan menjadi 'aset'
        $stmt->bind_param("s", $id);
        return $stmt->execute();
    }
}
?>