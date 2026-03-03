<?php
include "connect.php";
$no = (isset($_POST['no'])) ? htmlentities($_POST['no']) : "";

if (!empty($_POST['input_buku_validate'])) {
    // Start transaction
    mysqli_begin_transaction($conn);

    // Backup the data with the current date
    $backup_query = mysqli_query($conn, "INSERT INTO tb_backupbuku (SELECT *, NOW() as waktu_hapus FROM tb_buku WHERE no='$no')");

    if ($backup_query) {
        // Delete the data
        $delete_query = mysqli_query($conn, "DELETE FROM tb_buku WHERE no='$no'");

        if ($delete_query) {
            mysqli_commit($conn);
            $message = '<script>alert("Data Berhasil dihapus");
                        window.location="../buku"</script>';
        } else {
            mysqli_rollback($conn);
            $message = '<script>alert("Data Gagal dihapus");
                        window.location="../buku"</script>';
        }
    } else {
        mysqli_rollback($conn);
        $message = '<script>alert("Data Gagal dihapus");
                    window.location="../buku"</script>';
    }
}
echo $message;
?>
