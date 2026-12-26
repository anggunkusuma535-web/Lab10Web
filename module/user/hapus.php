
<?php

$id = (int)($_GET["id"] ?? 0);

if ($id > 0) {

    if ($db->deleteUser($id)) {
        echo "Data berhasil dihapus.";
    } else {
        echo "Data gagal dihapus.";
    }

} else {

    echo "ID tidak valid.";

}

?>

<br>

<a href="/Lab10Web/user/index">
    Kembali ke Data User
</a>
