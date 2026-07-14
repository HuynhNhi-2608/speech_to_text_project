<?php
// app/Controllers/AuthController.php

class AuthController {
    private $userModel;

   public function __construct() { 
        require_once __DIR__ . '/../../config/database.php';
        require_once __DIR__ . '/../Models/User.php';
        
        $database = new Database();
        $db = $database->getConnection();
        
        // 2. Tên biến ở đây phải khớp y hệt
        $this->userModel = new User($db); 
    }
    public function showRegister() {
        require_once __DIR__ . '/../Views/auth/register.php';
    }
    public function showLogin() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function handleRegister() {
        $errors = [];
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validate (A1)
        if (empty($name) || strlen($name) > 100) $errors[] = "Tên không hợp lệ (1-100 ký tự).";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email không đúng định dạng.";
        if (strlen($password) < 8) $errors[] = "Mật khẩu phải tối thiểu 8 ký tự.";
        if ($password !== $confirm_password) $errors[] = "Xác nhận mật khẩu không khớp.";
        
        if ($this->userModel->emailExists($email)) $errors[] = "Email này đã được đăng ký.";

        if (empty($errors)) {
            if ($this->userModel->register($name, $email, $password)) {
                header('Location: /speech_to_text_project/public/login');
                exit;
            } else {
                $errors[] = "Lỗi hệ thống, vui lòng thử lại sau.";
            }
        }
        
        require_once 'app/Views/auth/register.php';
    }

    public function handleLogin() {
        session_start();
        $errors = [];
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Chống Brute-force (A2)
        if (isset($_SESSION['lock_until']) && $_SESSION['lock_until'] > time()) {
            $remaining = ceil(($_SESSION['lock_until'] - time()) / 60);
            $errors[] = "Tài khoản bị tạm khóa. Vui lòng thử lại sau $remaining phút.";
        } else {
            $user = $this->userModel->login($email, $password);

            if ($user) {
                // Thành công: Reset đếm lỗi
                unset($_SESSION['login_attempts'], $_SESSION['lock_until']);
                session_regenerate_id(true); // Chống Session Fixation
                $_SESSION['Ma_ND'] = $user['Ma_ND'];
                $_SESSION['TenND'] = $user['TenND'];
                header('Location: /speech_to_text_project/public/');
                exit;
            } else {
                // Thất bại: Tăng số lần thử
                $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
                if ($_SESSION['login_attempts'] >= 5) {
                    $_SESSION['lock_until'] = time() + 300; // Khóa 5 phút
                    $errors[] = "Bạn đã nhập sai quá nhiều lần. Tạm khóa 5 phút.";
                } else {
                    $errors[] = "Email hoặc mật khẩu không đúng.";
                }
            }
        }
        require_once 'app/Views/auth/login.php';
    }

    public function logout() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Method not allowed");
        }
        session_start();
        session_unset();
        session_destroy();
        header('Location: /speech_to_text_project/public/login');
        exit;
    }
}