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
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT id, judul, kategori, isi, created_at FROM artikel ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, kategori, isi, created_at FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result ? $result->fetch_assoc() : null;
    }

    public function insertArtikel($judul, $kategori, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori, isi) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $judul, $kategori, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, kategori = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("sssi", $judul, $kategori, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getLastInsertId()
    {
        return $this->conn->insert_id;
    }

    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>
