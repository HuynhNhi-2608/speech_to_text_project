document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const fileInput = document.getElementById('fileInput');
    const statusText = document.getElementById('statusText');
    const resultBox = document.getElementById('resultBox');

    if (fileInput.files.length === 0) {
        alert("Vui lòng chọn file trước!");
        return;
    }

    const formData = new FormData();
    formData.append('mediaFile', fileInput.files[0]);

    statusText.innerText = "Đang tải file lên AI, vui lòng chờ...";
    statusText.style.color = "blue";
    document.getElementById('uploadBtn').disabled = true;

    fetch('/speech_to_text_project/public/lectures/process-audio', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('uploadBtn').disabled = false;
        if (data.status === 'success') {
            statusText.innerText = "Thành công!";
            statusText.style.color = "green";
            resultBox.value = data.data;
        } else {
            statusText.innerText = "Lỗi: " + data.message;
            statusText.style.color = "red";
        }
    })
    .catch(error => {
        document.getElementById('uploadBtn').disabled = false;
        statusText.innerText = "Lỗi kết nối máy chủ!";
        statusText.style.color = "red";
    });
});