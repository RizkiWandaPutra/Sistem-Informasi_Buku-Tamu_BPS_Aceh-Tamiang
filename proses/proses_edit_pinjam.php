<?php
include "connect.php";

$id = (isset($_POST['id'])) ? htmlentities($_POST['id']) : "";
$tanggal_pinjam = (isset($_POST['tanggal_pinjam'])) ? htmlentities($_POST['tanggal_pinjam']) : "";
$nama_peminjam = (isset($_POST['nama_peminjam'])) ? htmlentities($_POST['nama_peminjam']) : "";
$nohp_peminjam = (isset($_POST['nohp_peminjam'])) ? htmlentities($_POST['nohp_peminjam']) : "";
$tanggal_kembali = (isset($_POST["tanggal_kembali"])) ? htmlentities($_POST["tanggal_kembali"]) : "";
$status = (isset($_POST["status"])) ? htmlentities($_POST["status"]) : "";

if (!empty($_POST['input_pinjam_validate'])) {
    if ($status == 'Kembali') {
        // Ambil judul buku yang dipinjam
        $query_get_judul = mysqli_query($conn, "SELECT judul_buku, jumlah_pinjam FROM tb_pinjam WHERE id='$id'");
        $row_pinjam = mysqli_fetch_assoc($query_get_judul);
        $judul_buku = $row_pinjam['judul_buku'];
        $jumlah_pinjam = $row_pinjam['jumlah_pinjam'];

        // Update status dan tanggal kembali
        $query_update = mysqli_query($conn, "UPDATE tb_pinjam SET tanggal_kembali='$tanggal_kembali', status='Kembali' WHERE id='$id'");

        if ($query_update) {
            // Kembalikan stok buku
            $query_return_stock = mysqli_query($conn, "UPDATE tb_buku SET stok = stok + '$jumlah_pinjam' WHERE judul = '$judul_buku'");

            if ($query_return_stock) {
                $message = '<script>alert("Data Berhasil diupdate")
                    window.location="../pinjam"</script>';
            } else {
                $message = '<script>alert("Data Gagal diupdate: Gagal mengembalikan stok buku")
                    window.location="../pinjam"</script>';
            }
        } else {
            $message = '<script>alert("Data Gagal diupdate")
                window.location="../pinjam"</script>';
        }
    } else {
        // Jika status bukan Kembali
        $query_update = mysqli_query($conn, "UPDATE tb_pinjam SET tanggal_pinjam='$tanggal_pinjam', nama_peminjam='$nama_peminjam', nohp_peminjam='$nohp_peminjam', tanggal_kembali='$tanggal_kembali', status='$status' WHERE id='$id'");

        if ($query_update) {
            $message = '<script>alert("Data Berhasil diupdate")
                window.location="../pinjam"</script>';
        } else {
            $message = '<script>alert("Data Gagal diupdate")
                window.location="../pinjam"</script>';
        }
    }
}

echo $message;
?>
