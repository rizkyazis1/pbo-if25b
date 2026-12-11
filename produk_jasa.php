<?php

require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\QRIS;

// Objek
$produk = new Jasa();
$produk ->setKode('P001')
        ->setNama('Laptop')
        ->setHarga(10000000)
        ->setStok(5);

// Output
echo "Produk : " . $produk->getNama();
echo "</br>";

echo "Harga : " . $produk->getHarga();
echo "</br>";

echo "Stok : " . $produk->getStok();
echo "</br>";

echo "Pajak : " . $produk->pajak() . "%";
echo "</br>";

echo "Harga setelah Pajak : " . $produk->total();
echo "</br>";

echo "Metode pembayaran: ".$produk->payment(new VirtualAccount());
echo "</br>";
echo "Metode pembayaran: ".$produk->payment(new Qris());

?>