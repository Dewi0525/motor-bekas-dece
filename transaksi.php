<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Penjualan</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon (inline SVG emoji) -->
    <link rel="icon" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect fill='%23fef3c7' width='100' height='100'/><text x='50' y='65' font-size='100' text-anchor='middle'>💰</text></svg>">

<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                    url('motor bekas.jpg');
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
        padding: 40px 0;
        background: rgba(0, 0, 0, 0.5);
        margin-bottom: 30px;
        backdrop-filter: blur(10px);
    }

    .header h2 {
        margin: 0;
        font-size: 2.5em;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        color: #2196F3;
    }

    .nav-links {
        margin: 20px 0;
        text-align: center;
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .nav-links a {
        color: #fff;
        text-decoration: none;
        padding: 12px 25px;
        border-radius: 25px;
        background: rgba(33, 150, 243, 0.2);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        display: inline-block;
        border: 1px solid rgba(33, 150, 243, 0.3);
    }

    .nav-links a:hover {
        background: rgba(33, 150, 243, 0.4);
        transform: translateY(-3px);
        box-shadow: 0 4px 8px rgba(33, 150, 243, 0.3);
    }

    .transaction-form {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(33, 150, 243, 0.3);
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #2196F3;
        font-weight: 500;
    }

    select, input[type="number"] {
        width: 100%;
        padding: 12px;
        border: 1px solid rgba(33, 150, 243, 0.3);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    select {
        cursor: pointer;
    }

    select:focus, input[type="number"]:focus {
        outline: none;
        border-color: #2196F3;
        background: rgba(255, 255, 255, 0.15);
    }

    select option {
        background: #2c2c2c;
        color: #fff;
    }

    input[type="submit"] {
        background: #2196F3;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: all 0.3s ease;
        display: block;
        width: 100%;
        margin-top: 20px;
    }

    input[type="submit"]:hover {
        background: #1976D2;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(33, 150, 243, 0.3);
    }

    .message {
        padding: 15px;
        margin: 20px 0;
        border-radius: 8px;
        text-align: center;
    }

    .success {
        background: rgba(76, 175, 80, 0.2);
        border: 1px solid #4CAF50;
    }

    .error {
        background: rgba(244, 67, 54, 0.2);
        border: 1px solid #f44336;
    }

    .table-container {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 20px;
        border-radius: 15px;
        margin-top: 30px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(33, 150, 243, 0.3);
    }

    .table-title {
        color: #2196F3;
        text-align: center;
        margin-bottom: 20px;
        font-size: 1.5em;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        overflow: hidden;
    }

    th {
        background: rgba(33, 150, 243, 0.3);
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
        background: rgba(33, 150, 243, 0.1);
    }

    @media (max-width: 768px) {
        .container {
            padding: 10px;
        }
        
        .transaction-form {
            padding: 20px;
        }
    }
</style>
</head>
<body>
    <div class="header">
        <h2>Transaksi Penjualan Sepeda Motor Bekas</h2>
        <div class="nav-links">
            <a href="index.php">🏠 Dashboard</a>
            <a href="inputdata.php">📝 Input Data</a>
            <a href="laporan.php">📊 Laporan</a>
        </div>
    </div>

    <div class="container">
        <div class="transaction-form">
            <form method="POST">
                <div class="form-group">
                    <label>Pilih Motor:</label>
                    <select name="id_motor" required>
                        <option value="">--Pilih--</option>
                        <?php
                        $data = mysqli_query($conn, "SELECT * FROM motor WHERE stok > 0 ORDER BY merk, tipe");
                        if ($data) {
                            while ($row = mysqli_fetch_assoc($data)) {
                                echo "<option value='" . $row['id_motor'] . "'>" . 
                                    htmlspecialchars($row['merk']) . " " . 
                                    htmlspecialchars($row['tipe']) . 
                                    " (Stok: " . $row['stok'] . 
                                    ", Harga: Rp " . number_format($row['harga'], 0, ',', '.') . ")</option>";
                            }
                        } else {
                            echo "<option value=''>Error: " . mysqli_error($conn) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah:</label>
                    <input type="number" name="jumlah" required>
                </div>
                <input type="submit" name="jual" value="Proses Transaksi">
            </form>
        </div>

<?php
if (isset($_POST['jual'])) {
    $id_motor = mysqli_real_escape_string($conn, $_POST['id_motor']);
    $jumlah = (int)$_POST['jumlah'];

    if ($jumlah <= 0) {
        echo "<p class='error'>Jumlah harus lebih dari 0!</p>";
    } else {
        $q = mysqli_query($conn, "SELECT * FROM motor WHERE id_motor='$id_motor'");
        
        if ($q && $data = mysqli_fetch_assoc($q)) {
            if ($data['stok'] >= $jumlah) {
                $total = $data['harga'] * $jumlah;
                $tanggal = date('Y-m-d');

                mysqli_begin_transaction($conn);
                try {
                    $insert = mysqli_query($conn, "INSERT INTO transaksi (id_motor, tanggal, jumlah, total) 
                                                 VALUES ('$id_motor', '$tanggal', '$jumlah', '$total')");
                    $update = mysqli_query($conn, "UPDATE motor SET stok = stok - $jumlah 
                                                 WHERE id_motor='$id_motor' AND stok >= $jumlah");
                    
                    if ($insert && $update && mysqli_affected_rows($conn) > 0) {
                        mysqli_commit($conn);
                        echo "<div class='success'>
                            <p>Transaksi berhasil!</p>
                            <p>Motor: " . htmlspecialchars($data['merk']) . " " . htmlspecialchars($data['tipe']) . "</p>
                            <p>Jumlah: " . $jumlah . " unit</p>
                            <p>Total: Rp " . number_format($total, 0, ',', '.') . "</p>
                        </div>";
                    } else {
                        throw new Exception("Gagal memproses transaksi");
                    }
                } catch (Exception $e) {
                    mysqli_rollback($conn);
                    echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
                }
            } else {
                echo "<p class='error'>Stok tidak mencukupi! Stok tersedia: " . $data['stok'] . "</p>";
            }
        } else {
            echo "<p class='error'>Error: Data motor tidak ditemukan!</p>";
        }
    }
}
?>
        <div class="table-container">
            <h3 class="table-title">Riwayat Transaksi</h3>
            <table>
                <tr><th>ID</th><th>Motor</th><th>Tanggal</th><th>Jumlah</th><th>Total</th></tr>
                <?php
                $sql = "SELECT t.*, m.merk, m.tipe 
                        FROM transaksi t
                        JOIN motor m ON t.id_motor = m.id_motor 
                        ORDER BY t.id_transaksi DESC 
                        LIMIT 10";
                $result = mysqli_query($conn, $sql);

                if ($result) {
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                <td>{$row['id_transaksi']}</td>
                                <td>" . htmlspecialchars($row['merk']) . " " . htmlspecialchars($row['tipe']) . "</td>
                                <td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>
                                <td>{$row['jumlah']}</td>
                                <td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Belum ada data transaksi</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Error: " . mysqli_error($conn) . "</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>

</html>
