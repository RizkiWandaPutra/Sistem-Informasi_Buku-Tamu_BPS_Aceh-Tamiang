<?php
include 'proses/connect.php'; // Menghubungkan dengan file koneksi database

// Proses update data
if (isset($_POST['bupdate'])) {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $nama = $_POST['nama_tamu'];
    $alamat = $_POST['alamat'];
    $tujuan = $_POST['tujuan'];
    $nohp = $_POST['nohp'];
    $email_tamu = $_POST['email_tamu'];

    $update = mysqli_query($conn, "UPDATE tb_tamu SET tanggal='$tanggal', nama_tamu='$nama_tamu', alamat='$alamat', tujuan='$tujuan', nohp='$nohp' email_tamu='$email_tamu' WHERE id='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diupdate');</script>";
        echo "<script>window.location.href='tamu';</script>";
    } else {
        echo "<script>alert('Data gagal diupdate');</script>";
    }
}

// Proses hapus data
if (isset($_POST['bdelete'])) {
    $id = $_POST['id'];

    $delete = mysqli_query($conn, "DELETE FROM tb_tamu WHERE id='$id'");

    if ($delete) {
        echo "<script>alert('Data berhasil dihapus');</script>";
        echo "<script>window.location.href='tamu';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus');</script>";
    }
}
?>

<style>
    /* Mengecilkan ukuran teks pada kolom tabel */
    th {
        font-size: 14px;
        /* Atur ukuran teks sesuai kebutuhan */
        text-align: center;
        /* Pusatkan teks di dalam kolom */
        vertical-align: middle;
        /* Pusatkan teks secara vertikal di dalam sel */
        white-space: nowrap;
        /* Tidak membiarkan teks mematahkan baris */
    }

    td {
        font-size: 14px;
        text-align: center;
        /* Pusatkan teks di dalam kolom */
        vertical-align: middle;
        /* Pusatkan teks secara vertikal di dalam sel */
        white-space: nowrap;
        /* Tidak membiarkan teks mematahkan baris */
    }

    .table-responsive {
        max-height: 400px; /* Anda dapat mengubah nilai ini sesuai kebutuhan */
        overflow-y: auto;
    }
    .card-header {
        
        font-weight: bold;
        
    }
</style>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            Rekapitulasi Tamu
        </div>
        <div class="card">
            <div class="card-body">
                <form method="POST" class="text-center mb-3">
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-3 mb-3">
                            <div class="form-group">
                                <label for="">Dari Tanggal</label>
                                <input class="form-control" type="date" name="tanggal1"
                                    value="<?= isset($_POST['tanggal1']) ? $_POST['tanggal1'] : date('Y-m-d') ?>"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Hingga Tanggal</label>
                                <input class="form-control" type="date" name="tanggal2"
                                    value="<?= isset($_POST['tanggal2']) ? $_POST['tanggal2'] : date('Y-m-d') ?>"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3"></div>
                        <div class="col-md-2 mb-3">
                            <button class="btn btn-primary form-control" name="btampilkan"><i class="bi bi-search"></i>
                                Tampilkan</button>
                        </div>
                        <div class="col-md-2">
                            <a href="tamu" class="btn btn-danger form-control"><i class="bi bi-skip-backward-fill"></i>
                                Kembali</a>
                        </div>
                    </div>
                </form>
                <?php
                if (isset($_POST['btampilkan'])):
                    
                    ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable">
                            <thead>
                                <tr class="text-nowrap">
                                    <th scope="col">No.</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Nama Tamu</th>
                                    <th scope="col">Alamat</th>
                                    <th scope="col">Tujuan</th>
                                    <th scope="col">No HP</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $tanggal1 = $_POST['tanggal1'];
                                $tanggal2 = $_POST['tanggal2'];
                                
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
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal"
                                                    data-bs-target="#ModalEdit<?= $data['id'] ?>"><i
                                                        class="bi bi-pencil-square"></i></button>
                                                <button class="btn btn-danger btn-sm me-1" data-bs-toggle="modal"
                                                    data-bs-target="#ModalDelete<?= $data['id'] ?>"><i
                                                        class="bi bi-trash-fill"></i></button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="ModalEdit<?= $data['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Edit Data Pengunjung</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id" value="<?= $data['id'] ?>">
                                                        <div class="mb-3">
                                                            <label for="tanggal" class="form-label">Tanggal</label>
                                                            <input type="date" class="form-control" name="tanggal" value="<?= $data['tanggal'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="nama_tamu" class="form-label">Nama</label>
                                                            <input type="text" class="form-control" name="nama_tamu" value="<?= $data['nama_tamu'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="alamat" class="form-label">Alamat</label>
                                                            <input type="text" class="form-control" name="alamat" value="<?= $data['alamat'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="tujuan" class="form-label">Tujuan</label>
                                                            <input type="text" class="form-control" name="tujuan" value="<?= $data['tujuan'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="nohp" class="form-label">No HP</label>
                                                            <input type="text" class="form-control" name="nohp" value="<?= $data['nohp'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="email_tamu" class="form-label">Email Tamu</label>
                                                            <input type="text" class="form-control" name="email_tamu" value="<?= $data['email_tamu'] ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" name="bupdate" class="btn btn-primary">Save changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Delete -->
                                    <div class="modal fade" id="ModalDelete<?= $data['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Hapus Data Pengunjung</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id" value="<?= $data['id'] ?>">
                                                        <p>Apakah Anda yakin ingin menghapus data ini?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" name="bdelete" class="btn btn-danger">Delete</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                <?php } ?>
                            </tbody>
                        </table>

                        <center>
                            <form method="POST" action="/proses/exportexcel.php">
                                <div class="col-md-4">
                                    <input type="hidden" name="tanggala" value="<?= @$_POST['tanggal1'] ?>">
                                    <input type="hidden" name="tanggalb" value="<?= @$_POST['tanggal2'] ?>">

                                    <button class="btn btn-success form-control" name="bexport">Export Data Excel</button>
                                </div>

                            </form>
                        </center>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

