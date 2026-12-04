
<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = htmlspecialchars(
        $_POST["nama"] ?? "",
        ENT_QUOTES,
        "UTF-8"
    );

    $email = htmlspecialchars(
        $_POST["email"] ?? "",
        ENT_QUOTES,
        "UTF-8"
    );

    $tanggal = htmlspecialchars(
        $_POST["tanggal_lahir"] ?? "",
        ENT_QUOTES,
        "UTF-8"
    );

    $jenisKelamin = htmlspecialchars(
        $_POST["jenis_kelamin"] ?? "",
        ENT_QUOTES,
        "UTF-8"
    );

    $agama = htmlspecialchars(
        $_POST["agama"] ?? "",
        ENT_QUOTES,
        "UTF-8"
    );

    $alamat = htmlspecialchars(
        $_POST["alamat"] ?? "",
        ENT_QUOTES,
        "UTF-8"
    );

    $hobi = $_POST["hobi"] ?? [];

    echo "<h2>Data Mahasiswa Berhasil Diterima</h2>";

    echo "Nama: $nama <br>";
    echo "Email: $email <br>";
    echo "Tanggal Lahir: $tanggal <br>";
    echo "Jenis Kelamin: $jenisKelamin <br>";
    echo "Agama: $agama <br>";
    echo "Alamat: $alamat <br>";

    echo "Hobi: ";

    foreach ($hobi as $item) {
        echo htmlspecialchars($item, ENT_QUOTES, "UTF-8") . " ";
    }

} else {
    echo "Tidak ada data yang dikirim.";
}

?>