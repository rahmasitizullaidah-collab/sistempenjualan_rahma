<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
/* Body */
body {
    background-color: #fae1dc; /* antique rose soft */
    color: #5a3e36;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: 600;
}

/* Navbar */
.navbar {
    background-color: #d8a7b1 !important; /* antique rose */
    border-radius: 0 !important;
    border: none;
}
.navbar-inverse .navbar-nav > li > a,
.navbar-brand,
.navbar-text {
    color: #5a3e36 !important;
    font-weight: 600;
}
.navbar-inverse .navbar-nav > li > a:hover,
.navbar-brand:hover {
    background-color: #c38eb4 !important;
    color: #ffffff !important;
}
.dropdown-menu {
    background-color: #d8a7b1;
    border: none;
}
.dropdown-menu > li > a {
    color: #5a3e36 !important;
    font-weight: 600;
}
.dropdown-menu > li > a:hover {
    background-color: #c38eb4 !important;
    color: #ffffff !important;
}
.navbar-inverse .navbar-nav > .active > a,
.navbar-inverse .navbar-nav > .active > a:hover,
.navbar-inverse .navbar-nav > .active > a:focus {
    background-color: #c38eb4 !important;
    color: #ffffff !important;
}

/* Alert Selamat Datang */
.alert-welcome {
    background-color: #d8a7b1;
    color: #5a3e36;
    font-weight: bold;
    text-align: center;
}

/* Panels */
/* Primary */
.panel-primary {
    border-color: #c38eb4;
}
.panel-primary > .panel-heading {
    background-color: #c38eb4;
    color: #ffffff;
    border-color: #c38eb4;
    font-weight: 600;
}

/* Warning */
.panel-warning {
    border-color: #b56576;
}
.panel-warning > .panel-heading {
    background-color: #b56576;
    color: #ffffff;
    border-color: #b56576;
    font-weight: 600;
}

/* Info */
.panel-info {
    border-color: #d8a7b1;
}
.panel-info > .panel-heading {
    background-color: #d8a7b1;
    color: #5a3e36;
    border-color: #d8a7b1;
    font-weight: 600;
}
.panel-info > .panel-heading .glyphicon {
    color: #5a3e36;
}

/* Labels */
.label-warning {
    background-color: #b56576;
    color: #ffffff;
    font-weight: 600;
}
.label-info {
    background-color: #c38eb4;
    color: #ffffff;
    font-weight: 600;
}

/* Table */
.table-bordered {
    border: 1px solid #d8a7b1;
    background-color: #ffffff;
    color: #5a3e36;
    font-weight: 600;
}
.table-bordered > thead > tr > th,
.table-bordered > tbody > tr > td {
    border: 1px solid #d8a7b1;
    color: #5a3e36;
    font-weight: 600;
}
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #fae1dc;
}

/* Heading panel */
.panel-heading h1,
.panel-heading h2 {
    font-weight: 600;
    color: inherit;
}
</style>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Barang</h4>
        </div>

        <div class="panel-body">

            <a href="barang_tambah.php" class="btn btn-primary btn-sm">
                <i class="glyphicon glyphicon-plus"></i> Tambah Barang
            </a>
            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">No</th>
                    <th>Nama Barang</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th width="15%">Aksi</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi, "SELECT * FROM barang");
                $no = 1;
                while ($d = mysqli_fetch_array($data)) {
                ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['nama_barang']; ?></td>
                    <td>Rp.<?= number_format($d['harga_beli']); ?></td>
                    <td>Rp.<?= number_format($d['harga_jual']); ?></td>
                    <td><?= $d['stok']; ?></td>
                    <td>
                        <a class="btn btn-warning btn-sm" href="barang_edit.php?id=<?= $d['id_barang']; ?>">
                            <i class="glyphicon glyphicon-edit"></i>
                        </a>
                        <a class="btn btn-danger btn-sm" href="barang_hapus.php?id=<?= $d['id_barang']; ?>" onclick="return confirm('Hapus barang?')">
                            <i class="glyphicon glyphicon-trash"></i>
                        </a>
                    </td>
                </tr>

                <?php } ?>

            </table>

        </div>
    </div>
</div>
