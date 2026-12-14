<?php
namespace App\Libraries;

class Peralatan
{
    public function __construct(
        private string $nama,
        private string $kategori,
        private int $stok
    ) {}

    public function ringkasan(): string
    {
        return "$this->nama - Kategori $this->kategori - jumlah stok $this->stok";
    }

}
 class komputer extends Peralatan
 {
    public function ringkasan(): string
    {
    return "[komputer]" . parent::ringkasan();
    }
 }
