<?php include ('koneksi.php'); 
// Calculate summary statistics
$total_penjualan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi"))['total'];
$total_unit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM transaksi"))['total'];
$rata_rata = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(total) as rata FROM transaksi"))['rata'];
$transaksi_tertinggi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MAX(total) as max FROM transaksi"))['max'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <!-- Favicon (inline SVG emoji) -->
    <link rel="icon" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect fill='%23fef3c7' width='100' height='100'/><text x='50' y='65' font-size='95' text-anchor='middle'>📊</text></svg>">

    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('motor.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            color: #fff;
            min-height: 100vh;
            opacity: 0;
            animation: cinematicFadeIn 2s ease-in-out forwards;
        }

        @keyframes cinematicFadeIn {
            0% { opacity: 0; transform: scale(0.95); }
            50% { opacity: 0.5; transform: scale(1.02); }
            100% { opacity: 1; transform: scale(1); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            padding: 30px 0;
            background: rgba(0, 0, 0, 0.6);
            margin-bottom: 30px;
            border-bottom: 3px solid #4a90e2;
        }

        .header h2 {
            margin: 0;
            font-size: 2.2em;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            color: #4a90e2;
        }

        .nav-links {
            margin: 15px 0;
            text-align: center;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            padding: 8px 20px;
            border-radius: 20px;
            background: rgba(74, 144, 226, 0.3);
            transition: all 0.3s ease;
            display: inline-block;
        }

        .nav-links a:hover {
            background: rgba(74, 144, 226, 0.5);
            transform: translateY(-2px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s ease;
            border: 1px solid rgba(74, 144, 226, 0.3);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .stat-value {
            font-size: 1.8em;
            font-weight: bold;
            color: #4a90e2;
            margin: 10px 0;
        }

        .stat-label {
            color: #ffffff;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
        }

        th {
            background: rgba(74, 144, 226, 0.3);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        tr:hover {
            background: rgba(74, 144, 226, 0.1);
        }

        .table-container {
            background: rgba(0, 0, 0, 0.4);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .table-title {
            color: #4a90e2;
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.5em;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Penjualan Sepeda Motor Bekas</h2>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="inputdata.php">Input Data</a>
            <a href="transaksi.php">Transaksi</a>
        </div>
    </div>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Penjualan</div>
                <div class="stat-value">Rp <?php echo number_format($total_penjualan, 0, ',', '.'); ?></div>
                <div class="stat-desc">Total nilai transaksi</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Unit Terjual</div>
                <div class="stat-value"><?php echo number_format($total_unit); ?></div>
                <div class="stat-desc">Total unit motor</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Rata-rata Transaksi</div>
                <div class="stat-value">Rp <?php echo number_format($rata_rata, 0, ',', '.'); ?></div>
                <div class="stat-desc">Nilai rata-rata per transaksi</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Transaksi Tertinggi</div>
                <div class="stat-value">Rp <?php echo number_format($transaksi_tertinggi, 0, ',', '.'); ?></div>
                <div class="stat-desc">Nilai transaksi tertinggi</div>
            </div>
        </div>

        <div class="table-container">
            <h3 class="table-title">Riwayat Penjualan Lengkap</h3>
            <table>
                <tr>
                    <th>No</th>
                    <th>Merk</th>
                    <th>Tipe</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                </tr>
        <?php
        $sql = "SELECT t.*, m.merk, m.tipe FROM transaksi t 
                JOIN motor m ON t.id_motor = m.id_motor 
                ORDER BY t.id_transaksi DESC";
        
        if ($result = mysqli_query($conn, $sql)) {
            $no = 1;
            $grand_total = 0;
            
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>" . $no++ . "</td>
                    <td>{$row['merk']}</td> 
                    <td>{$row['tipe']}</td>
                    <td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>
                    <td>{$row['jumlah']}</td>
                    <td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
                </tr>";
                $grand_total += $row['total'];
                }
                
                echo "<tr class='total-row' style='background: rgba(74, 144, 226, 0.2); font-weight: bold;'>
                    <td colspan='5' style='text-align: right;'>Total Penjualan:</td>
                    <td>Rp " . number_format($grand_total, 0, ',', '.') . "</td>
                </tr>";
            } else {
                echo "<tr><td colspan='6' style='text-align: center;'>Belum ada data transaksi</td></tr>";
            }
        } else {
            echo "<tr><td colspan='6' style='text-align: center;'>Error: " . mysqli_error($conn) . "</td></tr>";
        }
        ?>
            </table>
        </div>
    </div>
</body>
</html>