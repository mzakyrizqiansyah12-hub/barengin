<?php
// --- BLOK LOGIKA ---
// (Semua logika PHP diletakkan di bagian atas)

// Variabel untuk menyimpan pesan
$pesan_judul = "";
$pesan_isi = "";
$berhasil = false;

// --- 1. Konfigurasi Database ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barengin.trip";

// --- 2. Membuat Koneksi ---
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    // Jika koneksi gagal, siapkan pesan error
    $pesan_judul = "Error Koneksi Database!";
    $pesan_isi = "Gagal terhubung ke database: " . $conn->connect_error;
    $berhasil = false;

} else {
    
    // --- 3. Mengambil Data dari Formulir ---
    $nama = $_POST['nama'];
    $mail = $_POST['email'];
   $pesan = $_POST['pesan'];

    // --- 4. Menyiapkan Perintah SQL ---
    $sql = "INSERT INTO `pesan dari web` (nama, `email`, `pesan`) 
            VALUES (?, ?, ?)";
    
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        $pesan_judul = "Error SQL!";
        $pesan_isi = "Gagal menyiapkan statement: " . $conn->error;
        $berhasil = false;
    } else {
        // "sssss" berarti 5 variabel ini adalah String
        $stmt->bind_param("sss", $nama, $mail, $pesan);

        // --- 5. Eksekusi Perintah SQL ---
        if ($stmt->execute()) {
            // Jika SUKSES
            $pesan_judul = "Pesan Berhasil Terkirim!";
            $pesan_isi = "Terima kasih, " . htmlspecialchars($nama) . ". Data Anda sudah kami simpan.";
            $berhasil = true;
        } else {
            // Jika GAGAL
            $pesan_judul = "Pendaftaran Gagal!";
            $pesan_isi = "Terjadi kesalahan: " . $stmt->error;
            $berhasil = false;
        }

        // --- 6. Tutup Statement ---
        $stmt->close();
    }
    
    // --- 7. Tutup Koneksi ---
    $conn->close();
}?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo $pesan_judul; ?> - Barengin.Trip</title>
    
    <link rel="stylesheet" href="style.css"> 
    
</head>
<body>
    
    <?php include "layout/navbar.php"?>


    <div class="container container-pesan">

        
        <?php 
          // Tampilkan pesan SUKSES (hijau) atau GAGAL (merah)
          if ($berhasil) {
              echo '<h1 class="pesan-sukses">' . $pesan_judul . '</h1>';
          } else {
              echo '<h1 class="pesan-gagal">' . $pesan_judul . '</h1>';
          }
        ?>
        
        <p><?php echo $pesan_isi; ?></p>
        
        <br>
        
        <a href="index.php" class="btn-primary">Kembali ke Beranda</a>
        
        <?php if ($berhasil): ?>
            <a href="kontak.php" class="btn-primary">Daftar Lagi</a>
        <?php else: ?>
            <a href="kontak.php" class="btn-primary">Coba Lagi</a>
        <?php endif; ?>

    </div>

    <script src="script.js"></script>
</body>
</html>