<?php
session_start();
include 'koneksi.php';

// Cek Keamanan
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak! Anda bukan Admin.']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

// Mengambil daftar pendaftar guru
if ($action == 'get_pending') {
    $query = mysqli_query($koneksi, "SELECT id, nama, email, mapel FROM users WHERE role = 'calon_guru'");
    $result = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $result[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $result]);
} 

// Persetujuan admin
elseif ($action == 'verify') {
    $id = (int)$data['id'];
    $keputusan = $data['keputusan'];

    if ($keputusan == 'terima') {
        $update = mysqli_query($koneksi, "UPDATE users SET role = 'guru' WHERE id = $id");
        if ($update) {
            echo json_encode(['status' => 'success', 'message' => 'Akun guru berhasil disetujui!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyetujui akun.']);
        }
    } elseif ($keputusan == 'tolak') {
        $delete = mysqli_query($koneksi, "DELETE FROM users WHERE id = $id");
        if ($delete) {
            echo json_encode(['status' => 'success', 'message' => 'Akun pendaftar ditolak & dihapus.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menolak akun.']);
        }
    }
}
?>