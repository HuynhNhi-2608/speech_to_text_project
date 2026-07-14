<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Router.php';

$router = new Router();

// KHAI BÁO CÁC ĐƯỜNG DẪN (ROUTES)
// Auth
$router->add('GET', '/login', 'AuthController@showLogin');
$router->add('POST', '/login', 'AuthController@login');

// Home
$router->add('GET', '/', 'HomeController@index');

// Lectures (Chức năng ghi âm cốt lõi)
$router->add('GET', '/lectures', 'LectureController@index');
$router->add('GET', '/lectures/create', 'LectureController@create');
$router->add('POST', '/lectures/process-audio', 'LectureController@processAudio'); // Route gọi API AI

// Khai báo các Route cho Auth
$router->add('GET', '/register', 'AuthController@showRegister'); // Hàm showRegister chỉ cần require view register
$router->add('POST', '/register', 'AuthController@handleRegister');
$router->add('GET', '/login', 'AuthController@showLogin');       // Hàm showLogin chỉ cần require view login
$router->add('POST', '/login', 'AuthController@handleLogin');
$router->add('POST', '/logout', 'AuthController@logout');

// Chạy bộ định tuyến
$router->dispatch();
?>