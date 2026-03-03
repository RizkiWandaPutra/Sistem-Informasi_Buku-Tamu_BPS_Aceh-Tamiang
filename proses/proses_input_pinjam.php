<?php
include "connect.php";

$tanggal_pinjam = (isset($_POST['tanggal_pinjam'])) ? htmlentities($_POST['tanggal_pinjam']) : "";
$nama_peminjam = (isset($_POST['nama_peminjam'])) ? htmlentities($_POST['nama_peminjam']) : "";
$nohp_peminjam = (isset($_POST['nohp_peminjam'])) ? htmlentities($_POST['nohp_peminjam']) : "";
$tanggal_kembali = (isset($_POST["tanggal_kembali"])) ? htmlentities($_POST["tanggal_kembali"]) :"";
$jumlah_pinjam = (isset($_POST['jumlah_pinjam'])) ? htmlentities($_POST['jumlah_pinjam']) : "";
$judul_buku = (isset($_POST['judul_buku'])) ? htmlentities($_POST['judul_buku']) : "";
$status = (isset($_POST["status"])) ? htmlentities($_POST["status"]) :"";

if (!empty($_POST['input_pinjam_validate'])) {
    // Mulai transaksi
    mysqli_begin_transaction($conn);

    try {
        // Query untuk memasukkan data peminjaman
        $query = mysqli_query($conn, "INSERT INTO tb_pinjam(tanggal_pinjam,nama_peminjam,nohp_peminjam,tanggal_kembali,jumlah_pinjam,judul_buku,status) VALUES ('$tanggal_pinjam','$nama_peminjam','$nohp_peminjam','$tanggal_kembali','$jumlah_pinjam','$judul_buku','$status')");

        if ($query) {
            // Query untuk mengurangi stok buku
            $update_stok = mysqli_query($conn, "UPDATE tb_buku SET stok = stok - '$jumlah_pinjam' WHERE judul = '$judul_buku'");

            if ($update_stok) {
                // Jika semua query berhasil, commit transaksi
                mysqli_commit($conn);
                $message = '<script>alert("Data Berhasil dimasukkan"); window.location="../pinjam"</script>';
            } else {
                // Jika query update stok gagal, rollback transaksi
                mysqli_rollback($conn);
                $message = '<script>alert("Data Gagal dimasukkan: Gagal mengurangi stok buku"); window.location="../pinjam"</script>';
            }
        } else {
            // Jika query insert gagal, rollback transaksi
            mysqli_rollback($conn);
            $message = '<script>alert("Data Gagal dimasukkan: Gagal memasukkan data peminjaman"); window.location="../pinjam"</script>';
        }
    } catch (Exception $e) {
        // Jika terjadi kesalahan, rollback transaksi
        mysqli_rollback($conn);
        $message = '<script>alert("Data Gagal dimasukkan: ' . $e->getMessage() . '"); window.location="../pinjam"</script>';
    }
}

echo $message;
?>