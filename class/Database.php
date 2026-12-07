<?php
<<<<<<< HEAD
require_once __DIR__ . '/../config.php';
class Database
{
    private mysqli $conn;
    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->conn->set_charset('utf8mb4');
    }
    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare('SELECT id,nama,email,password_hash,role FROM users WHERE email=? LIMIT 1');
        $stmt->bind_param('s', $email); $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        $role = 'user';
        $stmt = $this->conn->prepare('INSERT INTO users (nama,email,password_hash,role) VALUES (?,?,?,?)');
        $stmt->bind_param('ssss', $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }
    public function allArticles(): array
    {
        return $this->conn->query('SELECT a.*,u.nama AS penulis FROM articles a JOIN users u ON u.id=a.user_id ORDER BY a.created_at DESC')->fetch_all(MYSQLI_ASSOC);
    }
    public function article(int $id): ?array
    {
        $stmt=$this->conn->prepare('SELECT * FROM articles WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
    public function createArticle(string $judul,string $isi,int $userId): bool
    {
        $stmt=$this->conn->prepare('INSERT INTO articles(judul,isi,user_id) VALUES(?,?,?)'); $stmt->bind_param('ssi',$judul,$isi,$userId); return $stmt->execute();
    }
    public function updateArticle(int $id,string $judul,string $isi): bool
    {
        $stmt=$this->conn->prepare('UPDATE articles SET judul=?,isi=? WHERE id=?'); $stmt->bind_param('ssi',$judul,$isi,$id); return $stmt->execute();
    }
    public function deleteArticle(int $id): bool
    {
        $stmt=$this->conn->prepare('DELETE FROM articles WHERE id=?'); $stmt->bind_param('i',$id); return $stmt->execute();
=======
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF); // error ditangani manual
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal. Periksa config.php dan pastikan MySQL berjalan.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    // Query mentah: HANYA untuk SQL tetap tanpa input pengguna
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------- users (Latihan 3) ---------- */
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        if (!$stmt) return false;
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- artikel (CRUD modul) ---------- */
    public function getAllArtikel()
    {
        $result = $this->conn->query(
            "SELECT id, judul, kategori, status, tag, isi, created_at FROM artikel ORDER BY id DESC"
        );
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, kategori, status, tag, isi FROM artikel WHERE id = ?"
        );
        if (!$stmt) return null;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return $row ?: null;
    }

    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)"
        );
        if (!$stmt) return false;
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ? WHERE id = ?"
        );
        if (!$stmt) return false;
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
    }
}
