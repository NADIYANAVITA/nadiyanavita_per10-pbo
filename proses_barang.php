<?php
include('koneksi.php');
$koneksi1 = new database();

$action = $_GET['action'];

if($action == "add")
{
    $koneksi1->tambah_data($_POST['nama_barang'],$_POST['stok'],$_POST['harga_beli'],$_POST['harga_jual']);
    header('location:index.php');
}

else if($action == "edit")
{
    $id_barang = $_GET['id_barang'];
    $koneksi1->edit_data($_POST['id_barang'],$_POST['nama_barang'],$_POST['stok'],$_POST['harga_beli'],$_POST['harga_jual']);
    header('location:index.php');
}

else if($action == "delete")
{
    $id_barang = $_GET['id_barang'];
    $koneksi1->delete_data($id_barang);
    header('location:index.php');
}

else if($action == "search")
{
    $nama_barang = $_POST['nama_barang'];
    $koneksi1->cari_data($nama_barang);
    header('location:cari_data.php');
}
?>
