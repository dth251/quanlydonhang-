<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - HanoiFlorist</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #5b5ce6;
            /* Màu xanh tím giống logo Florist */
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
            overflow: hidden;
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
            /* Màu cho chữ Hanoi */
            letter-spacing: -0.5px;
            margin: 0;
        }

        .auth-brand h1 span {
            color: var(--primary);
            /* Màu cho chữ Florist */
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

        /* Tabs giống trong ảnh (gạch chân) */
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

        /* Thanh gạch chân cho tab đang active */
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
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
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
            margin-top: 8px;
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

        /* Alert */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13px;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
            font-weight: 500;
        }

        .alert-error.show {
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
        <!-- Logo Text -->
        <div class="auth-brand">
            <h1>Hanoi<span>Florist</span></h1>
        </div>

        <div class="auth-card">
            <!-- Tabs -->
            <div class="auth-tabs">
                <a href="index.php?page=login" class="auth-tab active">Đăng nhập</a>
                <a href="index.php?page=register" class="auth-tab">Đăng ký</a>
            </div>

            <div class="alert-error" id="errorMsg"></div>

            <form id="loginForm">
                <div class="form-group">
                    <label class="form-label" for="username">Tên đăng nhập</label>
                    <input class="form-control" type="text" id="username" name="username"
                        placeholder="Nhập tên đăng nhập" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Mật khẩu</label>
                    <input class="form-control" type="password" id="password" name="password"
                        placeholder="Nhập mật khẩu" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn-submit" id="loginBtn">Đăng nhập</button>
            </form>

            <div class="auth-footer-link">
                Chưa có tài khoản? <a href="index.php?page=register">Đăng ký ngay</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const errorEl = document.getElementById('errorMsg');
            const btn = document.getElementById('loginBtn');
            errorEl.classList.remove('show');
            btn.textContent = 'Đang đăng nhập...';
            btn.disabled = true;

            const formData = new FormData(this);
            try {
                const response = await fetch('index.php?page=login', {
                    method: 'POST',
                    body: formData
                });
                const text = await response.text();
                if (response.ok) {
                    try {
                        const data = JSON.parse(text);
                        if (data.role === 'CUSTOMER') {
                            window.location.href = 'index.php?page=home';
                        } else {
                            window.location.href = 'index.php?page=dashboard';
                        }
                    } catch {
                        window.location.href = 'index.php?page=dashboard';
                    }
                } else {
                    errorEl.textContent = text;
                    errorEl.classList.add('show');
                    btn.textContent = 'Đăng nhập';
                    btn.disabled = false;
                }
            } catch (err) {
                errorEl.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
                errorEl.classList.add('show');
                btn.textContent = 'Đăng nhập';
                btn.disabled = false;
            }
        });
    </script>
</body>

</html>