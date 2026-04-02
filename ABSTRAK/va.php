<?php
class VirtualAccount {
    private $jumlah;

    public function __construct($jumlah) {
        $this->jumlah = $jumlah;
    }

    public function getJumlah() {
        return $this->jumlah;
    }

    public function prosesPembayaran() {
        return "Silakan transfer ke Virtual Account yang tersedia.";
    }
}
?>