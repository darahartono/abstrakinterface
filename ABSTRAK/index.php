<?php
require_once 'transferbank.php';
require_once 'ewallet.php';
require_once 'qris.php';
require_once 'va.php';
require_once 'cod.php';

$hasil = "";

if(isset($_POST['metode']) && isset($_POST['jumlah']) && isset($_POST['diskon'])){
    $jumlah = (int) $_POST['jumlah'];
    $diskonInput = (int) $_POST['diskon'];
    $metode = $_POST['metode'];

    // metode lama (pakai class dosen)
    if($metode == "transfer"){
        $obj = new TransferBank($jumlah);
        $nama = "Transfer Bank";
        $awal = $obj->getJumlah();
    } elseif($metode == "ewallet"){
        $obj = new EWallet($jumlah);
        $nama = "E-Wallet";
        $awal = $obj->getJumlah();
    } elseif($metode == "qris"){
        $obj = new QRIS($jumlah);
        $nama = "QRIS";
        $awal = $obj->getJumlah();
    } 
    // metode tambahan (manual)
    elseif($metode == "va"){
        $nama = "Virtual Account";
        $awal = $jumlah;
    } else {
        $nama = "COD";
        $awal = $jumlah;
    }

    // hitung diskon manual
    $diskon = ($diskonInput / 100) * $awal;
    $setelahDiskon = $awal - $diskon;

    // pajak 11%
$pajak = $setelahDiskon * 0.11;
$total = $setelahDiskon + $pajak;;

    $hasil = "
    <div class='struk'>
        <h3>Struk $nama</h3>
        <div class='row'><span>Total Awal</span><span>Rp $awal</span></div>
        <div class='row'><span>Diskon ($diskonInput%)</span><span>- Rp $diskon</span></div>
        <div class='row'><span>Pajak (11%)</span><span>Rp ".number_format($pajak)."</span></div>
        <div class='row total'><span>Total Bayar</span><span>Rp ".number_format($total)."</span></div>
    </div>
";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pembayaran</title>
<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', sans-serif;
        background: #e9e2ff;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .container {
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        width: 100%;
        max-width: 380px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        color: #7b5cff;
        margin-bottom: 20px;
    }

    label {
        font-weight: 600;
        font-size: 14px;
        display: block;
        margin-bottom: 5px;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    input:focus, select:focus {
        border-color: #a58cff;
        outline: none;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #a58cff;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 15px;
        cursor: pointer;
    }

    button:hover {
        background: #8c73ff;
    }

    .struk {
        margin-top: 20px;
        background: #f4f0ff;
        padding: 15px;
        border-radius: 10px;
    }

    .struk h3 {
        text-align: center;
        margin-bottom: 10px;
        color: #7b5cff;
    }

    .row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
    }

    .total {
        font-weight: bold;
        border-top: 1px dashed #aaa;
        padding-top: 8px;
        margin-top: 10px;
        color: #5a3fff;
    }
</style>
</head>

<body>

<div class="container">
    <h2>Form Pembayaran</h2>

    <form method="POST">
        <label>Jumlah Bayar</label>
        <input type="number" name="jumlah" required>

        <label>Diskon (%)</label>
        <input type="number" name="diskon" required>

        <label>Metode Pembayaran</label>
        <select name="metode" required>
            <option value="">-- Pilih Metode --</option>
            <option value="transfer">Transfer Bank</option>
            <option value="ewallet">E-Wallet</option>
            <option value="qris">QRIS</option>
            <option value="va">Virtual Account</option>
            <option value="cod">COD</option>
        </select>

        <button type="submit">Bayar</button>
    </form>

    <?= $hasil; ?>
</div>

</body>
</html>