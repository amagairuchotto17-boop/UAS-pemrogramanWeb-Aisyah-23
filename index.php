<?php
session_start();
require_once 'kasir.php';

if (!isset($_SESSION['belanja'])) {
    $_SESSION['belanja'] = [];
}

if (!isset($_SESSION['member'])) {
    $_SESSION['member'] = 'biasa';
}

$pesan = "";
$kembalian = null;

if (isset($_POST['tambah'])) {

    $_SESSION['member'] = $_POST['member'];

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];

    if ($nama == "" || $harga <= 0 || $jumlah <= 0) {
        $pesan = "Data barang harus diisi dengan benar.";
    } else {
        $_SESSION['belanja'][] = [
            'nama' => $nama,
            'harga' => $harga,
            'jumlah' => $jumlah
        ];

        $pesan = "Barang berhasil ditambahkan.";
    }
}

if (isset($_POST['bayar'])) {

    $uang = (int) $_POST['uang'];

    $kasirHitung = new Kasir($_SESSION['member']);

    foreach ($_SESSION['belanja'] as $b) {
        $barang = new Barang($b['nama'], $b['harga'], $b['jumlah']);
        $kasirHitung->tambahBarang($barang);
    }

    $total = $kasirHitung->hitungBayar();

    if ($uang < $total) {
        $pesan = "Uang pembayaran kurang.";
    } else {
        $kembalian = $uang - $total;
        $pesan = "Pembayaran berhasil.";
    }
}

if (isset($_POST['reset'])) {
    $_SESSION['belanja'] = [];
    $kembalian = null;
    $pesan = "Data belanja berhasil direset.";
}

$kasir = new Kasir($_SESSION['member']);

foreach ($_SESSION['belanja'] as $b) {
    $barang = new Barang($b['nama'], $b['harga'], $b['jumlah']);
    $kasir->tambahBarang($barang);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Minimarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">
<div class="container">

    <h2 class="mb-3">Sistem Kasir Minimarket</h2>

    <?php if ($pesan != "") { ?>
        <div class="alert alert-info">
            <?= $pesan ?>
        </div>
    <?php } ?>

    <div class="row">

        <div class="col-md-5 mb-3">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    Input Barang
                </div>

                <div class="card-body">
                    <form method="POST">

                        <label>Tipe Member</label>
                        <select name="member" class="form-select mb-2">
                            <option value="biasa">Biasa</option>
                            <option value="silver">Silver (+2%)</option>
                            <option value="gold">Gold (+5%)</option>
                        </select>

                        <label>Nama Barang</label>
                        <input type="text" name="nama" class="form-control mb-2">

                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control mb-2">

                        <label>Jumlah</label>
                        <input type="number" name="jumlah" value="1" class="form-control mb-3">

                        <button type="submit" name="tambah" class="btn btn-primary w-100">
                            Tambah Barang
                        </button>

                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">

                <div class="card-header bg-dark text-white">
                    Daftar Belanja

                    <form method="POST" style="float:right;">
                        <button type="submit" name="reset" class="btn btn-danger btn-sm">
                            Reset
                        </button>
                    </form>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>

                        <?php
                        $no = 1;

                        foreach ($kasir->getDaftarBarang() as $item) {
                        ?>

                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $item->getNama() ?></td>
                            <td>Rp <?= number_format($item->getHarga(), 0, ',', '.') ?></td>
                            <td><?= $item->getJumlah() ?></td>
                            <td>Rp <?= number_format($item->hitungSubtotal(), 0, ',', '.') ?></td>
                        </tr>

                        <?php } ?>
                    </table>

                    <p>Total Belanja:
                        <b>Rp <?= number_format($kasir->hitungTotal(), 0, ',', '.') ?></b>
                    </p>

                    <p>Diskon:
                        <b>Rp <?= number_format($kasir->hitungDiskon(), 0, ',', '.') ?></b>
                    </p>

                    <p>Total Bayar:
                        <b>Rp <?= number_format($kasir->hitungBayar(), 0, ',', '.') ?></b>
                    </p>

                    <form method="POST" class="input-group mb-2">

                        <input type="hidden" name="member" value="<?= $_SESSION['member'] ?>">

                        <input type="number" name="uang" class="form-control"
                            placeholder="Masukkan uang bayar">

                        <button type="submit" name="bayar" class="btn btn-success">
                            Bayar
                        </button>

                    </form>

                    <?php if ($kembalian !== null) { ?>
                        <div class="alert alert-success">
                            Kembalian:
                            <b>Rp <?= number_format($kembalian, 0, ',', '.') ?></b>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>