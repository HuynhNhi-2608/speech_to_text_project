let mediaRecorder;
let audioChunks = [];

const recordBtn = document.getElementById('recordBtn');
const stopBtn = document.getElementById('stopBtn');
const statusText = document.getElementById('statusText');
const resultBox = document.getElementById('resultBox');

if (recordBtn && stopBtn) {
    recordBtn.addEventListener('click', async () => {
        try {
            // Xin quyền sử dụng Micro
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            mediaRecorder = new MediaRecorder(stream);
            audioChunks = [];

            mediaRecorder.ondataavailable = event => {
                if (event.data.size > 0) {
                    audioChunks.push(event.data);
                }
            };

            mediaRecorder.onstop = () => {
                // Khi dừng, gom data lại thành Blob (file âm thanh)
                const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                uploadAudio(audioBlob);
            };

            mediaRecorder.start();
            recordBtn.disabled = true;
            stopBtn.disabled = false;
            statusText.innerText = "Đang ghi âm... Hãy nói gì đó.";
            statusText.style.color = "red";
        } catch (err) {
            alert("Không thể truy cập Micro. Hãy kiểm tra quyền trên trình duyệt: " + err.message);
        }
    });

    stopBtn.addEventListener('click', () => {
        mediaRecorder.stop();
        recordBtn.disabled = false;
        stopBtn.disabled = true;
        statusText.innerText = "Đang gửi lên AI để xử lý. Vui lòng chờ...";
        statusText.style.color = "blue";
    });
}

function uploadAudio(blob) {
    const formData = new FormData();
    // Tạo file tạm có tên recording.webm từ Blob
    formData.append('mediaFile', blob, 'recording.webm');

    // Bắn AJAX qua Route của Controller
    fetch('/speech_to_text_project/public/lectures/process-audio', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            statusText.innerText = "Hoàn tất! Đã chuyển đổi âm thanh thành chữ.";
            statusText.style.color = "green";
            if (resultBox) {
                resultBox.value = data.data; // Hiển thị text trả về vào một textarea
            }
        } else {
            statusText.innerText = "Lỗi AI: " + data.message;
            statusText.style.color = "red";
        }
    })
    .catch(error => {
        statusText.innerText = "Lỗi kết nối tới máy chủ!";
        statusText.style.color = "red";
        console.error(error);
    });
}