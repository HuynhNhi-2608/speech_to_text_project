<?php
// export_code.php
// Script gộp code dự án và vẽ sơ đồ thư mục để prompt cho AI

$outputFile = 'project_context_export.txt';
$projectDir = __DIR__;

// 1. Các định dạng file cho phép đọc nội dung
$allowedExtensions = ['php', 'js', 'css', 'json', 'sql', 'htaccess', 'md'];

// 2. Các thư mục và file BẮT BUỘC BỎ QUA (Bảo mật & Tránh rác)
$excludePaths = [
    '/vendor/',                   // Bỏ qua thư viện ngoài
    '/node_modules/',             // Bỏ qua thư viện Node
    '/.git/',                     // Bỏ qua lịch sử Git
    '/public/uploads/',           // Bỏ qua file âm thanh/ảnh
    '/config/api_keys.php',       // BẢO MẬT: Không xuất API Key
    '/export_code.php',           // Bỏ qua chính file script này
    '/project_context_export.txt' // Bỏ qua file kết quả
];

// Hàm kiểm tra xem một đường dẫn có bị cấm không
function isExcluded($relativePath, $excludePaths) {
    $normalizedPath = '/' . str_replace('\\', '/', $relativePath);
    foreach ($excludePaths as $exclude) {
        if (strpos($normalizedPath, $exclude) === 0 || strpos($normalizedPath, $exclude) !== false) {
            return true;
        }
    }
    return false;
}

// Hàm vẽ sơ đồ cây thư mục (ASCII Tree)
function buildDirectoryTree($dir, $projectDir, $excludePaths, $prefix = '') {
    $treeString = "";
    $items = array_diff(scandir($dir), ['.', '..']);
    
    // Lọc bỏ các mục bị cấm trước khi vẽ
    $filteredItems = [];
    foreach ($items as $item) {
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        $relativePath = str_replace($projectDir . DIRECTORY_SEPARATOR, '', $path);
        
        if (!isExcluded($relativePath, $excludePaths)) {
            $filteredItems[] = $item;
        }
    }
    
    $count = count($filteredItems);
    $i = 0;
    foreach ($filteredItems as $item) {
        $i++;
        $isLast = ($i == $count);
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        
        $treeString .= $prefix . ($isLast ? '└── ' : '├── ') . $item . "\n";
        
        if (is_dir($path)) {
            $treeString .= buildDirectoryTree($path, $projectDir, $excludePaths, $prefix . ($isLast ? '    ' : '│   '));
        }
    }
    return $treeString;
}

// Bắt đầu tạo nội dung
$fileContent = "========================================================\n";
$fileContent .= "TÓM TẮT KIẾN TRÚC VÀ MÃ NGUỒN DỰ ÁN\n";
$fileContent .= "Thời gian xuất: " . date('Y-m-d H:i:s') . "\n";
$fileContent .= "========================================================\n\n";

// 3. Vẽ sơ đồ thư mục
$projectName = basename($projectDir);
$fileContent .= "### 1. SƠ ĐỒ CẤU TRÚC THƯ MỤC:\n";
$fileContent .= $projectName . "/\n";
$fileContent .= buildDirectoryTree($projectDir, $projectDir, $excludePaths);
$fileContent .= "\n========================================================\n\n";
$fileContent .= "### 2. CHI TIẾT MÃ NGUỒN TỪNG FILE:\n";

// 4. Đọc nội dung từng file
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($projectDir));
$filesProcessed = 0;

foreach ($rii as $file) {
    if ($file->isDir()) continue;

    $filePath = $file->getPathname();
    $relativePath = str_replace($projectDir . DIRECTORY_SEPARATOR, '', $filePath);
    $relativePath = str_replace('\\', '/', $relativePath);

    // Bỏ qua file bị cấm
    if (isExcluded($relativePath, $excludePaths)) continue;

    $ext = pathinfo($filePath, PATHINFO_EXTENSION);
    $filename = basename($filePath);

    // Chỉ đọc các file code hợp lệ
    if (in_array(strtolower($ext), $allowedExtensions) || $filename === '.htaccess') {
        
        // Tạo Header chỉ dẫn file cực kỳ rõ ràng cho AI
        $fileContent .= "\n\n";
        $fileContent .= "/******************************************************************\n";
        $fileContent .= " * ĐỊA CHỈ FILE: " . $relativePath . "\n";
        $fileContent .= " ******************************************************************/\n\n";
        
        $fileContent .= file_get_contents($filePath) . "\n";
        $filesProcessed++;
    }
}

// Ghi ra file
if (file_put_contents($outputFile, $fileContent)) {
    echo "<h2 style='color: green;'>✅ Xuất mã nguồn thành công!</h2>";
    echo "<p>Đã vẽ sơ đồ thư mục và gộp <strong>{$filesProcessed}</strong> file.</p>";
    echo "<p>Hãy mở file: <b>{$outputFile}</b>, copy toàn bộ và gửi cho AI.</p>";
} else {
    echo "<h2 style='color: red;'>❌ Lỗi!</h2>";
    echo "<p>Không thể ghi file. Kiểm tra lại quyền thư mục.</p>";
}
?>