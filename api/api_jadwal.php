<?php
session_start();
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

// Ambil Dropdown Guru
if ($action == 'get_guru_dropdown') {
    $query = mysqli_query($koneksi, "SELECT nama, mapel FROM users WHERE role = 'guru'");
    $result = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $result[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $result]);
}

// Ambil Daftar Kelas (Filter)
elseif ($action == 'get_classes') {
    $query = mysqli_query($koneksi, "SELECT DISTINCT kelas FROM jadwal ORDER BY kelas ASC");
    $result = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $result[] = $row['kelas'];
    }
    echo json_encode(['status' => 'success', 'data' => $result]);
}

// Simpan Jadwal Baru
elseif ($action == 'save_schedule') {
    $hari = $data['hari'];
    $kelas = mysqli_real_escape_string($koneksi, $data['kelas']);
    $tipe = $data['tipe'];
    $jamMulai = $data['jamMulai'];
    $jamSelesai = $data['jamSelesai'];
    $mapelCombined = $data['mapelCombined'] ?? '';
    
    // TAMBAHAN FITUR RUANG
    $ruang = isset($data['ruang']) ? mysqli_real_escape_string($koneksi, $data['ruang']) : '';

    if (empty($kelas) || empty($jamMulai) || empty($jamSelesai)) {
        echo json_encode(['status' => 'error', 'message' => 'Data wajib diisi semua!']);
        exit;
    }

    $query = "INSERT INTO jadwal (hari, kelas, tipe, jam_mulai, jam_selesai, mapel_guru, ruang) 
              VALUES ('$hari', '$kelas', '$tipe', '$jamMulai', '$jamSelesai', '$mapelCombined', '$ruang')";
    
    if (mysqli_query($koneksi, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Jadwal berhasil disimpan!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan jadwal.']);
    }
}

// Update/Edit Jadwal
elseif ($action == 'update_schedule') {
    $id = (int)$data['id'];
    $hari = $data['hari'];
    $kelas = mysqli_real_escape_string($koneksi, $data['kelas']);
    $tipe = $data['tipe'];
    $jamMulai = $data['jamMulai'];
    $jamSelesai = $data['jamSelesai'];
    $mapelCombined = $data['mapelCombined'] ?? '';
    
    // TAMBAHAN FITUR RUANG
    $ruang = isset($data['ruang']) ? mysqli_real_escape_string($koneksi, $data['ruang']) : '';

    $query = "UPDATE jadwal SET hari='$hari', kelas='$kelas', tipe='$tipe', jam_mulai='$jamMulai', jam_selesai='$jamSelesai', mapel_guru='$mapelCombined', ruang='$ruang' WHERE id=$id";
    
    if (mysqli_query($koneksi, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Jadwal berhasil diperbarui!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui jadwal.']);
    }
}

// Ambil Daftar Jadwal
elseif ($action == 'get_schedules') {
    $kelas = isset($data['kelas']) ? mysqli_real_escape_string($koneksi, $data['kelas']) : '';
    
    $where = "";
    if ($kelas != '') {
        $where = "WHERE kelas = '$kelas'";
    }

    $query = mysqli_query($koneksi, "SELECT * FROM jadwal $where ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai ASC");
    $result = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $result[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $result]);
}

// Hapus Jadwal
elseif ($action == 'delete_schedule') {
    $id = (int)$data['id'];
    if (mysqli_query($koneksi, "DELETE FROM jadwal WHERE id=$id")) {
        echo json_encode(['status' => 'success', 'message' => 'Jadwal terhapus.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus jadwal.']);
    }
}
?>