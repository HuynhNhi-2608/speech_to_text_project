<?php
class Database {
    private $host = "127.0.0.1";
    private $db_name = "nien_luan_db"; // Thay bằng tên DB thật của bạn
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Cấu hình báo lỗi chi tiết và trả dữ liệu dạng mảng (Array)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            die("Lỗi kết nối Cơ sở dữ liệu: " . $exception->getMessage());
        }
        return $this->conn;
    }
}
?>