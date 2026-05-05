<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $nominal = $_POST['nominal'];
    
    // Hitung Minggu Ke-
    $startDate = new DateTime('2026-05-06');
    $today = new DateTime();
    $diff = $today->diff($startDate);
    $minggu_ke = ceil(($diff->days + 1) / 7);

    // Cari ID User berdasarkan nama
    $resUser = mysqli_query($conn, "SELECT id FROM users WHERE nama = '$nama'");
    $userData = mysqli_fetch_assoc($resUser);
    $user_id = $userData['id'];

    // Simpan Transaksi
    $query = "INSERT INTO savings (user_id, nominal, minggu_ke) VALUES ('$user_id', '$nominal', '$minggu_ke')";
    
    if (mysqli_query($conn, $query)) {
        // Update total saldo di tabel users
        mysqli_query($conn, "UPDATE users SET total_saldo = total_saldo + $nominal WHERE id = '$user_id'");
        echo json_encode(['status' => 'success']);
    }
}
?>