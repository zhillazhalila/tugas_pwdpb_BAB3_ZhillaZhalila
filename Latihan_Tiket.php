<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$edit = null;

// ================= HAPUS =================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Menggunakan prepared statement untuk keamanan
    $stmt = mysqli_prepare($conn, "DELETE FROM tiket WHERE id=?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// ================= EDIT =================
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM tiket WHERE id=?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $edit = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }
}

// ================= SIMPAN =================
if (isset($_POST['simpan'])) {
    $id     = $_POST['id'] ?? '';
    $nama   = htmlspecialchars($_POST['nama']);
    $kode   = $_POST['kode'];
    $kelas  = $_POST['kelas'];
    $jumlah = (int)$_POST['jumlah'];

    // Validasi data
    if (empty($nama) || empty($kode) || empty($kelas)) {
        $error = "Semua field harus diisi!";
    } else {
        if ($kode == "GRD") {
            $pesawat = "Garuda Indonesia";
            $harga = ($kelas=="Eksekutif") ? 1500000 : (($kelas=="Bisnis") ? 900000 : 500000);
        } elseif ($kode == "MPT") {
            $pesawat = "Merpati Airlines";
            $harga = ($kelas=="Eksekutif") ? 1200000 : (($kelas=="Bisnis") ? 800000 : 400000);
        } else {
            $pesawat = "Batavia Air";
            $harga = ($kelas=="Eksekutif") ? 1000000 : (($kelas=="Bisnis") ? 700000 : 300000);
        }

        $total = $harga * $jumlah;

        if ($id != "") {
            // UPDATE
            $stmt = mysqli_prepare($conn, "UPDATE tiket SET nama=?, kode=?, pesawat=?, kelas=?, jumlah=?, total=? WHERE id=?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssiii", $nama, $kode, $pesawat, $kelas, $jumlah, $total, $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            // INSERT - Perbaikan: 6 parameter sesuai dengan 6 kolom
            $stmt = mysqli_prepare($conn, "INSERT INTO tiket (nama, kode, pesawat, kelas, jumlah, total) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssii", $nama, $kode, $pesawat, $kelas, $jumlah, $total);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }

        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}

// ================= TOTAL LAPORAN =================
$totalSemua = 0;
$totalTiket = 0;

$result = mysqli_query($conn, "SELECT SUM(total) as total FROM tiket");
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $totalSemua = $row['total'] ?? 0;
}

$result2 = mysqli_query($conn, "SELECT COUNT(*) as count FROM tiket");
if ($result2 && mysqli_num_rows($result2) > 0) {
    $row2 = mysqli_fetch_assoc($result2);
    $totalTiket = $row2['count'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AirTicket Pro - Manajemen Tiket</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        /* Navbar */
        .navbar {
            max-width: 1400px;
            margin: 0 auto 30px auto;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo i {
            background: none;
            -webkit-text-fill-color: #667eea;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-name {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            color: #333;
        }

        .logout-btn {
            background: linear-gradient(135deg, #f56565, #ed64a6);
            color: white;
            padding: 8px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
        }

        /* Container Utama */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 30px;
        }

        /* Card Style */
        .card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 70px rgba(0,0,0,0.2);
        }

        .card h3 {
            font-size: 24px;
            margin-bottom: 25px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid #667eea;
            padding-left: 15px;
        }

        /* Form Style */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .form-group label i {
            margin-right: 8px;
            color: #667eea;
        }

        input, select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        .radio-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .radio-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 8px 16px;
            border-radius: 10px;
            background: #f5f5f5;
            transition: all 0.3s;
        }

        .radio-group label:hover {
            background: #e8e8e8;
        }

        .radio-group input[type="radio"] {
            width: auto;
            cursor: pointer;
        }

        /* Button */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102,126,234,0.3);
        }

        /* Search */
        .search-wrapper {
            margin-bottom: 20px;
            position: relative;
        }

        .search-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .search-wrapper input {
            padding-left: 45px;
        }

        /* Table */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            font-weight: 600;
            font-size: 14px;
        }

        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }

        tr:hover {
            background: #f8f9ff;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .btn-edit, .btn-delete {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
        }

        .btn-edit {
            background: #48bb78;
            color: white;
        }

        .btn-edit:hover {
            background: #38a169;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #f56565;
            color: white;
        }

        .btn-delete:hover {
            background: #e53e3e;
            transform: translateY(-2px);
        }

        /* Alert */
        .alert {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-error {
            background: #fed7d7;
            color: #c53030;
            border-left: 4px solid #c53030;
        }

        .alert-error i {
            font-size: 20px;
        }

        /* Laporan */
        .laporan {
            grid-column: span 2;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 25px;
            border-radius: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .stat-item {
            flex: 1;
            text-align: center;
            padding: 15px;
            background: rgba(255,255,255,0.2);
            border-radius: 16px;
            backdrop-filter: blur(10px);
        }

        .stat-item i {
            font-size: 32px;
            margin-bottom: 10px;
            display: block;
        }

        .stat-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .main-container {
                grid-template-columns: 1fr;
            }
            
            .laporan {
                grid-column: span 1;
            }
            
            body {
                padding: 20px;
            }
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 15px;
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div class="logo">
        <i class="fas fa-plane-departure"></i>
        <span>AirTicket Pro</span>
    </div>
    <div class="user-info">
        <div class="user-name">
            <i class="fas fa-user-circle"></i>
            <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
        </div>
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>
</div>

<div class="main-container">
    <!-- Form Card -->
    <div class="card">
        <h3>
            <i class="fas fa-ticket-alt"></i>
            <?= isset($edit) ? 'Edit Tiket' : 'Beli Tiket Baru' ?>
        </h3>
        
        <?php if (isset($error)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= $error ?></span>
        </div>
        <?php endif; ?>
        
        <form method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($edit['id'] ?? '') ?>">
            
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nama Penumpang</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" 
                       value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-plane"></i> Maskapai</label>
                <select name="kode">
                    <option value="GRD" <?= (isset($edit['kode']) && $edit['kode']=="GRD")?"selected":"" ?>>
                        ✈️ Garuda Indonesia
                    </option>
                    <option value="MPT" <?= (isset($edit['kode']) && $edit['kode']=="MPT")?"selected":"" ?>>
                        ✈️ Merpati Airlines
                    </option>
                    <option value="BTV" <?= (isset($edit['kode']) && $edit['kode']=="BTV")?"selected":"" ?>>
                        ✈️ Batavia Air
                    </option>
                </select>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-chair"></i> Kelas Penerbangan</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="kelas" value="Eksekutif" 
                               <?= (isset($edit['kelas']) && $edit['kelas']=="Eksekutif")?"checked":"" ?>> 
                        <i class="fas fa-crown" style="color: #fbbf24;"></i> Eksekutif
                    </label>
                    <label>
                        <input type="radio" name="kelas" value="Bisnis" 
                               <?= (isset($edit['kelas']) && $edit['kelas']=="Bisnis")?"checked":"" ?>> 
                        <i class="fas fa-briefcase"></i> Bisnis
                    </label>
                    <label>
                        <input type="radio" name="kelas" value="Ekonomi" 
                               <?= (isset($edit['kelas']) && $edit['kelas']=="Ekonomi")?"checked":"" ?>> 
                        <i class="fas fa-users"></i> Ekonomi
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-users"></i> Jumlah Tiket</label>
                <select name="jumlah">
                    <?php for($i=1;$i<=10;$i++): ?>
                    <option value="<?= $i ?>" <?= (isset($edit['jumlah']) && $edit['jumlah']==$i)?"selected":"" ?>>
                        <?= $i ?> Tiket
                    </option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <button type="submit" name="simpan" class="btn-submit">
                <i class="fas <?= isset($edit) ? 'fa-save' : 'fa-shopping-cart' ?>"></i>
                <?= isset($edit) ? 'Update Tiket' : 'Beli Tiket' ?>
            </button>
        </form>
    </div>
    
    <!-- Table Card -->
    <div class="card">
        <h3>
            <i class="fas fa-list"></i>
            Daftar Tiket
        </h3>
        
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" id="search" placeholder="Cari nama penumpang...">
        </div>
        
        <div class="table-wrapper">
            <table id="tabel">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Pesawat</th>
                        <th>Kelas</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = mysqli_query($conn, "SELECT * FROM tiket ORDER BY id DESC");
                    if($data && mysqli_num_rows($data) > 0){
                        while($d = mysqli_fetch_assoc($data)){
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($d['nama']) ?></td>
                        <td><?= htmlspecialchars($d['pesawat']) ?></td>
                        <td><?= htmlspecialchars($d['kelas']) ?></td>
                        <td>Rp <?= number_format($d['total'], 0, ',', '.') ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="?edit=<?= $d['id'] ?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Yakin ingin menghapus tiket ini?')" class="btn-delete">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Belum ada data tiket</p>
                                <p style="font-size: 12px;">Silakan beli tiket di form samping</p>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Laporan -->
    <div class="laporan">
        <div class="stat-item">
            <i class="fas fa-chart-line"></i>
            <div class="stat-label">Total Pemasukan</div>
            <div class="stat-value">Rp <?= number_format($totalSemua, 0, ',', '.') ?></div>
        </div>
        <div class="stat-item">
            <i class="fas fa-ticket-alt"></i>
            <div class="stat-label">Total Tiket Terjual</div>
            <div class="stat-value"><?= $totalTiket ?></div>
        </div>
        <div class="stat-item">
            <i class="fas fa-chart-bar"></i>
            <div class="stat-label">Rata-rata per Tiket</div>
            <div class="stat-value">Rp <?= number_format(($totalSemua > 0 ? $totalSemua / $totalTiket : 0), 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<script>
    // Pastikan DOM sudah load
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById("search");
        if (searchInput) {
            searchInput.addEventListener("keyup", function() {
                let val = this.value.toLowerCase();
                let rows = document.querySelectorAll("#tabel tbody tr");
                
                rows.forEach(row => {
                    let text = row.innerText.toLowerCase();
                    row.style.display = text.includes(val) ? "" : "none";
                });
            });
        }
    });
</script>

</body>
</html>