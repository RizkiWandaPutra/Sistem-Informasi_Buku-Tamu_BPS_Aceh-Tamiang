<?php
include "proses/connect.php";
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
        max-height: 400px;
        /* Anda dapat mengubah nilai ini sesuai kebutuhan */
        overflow-y: auto;
    }

    .card-header {
        
        font-weight: bold;
        
    }
</style>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            Halaman Tamu
        </div>
        <div class="card-body">
            <div class="row">
                <!-- <div class="col d-flex justify-content-end">
                    <div class="col-lg-11 mb-3">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalTambahTamu">
                            Tambah
                            Data</button>
                    </div>
                </div> -->
                <div class="col d-flex justify-content-end">
                    <div class="col-lg-10 mb-3">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#ModalTambahTamu"><i
                                class="bi bi-plus-circle"></i> Tambah Data</button>
                    </div>
                </div>
                <div class="col d-flex justify-content-end">
                    <div class="col-lg-6 mb-3">
                        <button class="btn btn-primary" onclick="window.location.href='rekap'"><i
                                class="bi bi-grid-3x2"></i> Rekap Tamu</button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col d-flex justify-content-end">
                    <div class="col-lg-12 mb-2">
                        <h6 class="m-0 font-weight-bold text-primary">Data Pengunjung Hari ini [<?= date('d-m-Y') ?>]
                        </h6>
                    </div>
                </div>
            </div>
            <!-- Modal tambah Tamu baru-->
            <div class="modal fade" id="ModalTambahTamu" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Tamu</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_input_tamu.php"
                                method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Nama Tamu" name="nama_tamu" required>
                                            <label for="floatingInput">Nama Tamu</label>
                                            <div class="invalid-feedback">
                                                Masukkan Nama Tamu
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Alamat" name="alamat" required>
                                            <label for="floatingInput">Alamat</label>
                                            <div class="invalid-feedback">
                                                Masukkan Alamat
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Tujuan" name="tujuan" required>
                                            <label for="floatingInput">Tujuan</label>
                                            <div class="invalid-feedback">
                                                Masukkan Tujuan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="No HP" name="nohp" required>
                                            <label for="floatingInput">No HP</label>
                                            <div class="invalid-feedback">
                                                Masukkan No HP
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Email Tamu" name="email_tamu" required>
                                            <label for="floatingInput">Email Tamu</label>
                                            <div class="invalid-feedback">
                                                Masukkan Email Tamu
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="input_tamu_validate"
                                        value="1234">Save changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Akhir Modal tambah Tamu-->











            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <table class="table table-bordered">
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
                                $tgl = date('Y-m-d');
                                $tampil = mysqli_query($conn, "SELECT * FROM tb_tamu WHERE tanggal like '%$tgl%' ORDER BY id DESC");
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
                                                <!-- <button class="btn btn-info btn-sm me-1" data-bs-toggle="modal"
                                                data-bs-target="#ModalView<?php echo $row['id_obat'] ?>"><i
                                                    class="bi bi-eye-fill"></i></button> -->
                                                <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal"
                                                    data-bs-target="#ModalEdit<?php echo $row['id_obat'] ?>"><i
                                                        class="bi bi-pencil-square"></i></button>
                                                <button class="btn btn-danger btn-sm me-1" data-bs-toggle="modal"
                                                    data-bs-target="#ModalDelete<?php echo $row['id_obat'] ?>"><i
                                                        class="bi bi-trash-fill"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php
            ?>
        </div>
    </div>
</div>