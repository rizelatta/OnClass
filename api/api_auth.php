<?php
session_start();
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

if ($action == 'register') {
    $nama     = mysqli_real_escape_string($koneksi, $data['nama']);
    $email    = mysqli_real_escape_string($koneksi, $data['email']);
    $password = password_hash($data['password'], PASSWORD_DEFAULT); 
    
    $tipe_akun = $data['tipe_akun'];
    $kelas     = isset($data['kelas']) ? mysqli_real_escape_string($koneksi, $data['kelas']) : '';
    $mapel     = isset($data['mapel']) ? mysqli_real_escape_string($koneksi, $data['mapel']) : '';

    $role = ($tipe_akun == 'guru') ? 'calon_guru' : 'siswa';

    $cek_email = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar!']);
        exit;
    }

    // Masukkan ke database
    $query = "INSERT INTO users (nama, email, password, kelas, mapel, role) 
    VALUES ('$nama', '$email', '$password', '$kelas', '$mapel', '$role')";
    
    if (mysqli_query($koneksi, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Pendaftaran berhasil! Silakan Login.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mendaftar.']);
    }
}

elseif ($action == 'login') {
    $email = mysqli_real_escape_string($koneksi, $data['email']);
    $password_input = $data['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        
        // Cek password
        $isPasswordCorrect = false;
        if ($user['role'] == 'admin' && md5($password_input) === $user['password']) {
            $isPasswordCorrect = true;
        } else if (password_verify($password_input, $user['password'])) {
            $isPasswordCorrect = true;
        }

        if ($isPasswordCorrect) {
            // Simpan sesi login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['nama']    = $user['nama'];

            echo json_encode([
                'status' => 'success', 
                'role' => $user['role'], 
                'nama' => $user['nama']
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Password salah!']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Email tidak ditemukan!']);
    }
}
?>