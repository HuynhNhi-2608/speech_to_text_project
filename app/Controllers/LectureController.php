<?php
// app/Controllers/LectureController.php

require_once __DIR__ . '/../Services/SpeechToTextService.php';

class LectureController {

    public function processAudio() {
        header('Content-Type: application/json');
        ini_set('max_execution_time', 300); // Cho phép chạy tối đa 5 phút

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
            return;
        }

        if (!isset($_FILES['mediaFile'])) {
            echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy file tải lên.']);
            return;
        }   

        $file = $_FILES['mediaFile'];
        $fileName = basename($file['name']);
        
        // Đường dẫn tuyệt đối trỏ tới public/uploads/audios/
        $uploadDir = __DIR__ . '/../../public/uploads/audios/';
        $targetPath = $uploadDir . time() . '_' . $fileName;
        $fileType = $file['type'];

        // 1. Validate File
        $allowedTypes = ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg', 'video/mp4', 'video/mpeg', 'audio/x-m4a'];
        if (!in_array($fileType, $allowedTypes) && strpos($fileType, 'audio/') === false && strpos($fileType, 'video/') === false) {
            echo json_encode(['status' => 'error', 'message' => 'Định dạng file không hỗ trợ: ' . $fileType]);
            return;
        }

        if ($file['size'] > 100 * 1024 * 1024) { 
            echo json_encode(['status' => 'error', 'message' => 'Dung lượng file quá lớn (>100MB).']);
            return;
        }

        // 2. Lưu file tạm và gọi AI Service
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            try {
                // Khởi tạo Service
                $speechService = new SpeechToTextService();
                
                // Gọi API lấy kết quả
                $extractedText = $speechService->convertAudioToText($targetPath, $fileType, $fileName);
                
                // Trả về kết quả cho Frontend
                echo json_encode([
                    'status' => 'success',
                    'data' => $extractedText
                ]);

            } catch (Exception $e) {
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            } finally {
                // Dọn dẹp: Xóa file tạm trên server để tránh rác hệ thống
                if (file_exists($targetPath)) {
                    unlink($targetPath);
                }
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Lỗi hệ thống: Không thể ghi file. Hãy kiểm tra quyền thư mục uploads.']);
        }
    }


    public function create() {
        require_once __DIR__ . '/../Views/lectures/create.php';
    }
}