<?php
// 1. Ambil ID dari URL
// Pastikan ID-nya angka untuk keamanan dasar
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $trip_id = $_GET['id'];
    
    // 2. Koneksi ke Database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "barengin.trip";
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }
    
    // --- PERBAIKAN: HAPUS FILE GAMBAR ---
    // 1. Ambil nama file gambar SEBELUM menghapus data
    $sql_select = "SELECT gambar_url FROM trips WHERE id = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $trip_id);
    
    if ($stmt_select->execute()) {
        $result = $stmt_select->get_result();
        if ($result->num_rows == 1) {
            $trip = $result->fetch_assoc();
            $gambar_url = $trip['gambar_url'];
            
            // Tentukan path file
            $file_path = "uploads/gambar_trip/" . $gambar_url;
            
            // Hapus file jika ada
            if (!empty($gambar_url) && file_exists($file_path)) {
                unlink($file_path); // Perintah untuk menghapus file
            }
        }
    }
    $stmt_select->close();
    // --- AKHIR PERBAIKAN ---

    // 3. Hapus dari Database (Pakai Prepared Statements!)
    $sql = "DELETE FROM trips WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $trip_id); // 'i' for integer
    
    // Eksekusi penghapusan
    $stmt->execute();
    
    // --- PERBAIKAN: Hapus 'echo' ---
    // if ($stmt->execute()) {
    //     echo "Trip berhasil dihapus.";  <-- HAPUS INI
    // } else {
    //     echo "Error: " . $stmt->error; <-- HAPUS INI
    // }
    
    $stmt->close();
    $conn->close();
    
    // 4. Kembalikan ke halaman admin
    // Pastikan nama file-nya benar ('adminpanel.php')
    header("Location: adminpanel.php");
    exit; // Wajib tambahkan 'exit' setelah header location
    
} else {
    die("ID tidak valid.");
}
?>