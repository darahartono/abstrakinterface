<?php
interface Pembayaran {
    public function bayar($jumlah);
}

class TransferBank implements Pembayaran {
    public function bayar($jumlah) {
        return "Transfer Rp " . $jumlah . " berhasil";
    }
}

class Ewallet implements Pembayaran {
    public function bayar($jumlah) {
        return "E-Wallet Rp " . $jumlah . " berhasil";
    }
}

// Output
$tf = new TransferBank();
$ew = new Ewallet();

echo $tf->bayar(100000);
echo "<br>";
echo $ew->bayar(50000);
?>