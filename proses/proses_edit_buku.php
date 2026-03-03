<?php
include "connect.php";
$no = (isset($_POST['no'])) ? htmlentities($_POST['no']) : "";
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


if (!empty($_POST['input_user_validate'])) {

    $query = mysqli_query($conn, "UPDATE tb_buku SET id_buku='$id_buku', isbn='$isbn', judul='$judul', pengarang='$pengarang', penerbit='$penerbit', tahun_terbit='$tahun_terbit', tempat_terbit='$tempat_terbit', sumber='$sumber', harga='$harga', stok='$stok' WHERE no='$no'");
    if ($query) {
        $message = '<script>alert("Data Berhasil diupdate")
                    window.location="../buku"</script>';

    } else {
        $message = '<script>alert("Data Gagal diupdate")
            window.location="../buku"</script>';
    }
}

echo $message;
?>