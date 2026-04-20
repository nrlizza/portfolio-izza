<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: data.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi!";
    } else {
        $query = pg_query_params(
            $conn,
            "SELECT username, password FROM users_login WHERE username = $1 LIMIT 1",
            array($username)
        );

        if ($query && pg_num_rows($query) > 0) {
            $user = pg_fetch_assoc($query);
            $storedPassword = $user['password'];
            $passwordValid = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);

            if ($passwordValid) {
                session_regenerate_id(true);
                $_SESSION['login'] = true;
                $_SESSION['username'] = $user['username'];
                header("Location: data.php");
                exit;
            }
        }

        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #26215C;
            position: relative;
            overflow: hidden;
        }

        /* Decorative blobs */
        body::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(167,59,226,0.25), transparent 70%);
            top: -120px; left: -120px;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: absolute;
            width: 420px; height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,83,126,0.22), transparent 70%);
            bottom: -100px; right: -80px;
            pointer-events: none;
        }

        /* Grid dot pattern */
        .bg-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 32px 32px;
            pointer-events: none;
        }

        /* Login card */
        .login-card {
            position: relative;
            z-index: 10;
            background: rgba(255,255,255,0.97);
            border-radius: 24px;
            padding: 44px 40px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 32px 80px rgba(20,15,60,0.45);
        }

        /* Logo / icon */
        .card-logo {
            width: 52px; height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #534AB7, #D4537E);
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            margin: 0 auto 20px;
        }

        .card-title {
            text-align: center;
            font-size: 22px;
            font-weight: 800;
            color: #26215C;
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .card-sub {
            text-align: center;
            font-size: 13px;
            color: #7f6b9a;
            margin-bottom: 28px;
        }

        /* Error */
        .error-box {
            background: #FBEAF0;
            border: 1px solid rgba(153,53,86,0.25);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            color: #993556;
            font-weight: 500;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Form group */
        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3C3489;
            margin-bottom: 6px;
            letter-spacing: 0.02em;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid rgba(83,74,183,0.2);
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            color: #26215C;
            background: #FAFAFE;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
        }

        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            color: #b0a8cc;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #534AB7;
            box-shadow: 0 0 0 3px rgba(83,74,183,0.14);
            background: #fff;
        }

        /* Password wrapper for show/hide */
        .input-wrap {
            position: relative;
        }

        .toggle-pw {
            position: absolute;
            right: 13px; top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #9a8fbe;
            padding: 0;
            line-height: 1;
        }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #534AB7, #D4537E);
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.01em;
            box-shadow: 0 8px 24px rgba(83,74,183,0.35);
            transition: opacity 0.15s, transform 0.12s, box-shadow 0.2s;
        }

        .btn-login:hover {
            opacity: 0.93;
            transform: translateY(-1px);
            box-shadow: 0 12px 28px rgba(83,74,183,0.42);
        }

        .btn-login:active {
            transform: translateY(0);
        }

       
        @media (max-width: 480px) {
            .login-card {
                margin: 16px;
                padding: 36px 24px 28px;
            }
        }
    </style>
</head>
<body>

<div class="bg-pattern"></div>

<div class="login-card">
    <div class="card-logo">🛡️</div>
    <h1 class="card-title">Login Admin</h1>
    <p class="card-sub">Masuk ke panel pengelola data</p>

    <?php if (isset($error)): ?>
    <div class="error-box">
        ⚠️ <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="form-group">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="Masukkan username"
                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                required
                autocomplete="username"
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrap">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                    autocomplete="current-password"
                >
                <button type="button" class="toggle-pw" onclick="togglePw()" id="toggleBtn" title="Tampilkan password">👁️</button>
            </div>
        </div>

        <button type="submit" name="login" class="btn-login">Login</button>
    </form>

</div>

<script>
function togglePw() {
    var pw = document.getElementById('password');
    var btn = document.getElementById('toggleBtn');
    if (pw.type === 'password') {
        pw.type = 'text';
        btn.textContent = '🙈';
    } else {
        pw.type = 'password';
        btn.textContent = '👁️';
    }
}
</script>

</body>
</html>