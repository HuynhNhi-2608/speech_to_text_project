<?php
// app/Services/SpeechToTextService.php

require_once __DIR__ . '/../../config/api_keys.php';

class SpeechToTextService {
    
    private $apiKey;

    public function __construct() {
        $this->apiKey = GCP_API_KEY;
    }

    /**
     * Xử lý file âm thanh và trả về văn bản thông qua Gemini API
     */
    public function convertAudioToText($filePath, $mimeType, $fileName) {
        $fileData = file_get_contents($filePath);
        
        // ==========================================
        // BƯỚC A: TẢI FILE LÊN GOOGLE GEMINI FILE API
        // ==========================================
        $chUpload = curl_init("https://generativelanguage.googleapis.com/upload/v1beta/files?key=" . $this->apiKey);
        $metadata = json_encode(["file" => ["display_name" => $fileName]], JSON_UNESCAPED_UNICODE);
        $boundary = "===GeminiAPI_Boundary_" . md5(uniqid()) . "===";
        
        $data = "--" . $boundary . "\r\n"
              . "Content-Type: application/json; charset=UTF-8\r\n\r\n"
              . $metadata . "\r\n"
              . "--" . $boundary . "\r\n"
              . "Content-Type: " . $mimeType . "\r\n\r\n"
              . $fileData . "\r\n"
              . "--" . $boundary . "--\r\n";

        curl_setopt($chUpload, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($chUpload, CURLOPT_POST, true);
        // Lưu ý: Trên môi trường XAMPP localhost có thể để false, lên server thật BẮT BUỘC phải đổi thành true
        curl_setopt($chUpload, CURLOPT_SSL_VERIFYPEER, false); 
        curl_setopt($chUpload, CURLOPT_HTTPHEADER, [
            "X-Goog-Upload-Protocol: multipart", 
            "Content-Type: multipart/related; boundary=" . $boundary,
            "Content-Length: " . strlen($data)
        ]);
        curl_setopt($chUpload, CURLOPT_POSTFIELDS, $data);
        
        $uploadRes = curl_exec($chUpload);
        if (curl_errno($chUpload)) {
            $error = curl_error($chUpload);
            curl_close($chUpload);
            throw new Exception("Lỗi kết nối cURL (Upload): " . $error);
        }
        
        $uploadData = json_decode($uploadRes, true);
        curl_close($chUpload);

        if (!isset($uploadData['file']['uri'])) {
            throw new Exception("Lỗi từ Google API (Upload): " . $uploadRes);
        }

        $fileUri = $uploadData['file']['uri'];

        // ==========================================
        // BƯỚC B: GỌI GEMINI ĐỂ TRÍCH XUẤT VĂN BẢN
        // ==========================================
        $prompt = "Hãy chuyển đổi nội dung âm thanh/video này thành văn bản chi tiết. Giữ nguyên ngữ cảnh và các ý chính.";
        
        $chGenerate = curl_init("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $this->apiKey);
        $payload = json_encode([
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt],
                        ["file_data" => ["mime_type" => $mimeType, "file_uri" => $fileUri]]
                    ]
                ]
            ]
        ]);

        curl_setopt($chGenerate, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($chGenerate, CURLOPT_POST, true);
        curl_setopt($chGenerate, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($chGenerate, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($chGenerate, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($chGenerate);
        if (curl_errno($chGenerate)) {
            $error = curl_error($chGenerate);
            curl_close($chGenerate);
            throw new Exception("Lỗi kết nối cURL (Generate): " . $error);
        }
        
        $result = json_decode($response, true);
        curl_close($chGenerate);

        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            return $result['candidates'][0]['content']['parts'][0]['text'];
        } else {
            throw new Exception("AI không thể xử lý nội dung. Phản hồi: " . $response);
        }
    }
}