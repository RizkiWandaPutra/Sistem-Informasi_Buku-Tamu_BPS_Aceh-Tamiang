<?php
include "connect.php";

$id_buku = (isset($_POST['id_buku'])) ? htmlentities($_POST['id_buku']) : "";
$isbn = (isset($_POST['isbn'])) ? htmlentities($_POST['isbn']) : "";
$judul = (isset($_POST["judul"])) ? htmlentities($_POST["judul"]) : "";
$pengarang = (isset($_POST['pengarang'])) ? htmlentities($_POST['pengarang']) : "";
$penerbit = (isset($_POST['penerbit'])) ? htmlentities($_POST['penerbit']) : "";
$tahun_terbit = (isset($_POST['tahun_terbit'])) ? htmlentities($_POST['tahun_terbit']) : "";
$tempat_terbit = (isset($_POST['tempat_terbit'])) ? htmlentities($_POST['tempat_terbit']) : "";
$sumber = (isset($_POST['sumber'])) ? htmlentities($_POST['sumber']) : "";
$harga = (isset($_POST['harga'])) ? htmlentities($_POST['harga']) : "";
$stok = (isset($_POST["stok"])) ? htmlentities($_POST["stok"]) : "";


if (!empty($_POST['input_buku_validate'])) {
    // Cek apakah judul buku sudah ada dalam database
    $query_check = mysqli_query($conn, "SELECT * FROM tb_buku WHERE judul = '$judul'");
    $count = mysqli_num_rows($query_check);

    if ($count == 0) {
        // Jika judul buku belum ada, lakukan penambahan data
        $query_insert = mysqli_query($conn, "INSERT INTO tb_buku(id_buku, isbn, judul, pengarang, penerbit, tahun_terbit, tempat_terbit, sumber, harga, stok) VALUES ('$id_buku', '$isbn', '$judul', '$pengarang', '$penerbit', '$tahun_terbit', '$tempat_terbit', '$sumber', '$harga', '$stok')");

        if ($query_insert) {
            $message = '<script>alert("Data Berhasil dimasukkan"); window.location="../buku";</script>';
        } else {
            $message = '<script>alert("Data Gagal dimasukkan"); window.location="../buku";</script>';
        }
    } else {
        // Jika judul buku sudah ada, berikan pesan kesalahan
        $message = '<script>alert("Judul buku sudah ada, Silakan masukkan judul buku lain."); window.location="../buku";</script>';
    }
}

echo $message;
?>
