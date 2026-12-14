<?php
namespace App\Controllers;

use App\Libraries\Peralatan;
use App\Libraries\komputer;

class PeralatanControll extends BaseController
{
    public function index(): string
    {
      $lab =  new Peralatan('mikroskop digital', 'elektronik', 10);
      $alat = new komputer('Thinkpad', 'komputer', 5);
    return view('praktikum_oop', [
        'judul' => 'Data Peralatan Laboratorium',
        'infoProduk1' => $lab->ringkasan(),
        'infoProduk2' => $alat->ringkasan(),
        ]);
    }
}
