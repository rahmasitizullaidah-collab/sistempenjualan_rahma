<?php include 'header.php'; ?>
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
	<br/>
	<br/>
	<br/>
	<div class="col-md-5 col-md-offset-3">

         <div class="panel">
         	<div class="panel-heading">
			    <h4>Tambah User Baru</h4>
		    </div>
		    <div class="panel-body">


			<form method="post" action="user_aksi.php">
				<div class="form-group">
					<label>user_id</label>
					<input type="text" class="form-control" name="user_id" placeholder="Masukkan user_id ..">
				</div>

				<div class="form-group">
					<label>username</label>
					<input type="text" class="form-control" name="username" placeholder="Masukkan username .."> 
				</div>

                <div class="form-group">
					<label>password</label>
					<input type="text" class="form-control" name="password" placeholder="Masukkan password .."> 
				</div>

				<div class="form-group">
					<label>user_nama</label>
					<input type="text" class="form-control" name="user_nama" placeholder="Masukkan user_nama .."> 
				</div>

				<div class="form-group">
					<label>user_status</label>
					<input type="text" class="form-control" name="user_status" placeholder="Masukkan status ..">
				</div>

				<br/>

				<input type="submit" class="btn btn-primary" value="simpan">
			</form>

		</div>	
	</div>
		
    </div>
	
</div>