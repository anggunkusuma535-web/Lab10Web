
<?php

echo "<h2>Daftar Kategori</h2>";

$kategori = $db->getAllKategori();

echo '<a href="/Lab10Web/kategori/tambah">
      Tambah Kategori</a>';

echo "<ul>";

foreach ($kategori as $item) {

    $id = (int)$item["id"];

    echo "<li>";

    echo htmlspecialchars($item["nama_kategori"]);

    echo ' - <a href="/Lab10Web/kategori/ubah?id=' .
         $id . '">Ubah</a>';

    echo "</li>";
}

echo "</ul>";

?>
