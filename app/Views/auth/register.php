<!-- app/Views/auth/register.php -->
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Đăng ký - AI Note</title>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Đăng ký tài khoản</h3>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
                    <?php endif; ?>
                    <form action="" method="POST" id="regForm">
                        <div class="mb-3">
                            <label>Họ tên</label>
                            <input type="text" name="name" class="form-control" required maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Mật khẩu (>= 8 ký tự)</label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                        </div>
                        <div class="mb-3">
                            <label>Nhập lại mật khẩu</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" id="btnSubmit">Đăng ký</button>
                    </form>
                    <div class="mt-3 text-center"><a href="/login">Đã có tài khoản? Đăng nhập</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('regForm').onsubmit = function() {
        document.getElementById('btnSubmit').disabled = true;
        document.getElementById('btnSubmit').innerText = 'Đang xử lý...';
    };
</script>
</body>
</html>