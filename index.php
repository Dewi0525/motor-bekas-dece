<?php
session_start();
// Redirect to login if not authenticated
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

include('koneksi.php'); 
// Get total statistics
$total_motor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM motor"))['total'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi"))['total'];
$total_penjualan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi"))['total'];
$stok_tersedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) as total FROM motor"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Sistem Penjualan Motor Bekas</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon (inline SVG emoji) -->
    <link rel="icon" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect fill='%23fef3c7' width='100' height='100'/><text x='50' y='65' font-size='100' text-anchor='middle'>🏍️</text></svg>">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            color: #fff;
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
            padding: 20px 0;
            background: rgba(0, 0, 0, 0.5);
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 40px 30px 40px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            position: relative;
        }

        .title-section {
            text-align: center;
            max-width: 800px;
        }

        .header h1 {
            font-size: 2.5em;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .subtitle {
            margin: 10px 0 0 0;
            font-size: 1.1em;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
            letter-spacing: 1px;
        }

        .user-section {
            text-align: right;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px 25px;
            border-radius: 8px;
            backdrop-filter: blur(5px);
        }

        .user-info {
            margin-bottom: 8px;
        }

        .user-label {
            color: rgba(255, 255, 255, 0.8);
            margin-right: 8px;
        }

        .username {
            color: #4CAF50;
            font-weight: 600;
        }

        .logout-link {
            color: #fff;
            text-decoration: none;
            font-size: 0.9em;
            padding: 5px 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .logout-link:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2em;
            font-weight: bold;
            margin: 10px 0;
            color: #4CAF50;
        }

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .menu-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: white;
        }

        .menu-card:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-5px);
        }

        .menu-icon {
            font-size: 3em;
            margin-bottom: 15px;
        }

        .latest-transactions {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        th {
            background: rgba(0, 0, 0, 0.3);
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .menu-container {
                grid-template-columns: 1fr;
            }
        }
        /* Menu navigation */
        .fab-menu {
            position: absolute;
            top: 0;
            right: 40px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }

        .fab-button {
            width: 45px;
            height: 45px;
            border-radius: 8px;
            margin-top: 60px;
            background: #4CAF50;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            position: relative;
        }

        .fab-button:hover { 
            background: #45a049;
            box-shadow: 0 15px 15px rgba(0,0,0,0.3);
        }

        .fab-items {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
            margin-bottom: 8px;
            transform: translateY(0);
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: absolute;
            top: 100%;
            right: 0;
            background: rgba(0, 0, 0, 0.9);
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            min-width: 200px;
        }

        .fab-menu.open .fab-items {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .fab-menu.open .fab-button {
            transform: rotate(180deg);
            background: #45a049;
        }

        .fab-item {
            background: rgba(255,255,255,0.08);
            color: #fff;
            padding: 5px 3px;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            gap: 12px;
            align-items: center;
            font-weight: 500;
            width: 100%;
            justify-content: flex-start;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .fab-item:hover { 
            background: rgba(255,255,255,0.15);
            transform: translateX(-5px);
        }

        .fab-item:active {
            transform: translateX(0);
        }

        .fab-item::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 2px;
            background: #4CAF50;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
        }

        .fab-item:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        @media (max-width: 420px) {
            .fab-item { min-width: 130px; font-size: 14px; }
            .fab-button { width: 50px; height: 50px; font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="title-section">
                <h1>Sistem Penjualan Motor Bekas</h1>
                <p class="subtitle">Dashboard Manajemen Dece Collaction</p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="stats-container">
            <div class="stat-card">
                <h3>Total Motor</h3>
                <div class="stat-number"><?php echo $total_motor; ?></div>
                <p>Unit tersedia di katalog</p>
            </div>
            <div class="stat-card">
                <h3>Stok Tersedia</h3>
                <div class="stat-number"><?php echo $stok_tersedia; ?></div>
                <p>Unit siap jual</p>
            </div>
            <div class="stat-card">
                <h3>Total Transaksi</h3>
                <div class="stat-number"><?php echo $total_transaksi; ?></div>
                <p>Transaksi berhasil</p>
            </div>
            <div class="stat-card">
                <h3>Total Penjualan</h3>
                <div class="stat-number">Rp <?php echo number_format($total_penjualan, 0, ',', '.'); ?></div>
                <p>Nilai transaksi</p>
            </div>
        </div> 
        <div class="latest-transactions">
            <h3>Transaksi Terbaru</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Motor</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                </tr>
                <?php
                $latest = mysqli_query($conn, "SELECT t.*, m.merk, m.tipe 
                                             FROM transaksi t 
                                             JOIN motor m ON t.id_motor = m.id_motor 
                                             ORDER BY t.id_transaksi DESC LIMIT 5");
                if ($latest && mysqli_num_rows($latest) > 0) {
                    while ($row = mysqli_fetch_assoc($latest)) {
                        echo "<tr>
                            <td>{$row['id_transaksi']}</td>
                            <td>" . htmlspecialchars($row['merk']) . " " . htmlspecialchars($row['tipe']) . "</td>
                            <td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>
                            <td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align: center;'>Belum ada transaksi</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>

    <!-- FAB menu -->
    <div class="fab-menu" id="fabMenu">
        <div class="fab-items" id="fabItems">
            <?php if (!isset($_SESSION['user'])): ?>
                <a href="login.php" class="fab-item">🔑 Login Admin</a>
            <?php else: ?>
                <a href="inputdata.php" class="fab-item">📝 Input Data</a>
                <a href="transaksi.php" class="fab-item">💰 Transaksi</a>
                <a href="laporan.php" class="fab-item">📊 Laporan</a>
                <a href="logout.php" class="fab-item">🚪 Logout</a>
                <div class="user-info">
                    <span class="user-label">Anda login sebagai:</span>
                    <strong class="username"><?php echo htmlspecialchars(isset($_SESSION['user']) ? $_SESSION['user'] : ''); ?></strong>
            </div>
            <?php endif; ?>
        </div>
        <button class="fab-button" id="fabToggle" aria-label="Menu">☰</button>
    </div>

    <script>
        (function(){
            const fab = document.getElementById('fabMenu');
            const toggle = document.getElementById('fabToggle');
            let isOpen = false;

            function toggleMenu(open = !isOpen) {
                isOpen = open;
                if (isOpen) {
                    fab.classList.add('open');
                } else {
                    fab.classList.remove('open');
                }
            }

            toggle.addEventListener('click', function(e){
                e.stopPropagation();
                toggleMenu();
            });

            // Close when clicking outside
            document.addEventListener('click', function(e){
                if (!fab.contains(e.target)) {
                    toggleMenu(false);
                }
            });

            // Close on Escape
            document.addEventListener('keydown', function(e){
                if (e.key === 'Escape') {
                    toggleMenu(false);
                }
            });

            // Add hover intent
            let hoverTimeout;
            fab.addEventListener('mouseenter', function() {
                clearTimeout(hoverTimeout);
                toggleMenu(true);
            });

            fab.addEventListener('mouseleave', function() {
                hoverTimeout = setTimeout(() => toggleMenu(false), 300);
            });
        })();
    </script>
</body>
</html>