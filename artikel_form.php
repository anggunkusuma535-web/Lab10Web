
<?php

require_once __DIR__ . '/class/Form.php';

$form = new Form("proses_artikel.php", "Simpan Artikel");

$form->addField(
    "judul",
    "Judul Artikel",
    "text",
    [],
    true
);

$form->addField(
    "kategori",
    "Kategori",
    "select",
    [
        "" => "-- Pilih Kategori --",
        "Teknologi" => "Teknologi",
        "Pendidikan" => "Pendidikan",
        "Olahraga" => "Olahraga"
    ],
    true
);

$form->addField(
    "status",
    "Status",
    "radio",
    [
        "Draft" => "Draft",
        "Publish" => "Publish"
    ],
    true
);

$form->addField(
    "tag",
    "Tag Artikel",
    "checkbox",
    [
        "PHP" => "PHP",
        "HTML" => "HTML",
        "CSS" => "CSS"
    ]
);

$form->addField(
    "isi",
    "Isi Artikel",
    "textarea",
    [],
    true
);

?>

<h2>Form Artikel</h2>

<?php $form->displayForm(); ?>
