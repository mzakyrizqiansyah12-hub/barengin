<?php
// --- BLOK LOGIKA (DI ATAS HTML) ---

// 1. Validasi ID dari URL
// Memastikan ID ada, dan merupakan angka (mencegah SQL injection dasar)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Jika ID tidak ada atau bukan angka, hentikan eksekusi
    die("Halaman tidak valid atau trip tidak ditemukan.");
}

$trip_id = $_GET['id'];
$trip_ditemukan = false; // Flag untuk mengecek apakah data ada

// 2. Koneksi ke Database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barengin.trip";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 3. Ambil Data Trip Spesifik (Pakai Prepared Statements)
$sql = "SELECT * FROM trips WHERE id = ?";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Gagal menyiapkan statement: " . $conn->error);
}

// 'i' berarti kita mengikat parameter integer
$stmt->bind_param("i", $trip_id);

// 4. Eksekusi dan Ambil Hasil
if ($stmt->execute()) {
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        // Data ditemukan! Ambil datanya
        $trip = $result->fetch_assoc();
        $trip_ditemukan = true;
    }
}

// 5. Tutup Statement dan Koneksi
$stmt->close();
$conn->close();

// 6. Jika data tidak ditemukan setelah query
if (!$trip_ditemukan) {
    die("Trip dengan ID " . htmlspecialchars($trip_id) . " tidak ditemukan.");
}

// --- AKHIR BLOK LOGIKA ---
// Mulai sekarang, kita bisa menggunakan variabel $trip['nama_kolom'] di HTML
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Barengin.Trip | Detail Trip <?php echo htmlspecialchars($trip['nama_gunung']); ?></title>
    
    <meta name="description" content="Detail trip <?php echo htmlspecialchars($trip['nama_gunung']); ?> bersama Barengin.Trip.">
    <link rel="icon" href="Barenginaja.png" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"/> 
</head>
<body>
    
    <?php include "layout/navbar.php" ?>
    
    <img class="AG" src="uploads/trip-images/<?php echo htmlspecialchars($trip['gambar_url']); ?>" alt="Pemandangan <?php echo htmlspecialchars($trip['nama_gunung']); ?>"/>
    
    <div class="container">
        <div class="trip-detail-container">
            
            <h1><?php echo htmlspecialchars($trip['nama_gunung']); ?></h1>
            
            <div class="trip-info-box">
                <div class="info-item">
                    <strong>Harga:</strong>
                    <span>Rp <?php echo number_format($trip['harga'], 0, ',', '.'); ?></span>
                </div>
                <div class="info-item">
                    <strong>Tanggal:</strong>
                    <span><?php echo date("d F Y", strtotime($trip['tanggal_trip'])); ?></span>
                </div>
                <div class="info-item">
                    <strong>Kuota:</strong>
                    <span><?php echo htmlspecialchars($trip['kuota']); ?> Orang</span>
                </div>
            </div>
            
            <p>
                <?php echo nl2br(htmlspecialchars($trip['deskripsi'])); ?>
            </p>

            <a href="daftar.php?paket=<?php echo urlencode($trip['nama_gunung']); ?>" class="btn-primary">Daftar Trip Ini Sekarang</a>
            
        </div>
    </div>
    
    <?php include "layout/footer.php" ?>

    <script src="script.js"></script>
</body>
</html>