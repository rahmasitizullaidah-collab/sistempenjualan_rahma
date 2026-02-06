<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script type="text/javascript" src="../assets/js/jquery.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>
</head>
<style>
/* Navbar background */
.navbar-inverse {
    background-color: #C08081 !important; /* antique rose */
    border-color: #C08081 !important;
}

/* Teks menu navbar */
.navbar-inverse .navbar-nav > li > a,
.navbar-inverse .navbar-brand,
.navbar-inverse .navbar-text {
    color: #ffffff !important;
    font-weight: 600;
}

/* Hover menu */
.navbar-inverse .navbar-nav > li > a:hover {
    background-color: #b06f70 !important;
    color: #ffffff !important;
}

/* Menu aktif (Dashboard) */
.navbar-inverse .navbar-nav > .active > a,
.navbar-inverse .navbar-nav > .active > a:hover,
.navbar-inverse .navbar-nav > .active > a:focus {
    background-color: #b06f70 !important;
    color: #ffffff !important;
}

/* Dropdown */
.dropdown-menu {
    background-color: #C08081 !important;
}
.dropdown-menu > li > a {
    color: #ffffff !important;
}
.dropdown-menu > li > a:hover {
    background-color: #b06f70 !important;
}
</style>

<body style="background: #f0f0f0;">
    <!DOCTYPE html>
<html>
<style>
    /* Tombol Tambah (btn-success) jadi pink */
.btn-success {
    background-color: #C08081 !important; /* antique rose */
    border-color: #C08081 !important;
    color: #ffffff !important;
}

.btn-success:hover {
    background-color: #b06f70 !important;
    border-color: #b06f70 !important;
    color: #ffffff !important;
}

    /* TOMBOL HAPUS */
.btn-danger {
    background-color: #C08081 !important;
    border-color: #C08081 !important;
}

.btn-danger:hover {
    background-color: #b06f70 !important;
    border-color: #b06f70 !important;
}

    /* FORM TAMBAH USER */
    .form-control {
        border: 1px solid #C08081;
    }

    .form-control:focus {
        border-color: #C08081;
        box-shadow: 0 0 5px rgba(192,128,129,0.6);
    }

    label {
        color: #6b3e3e;
        font-weight: bold;
    }

    /* BUTTON */
    .btn-primary {
        background-color: #C08081 !important;
        border-color: #C08081 !important;
    }

    .btn-primary:hover {
        background-color: #b06f70 !important;
        border-color: #b06f70 !important;
    }

    /* PANEL */
    .panel-primary > .panel-heading {
        background-color: #C08081 !important;
        border-color: #C08081 !important;
    }

    .panel-primary {
        border-color: #C08081 !important;
    }
</style>

    <style>
        :root {
            --pink-rose: #C08081;
            --pink-soft: #E6B8B7;
            --pink-bg: #FAF3F3;
        }

        .table-bordered {
            border: 1px solid var(--pink-rose);
        }

        .table-bordered > thead > tr > th {
            background-color: var(--pink-rose) !important;
            color: #fff !important;
            border: 1px solid var(--pink-rose) !important;
        }

        .table-bordered > tbody > tr > td {
            border: 1px solid var(--pink-soft) !important;
            color: #6b3e3e;
        }

        .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: var(--pink-bg) !important;
        }

        .table-hover > tbody > tr:hover {
            background-color: #f2dede !important;
        }

        .btn-info {
            background-color: #C08081 !important;
            border-color: #C08081 !important;
        }

        .btn-danger {
            background-color: #b45f6a !important;
            border-color: #b45f6a !important;
        }
    </style>
    <!-- 👆 SAMPAI SINI -->
</head>


<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}
?>

<nav class="navbar navbar-inverse" style="border-radius: 0px;">
    <div class="container-fluid">

        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">PENJUALAN</a>
        </div>

        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav">
                <li class="active">
                    <a href="index.php">
                        <i class="glyphicon glyphicon-home"></i> Dashboard
                    </a>
                </li>
               
                <li>
                    <a href="penjualan.php">
                        <i class="glyphicon glyphicon-random"></i> Penjualan
                    </a>
                </li>
                <li>
                    <a href="laporan.php">
                        <i class="glyphicon glyphicon-list-alt"></i> Laporan
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">
                        <i class="glyphicon glyphicon-wrench"></i> Pengaturan <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="harga.php">
                                <i class="glyphicon glyphicon-usd"></i> Pengaturan Harga
                            </a>
                        </li>
                        <li>
                            <a href="ganti_password.php">
                                <i class="glyphicon glyphicon-lock"></i> Ganti Password
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="logout.php" onclick="return confirm('Apakah Yakin Ingin Logout?')">
                        <i class="glyphicon glyphicon-log-out"></i> Log Out
                    </a>
                </li>
            </ul>

            <ul class="nav navbar-nav navbar-right">
                <li>
                    <p class="navbar-text">
                        Halo, <b><?php echo $_SESSION['username']; ?></b>!
                    </p>
                </li>
            </ul>
        </div>

    </div>
</nav>

</body>
</html>
