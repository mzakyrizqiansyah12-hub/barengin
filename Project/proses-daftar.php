<?php
// --- BLOK LOGIKA ---
$pesan_judul = "";
$pesan_isi = "";
$berhasil = false;
$upload_sukses = false; // Definisikan di luar

// --- 1. Konfigurasi Database ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barengin.trip";

// --- 2. Membuat Koneksi ---
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    $pesan_judul = "Error Koneksi Database!";
    $pesan_isi = "Gagal terhubung ke database: " . $conn->connect_error;
    $berhasil = false;

} else {
    
    // --- 3. Mengambil Data Teks dari Formulir ---
    $nama = $_POST['nama'];
    $ttl = $_POST['ttl'];
    $alamat = $_POST['alamat'];
    $riwayat = $_POST['riwayat'];
    $sosmed = $_POST['sosmed'];
    $nomor_telepon = $_POST['nomor_telepon']; // Tambahan
    $mepo = $_POST['mepo'];                   // Tambahan
    $paket = $_POST['paket'];                 // Tambahan

    // --- 3B. PROSES UPLOAD FILE (BAGIAN BARU) ---
    $nama_file_baru = ""; // Variabel untuk menyimpan nama file di DB

   // ... di dalam 'proses-daftar.php' setelah 'if (isset($_FILES['bukti_bayar']) ...)'

if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] == 0) {
    
    // --- VALIDASI MIME TYPE DIMULAI ---
    
    // 1. Ambil lokasi file sementara
    $file_tmp_name = $_FILES['bukti_bayar']['tmp_name'];
    
    // 2. Buat "pemeriksa" MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    
    // 3. Periksa file dan dapatkan tipe MIME-nya
    $mime_type = finfo_file($finfo, $file_tmp_name);
    
    // 4. Tutup pemeriksa
    finfo_close($finfo);
    
    // 5. Tentukan daftar MIME yang "diizinkan"
    $allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif'];
    
    // 6. Lakukan validasi!
    if (in_array($mime_type, $allowed_mime_types)) {
        // --- MIME AMAN, LANJUTKAN PROSES UPLOAD ANDA ---
        
        $target_dir = "uploads/";
        $file_info = pathinfo($_FILES['bukti_bayar']['name']);
        $file_extension = $file_info['extension'];
        
        // ... (sisa kode Anda untuk 'uniqid', 'move_uploaded_file', dll.) ...
        $nama_file_baru = 'bukti_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $nama_file_baru;
        
        if (move_uploaded_file($file_tmp_name, $target_file)) {
            $upload_sukses = true;
        } else {
            // Gagal pindah
            $pesan_judul = "Upload Gagal!";
            $pesan_isi = "Terjadi kesalahan saat memindahkan file.";
            $berhasil = false;
            $upload_sukses = false;
        }
        
    } else {
        // --- MIME TIDAK AMAN, TOLAK FILE ---
        $pesan_judul = "File Ditolak!";
        $pesan_isi = "Jenis file tidak diizinkan. Harap upload file gambar (JPG, PNG, atau GIF). Tipe file terdeteksi: " . htmlspecialchars($mime_type);
        $berhasil = false;
        $upload_sukses = false;
    }
    // --- VALIDASI MIME TYPE SELESAI ---

} else {
    // Tidak ada file atau ada error upload
    $pesan_judul = "File Error!";
    // ... (sisa kode error Anda) ...
    $upload_sukses = false;
}

// Hanya jalankan SQL jika upload sukses
if ($upload_sukses) {
    // ... (sisa kode SQL Anda) ...
}
       

    // Hanya jalankan SQL jika upload file SUKSES
    if ($upload_sukses) {

        // --- 4. Menyiapkan Perintah SQL (DIPERBARUI UNTUK 9 KOLOM) ---
        // Sesuaikan nama kolom agar 100% sama dengan di database
        $sql = "INSERT INTO pendaftaran (
                    Nama, `Tempat Tanggal Lahir`, Alamat, `Riwayat Penyakit`, 
                    `Sosial Media`, `Nomor telepon`, Mepo, Paket, `Bukti DP`
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"; // 9 placeholder
        
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            $pesan_judul = "Error SQL!";
            $pesan_isi = "Gagal menyiapkan statement: " . $conn->error;
            $berhasil = false;
        } else {
            // "sssssisss"
            // s = string (Nama)
            // s = string (ttl)
            // s = string (alamat)
            // s = string (riwayat)
            // s = string (sosmed)
            // i = integer (Nomor telepon) - Sesuai DB Anda
            // s = string (mepo)
            // s = string (paket)
            // s = string (nama_file_baru / Bukti DP)
            $stmt->bind_param("sssssisss", 
                $nama, $ttl, $alamat, $riwayat, $sosmed, 
                $nomor_telepon, $mepo, $paket, $nama_file_baru
            );

            // --- 5. Eksekusi Perintah SQL ---
            if ($stmt->execute()) {
                // ... (sisa kode sukses/gagal Anda sudah benar) ...
                $pesan_judul = "Pendaftaran Berhasil!";
                $pesan_isi = "Terima kasih, " . htmlspecialchars($nama) . ". Data Anda sudah kami simpan.";
                $berhasil = true;
            } else {
                $pesan_judul = "Pendaftaran Gagal!";
                $pesan_isi = "Terjadi kesalahan: " . $stmt->error;
                $berhasil = false;
            }

            // --- 6. Tutup Statement ---
            $stmt->close();
        }
    } // Akhir dari 'if ($upload_sukses)'
    
    // --- 7. Tutup Koneksi ---
    $conn->close();
}
// --- AKHIR BLOK LOGIKA ---
?>

<!DOCTYPE html>
<html lang="id">
</html>