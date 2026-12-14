<?php

class Barang
{
    private $nama;
    private $harga;
    private $jumlah;

    public function __construct($nama, $harga, $jumlah)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->jumlah = $jumlah;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function getHarga()
    {
        return $this->harga;
    }

    public function setHarga($harga)
    {
        $this->harga = $harga;
    }

    public function getJumlah()
    {
        return $this->jumlah;
    }

    public function setJumlah($jumlah)
    {
        $this->jumlah = $jumlah;
    }

    public function hitungSubtotal()
    {
        return $this->harga * $this->jumlah;
    }
}

class Kasir
{
    private $member;
    private $daftarBarang = [];

    public function __construct($member)
    {
        $this->setMember($member);
    }

    public function setMember($member)
    {
        switch ($member) {
            case 'gold':
                $this->member = 'gold';
                break;

            case 'silver':
                $this->member = 'silver';
                break;

            default:
                $this->member = 'biasa';
        }
    }

    public function tambahBarang($barang)
    {
        $this->daftarBarang[] = $barang;
    }

    public function getDaftarBarang()
    {
        return $this->daftarBarang;
    }

    public function hitungTotal()
    {
        $total = 0;

        foreach ($this->daftarBarang as $barang) {
            $total += $barang->hitungSubtotal();
        }

        return $total;
    }

    public function hitungDiskon()
    {
        $total = $this->hitungTotal();
        $diskon = 0;

        if ($total >= 100000) {
            $diskon = 10;
        } elseif ($total >= 50000) {
            $diskon = 5;
        }

        if ($this->member == 'gold') {
            $diskon += 5;
        } elseif ($this->member == 'silver') {
            $diskon += 2;
        }

        return $total * $diskon / 100;
    }

    public function hitungBayar()
    {
        return $this->hitungTotal() - $this->hitungDiskon();
    }
}