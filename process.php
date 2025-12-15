<?php
session_start();
define('PIN_CORRECT', '1234567');

if (!isset($_SESSION['riwayat'])) {
    $_SESSION['riwayat'] = [];
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
}
if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = 5000000;
}

$saldo = $_SESSION['saldo'];


$pin = $_POST['pin'] ?? '';
$transaksi = $_POST['transaksi'] ?? '';
$jumlah = isset($_POST['jumlah']) ? intval($_POST['jumlah']) : 0;

if ($pin !== PIN_CORRECT) {
    header("Location: index.php?msg=PIN Yang Anda Masukan Salah!&type=error");
    exit();
}

if ($jumlah <= 0) {
    header("Location: index.php?msg=Jumlah Harus Lebih Dari Nol!&type=error");
    exit();
}

if ($transaksi === 'tarik' && $jumlah > $saldo) {
    header("Location: index.php?msg=Saldo Anda Tidak Mencukupi!&type=error");
    exit();
}

if ($transaksi === 'tarik') {
    $_SESSION['saldo'] -= $jumlah; 
    $msg = "Transaksi Berhasil! Anda Menarik Rp. " . number_format($jumlah, 0, ',', '.');
} else if ($transaksi === 'setor') {
    $_SESSION['saldo'] += $jumlah;
    $msg = "Setoran Rp. " . number_format($jumlah, 0, ',', '.') . " Berhasil!";
} else if ($transaksi === 'wifi') {
    $_SESSION['saldo'] -= $jumlah;
        $wifi = [
            "Indihome" => 350000,
            "Biznet" => 250000,
            "Freezemedia" => 200000
        ];
    $msg = "Bayar Wifi RP. " . number_format($jumlah, 0, ',', '.') . " Berhasil!";
} else {
    header("Location: index.php?msg=Transaksi Tidak Valid!&type=error");
    exit();
}

    header("Location: index.php?msg=$msg&type=success");
    exit();

    