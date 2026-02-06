<?php
include '../koneksi.php';

$nama  = $_POST['nama_barang'];
$beli  = $_POST['harga_beli'];
$jual  = $_POST['harga_jual'];
$stok  = $_POST['stok'];

mysqli_query($koneksi, "
    INSERT INTO barang 
    VALUES (NULL,'$nama','$beli','$jual','$stok')
");

header("location:barang.php");
