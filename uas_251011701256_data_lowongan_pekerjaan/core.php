<?php
session_start();

// Otomatis membuat folder uploads jika belum ada (mencegah error upload file)
if (!is_dir(__DIR__ . '/uploads')) {
    mkdir(__DIR__ . '/uploads', 0777, true);
}

// 1. Kelas OOP Koneksi Database (Enkapsulasi)
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "db_lowongan_251011701256";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->dbname, $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Koneksi Database Gagal: " . $e->getMessage());
        }
        return $this->conn;
    }
}

// Inisialisasi Database global
$database = new Database();
$db = $database->getConnection();

// 2. Kelas OOP Autentikasi Pengguna
class Auth {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function register($nama, $user, $pass) {
        // Cek ketersediaan username
        $chk = $this->db->prepare("SELECT id FROM users WHERE username = ?");
        $chk->execute([$user]);
        if($chk->rowCount() > 0) return "Username sudah terdaftar!";

        $stmt = $this->db->prepare("INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)");
        return $stmt->execute([htmlspecialchars($nama), htmlspecialchars($user), password_hash($pass, PASSWORD_BCRYPT)]) ? true : "Gagal mendaftar.";
    }

    public function login($user, $pass) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($u && password_verify($pass, $u['password'])) {
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['nama_mhs'] = $u['nama_lengkap'];
            return true;
        }
        return "Username atau Password salah!";
    }
}

// 3. Kelas OOP Manajemen Data Lowongan Pekerjaan (CRUD & Statistik)
class Job {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function create($id, $perusahaan, $posisi, $gaji, $tipe, $logo, $expired, $status) {
        $stmt = $this->db->prepare("INSERT INTO lowongan (id, nama_perusahaan, posisi, gaji, tipe_kerja, logo, tgl_expired, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$id, htmlspecialchars($perusahaan), htmlspecialchars($posisi), $gaji, $tipe, $logo, $expired, $status]);
    }

    public function read($search = "") {
        $sql = "SELECT * FROM lowongan";
        if (!empty($search)) {
            $sql .= " WHERE nama_perusahaan LIKE ? OR posisi LIKE ? OR id LIKE ?";
            $stmt = $this->db->prepare($sql . " ORDER BY tgl_daftar DESC");
            $stmt->execute(["%$search%", "%$search%", "%$search%"]);
        } else {
            $stmt = $this->db->prepare($sql . " ORDER BY tgl_daftar DESC");
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne($id) {
        $stmt = $this->db->prepare("SELECT * FROM lowongan WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $perusahaan, $posisi, $gaji, $tipe, $logo, $expired, $status) {
        $stmt = $this->db->prepare("UPDATE lowongan SET nama_perusahaan=?, posisi=?, gaji=?, tipe_kerja=?, logo=?, tgl_expired=?, status=? WHERE id=?");
        return $stmt->execute([htmlspecialchars($perusahaan), htmlspecialchars($posisi), $gaji, $tipe, $logo, $expired, $status, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM lowongan WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getStats() {
        return [
            'total' => $this->db->query("SELECT COUNT(*) FROM lowongan")->fetchColumn(),
            'aktif' => $this->db->query("SELECT COUNT(*) FROM lowongan WHERE status='Aktif'")->fetchColumn(),
            'non_aktif' => $this->db->query("SELECT COUNT(*) FROM lowongan WHERE status='Tidak Aktif'")->fetchColumn()
        ];
    }
}

$authObj = new Auth($db);
$jobObj = new Job($db);

// Handler Aksi Logout Terpusat
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>