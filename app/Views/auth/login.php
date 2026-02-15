<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(270deg, #1e3c72, #2a5298, #ff6a00, #ff0000, #00c6ff, #0072ff);
            background-size: 1200% 1200%;
            animation: bgShift 20s ease infinite;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        @keyframes bgShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-container {
            background: rgba(255,255,255,0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0,0,0,0.4);
            width: 380px;
            text-align: center;
            position: relative;
            z-index: 1;
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.8s ease;
        }

        .login-container.show {
            transform: scale(1);
            opacity: 1;
        }

        .login-container h2 {
            margin-bottom: 25px;
            color: #2a5298;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            font-size: 16px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .input-group input:focus {
            border-color: #00c6ff;
            box-shadow: 0 0 12px #00c6ff, 0 0 20px #0072ff;
            outline: none;
        }

        .login-container button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #0072ff, #00c6ff);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s, box-shadow 0.3s;
        }

        .login-container button:hover {
            background: linear-gradient(90deg, #ff6a00, #ff0000);
            transform: translateY(-2px);
            box-shadow: 0 0 15px #ff6a00, 0 0 25px #ff0000;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
            font-size: 14px;
            animation: shake 0.3s;
        }

        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            50% { transform: translateX(5px); }
            75% { transform: translateX(-5px); }
            100% { transform: translateX(0); }
        }
    </style>
</head>
<body>
    <div class="login-container" id="loginBox">
        <h2>Login Admin</h2>
        <?php if(session()->getFlashdata('error')): ?>
            <p class="error-message"><?= session()->getFlashdata('error') ?></p>
        <?php endif; ?>
        <form method="post" action="<?= base_url('auth/attemptLogin') ?>">
            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>

    <script>
        // Animasi muncul box login
        window.addEventListener('DOMContentLoaded', () => {
            document.getElementById('loginBox').classList.add('show');
        });

        // Efek klik tombol
        const btn = document.querySelector('button');
        btn.addEventListener('click', () => {
            btn.style.transform = 'scale(0.95)';
            setTimeout(() => btn.style.transform = 'scale(1)', 150);
        });
    </script>
</body>
</html>
