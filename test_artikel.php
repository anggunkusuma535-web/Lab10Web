
<?php

require_once __DIR__ . '/class/Database.php';

$db = new Database();

if ($db->insertArtikel(
    "Belajar PHP OOP",
    "Teknologi",
    "Publish",
    "Artikel ini membahas konsep PHP OOP."
)) {
    echo "Artikel berhasil ditambahkan.<br>";
}

$artikel = $db->getAllArtikel();

echo "<h2>Daftar Artikel</h2>";

foreach ($artikel as $item) {

    echo "Judul: " .
        htmlspecialchars($item["judul"]) . "<br>";

    echo "Kategori: " .
        htmlspecialchars($item["kategori"]) . "<br>";

    echo "Status: " .
        htmlspecialchars($item["status"]) . "<br>";

    echo "<hr>";
}

$db->close();

?>
