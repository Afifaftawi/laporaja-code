<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['kirim'])){
    $user_id = $_SESSION['user']['id'];
    $judul   = $_POST['judul'];
    $isi     = $_POST['isi'];
    $lokasi  = $_POST['lokasi'];
    $tanggal_laporan = $_POST['tanggal_laporan'];

    $namaFile = $_FILES['bukti']['name'];
    $tmpFile  = $_FILES['bukti']['tmp_name'];

    // Membuat folder upload jika belum ada
    if (!is_dir('upload')) {
        mkdir('upload', 0777, true);
    }

    move_uploaded_file($tmpFile, "upload/".$namaFile);

    $query = mysqli_query($conn, "INSERT INTO pengaduan (user_id, judul, isi, lokasi, status, tanggal, tanggal_laporan, bukti) VALUES ('$user_id', '$judul', '$isi', '$lokasi', 'menunggu', NOW(), '$tanggal_laporan', '$namaFile')");

    if($query){
        echo "<script>alert('Laporan berhasil dikirim!'); window.location='dashboard.php';</script>";
        exit;
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Pengaduan - LaporAja</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h2 { color: #333; text-align: center; margin-bottom: 10px; }
        p.desc { text-align: center; color: #666; font-size: 14px; margin-bottom: 25px; }
        
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; font-size: 14px; }
        input[type="text"], input[type="date"], textarea, input[type="file"] {
            width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; outline: none; transition: 0.3s;
        }
        input:focus, textarea:focus { border-color: #667eea; box-shadow: 0 0 8px rgba(102,126,234,0.3); }
        textarea { height: 100px; resize: vertical; }
        
        .btn-group { display: flex; gap: 10px; }
        button { flex: 2; padding: 12px; background: #667eea; border: none; color: white; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s; }
        button:hover { background: #764ba2; transform: translateY(-2px); }
        .btn-back { flex: 1; padding: 12px; background: #eee; border: none; color: #333; border-radius: 8px; text-align: center; text-decoration: none; font-size: 16px; transition: 0.3s; }
        .btn-back:hover { background: #ddd; }
        
        .file-info { font-size: 12px; color: #888; margin-top: -15px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Buat Pengaduan</h2>
        <p class="desc">Sampaikan keluhan Anda dengan jujur dan jelas.</p>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Judul Laporan</label>
            <input type="text" name="judul" placeholder="Contoh: Lampu Jalan Mati" required>
            
            <label>Isi Laporan</label>
            <textarea name="isi" placeholder="Jelaskan detail kejadian..." required></textarea>
            
            <label>Lokasi Kejadian</label>
            <input type="text" name="lokasi" placeholder="Nama jalan / Komplek" required>
            
            <label>Tanggal Kejadian</label>
            <input type="date" name="tanggal_laporan" required>
            
            <label>Bukti Foto</label>
            <input type="file" name="bukti" accept="image/*" required>
            <p class="file-info">* Format gambar (JPG, PNG, JPEG)</p>
            
            <div class="btn-group">
                <a href="dashboard.php" class="btn-back">Batal</a>
                <button type="submit" name="kirim">Kirim Laporan</button>
            </div>
        </form>
    </div>
</body>
</html>
