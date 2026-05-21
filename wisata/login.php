<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --gold-primary: #d4af37;
            --gold-gradient: linear-gradient(135deg, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            --dark-obsidian: #0a0a0a;
            --dark-accent: #1a1a1a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--dark-obsidian);
            background-image: radial-gradient(circle at center, #1a1a1a 0%, #050505 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        .luxury-wrapper {
            position: relative;
            padding: 10px;
            background: var(--gold-gradient);
            border-radius: 0;
            box-shadow: 0 0 50px rgba(212, 175, 55, 0.2);
        }

        .card {
            border: none;
            border-radius: 0;
            background: var(--dark-accent);
            width: 400px;
            padding: 40px 20px;
            position: relative;
        }

        .card-header {
            background: transparent;
            border: none;
            text-align: center;
            padding-bottom: 30px;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            background: var(--dark-obsidian);
            border: 2px solid var(--gold-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transform: rotate(45deg);
        }

        .login-logo i {
            transform: rotate(-45deg);
            font-size: 2.5rem;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        h4 {
            font-family: 'Playfair Display', serif;
            color: white;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .sub-title {
            color: var(--gold-primary);
            font-size: 0.75rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            opacity: 0.8;
        }

        .form-label {
            color: #888;
            text-transform: uppercase;
            font-size: 0.65rem;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .form-control {
            background: transparent;
            border: none;
            border-bottom: 1px solid #333;
            border-radius: 0;
            color: white;
            padding: 12px 0;
            transition: all 0.4s;
        }

        .form-control:focus {
            background: transparent;
            box-shadow: none;
            border-bottom-color: var(--gold-primary);
            color: white;
        }

        .input-group-text {
            background: transparent;
            border: none;
            border-bottom: 1px solid #333;
            border-radius: 0;
            color: var(--gold-primary);
        }

        .btn-login {
            background: var(--gold-gradient);
            border: none;
            border-radius: 0;
            padding: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: black;
            margin-top: 20px;
            transition: 0.5s;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(170, 119, 28, 0.4);
            filter: brightness(1.1);
        }

        .btn-back {
            color: #555;
            text-decoration: none;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: block;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: var(--gold-primary);
        }

        .modal-content {
            background: var(--dark-accent);
            border: 2px solid var(--gold-primary);
            border-radius: 0;
            color: white;
        }
    </style>
</head>

<body>

    <div class="luxury-wrapper">
        <div class="card">
            <div class="card-header">
                <div class="login-logo">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h4>Akses Admin</h4>
                <div class="sub-title">Panel Administrator</div>
            </div>
            <div class="card-body p-4">
                <form id="loginForm" action="ceklogin.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label">Nama Pengguna</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" name="username" placeholder="USERNAME" required autocomplete="off">
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="form-label">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                            <input type="password" class="form-control" name="password" placeholder="PASSWORD" required>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-login shadow">Masuk</button>
                        
                        <a href="register.php" class="btn btn-back text-center" style="color: var(--gold-primary); font-weight: 600;">
                            <i class="bi bi-person-plus me-1"></i> Buat Akun Baru
                        </a>

                        <a href="index.php" class="btn btn-back text-center">
                            <i class="bi bi-chevron-left me-1"></i> Beranda
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>