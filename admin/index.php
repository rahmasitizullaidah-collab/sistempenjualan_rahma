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

	<div class="alert alert-info text-center">
		<h4 style="margin-bottom: 0px; color:#C08081 !important;">
	<b>Selamat Datang!</b> di Sistem Informasi Penjualan
</h4>

	</div>

	<div class="panel">
		<div class="panel-heading">
			<h4>Dashboard</h4>
		</div>

		<div class="panel-body">
		    <div class="row">

		        <!-- USER -->
		        <div class="col-md-3">
		            <div class="panel panel-primary">
		                <div class="panel-heading">
		                    <h1>
		                       <i class="glyphicon glyphicon-user"></i>
		                       <span class="pull-right">
		                       	<?php
		                       	    $user = mysqli_query($koneksi,"SELECT * FROM user");
		                       	    echo mysqli_num_rows($user);
		                       	?>
		                       </span>	
		                    </h1>
		                    User
		                </div>
		            </div>
		        </div>

		        <!-- BARANG -->
		        <div class="col-md-3">
		            <div class="panel panel-warning">
		                <div class="panel-heading">
		                    <h1>
		                       <i class="glyphicon glyphicon-tag"></i>
		                       <span class="pull-right">
		                       	<?php
		                       	    $barang = mysqli_query($koneksi,"SELECT * FROM barang");
		                       	    echo mysqli_num_rows($barang);
		                       	?>
		                       </span>	
		                    </h1>
		                    Barang
		                </div>
		            </div>
		        </div>
		        
		        <!-- PENJUALAN -->
		        <div class="col-md-3">
		            <div class="panel panel-success">
		                <div class="panel-heading">
		                    <h1>
		                       <i class="glyphicon glyphicon-shopping-cart"></i>
		                       <span class="pull-right">
		                       	<?php
		                       	    $penjualan = mysqli_query($koneksi,"SELECT * FROM penjualan");
		                       	    echo mysqli_num_rows($penjualan);
		                       	?>
		                       </span>	
		                    </h1>
		                    Penjualan
		                </div>
		            </div>
		        </div>

		        <!-- TOTAL OMZET -->
		        <div class="col-md-3">
		            <div class="panel panel-danger">
		                <div class="panel-heading">
		                    <h4>
		                       <i class="glyphicon glyphicon-usd"></i>
		                       <?php
		                        $total = mysqli_query($koneksi,"SELECT SUM(total_harga) AS total FROM penjualan");
		                        $t = mysqli_fetch_assoc($total);
		                        echo "Rp " . number_format($t['total']);
		                       ?>
		                    </h4>
		                    Total Penjualan
		                </div>
		            </div>
		        </div>

		    </div>
		</div>
    </div>

    <!-- RIWAYAT PENJUALAN -->
    <div class="panel">
    	<div class="panel-heading">
    		<h4>Riwayat Penjualan Terakhir</h4>
        </div>
        <div class="panel-body">
    	    <table class="table table-bordered table-striped">
    		    <tr>
    			    <th width="1%">NO</th>
    			    <th>ID Jual</th>
    			    <th>Tanggal</th>
    			    <th>User</th>
    			    <th>Barang</th>
    			    <th>Total Harga</th>
    		    </tr>

    		<?php
    		$data = mysqli_query($koneksi,"
    		    SELECT penjualan.*, user.user_nama, barang.nama_barang
    		    FROM penjualan
    		    JOIN user ON penjualan.user_id = user.user_id
    		    JOIN barang ON penjualan.id_barang = barang.id_barang
    		    ORDER BY penjualan.id_jual DESC
    		    LIMIT 10
    		");
    		$no = 1;
    		while($d = mysqli_fetch_array($data)){
    		?>
    		   <tr>
    		   	   <td><?php echo $no++; ?></td>
    		   	   <td><?php echo $d['id_jual']; ?></td>
    		   	   <td><?php echo $d['tgl_jual']; ?></td>
    		   	   <td><?php echo $d['user_nama']; ?></td>
    		   	   <td><?php echo $d['nama_barang']; ?></td>
    		   	   <td><?php echo "Rp ".number_format($d['total_harga']); ?></td>
    		   </tr>
    		<?php } ?>
    	   </table>	
       </div>
    </div>
 </div>

<?php include 'footer.php'; ?>
