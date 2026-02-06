<?php
include '../koneksi.php';
include 'header.php';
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
      <h4>Data Penjualan</h4>
    </div>

    <div class="panel-body">
      <a href="penjualan_tambah.php" class="btn btn-sm btn-info pull-right">
        Tambah Penjualan
      </a>
      <br><br>

      <table class="table table-bordered table-striped">
        <tr>
          <th width="1%">No</th>
          <th>Invoice</th>
          <th>Tanggal</th>
          <th>Nama Barang</th>
          <th>Total Harga</th>
          <th>User</th>
          <th width="20%">Opsi</th>
        </tr>

        <?php
        $no = 1;

        $query = "
          SELECT 
            p.id_jual,
            p.tgl_jual,
            p.total_harga,
            b.nama_barang,
            u.username
          FROM penjualan p
          JOIN barang b ON p.id_barang = b.id_barang
          JOIN user u ON p.user_id = u.user_id
          ORDER BY p.id_jual DESC
        ";

        $data = mysqli_query($koneksi, $query);

        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
          <td><?php echo $no++; ?></td>

          <td>
            <?php
              echo "INV-" . date('Y') . "-" . str_pad($d['id_jual'], 4, '0', STR_PAD_LEFT);
            ?>
          </td>

          <td><?php echo $d['tgl_jual']; ?></td>
          <td><?php echo $d['nama_barang']; ?></td>
          <td><?php echo "Rp ".number_format($d['total_harga']); ?></td>
          <td><?php echo $d['username']; ?></td>
          <td>
            <a href="penjualan_invoice.php?id=<?= $d['id_jual']; ?>" 
                               target="_blank"
                               class="btn btn-sm btn-warning">
                               Invoice
                            </a>
           <a href="penjualan_edit.php?id=<?php echo $d['id_jual']; ?>" class="btn btn-sm btn-info ">Edit</a>

            <a href="penjualan_hapus.php?id=<?php echo $d['id_jual']; ?>"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Yakin dihapus?')">
               Hapus
            </a>
          </td>
        </tr>
        <?php } ?>

      </table>
    </div>
  </div>
</div>
