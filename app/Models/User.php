<?php
// app/Models/User.php

class User {
    private $db;

    public function __construct($db) {
        $this->db = $db; // PDO Connection
    }

    // Kiểm tra email tồn tại
    public function emailExists($email) {
        $stmt = $this->db->prepare("SELECT Ma_ND FROM NguoiDung WHERE Email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ? true : false;
    }

    // Đăng ký tài khoản mới với Transaction
    public function register($name, $email, $password) {
        try {
            $this->db->beginTransaction();

            // 1. Mã hóa mật khẩu
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // 2. Insert NguoiDung
            $stmt = $this->db->prepare("INSERT INTO NguoiDung (TenND, MK, Email, NgayTao) VALUES (:name, :pass, :email, NOW())");
            $stmt->execute([
                'name' => $name,
                'pass' => $hashedPassword,
                'email' => $email
            ]);

            $userId = $this->db->lastInsertId();

            // 3. Tự động tạo gói lưu trữ mặc định
            $stmtStorage = $this->db->prepare("INSERT INTO GoiLuuTru (TenGoi, DungLuongDaDung, Ma_ND) VALUES ('Mặc định', 0, :userId)");
            $stmtStorage->execute(['userId' => $userId]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Register Error: " . $e->getMessage());
            return false;
        }
    }

    // Đăng nhập
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM NguoiDung WHERE Email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['MK'])) {
            return $user;
        }
        return false;
    }
}