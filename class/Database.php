<?php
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
    }
}
