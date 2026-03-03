<?php
session_start();
include "connect.php";
$username = (isset($_POST['username'])) ? htmlentities($_POST['username']) : "";
$password = (isset($_POST['password'])) ? md5(htmlentities($_POST['password'])) : "";
if (!empty($_POST['submit_validate'])) {
    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$username' && password = '$password'");
    $hasil = mysqli_fetch_array($query);
    if ($hasil) {
        $_SESSION['username_bps'] = $username;
        $_SESSION['level_bps'] = $hasil['level'];
        $_SESSION['nohp'] = $hasil['nohp'];
        $_SESSION['nama'] = $hasil['nama'];
        $_SESSION['pelanggan'] = $hasil['id'];
        header('location:../home');
    } else { ?>
<script>
    alert('Username atau password yang anda masukkan salah');
    window.location = '../login'
</script>
<?php
    }
}
?>