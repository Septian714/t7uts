<?php
$error_message = null; 
$is_valid_submission = false;

// Blok ini dijalankan jika form disubmit
if (isset($_POST['submit'])) {
    if (isset($_POST['umur'])) {
        $umur = (int)$_POST['umur']; 

        // 3. Validasi Umur (Syarat 4)
        if ($umur < 10) {
            // KONDISI GAGAL: Umur di bawah 10
            $error_message = "Umur harus minimal 10 tahun!"; 
        } else {
            // KONDISI SUKSES: Data valid
            $is_valid_submission = true;
            
            // Ambil dan bersihkan data
            $nama_depan = htmlspecialchars($_POST['nama_depan']);
            $nama_belakang = htmlspecialchars($_POST['nama_belakang']);
            $asal_kota = htmlspecialchars($_POST['asal_kota']);
            $nama_lengkap = strtoupper($nama_depan . " " . $nama_belakang);
        }
    } else {
        $error_message = "Harap isi semua kolom formulir.";
    }
}
?>
<html>
    <head>
        <title>::Data Registrasi::</title>
        <style type="text/css">
            /* ... (CSS ASLI, TIDAK DIUBAH) ... */
            body{
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background-size: cover;
                background-image: url("https://cdn.arstechnica.net/wp-content/uploads/2023/06/bliss-update-1440x960.jpg");
                font-family: Arial, Helvetica, sans-serif;
                margin: 0;
                padding: 20px;
            }
            .container{
                background-color: white;
                border: 3px solid grey;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                max-width: 600px;
                width: 100%;
            }
            h1{
                text-align: center;
                color: #333;
                margin-bottom: 30px;
                font-size: 28px;
            }
            .success-message{
                background-color: #d4edda;
                color: #155724;
                padding: 15px;
                margin-bottom: 20px;
                border: 1px solid #c3e6cb;
                border-radius: 5px;
                text-align: center;
                font-weight: bold;
            }
            /* STYLING BARU UNTUK PESAN ERROR KHUSUS UMUR */
            .error-box{
                background-color: #f8d7da; 
                color: #721c24; 
                padding: 15px;
                margin-bottom: 20px;
                border: 1px solid #f5c6cb;
                border-radius: 5px;
                text-align: center;
                font-weight: bold;
            }
            .error-box h3{
                margin-top: 0;
                margin-bottom: 10px;
                font-size: 24px;
                color: #dc3545;
            }
            .error-box p{
                margin: 0;
            }
            table{
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            th, td{
                padding: 12px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }
            th{
                background-color: #f8f9fa;
                font-weight: bold;
                color: #333;
                width: 25%; 
            }
            td{
                color: #666;
            }
            .back-button{
                text-align: center;
                margin-top: 20px;
            }
            .back-button a{
                background-color: #007bff;
                color: white;
                padding: 12px 24px;
                text-decoration: none;
                border: none;
                border-radius: 5px;
                display: inline-block;
                transition: background-color 0.3s;
                cursor: pointer;
            }
            .back-button a:hover{
                background-color: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Data Registrasi User</h1>
            
            <?php 
            // ----------------------------------------------------
            // KONDISI 1: SUKSES (Umur >= 10)
            // ----------------------------------------------------
            if ($is_valid_submission): 
            ?>
                <div class="success-message">
                    Registrasi Berhasil!
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Umur</th>
                            <th>Asal Kota</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // LOOOPING SESUAI NILAI UMUR (PERUBAHAN UTAMA)
                        for ($i = 1; $i <= $umur; $i++): // MENGGUNAKAN $umur SEBAGAI BATAS ATAS
                            
                            // SYARAT 3: HANYA ANGKA GANJIL, DAN SKIP 7 & 13
                            if ($i % 2 !== 0 && $i != 7 && $i != 13):
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $nama_lengkap; ?></td>
                            <td><?php echo $umur; ?> tahun</td>
                            <td><?php echo $asal_kota; ?></td>
                        </tr>
                        <?php 
                            endif; 
                        endfor; 
                        ?>
                    </tbody>
                </table>
                
                <div class="back-button">
                    <a href="index.html">Kembali ke Form Registrasi</a>
                </div>
                
            <?php 
            // ----------------------------------------------------
            // KONDISI 2: GAGAL (Umur < 10)
            // ----------------------------------------------------
            elseif ($error_message): 
            ?>
                <div class="error-box">
                    <h3>❌ Error!</h3>
                    <p><?php echo $error_message; ?></p>
                </div>
                
                <div class="back-button">
                    <a href="index.html">Kembali ke Form Registrasi</a>
                </div>
                
            <?php 
            // ----------------------------------------------------
            // KONDISI 3: Belum Ada Data (Akses Langsung)
            // ----------------------------------------------------
            else: 
            ?>
                <div style="text-align: center; color: #dc3545; padding: 20px;">
                    <h3>Error: Data tidak ditemukan</h3>
                    <p>Silakan isi form registrasi terlebih dahulu.</p>
                    <div class="back-button">
                        <a href="index.html">Kembali ke Form Registrasi</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </body>
</html>