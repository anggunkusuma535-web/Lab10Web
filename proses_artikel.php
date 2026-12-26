
<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $kategori = $_POST["kategori"] ?? "";
    $status = $_POST["status"] ?? "";
    $tag = $_POST["tag"] ?? [];
    $isi = trim($_POST["isi"] ?? "");

    $error = [];

    if ($judul === "") {
        $error[] = "Judul wajib diisi.";
    }

    if ($kategori === "") {
        $error[] = "Kategori wajib dipilih.";
    }

    if ($status === "") {
        $error[] = "Status wajib dipilih.";
    }

    if ($isi === "") {
        $error[] = "Isi artikel wajib diisi.";
    }

    if (!empty($error)) {

        foreach ($error as $pesan) {
            echo htmlspecialchars($pesan) . "<br>";
        }

    } else {

        echo "Artikel berhasil divalidasi.";

    }

} else {

    echo "Tidak ada data dikirim.";

}

?>
