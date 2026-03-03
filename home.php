<?php
include "proses/connect.php";
?>


<style>
    .card-header {
        
        font-weight: bold;
        
    }

    .chart {
        position: relative;
        height: 400px;
        width: 100%;
    }
</style>
<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
           Dashboard
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 mb-3">
                    <div class="card">
                        <div class="card-header text-center">
                            <i class="fas fa-users"></i> Statistik Pengunjung
                        </div>
                        <div class="card-body">
                            <?php
                            // deklarasi Tanggal
                            $tgl_sekarang = date('Y-m-d');
                            $kemarin = date('Y-m-d', strtotime('-1 day', strtotime($tgl_sekarang)));
                            $seminggu = date('Y-m-d H:i:s', strtotime('-1 week +1 day', strtotime($tgl_sekarang)));
                            $sekarang = date('Y-m-d H:i:s');
                            $bulan_ini = date('m');

                            // persiapan query tampilkan jumlah data pengunjung
                            $tgl_sekarang_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_tamu WHERE tanggal LIKE '%$tgl_sekarang%'"))[0];
                            $kemarin_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_tamu WHERE tanggal LIKE '%$kemarin%'"))[0];
                            $seminggu_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_tamu WHERE tanggal BETWEEN '$seminggu' AND '$sekarang'"))[0];
                            $sebulan_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_tamu WHERE month(tanggal) = '$bulan_ini'"))[0];
                            $keseluruhan_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_tamu"))[0];
                            ?>

                            <div class="chart">
                                <canvas id="pengunjungChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-3">
                    <div class="card">
                        <div class="card-header text-center">
                            <i class="fas fa-book"></i> Statistik Peminjaman Buku
                        </div>
                        <div class="card-body">
                            <?php
                            // deklarasi Tanggal
                            $tgl_sekarang1 = date('Y-m-d');
                            $kemarin1 = date('Y-m-d', strtotime('-1 day', strtotime($tgl_sekarang1)));
                            $seminggu1 = date('Y-m-d H:i:s', strtotime('-1 week +1 day', strtotime($tgl_sekarang1)));
                            $sekarang1 = date('Y-m-d H:i:s');
                            $bulan_ini1 = date('m');

                            // persiapan query tampilkan jumlah data peminjaman
                            $tgl_sekarang1_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_pinjam WHERE tanggal_pinjam LIKE '%$tgl_sekarang1%'"))[0];
                            $kemarin1_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_pinjam WHERE tanggal_pinjam LIKE '%$kemarin1%'"))[0];
                            $seminggu1_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_pinjam WHERE tanggal_pinjam BETWEEN '$seminggu1' AND '$sekarang1'"))[0];
                            $sebulan1_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_pinjam WHERE month(tanggal_pinjam) = '$bulan_ini1'"))[0];
                            $keseluruhan1_count = mysqli_fetch_array(mysqli_query($conn, "SELECT count(*) FROM tb_pinjam"))[0];
                            ?>

                            <div class="chart">
                                <canvas id="peminjamanChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const ctx1 = document.getElementById('pengunjungChart').getContext('2d');
                    const pengunjungChart = new Chart(ctx1, {
                        type: 'bar',
                        data: {
                            labels: ['Hari Ini', 'Kemarin', 'Minggu Ini', 'Bulan Ini', 'Keseluruhan'],
                            datasets: [{
                                label: 'Jumlah Pengunjung',
                                data: [<?= $tgl_sekarang_count ?>, <?= $kemarin_count ?>, <?= $seminggu_count ?>, <?= $sebulan_count ?>, <?= $keseluruhan_count ?>],
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                    align: 'center'
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function (context) {
                                            let label = context.dataset.label || '';
                                            if (label) {
                                                label += ': ';
                                            }
                                            if (context.parsed.y !== null) {
                                                label += new Intl.NumberFormat().format(context.parsed.y);
                                            }
                                            return label;
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function (value) {
                                            return new Intl.NumberFormat().format(value);
                                        }
                                    }
                                }
                            }
                        }
                    });

                    const ctx2 = document.getElementById('peminjamanChart').getContext('2d');
                    const peminjamanChart = new Chart(ctx2, {
                        type: 'line',
                        data: {
                            labels: ['Hari Ini', 'Kemarin', 'Minggu Ini', 'Bulan Ini', 'Keseluruhan'],
                            datasets: [{
                                label: 'Jumlah Peminjaman Buku',
                                data: [<?= $tgl_sekarang1_count ?>, <?= $kemarin1_count ?>, <?= $seminggu1_count ?>, <?= $sebulan1_count ?>, <?= $keseluruhan1_count ?>],
                                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                                borderColor: 'rgba(255, 99, 132, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                    align: 'center'
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function (context) {
                                            let label = context.dataset.label || '';
                                            if (label) {
                                                label += ': ';
                                            }
                                            if (context.parsed.y !== null) {
                                                label += new Intl.NumberFormat().format(context.parsed.y);
                                            }
                                            return label;
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function (value) {
                                            return new Intl.NumberFormat().format(value);
                                        }
                                    }
                                }
                            }
                        }
                    });
                });
            </script>

            <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        </div>
    </div>
</div>