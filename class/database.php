
<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException(
                "Koneksi database gagal."
            );
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Membaca seluruh data user
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan data user
    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);

        return $stmt->execute();
    }

    // Menghapus data user
    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

// Mengambil satu data berdasarkan ID
public function getUserById($id)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email FROM users WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

// Mengubah data user
public function updateUser($id, $nama, $email)
{
    $stmt = $this->conn->prepare(
        "UPDATE users SET nama = ?, email = ? WHERE id = ?"
    );

    $stmt->bind_param("ssi", $nama, $email, $id);

    return $stmt->execute();
}

    // Menutup koneksi
    public function close()
    {
        $this->conn->close();
 
       }


// Membaca semua artikel
public function getAllArtikel()
{
    $result = $this->conn->query(
        "SELECT * FROM artikel ORDER BY id DESC"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}

// Menambahkan artikel
public function insertArtikel($judul, $kategori, $status, $isi)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO artikel (judul, kategori, status, isi)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $judul,
        $kategori,
        $status,
        $isi
    );

    return $stmt->execute();
}

// Mengubah artikel
public function updateArtikel($id, $judul, $kategori, $status, $isi)
{
    $stmt = $this->conn->prepare(
        "UPDATE artikel
         SET judul = ?, kategori = ?, status = ?, isi = ?
         WHERE id = ?"
    );

    $stmt->bind_param(
        "ssssi",
        $judul,
        $kategori,
        $status,
        $isi,
        $id
    );

    return $stmt->execute();
}

// Menghapus artikel
public function deleteArtikel($id)
{
    $stmt = $this->conn->prepare(
        "DELETE FROM artikel WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    return $stmt->execute();
}


public function getAllKategori()
{
    $result = $this->conn->query(
        "SELECT * FROM kategori ORDER BY id DESC"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}

public function insertKategori($nama)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO kategori (nama_kategori) VALUES (?)"
    );

    $stmt->bind_param("s", $nama);

    return $stmt->execute();
}

public function getKategoriById($id)
{
    $stmt = $this->conn->prepare(
        "SELECT * FROM kategori WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

public function updateKategori($id, $nama)
{
    $stmt = $this->conn->prepare(
        "UPDATE kategori SET nama_kategori = ? WHERE id = ?"
    );

    $stmt->bind_param("si", $nama, $id);

    return $stmt->execute();
}

// Mencari pengguna berdasarkan email
public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users
         WHERE email = ?
         LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc() ?: null;
}

// Mendaftarkan pengguna baru
public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";

    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $nama,
        $email,
        $passwordHash,
        $role
    );

    return $stmt->execute();
}

public function searchUsers($keyword, $page = 1, $perPage = 10, $sort = 'asc')
{
    if (!in_array($perPage, [5, 10, 20], true)) $perPage = 10;
    $order = $sort === 'desc' ? 'DESC' : 'ASC';
    $like = '%' . $keyword . '%';

    $stmt = $this->conn->prepare(
        "SELECT COUNT(*) AS total FROM users WHERE nama LIKE ? OR email LIKE ?"
    );
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_assoc()['total'];

    $totalPages = (int) ceil($total / $perPage);
    $page = max(1, min($page, max(1, $totalPages)));
    $offset = ($page - 1) * $perPage;

    $stmt = $this->conn->prepare(
        "SELECT id, nama, email FROM users
         WHERE nama LIKE ? OR email LIKE ?
         ORDER BY id $order LIMIT ? OFFSET ?"
    );
    $stmt->bind_param("ssii", $like, $like, $perPage, $offset);
    $stmt->execute();

    return [
        'data' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC),
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ];
}
// Pagination dan pencarian artikel
public function searchArtikel(
    $keyword,
    $page = 1,
    $perPage = 10,
    $sort = 'terbaru'
) {
    // Validasi jumlah data
    if (!in_array($perPage, [5, 10, 20], true)) {
        $perPage = 10;
    }

    // Validasi pengurutan
    $order = [
        'terbaru' => 'DESC',
        'terlama' => 'ASC'
    ];

    if (!isset($order[$sort])) {
        $sort = 'terbaru';
    }

    $direction = $order[$sort];

    $keyword = trim($keyword);
    $like = '%' . $keyword . '%';

    // Menghitung jumlah artikel yang cocok
    $countStmt = $this->conn->prepare(
        "SELECT COUNT(*) AS total
         FROM artikel
         WHERE judul LIKE ? OR isi LIKE ?"
    );

    $countStmt->bind_param("ss", $like, $like);
    $countStmt->execute();

    $total = (int) $countStmt
        ->get_result()
        ->fetch_assoc()['total'];

    $countStmt->close();

    // Menghitung pagination
    $totalPages = (int) ceil($total / $perPage);
    $page = max(1, min((int) $page, max(1, $totalPages)));

    $offset = ($page - 1) * $perPage;

    // Mengambil data artikel
    $sql = "SELECT id, judul, isi
            FROM artikel
            WHERE judul LIKE ? OR isi LIKE ?
            ORDER BY id $direction
            LIMIT ? OFFSET ?";

    $dataStmt = $this->conn->prepare($sql);

    $dataStmt->bind_param(
        "ssii",
        $like,
        $like,
        $perPage,
        $offset
    );

    $dataStmt->execute();

    $data = $dataStmt
        ->get_result()
        ->fetch_all(MYSQLI_ASSOC);

    $dataStmt->close();

    return [
        'data' => $data,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ];
}
}

?>
