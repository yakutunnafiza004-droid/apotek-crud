<?php
require '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = mysqli_prepare(
        $connection,
        "DELETE FROM kategori_obat WHERE id_kategori = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        header("Location: index.php?error=relasi");
        exit;
    }
}

header("Location: index.php");
exit;
?>