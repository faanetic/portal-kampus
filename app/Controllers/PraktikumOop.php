<?php
namespace App\Controllers;

use App\Libraries\Produk;

class PraktikumOop extends BaseController
{
    public function index(): string
    {
        $produk1 = new Produk('Laptop', 750000);
        $produk2 = new Produk('Handphone', 550000);

        return view('praktikum_oop', [
            'judul' => 'Demo OOP CodeIgniter 4',
            'infoProduk1' => $produk1->getInfo(),
            'infoProduk2' => $produk2->getInfo(),
        ]);
    }
}
