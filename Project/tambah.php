<?php
// 1. Koneksi ke Database (copy dari file lain)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barengin.trip";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. Ambil Data dari $_POST
$nama_gunung = $_POST['nama_gunung'];
$deskripsi = $_POST['deskripsi'];
$harga = $_POST['harga'];
$kuota = $_POST['kuota'];
$tanggal = $_POST['tanggal_trip'];

// 3. Proses Upload Gambar (WAJIB DENGAN VALIDASI MIME)
$nama_file_baru = "";
if (isset($_FILES['gambar_trip']) && $_FILES['gambar_trip']['error'] == 0) {
    
    // VALIDASI MIME (wajib!)
    $file_tmp_name = $_FILES['gambar_trip']['tmp_name'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file_tmp_name);
    finfo_close($finfo);
    
    // Daftar MIME yang lebih lengkap dan aman
$allowed_mime_types = [
    'image/jpeg', // Untuk file .jpg dan .jpeg
    'image/png',  // Untuk file .png
    'image/gif'   // Untuk file .gif
];

    if (in_array($mime_type, $allowed_mime_types)) {
        // Lolos validasi, proses file
        $target_dir = "uploads/gambar_trip/"; // Pastikan folder ini ada!
        $file_info = pathinfo($_FILES['gambar_trip']['name']);
        $file_extension = $file_info['extension'];
        
        $nama_file_baru = 'trip_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $nama_file_baru;
        
        move_uploaded_file($file_tmp_name, $target_file);
        
    } else {
        die("Tipe file tidak diizinkan. Harap upload JPG atau PNG.");
    }
} else {
    die("Error upload gambar.");
}

// 4. Masukkan ke Database (Pakai Prepared Statements!)
$sql = "INSERT INTO trips (nama_gunung, deskripsi, harga, kuota, gambar_url, tanggal_trip) 
        VALUES (?, ?, ?, ?, ?, ?)";
        
$stmt = $conn->prepare($sql);
// 'ssiiss' = string, string, integer, integer, string, string
$stmt->bind_param("ssiiss", 
    $nama_gunung, $deskripsi, $harga, $kuota, $nama_file_baru, $tanggal
);

if ($stmt->execute()) {
    echo "Trip baru berhasil ditambahkan.";
    // Arahkan kembali ke halaman admin
    header("Location: adminpanel.php");
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>