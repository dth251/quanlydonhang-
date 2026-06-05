<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - HanoiFlorist</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #5b5ce6;
            --primary-hover: #4a4bcd;
            --surface: #ffffff;
            --background: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --input-bg: #f8fafc;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background-color: var(--background);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* Background blobs */
        body::before,
        body::after {
            content: '';
            position: fixed;
            width: 60vw;
            height: 60vw;
            max-width: 600px;
            max-height: 600px;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(80px);
            opacity: 0.5;
            z-index: 0;
        }

        body::before {
            top: -10%;
            right: -10%;
            background: radial-gradient(circle, #818cf8 0%, rgba(129, 140, 248, 0) 70%);
        }

        body::after {
            bottom: -10%;
            left: -10%;
            background: radial-gradient(circle, #f472b6 0%, rgba(244, 114, 182, 0) 70%);
        }

        .auth-wrapper {
            width: 100%;
            max-width: 400px;
            position: relative;
            z-index: 1;
            margin: 20px 0;
        }

        /* Logo chữ */
        .auth-brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .auth-brand h1 {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.5px;
            margin: 0;
        }

        .auth-brand h1 span {
            color: var(--primary);
        }

        /* Card */
        .auth-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.08),
                0 10px 15px -3px rgba(0, 0, 0, 0.04);
        }

        /* Tabs */
        .auth-tabs {
            display: flex;
            border-bottom: 1px solid var(--border);
            margin-bottom: 32px;
            padding: 0;
        }

        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 12px 8px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            cursor: pointer;
            text-decoration: none;
            transition: color 0.2s;
            position: relative;
        }

        .auth-tab.active {
            color: var(--text-dark);
        }

        .auth-tab.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #4f46e5 0%, #f472b6 100%);
            border-radius: 2px 2px 0 0;
        }

        .auth-tab:hover:not(.active) {
            color: var(--text-dark);
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .form-label span {
            color: #ef4444;
            /* Dấu * màu đỏ */
            margin-left: 2px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text-dark);
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(91, 92, 230, 0.1);
        }

        /* Button */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: 12px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(91, 92, 230, 0.25);
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(91, 92, 230, 0.35);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            background: #cbd5e1;
            box-shadow: none;
            cursor: not-allowed;
            transform: none;
        }

        /* Alerts */
        .alert-box {
            font-size: 13px;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
            font-weight: 500;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-box.show {
            display: block;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Footer link */
        .auth-footer-link {
            text-align: center;
            margin-top: 24px;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .auth-footer-link a {
            color: var(--text-dark);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }

        .auth-footer-link a:hover {
            color: var(--primary);
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-brand">
            <h1>Hanoi<span>Florist</span></h1>
        </div>

        <div class="auth-card">
            <!-- Tabs -->
            <div class="auth-tabs">
                <a href="index.php?page=login" class="auth-tab">Đăng nhập</a>
                <a href="index.php?page=register" class="auth-tab active">Đăng ký</a>
            </div>

            <div class="alert-box alert-error" id="errorMsg"></div>
            <div class="alert-box alert-success" id="successMsg"></div>

            <form id="registerForm">
                <!-- Đã loại bỏ .section-title để form trông gọn gàng, tinh tế hơn -->

                <div class="form-group">
                    <label class="form-label" for="username">Tên đăng nhập <span>*</span></label>
                    <input class="form-control" type="text" id="username" name="username" placeholder="vd: nguyenvana"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="full_name">Họ và tên <span>*</span></label>
                    <input class="form-control" type="text" id="full_name" name="full_name" placeholder="Nguyễn Văn A"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Mật khẩu <span>*</span></label>
                    <input class="form-control" type="password" id="password" name="password"
                        placeholder="Ít nhất 6 ký tự" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Xác nhận mật khẩu <span>*</span></label>
                    <input class="form-control" type="password" id="confirm_password" name="confirm_password"
                        placeholder="Nhập lại mật khẩu" required>
                </div>

                <button type="submit" class="btn-submit" id="registerBtn">Tạo tài khoản</button>
            </form>

            <div class="auth-footer-link">
                Đã có tài khoản? <a href="index.php?page=login">Đăng nhập</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const errorEl = document.getElementById('errorMsg');
            const successEl = document.getElementById('successMsg');
            const btn = document.getElementById('registerBtn');

            errorEl.classList.remove('show');
            successEl.classList.remove('show');
            btn.textContent = 'Đang xử lý...';
            btn.disabled = true;

            const formData = new FormData(this);
            try {
                const response = await fetch('index.php?page=register', {
                    method: 'POST',
                    body: formData
                });
                const text = await response.text();

                if (response.ok) {
                    successEl.textContent = 'Đăng ký thành công! Đang chuyển hướng...';
                    successEl.classList.add('show');
                    // Reset form để tránh nhấn nhiều lần
                    this.reset();
                    setTimeout(() => { window.location.href = 'index.php?page=login'; }, 1500);
                } else {
                    errorEl.textContent = text;
                    errorEl.classList.add('show');
                    btn.textContent = 'Tạo tài khoản';
                    btn.disabled = false;
                }
            } catch (err) {
                errorEl.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
                errorEl.classList.add('show');
                btn.textContent = 'Tạo tài khoản';
                btn.disabled = false;
            }
        });
    </script>
</body>

</html>