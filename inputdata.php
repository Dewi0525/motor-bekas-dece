<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Data Motor Bekas</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon (inline SVG emoji) -->
    <link rel="icon" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect fill='%23fef3c7' width='100' height='100'/><text x='50' y='65' font-size='100' text-anchor='middle'>📝</text></svg>">

    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('motor pw.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            color: #fff;
            min-height: 100vh;
            opacity: 0;
            animation: fadeIn 1s ease-in-out forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        @keyframes cinematicFadeIn {
            0% { opacity: 0; transform: scale(0.95); }
            50% { opacity: 0.5; transform: scale(1.02); }
            100% { opacity: 1; transform: scale(1); }
        }

        form {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            max-width: 600px;
            margin: 0 auto 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease-out 0.3s forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease-out 0.5s forwards;
        }

        .data-title {
            text-align: center;
            margin: 40px 0 20px;
            color: #ff6b6b;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>
    <script>
        // Smooth navigation with fade-out
        document.querySelectorAll('a[href]').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href && !href.startsWith('#') && !href.startsWith('javascript:')) {
                    e.preventDefault();
                    document.body.style.transition = 'opacity 0.5s ease';
                    document.body.style.opacity = '0';
                    setTimeout(() => {
                        window.location.href = href;
                    }, 500);
                }
            });
        });

        // Cinematic fade-in on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.body.style.opacity = '0';
            document.body.style.animation = 'cinematicFadeIn 2s ease-in-out forwards';
        });
    </script>
    <style>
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
            border-bottom: 3px solid #ff6b6b;
        }

        .header h2 {
            margin: 0;
            font-size: 2.2em;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .nav-links {
            margin: 15px 0;
            text-align: center;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            padding: 5px 15px;
            border-radius: 20px;
            background: rgba(255, 107, 107, 0.3);
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background: rgba(255, 107, 107, 0.5);
            transform: translateY(-2px);
        }

        form {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            max-width: 600px;
            margin: 0 auto 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #ff6b6b;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            background: rgba(255, 255, 255, 0.2);
            outline: none;
            border-color: #ff6b6b;
        }

        input[type="submit"] {
            background: #ff6b6b;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
            display: block;
            margin: 30px auto 0;
        }

        input[type="submit"]:hover {
            background: #ff5252;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 107, 107, 0.3);
        }

        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            text-align: center;
        }

        .success {
            background: rgba(76, 175, 80, 0.2);
            color: #4CAF50;
            border: 1px solid #4CAF50;
        }

        .error {
            background: rgba(255, 82, 82, 0.2);
            color: #ff5252;
            border: 1px solid #ff5252;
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
            background: rgba(255, 107, 107, 0.3);
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .data-title {
            text-align: center;
            margin: 40px 0 20px;
            color: #ff6b6b;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Input Data Sepeda Motor Bekas</h2>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="transaksi.php">Transaksi</a>
            <a href="laporan.php">Laporan</a>
        </div>
    </div>

    <div class="container">
        <form method="POST">
            <div class="form-group">
                <label>Merk Motor:</label>
                <input type="text" name="merk" required placeholder="Contoh: Honda, Yamaha, dll">
            </div>

            <div class="form-group">
                <label>Tipe Motor:</label>
                <input type="text" name="tipe" required placeholder="Contoh: CB150R, Vixion, dll">
            </div>

            <div class="form-group">
                <label>Tahun Produksi:</label>
                <input type="number" name="tahun" required placeholder="Contoh: 2020" min="1990" max="2025">
            </div>

            <div class="form-group">
                <label>Harga (Rp):</label>
                <input type="number" name="harga" required placeholder="Masukkan harga tanpa titik">
            </div>

            <div class="form-group">
                <label>Stok Unit:</label>
                <input type="number" name="stok" required placeholder="Jumlah unit tersedia" min="0">
            </div>

            <input type="submit" name="simpan" value="Simpan Data Motor">
        </form>

<?php
if (isset($_POST['simpan'])) {
    $merk = mysqli_real_escape_string($conn, $_POST['merk']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe']);
    $tahun = (int)$_POST['tahun'];
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    // Validasi input
    $errors = [];
    if ($tahun < 1990 || $tahun > 2025) {
        $errors[] = "Tahun produksi tidak valid";
    }
    if ($harga <= 0) {
        $errors[] = "Harga harus lebih dari 0";
    }
    if ($stok < 0) {
        $errors[] = "Stok tidak boleh negatif";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO motor (merk, tipe, tahun, harga, stok)
                VALUES ('$merk', '$tipe', '$tahun', '$harga', '$stok')";
        if (mysqli_query($conn, $sql)) {
            echo "<div class='message success'>
                    <p>✅ Data motor berhasil disimpan!</p>
                    <p>Merk: $merk</p>
                    <p>Tipe: $tipe</p>
                    <p>Harga: Rp " . number_format($harga, 0, ',', '.') . "</p>
                  </div>";
        } else {
            echo "<div class='message error'>
                    <p>❌ Error: " . mysqli_error($conn) . "</p>
                  </div>";
        }
    } else {
        echo "<div class='message error'>
                <p>❌ Error:</p>
                <ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul></div>";
    }
}
?>
<h3>Data Motor</h3>
<table>
    <tr>
        <th>ID</th><th>Merk</th><th>Tipe</th><th>Tahun</th><th>Harga</th><th>Stok</th>
    </tr>
<?php
$result = mysqli_query($conn, "SELECT * FROM motor ORDER BY id_motor DESC");
if ($result) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['id_motor']}</td>
                <td>" . htmlspecialchars($row['merk']) . "</td>
                <td>" . htmlspecialchars($row['tipe']) . "</td>
                <td>{$row['tahun']}</td>
                <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                <td>{$row['stok']} unit</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='6' style='text-align: center;'>Belum ada data motor</td></tr>";
    }
} else {
    echo "<tr><td colspan='6' style='text-align: center;'>Error: " . mysqli_error($conn) . "</td></tr>";
}
?>
</table>
</body>
</html>