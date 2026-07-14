<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Upload File Âm Thanh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Upload bài giảng</h2>
    <div class="card p-4">
        <form id="uploadForm">
            <div class="mb-3">
                <label class="form-label">Chọn file âm thanh/video:</label>
                <input type="file" id="fileInput" class="form-control" accept="audio/*,video/*">
            </div>
            <button type="submit" class="btn btn-primary" id="uploadBtn">Xử lý với AI</button>
        </form>
        
        <p id="statusText" class="mt-3"></p>
        
        <div class="mt-4">
            <label>Kết quả chuyển đổi:</label>
            <textarea id="resultBox" class="form-control" rows="10" readonly></textarea>
        </div>
    </div>

    <script src="/speech_to_text_project/public/js/app.js"></script>
</body>
</html>