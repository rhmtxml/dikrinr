<?php
session_start();

if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = 5000000;
}

$saldo = $_SESSION['saldo'];

$message = "Selamat datang di ATM.";
$messageClass = ""; 


if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
    $messageClass = $_GET['type'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesin ATM Bank Toyib</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color:rgb(241, 244, 208);
            font-family: 'Roboto', sans-serif;
        }
        .atm-container {
            max-width: 600px;
            margin: 70px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .atm-container h2 {
            color: #007bff;
            margin-bottom: 20px;
        }
        .message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 1rem;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .btn-primary {
            width: 100%;
            padding: 12px;
            font-weight: 700;
            border-radius: 5px;
            border: none;
            background-color: #007bff;
            color: #ffffff;
            transition: background-color 0.3s, transform 0.2s;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        .form-label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .text-muted {
            font-size: 0.9rem;
            margin-top: 20px;
        }
    </style>
    
</head>
<body>

<div class="atm-container">
    <h2 class="mb-3">Mesin ATM Bank Kiki</h2>

    <form action="process.php" method="POST">
        <div class="mb-3">
            <label for="pin" class="form-label">Masukkan PIN:</label>
            <input type="password" name="pin" id="pin" class="form-control" required>
        </div>

        <p><strong>Saldo Anda: Rp. <?= number_format($saldo, 0, ',', '.') ?></strong></p>
        <div class="mb-3">
            <input type="radio" name="transaksi" value="tarik" id="tarik" required> 
            <label for="tarik">Tarik Dana</label>
            &nbsp;&nbsp;
            <input type="radio" name="transaksi" value="setor" id="setor"> 
            <label for="setor">Setor Tunai</label>
            &nbsp;&nbsp;
            <input type="radio" name="transaksi" value="wifi" id="wifi"> 
            <label for="wifi">Bayar Provider</label>
            <label for=""><?php ?><div id="providerBox" class="provider-select">
                <label>Pilih Provider Wifi:</label>
                <select name="provider" id="provider">
                <option>--Pilih--</option>
                    <option value="indihome" id="indihome">Indihome Rp. 350.000</option>
                    <option value="biznet" id="biznet">Biznet Rp. 250.000</option>
                    <option value="freezemedia" id="">Freezemedia Rp. 200.000</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah yang ingin diproses (Rp):</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Proses Transaksi</button>
    </form>

    <?php if ($message !== "Selamat datang di ATM.") : ?>
        <p class="message <?= $messageClass ?>"><?= $message ?></p>
    <?php endif; ?>

    <p class="mt-3 text-muted">Pastikan saldo cukup dan PIN yang dimasukkan benar.</p>
</div>
</body>
</html>