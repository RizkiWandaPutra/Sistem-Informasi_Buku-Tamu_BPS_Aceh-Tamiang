<?php
include "connect.php";
$tgl = date('Y-m-d');
$nama_tamu = (isset($_POST['nama_tamu'])) ? htmlentities($_POST['nama_tamu']) : "";
$alamat = (isset($_POST['alamat'])) ? htmlentities($_POST['alamat']) : "";
$tujuan = (isset($_POST["tujuan"])) ? htmlentities($_POST["tujuan"]) :"";
$nohp = (isset($_POST['nohp'])) ? htmlentities($_POST['nohp']) : "";
$email_tamu = (isset($_POST['email_tamu'])) ? htmlentities($_POST['email_tamu']) : "";

if (!empty($_POST['input_tamu_validate'])) {
                $query = mysqli_query($conn, "INSERT INTO tb_tamu(tanggal,nama_tamu,alamat,tujuan,nohp,email_tamu) values ('$tgl','$nama_tamu','$alamat','$tujuan','$nohp','$email_tamu')");
                if ($query) {
                    $message = '<script>alert("Data Berhasil dimasukkan")
                    window.location="../tamu"</script>';

                } else {
                    $message = '<script>alert("Data Gagal dimasukkan")
                    window.location="../tamu"</script>';
                }
        }
    echo $message;
?>