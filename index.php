<?php
require_once 'TransferBank.php';
require_once 'EWallet.php';
require_once 'QRIS.php';

// buat object
$transfer = new TransferBank(10000);
$ewallet = new EWallet(50000);
$qris = new QRIS(75000);

// fungsi untuk menampilkan struk (tanpa ubah class dosen)
function tampilkanStruk($obj, $namaMetode) {
    $jumlah = $obj->getJumlah();
    $diskon = $obj->hitungDiskon();
    $total = $obj->totalBayar();

    echo "<b>Struk $namaMetode</b><br>";
    echo "Total Awal: Rp {$jumlah}<br>";
    echo "Diskon (10%): Rp {$diskon}<br>";
    echo "Total Bayar (setelah pajak 11%): Rp {$total}<br><br>";
}

// output proses pembayaran (dari class dosen)
echo $transfer->prosesPembayaran();
echo "<br>";
echo $ewallet->prosesPembayaran();
echo "<br>";
echo $qris->prosesPembayaran();
echo "<br><br>";

// output struk versi pengembangan
tampilkanStruk($transfer, "Transfer Bank");
tampilkanStruk($ewallet, "E-Wallet");
tampilkanStruk($qris, "QRIS");
?>