<?php
include "../koneksi.php";

if(isset($_POST['submit'])) {

    $kode_brg = $_POST['kode_brg'];
    $nama_brg = $_POST['nama_brg'];
    $merk = $_POST['merk'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];

    $query = "UPDATE barang SET nama_brg='$nama_brg', merk='$merk', harga='$harga', jumlah='$jumlah' WHERE kode_brg='$kode_brg'";

        $result = mysqli_query($db, $query);

        var_dump($result);

        if($result) {
        header("Location: data-barang.php");
        } else {
            header("Location: tambah-barang.php");
        }

}

?>