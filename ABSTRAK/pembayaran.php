<?php
abstract class Pembayaran {
    protected $jumlah;

    public function __construct($jumlah) {
        $this->jumlah = $jumlah;
    }

    // method wajib
    abstract public function prosesPembayaran();

    // validasi
    public function validasi() {
        return $this->jumlah > 0;
    }

    // getter (biar bisa diakses di luar)
    public function getJumlah() {
        return $this->jumlah;
    }

    // diskon 10%
    public function hitungDiskon() {
        return $this->jumlah * 0.10;
    }

    // pajak 11%
    public function hitungPajak($setelahDiskon) {
        return $setelahDiskon * 0.11;
    }

    // total akhir
    public function totalBayar() {
        $diskon = $this->hitungDiskon();
        $setelahDiskon = $this->jumlah - $diskon;
        $pajak = $this->hitungPajak($setelahDiskon);

        return $setelahDiskon + $pajak;
    }
}
?>