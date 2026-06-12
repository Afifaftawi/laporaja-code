<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$data = mysqli_query($conn, "SELECT * FROM pengaduan WHERE user_id='$user_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - LaporAja</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        h2 { color: #333; margin: 0; }
        .btn-tambah { background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; transition: 0.3s; }
        .btn-tambah:hover { background: #764ba2; }
        .btn-logout { color: #ff4757; text-decoration: none; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #667eea; color: white; padding: 15px; text-align: left; }
        td { padding: 12px 15px; border-bottom: 1px solid #eee; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .menunggu { background: #ffeaa7; color: #d6a000; }
        .proses { background: #81ecec; color: #00b894; }
        .selesai { background: #55efc4; color: #006266; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h2>Dashboard Laporan</h2>
                <small>Halo, <strong><?= $_SESSION['user']['nama'] ?></strong></small>
            </div>
            <div>
                <a href="index.php" class="btn-tambah">+ Buat Laporan</a>
                <a href="logout.php" class="btn-logout" style="margin-left:15px;">Logout</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Laporan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($d = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['judul'] ?></td>
                    <td>
                        <span class="badge <?= $d['status'] ?>"><?= $d['status'] ?></span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
