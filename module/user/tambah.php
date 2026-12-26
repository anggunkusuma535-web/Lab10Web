
<?php

require_once __DIR__ . '/../../class/Form.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $nama === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {

        $pesan = "Nama wajib diisi, email harus valid, dan password minimal 8 karakter.";

    } else {

        try {

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            if ($db->registerUser($nama, $email, $passwordHash)) {
                $pesan = "Akun berhasil dibuat.";
            } else {
                $pesan = "Akun gagal dibuat.";
            }

        } catch (Throwable $e) {

            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan. Pastikan email belum digunakan.";

        }
    }
}

$form = new Form("", "Simpan User");

$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->addField("password", "Password", "password", [], true);

?>

<h2>Tambah Data User</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<?php $form->displayForm(); ?>

<a href="/Lab10Web/user/index">Kembali</a>
