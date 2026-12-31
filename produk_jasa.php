<?php
// Interface metode pembayaran
interface Pembayaran {
    public function bayar();
}

class BayarVA implements Pembayaran {
    public function bayar() {
        return "bayar via va";
    }
}

class BayarQRIS implements Pembayaran {
    public function bayar() {
        return "bayar via qris";
    }
}

class Produk {
    public $nama;
    public $harga;
    public $stok;
    public $pajak;

    public function __construct($nama, $harga, $stok, $pajak) {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
        $this->pajak = $pajak;
    }

    public function hitungTotalSetelahPajak() {
        return $this->harga + ($this->harga * $this->pajak / 100);
    }

    public function tampilkanInfo() {
        echo "produk: " . $this->nama . "<br>";
        echo "harga: " . $this->harga . "<br>";
        echo "stok: " . $this->stok . "<br>";
        echo "pajak: " . $this->pajak . "%<br><br>";
        echo "total harga setelah pajak: Rp. " . $this->hitungTotalSetelahPajak() . "<br>";
    }

    public function tampilkanPembayaran(Pembayaran $metode) {
        echo "metode pembayaran: " . $metode->bayar() . "<br>";
    }
}

// Membuat objek produk
$laptop = new Produk("laptop", 10000000, 5, 11);
$laptop->tampilkanInfo();

// Menampilkan 2 metode pembayaran
$laptop->tampilkanPembayaran(new BayarVA());
$laptop->tampilkanPembayaran(new BayarQRIS());
?>
