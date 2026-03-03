<?php
include "connect.php";

//persiapan Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Export Excel Data tamu.xls");
header("Pragma: no-cache");
header("Expires:0");
?>

<table border="1">
    <thead>
        <tr>
            <th colspan="7"> Rekapitulasi Data Tamu</th>
        </tr>
        <tr>
            <th scope="col">No.</th>
            <th scope="col">Tanggal</th>
            <th scope="col">Nama Tamu</th>
            <th scope="col">Alamat</th>
            <th scope="col">Tujuan</th>
            <th scope="col">No HP</th>
            <th scope="col">Email</th>
            
        </tr>
    </thead>
    <tbody>
        <?php
        $tanggal1 = $_POST['tanggala'];
        $tanggal2 = $_POST['tanggalb'];

        $tampil = mysqli_query($conn, "SELECT * FROM tb_tamu WHERE tanggal BETWEEN '$tanggal1' AND '$tanggal2' ORDER BY id DESC");
        $no = 1;
        while ($data = mysqli_fetch_array($tampil)) {
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data['tanggal'] ?></td>
                <td><?= $data['nama_tamu'] ?></td>
                <td><?= $data['alamat'] ?></td>
                <td><?= $data['tujuan'] ?></td>
                <td><?= $data['nohp'] ?></td>
                <td><?= $data['email_tamu'] ?></td>
                
            </tr>

            

        <?php } ?>
    </tbody>
</table>