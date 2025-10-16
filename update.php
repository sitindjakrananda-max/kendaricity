<?php
class Database {
    private $host = "localhost";
    private $db_name = "kendari_tour";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// Fungsi helper untuk query
function executeQuery($sql, $params = []) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch(PDOException $exception) {
        echo "Error: " . $exception->getMessage();
        return false;
    }
}

// Fungsi untuk mendapatkan semua tours aktif
function getAllTours($limit = null) {
    $sql = "SELECT * FROM tours WHERE status = 'active' ORDER BY display_order ASC";
    if ($limit) {
        $sql .= " LIMIT " . $limit;
    }
    $stmt = executeQuery($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk mendapatkan tour by ID
function getTourById($id) {
    $sql = "SELECT * FROM tours WHERE id = ? AND status = 'active'";
    $stmt = executeQuery($sql, [$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fungsi untuk mendapatkan island info
function getIslandInfo() {
    $sql = "SELECT * FROM island_info WHERE id = 1";
    $stmt = executeQuery($sql);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fungsi untuk mendapatkan pengaturan website
function getSiteSettings() {
    $sql = "SELECT * FROM site_settings WHERE id = 1";
    $stmt = executeQuery($sql);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>