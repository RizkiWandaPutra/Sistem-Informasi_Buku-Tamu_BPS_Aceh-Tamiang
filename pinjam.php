<?php
include "proses/connect.php";
$result_buku = array();
$query_buku = mysqli_query($conn, "SELECT * FROM tb_buku WHERE stok > 0"); // Hanya ambil buku dengan stok > 0
while ($record_buku = mysqli_fetch_array($query_buku)) {
    $result_buku[] = $record_buku;
}

$result = array();
$query_pinjam = mysqli_query($conn, "SELECT * FROM tb_pinjam");
while ($record_pinjam = mysqli_fetch_array($query_pinjam)) {
    $result[] = $record_pinjam;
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
            Halaman Data Peminjaman
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col d-flex justify-content-end mb-3">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalTambahPinjam"> Tambah
                        Data</button>
                </div>
            </div>
            <!-- Modal tambah user baru-->
            <div class="modal fade" id="ModalTambahPinjam" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_input_pinjam.php"
                                method="POST">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="date" class="form-control" id="floatingInput"
                                                placeholder="Tanggal Pinjam" name="tanggal_pinjam" required>
                                            <label for="floatingInput">Tanggal Pinjam</label>
                                            <div class="invalid-feedback">
                                                Masukkan Tanggal Pinjam
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Nama Peminjam" name="nama_peminjam" required>
                                            <label for="floatingInput">Nama Peminjam</label>
                                            <div class="invalid-feedback">
                                                Masukkan Nama Peminjam
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="No HP Peminjam" name="nohp_peminjam" required>
                                            <label for="floatingInput">No HP Peminjam</label>
                                            <div class="invalid-feedback">
                                                Masukkan No HP Peminjam
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="date" class="form-control" id="floatingInput"
                                                placeholder="Tanggal Kembali" name="tanggal_kembali" required>
                                            <label for="floatingInput">Tanggal Kembali</label>
                                            <div class="invalid-feedback">
                                                Masukkan Tanggal Kembali
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Jumlah Dipinjam" name="jumlah_pinjam" required>
                                            <label for="floatingInput">Jumlah Dipinjam</label>
                                            <div class="invalid-feedback">
                                                Masukkan Jumlah Dipinjam
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="judul_buku" required>
                                                <option selected disabled value="">Pilih Judul Buku</option>
                                                <?php foreach ($result_buku as $buku) { ?>
                                                    <option value="<?php echo $buku['judul']; ?>"><?php echo $buku['judul']; ?> (Stok: <?php echo $buku['stok']; ?>)</option>
                                                <?php } ?>
                                            </select>
                                            <label for="Judul Buku">Judul Buku</label>
                                            <div class="invalid-feedback">Pilih Judul Buku</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" aria-label="Default select example" name="status"
                                                required>
                                                <option selected disabled value="">Status</option>
                                                <option value="Dipinjam">Dipinjam</option>
                                                <option value="Kembali">Kembali</option>
                                            </select>
                                            <label for="Status">Status</label>
                                            <div class="invalid-feedback">
                                                Pilih Status
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="input_pinjam_validate"
                                        value="1234">Save changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Akhir Modal tambah user baru-->

            <?php
            foreach ($result as $row) {
                ?>

                <!-- Modal edit -->
                <div class="modal fade" id="ModalEdit<?php echo $row['id'] ?>" tabindex="-1"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Data Peminjaman</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_edit_pinjam.php"
                                    method="POST">
                                    <input type="hidden" value="<?php echo $row['id'] ?>" name="id">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="date" class="form-control" id="floatingInput"
                                                    placeholder="Tanggal Pinjam" name="tanggal_pinjam" required
                                                    value="<?php echo $row['tanggal_pinjam'] ?>">
                                                <label for="floatingInput">Tanggal Pinjam</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Tanggal Pinjam
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="Nama Peminjam" name="nama_peminjam" required
                                                    value="<?php echo $row['nama_peminjam'] ?>">
                                                <label for="floatingInput">Nama Peminjam</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Nama Peminjam
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                    <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="NO HP Peminjam" name="nohp_peminjam" required
                                                    value="<?php echo $row['nohp_peminjam'] ?>">
                                                <label for="floatingInput">No HP Peminjam</label>
                                                <div class="invalid-feedback">
                                                    Masukkan No HP Peminjam
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="date" class="form-control" id="floatingInput"
                                                    placeholder="Tanggal Kembali" name="tanggal_kembali" required
                                                    value="<?php echo $row['tanggal_kembali'] ?>">
                                                <label for="floatingInput">Tanggal Kembali</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Tanggal Kembali
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input disabled type="text" class="form-control" id="floatingInput"
                                                    placeholder="Jumlah Dipinjam" name="jumlah_pinjam" required
                                                    value="<?php echo $row['jumlah_pinjam'] ?>">
                                                <label for="floatingInput">Jumlah Dipinjam</label>
                                                <div class="invalid-feedback">
                                                    Jumlah Dipinjam
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input disabled type="text" class="form-control" id="floatingInput"
                                                    placeholder="Judul Buku" name="judul_buku" required
                                                    value="<?php echo $row['judul_buku'] ?>">
                                                <label for="floatingInput">Judul Buku</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Judul Buku
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <select class="form-select" aria-label="Default select example" name="status" required>
                                                    <option selected disabled value="">Status</option>
                                                    <option value="Dipinjam" <?php if ($row['status'] == 'Dipinjam') echo 'selected'; ?>>Dipinjam</option>
                                                    <option value="Kembali" <?php if ($row['status'] == 'Kembali') echo 'selected'; ?>>Kembali</option>
                                                </select>
                                                <label for="Status">Status</label>
                                                <div class="invalid-feedback">
                                                    Pilih Status
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary" name="input_pinjam_validate"
                                                value="1234">Save changes</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- akhir Modal edit-->

                <!-- Modal Delete -->
                <div class="modal fade" id="ModalDelete<?php echo $row['id'] ?>" tabindex="-1"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Data Peminjaman</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_delete_pinjam.php"
                                    method="POST">
                                    <input type="hidden" value="<?php echo $row['id'] ?>" name="id">
                                    <div class="col-lg-12">
                                        <?php

                                        echo "Apakah anda yakin ingin menghapus data Peminjaman <b>$row[nama_peminjam]</b> dengan judul buku <b>$row[judul_buku]</b>";

                                        ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-danger" name="input_buku_validate" value="1234"
                                            <?php echo ($row['nama_peminjam'] == $_SESSION['username_bps']) ? 'disabled' : '';
                                            ?>>Hapus</button>   
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- akhir Modal Delete-->


                <?php
            }
            if (empty($result)) {
                echo "Data Peminjaman tidak ada";
            } else {

                ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Tanggal Pinjam</th>
                                <th scope="col">Nama Peminjam</th>
                                <th scope="col">No HP Peminjam</th>
                                <th scope="col">Tanggal Kembali</th>
                                <th scope="col">Jumlah Dipinjam</th>
                                <th scope="col">Judul Buku</th>
                                <th scope="col">Status</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($result as $row) {
                                ?>
                                <tr>
                                    <th scope="row">
                                        <?php echo $no++ ?>
                                    </th>
                                    <td>
                                        <?php echo $row['tanggal_pinjam'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['nama_peminjam'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['nohp_peminjam'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['tanggal_kembali'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['jumlah_pinjam'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['judul_buku'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['status'] ?>
                                    </td>
                                    <td class="d-flex justify-content-center">
                                        <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal"
                                            data-bs-target="#ModalEdit<?php echo $row['id'] ?>"><i
                                                class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-danger btn-sm me-1" data-bs-toggle="modal"
                                            data-bs-target="#ModalDelete<?php echo $row['id'] ?>"><i
                                                class="bi bi-trash-fill"></i></button>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</div>