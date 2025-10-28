<div class="container">
    <h2 class="section-title">Formulir Pendaftaran</h2>
    
    <form action="proses-daftar.php" method="POST" class="form-pendaftaran" enctype="multipart/form-data">
        
        <div class="form-group">
            <label for="nama">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" required>
        </div>
        
        <div class="form-group">
            <label for="ttl">Tempat Tanggal Lahir:</label>
            <input type="date" id="ttl" name="ttl" required>
        </div>
        
        <div class="form-group">
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="4" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="riwayat">Riwayat Penyakit (jika ada):</label>
            <input type="text" id="riwayat" name="riwayat">
        </div>

        <div class="form-group">
            <label for="sosmed">Sosial Media (Instagram):</label>
            <input type="text" id="sosmed" name="sosmed">
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor telpon/whats app:</label>
            <input type="text" id="nomor_telepon" name="nomor_telepon">
        </div>

        <div class="form-group">
            <label for="paket">Paket:</label>
            <input type="radio" id="paket" name="paket" placeholder="barengin lengkap">
        </div>

        <div class="form-group">
             <label for="mepo">Meeting poin (MEPO):</label>
            <input type="text" id="mepo" name="mepo">
        </div>

        <div class="form-group">
            <label for="bukti">Bukti Pembayaran (Foto)</label>
            <input type="file" id="bukti" name="bukti_bayar" accept="image/*" required>
            
            </div>

        <div class="form-group">
            <button type="submit" class="btn-primary">Daftar Sekarang</button>
        </div>
    
    </form> </div>