<?php
include "proses/connect.php";

$search_keyword = "";
if (isset($_POST['search'])) {
    $search_keyword = $_POST['search_keyword'];
}

$result = array();  // Inisialisasi array kosong
$query = mysqli_query($conn, "SELECT * FROM tb_buku WHERE 
    id_buku LIKE '%$search_keyword%' OR 
    isbn LIKE '%$search_keyword%' OR 
    judul LIKE '%$search_keyword%' OR 
    pengarang LIKE '%$search_keyword%' OR 
    penerbit LIKE '%$search_keyword%' OR 
    tahun_terbit LIKE '%$search_keyword%' OR 
    tempat_terbit LIKE '%$search_keyword%' OR 
    sumber LIKE '%$search_keyword%' OR 
    harga LIKE '%$search_keyword%' OR 
    stok LIKE '%$search_keyword%'");

while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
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
            Halaman Data Buku
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 d-flex justify-content-between mb-3">
                    <form method="POST" action="">
                        <input type="text" name="search_keyword" value="<?php echo $search_keyword; ?>" placeholder="Cari buku...">
                        <button type="submit" name="search" class="btn btn-primary">Cari</button>
                    </form>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalTambahUser"> Tambah Buku</button>
                </div>
            </div>
            <div class="modal fade" id="ModalTambahUser" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Buku</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_input_buku.php"
                                method="POST">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="id buku" name="id_buku" required>
                                            <label for="floatingInput">ID Buku</label>
                                            <div class="invalid-feedback">
                                                Masukkan ID Buku
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="isbn" name="isbn" required>
                                            <label for="floatingInput">ISBN</label>
                                            <div class="invalid-feedback">
                                                Masukkan ISBN
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="judul" name="judul" required>
                                            <label for="floatingInput">Judul Buku</label>
                                            <div class="invalid-feedback">
                                                Masukkan Judul Buku
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="pengarang" name="pengarang" required>
                                            <label for="floatingInput">Pengarang</label>
                                            <div class="invalid-feedback">
                                                Masukkan Pengarang
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">

                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Penerbit" name="penerbit" required>
                                            <label for="floatingInput">Penerbit</label>
                                            <div class="invalid-feedback">
                                                Masukkan Penerbit
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Tahun Penerbit" name="tahun_terbit" required>
                                            <label for="floatingInput">Tahun Terbit</label>
                                            <div class="invalid-feedback">
                                                Masukkan Tahun Terbit
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Tempat Penerbit" name="tempat_terbit" required>
                                            <label for="floatingInput">Tempat Terbit</label>
                                            <div class="invalid-feedback">
                                                Masukkan Tempat Terbit
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Sumber" name="sumber" required>
                                            <label for="floatingInput">Sumber</label>
                                            <div class="invalid-feedback">
                                                Masukkan Sumber
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Harga" name="harga" required>
                                            <label for="floatingInput">Harga</label>
                                            <div class="invalid-feedback">
                                                Masukkan Harga
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput"
                                                placeholder="Stok" name="stok" required>
                                            <label for="floatingInput">Stok</label>
                                            <div class="invalid-feedback">
                                                Masukkan Stok
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="input_buku_validate"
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
                <div class="modal fade" id="ModalEdit<?php echo $row['no'] ?>" tabindex="-1"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Data Buku</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_edit_buku.php"
                                    method="POST">
                                    <input type="hidden" value="<?php echo $row['no'] ?>" name="no">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="ID Buku" name="id_buku" required
                                                    value="<?php echo $row['id_buku'] ?>">
                                                <label for="floatingInput">ID Buku</label>
                                                <div class="invalid-feedback">
                                                    Masukkan ID Buku
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="ISBN" name="isbn" required
                                                    value="<?php echo $row['isbn'] ?>">
                                                <label for="floatingInput">ISBN</label>
                                                <div class="invalid-feedback">
                                                    Masukkan ISBN
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="Judul Buku" name="judul" required
                                                    value="<?php echo $row['judul'] ?>">
                                                <label for="floatingInput">Judul Buku</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Judul Buku
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="Pengarang" name="pengarang" required
                                                    value="<?php echo $row['pengarang'] ?>">
                                                <label for="floatingInput">Pengarang</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Pengarang
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="Penerbit" name="penerbit" required
                                                    value="<?php echo $row['penerbit'] ?>">
                                                <label for="floatingInput">Penerbit</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Penerbit
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="Tahun Penerbit" name="tahun_terbit" required
                                                    value="<?php echo $row['tahun_terbit'] ?>">
                                                <label for="floatingInput">Tahun Terbit</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Tahun Terbit
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="Tempat Penerbit" name="tempat_terbit" required
                                                    value="<?php echo $row['tempat_terbit'] ?>">
                                                <label for="floatingInput">Tempat Terbit</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Tempat Terbit
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="Sumber" name="sumber" required
                                                    value="<?php echo $row['sumber'] ?>">
                                                <label for="floatingInput">Sumber</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Sumber
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="Harga" name="harga" required
                                                    value="<?php echo $row['harga'] ?>">
                                                <label for="floatingInput">Harga</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Harga
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput"
                                                    placeholder="Stok" name="stok" required
                                                    value="<?php echo $row['stok'] ?>">
                                                <label for="floatingInput">Stok</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Stok
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary" name="input_user_validate"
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
                <div class="modal fade" id="ModalDelete<?php echo $row['no'] ?>" tabindex="-1"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Data Buku</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_delete_buku.php"
                                    method="POST">
                                    <input type="hidden" value="<?php echo $row['no'] ?>" name="no">
                                    <div class="col-lg-12">
                                        <?php

                                        echo "Apakah anda yakin ingin menghapus buku <b>$row[judul]</b>";

                                        ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-danger" name="input_buku_validate" value="1234"
                                            <?php echo ($row['judul'] == $_SESSION['username_bps']) ? 'disabled' : '';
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
            ?>
            <div class="table-responsive">
                <table id="example" class="table table-bordered mt-3" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>ID Buku</th>
                            <th>ISBN</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Tempat Terbit</th>
                            <th>Sumber</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($result as $row) {
                        ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $row['id_buku'] ?></td>
                                <td><?php echo $row['isbn'] ?></td>
                                <td><?php echo $row['judul'] ?></td>
                                <td><?php echo $row['pengarang'] ?></td>
                                <td><?php echo $row['penerbit'] ?></td>
                                <td><?php echo $row['tahun_terbit'] ?></td>
                                <td><?php echo $row['tempat_terbit'] ?></td>
                                <td><?php echo $row['sumber'] ?></td>
                                <td><?php echo $row['harga'] ?></td>
                                <td><?php echo $row['stok'] ?></td>
                                <td class="d-flex justify-content-center">
                                        <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal"
                                            data-bs-target="#ModalEdit<?php echo $row['no'] ?>"><i
                                                class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-danger btn-sm me-1" data-bs-toggle="modal"
                                            data-bs-target="#ModalDelete<?php echo $row['no'] ?>"><i
                                                class="bi bi-trash-fill"></i></button>
                                    </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

