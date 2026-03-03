<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar dengan Submenu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.7.2/font/bootstrap-icons.min.css">
</head>

<body>
    <style>
        body {
            background-color: #04BBFE;
        }
    </style>
</body>

</html>

<div class="col-lg-3">
    <nav class="navbar navbar-expand-lg bg-light rounded-3 mt-2">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel" style="width:250px">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav nav-pills flex-column justify-content-end flex-grow-1">

                        <!-- Menambahkan script jQuery -->
                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                        <script>
                            $(document).ready(function () {
                                // Menampilkan atau menyembunyikan submenu saat tombol ditekan
                                $('.nav-link.has-submenu').click(function () {
                                    $(this).toggleClass('active').next('.submenu').slideToggle(200);
                                });
                            });
                        </script>
                        <!-- Akhir script jQuery -->

                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && ($_GET['x'] == 'home') || !isset($_GET['x'])) ? 'active link-light' : 'link-dark'; ?>"
                                aria-current="page" href="home">
                                Dashboard</a>
                        </li>

                        <?php if ($hasil['level'] == 3 || $hasil['level'] ==1) { ?>
                            <li class="nav-item">
                                <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'tamu') ? 'active link-light' : 'link-dark'; ?>"
                                    href="tamu">Buku Tamu</a>
                            </li>
                        <?php } ?>

                        <?php if ($hasil['level'] == 2 || $hasil['level'] ==1) { ?>
                            <li class="nav-item">
                                <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'buku') ? 'active link-light' : 'link-dark'; ?>"
                                    href="buku">Data Buku</a>
                            </li>
                        <?php } ?>

                        <?php if ($hasil['level'] == 3 || $hasil['level'] ==1) { ?>
                            <li class="nav-item">
                                <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'pinjam') ? 'active link-light' : 'link-dark'; ?>"
                                    href="pinjam">Data Peminjaman</a>
                            </li>
                        <?php } ?>

                        

                        

                        <?php if ($hasil['level'] == 1) { ?>
                            <li class="nav-item">
                                <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'user') ? 'active link-light' : 'link-dark'; ?>"
                                    href="user">
                                    User</a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <div class="col-lg" style="margin-top:130px;">
                    <H6 style="padding-left:15px;">
                        Jl. Ir. H. Juanda,
                        Kampung Tanah Terban,
                        Kebun Tanah Terban,
                        Kec. Karang Baru,
                        Kabupaten Aceh Tamiang, Aceh 24456
                    </H6>
                </div>
            </div>
        </div>
    </nav>
</div>