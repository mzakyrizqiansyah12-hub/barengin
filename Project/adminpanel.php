<?php
// --- Koneksi Database (Letakkan di Paling Atas) ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barengin.trip";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Barengin.Trip</title>
    <link rel="stylesheet" href="style.css"/> 
    
        
</head>
<body>

    <div class="admin-container">
        <h1>Admin Panel - Barengin.Trip</h1>

        <h2>Daftar Trip Saat Ini</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Gunung</th>
                    <th>Harga</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                    <th>paket</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Ambil semua data dari tabel 'trips'
                $sql = "SELECT id, nama_gunung, harga, tanggal_trip FROM trips ORDER BY id DESC";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    // Looping untuk setiap baris data
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_gunung']) . "</td>";
                        echo "<td>Rp " . number_format($row['harga']) . "</td>";
                        echo "<td>" . $row['tanggal_trip'] . "</td>";
                        echo "<td>";
                        // Link hapus (mengarah ke hapustrip.php)
                        echo "<a href='hapustrip.php?id=" . $row['id'] . "' onclick=\"return confirm('Anda yakin ingin menghapus trip ini?');\">Hapus</a>";
                        // Link Edit (bisa ditambahkan nanti)
                        // echo " | <a href='edit-trip.php?id=" . $row['id'] . "'>Edit</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data trip.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <hr style="margin: 30px 0;">

        <h2>Tambah Trip Baru</h2>
        <form action="tambah.php" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Nama Gunung:</label>
                <input type="text" name="nama_gunung" required>
            </div>

            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="deskripsi" rows="5"></textarea>
            </div>

            <div class="form-group">
                <label>Harga (cth: 500000):</label>
                <input type="number" name="harga" required>
            </div>

             <div class="form-group">
                <label>paket:</label>
                <input type="radio" name="paket">
            </div>

            <div class="form-group">
                <label>Kuota:</label>
                <input type="number" name="kuota">
            </div>

            <div class="form-group">
                <label>Tanggal Trip:</label>
                <input type="date" name="tanggal_trip">
            </div>

            <div class="form-group">
                <label>Upload Gambar Header:</label>
                <input type="file" name="gambar_trip" required>
            </div>

            <button type="submit" class="btn-primary">Tambah Trip</button>
        </form>

    </div>

    <?php
    // Tutup koneksi di bagian paling bawah
    $conn->close();
    ?>
</body>
</html>