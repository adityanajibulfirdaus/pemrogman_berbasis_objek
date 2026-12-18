<?php

namespace Pbo\Marketplace;

trait produk {

    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    //connstant
    public const PAJAK = 0.11;

    public function __construct(){

    }

//setter

    public function setkode($kode) {
        $this->kode = $kode;
        return $this;
    }

    public function setnama($nama) {
        $this->nama = $nama;
        return $this;
    }

    public function setharga($harga) {
        if ($harga <= 0) {
            echo "harga tidak boleh kurang dari 0";
            exit();
        }
        $this -> harga = $harga;
        return $this;
    }

    public function setstok($stok) {
        $this -> stok = $stok;
        return $this;
    }

    //getter
    public function getkode() {
        return $this->kode;
    }
    public function getnama() {
        return $this->nama;
    }
    public function getharga() {
        return "Rp.". $this->harga;
    }
    public function getstok() {
        return $this->stok ."pcs";
    }

    public function pajak() {
        return self::PAJAK * 100;
    }

    public function total() {
        return $this -> harga + ($this -> harga * self :: PAJAK);
    }

}