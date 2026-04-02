<?php
class COD {
    private $jumlah;

    public function __construct($jumlah) {
        $this->jumlah = $jumlah;
    }

    public function getJumlah() {
        return $this->jumlah;
    }

    public function prosesPembayaran() {
        return "Pembayaran COD akan dilakukan saat barang diterima.";
    }
}
?>