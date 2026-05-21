<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment - Luxury Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --gold: #d4af37; --gold-grad: linear-gradient(135deg, #bf953f, #fcf6ba, #b38728); --dark: #0a0a0a; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--dark); background-image: radial-gradient(circle at center, #1a1a1a 0%, #050505 100%); height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .luxury-wrapper { padding: 10px; background: var(--gold-grad); box-shadow: 0 0 50px rgba(212, 175, 55, 0.2); }
        .card { border: none; border-radius: 0; background: #1a1a1a; width: 400px; padding: 40px 25px; }
        .login-logo { width: 70px; height: 70px; background: #0a0a0a; border: 2px solid var(--gold); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; transform: rotate(45deg); }
        .login-logo i { transform: rotate(-45deg); font-size: 2rem; background: var(--gold-grad); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        h4 { font-family: 'Playfair Display', serif; color: white; font-weight: 900; letter-spacing: 2px; text-transform: uppercase; text-align: center; }
        .form-control { background: transparent; border: none; border-bottom: 1px solid #333; border-radius: 0; color: white; padding: 12px 0; font-size: 0.9rem; }
        .form-control:focus { background: transparent; box-shadow: none; border-bottom-color: var(--gold); color: white; }
        .input-group-text { background: transparent; border: none; border-bottom: 1px solid #333; color: var(--gold); }
        .btn-gold { background: var(--gold-grad); border: none; border-radius: 0; padding: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: black; transition: 0.4s; }
        .btn-gold:hover { transform: translateY(-3px); filter: brightness(1.1); }
        .btn-link { color: #666; text-decoration: none; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; display: block; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="luxury-wrapper">
        <div class="card">
            <div class="login-logo"><i class="bi bi-person-plus-fill"></i></div>
            <h4>Register</h4>
            <p class="text-center text-muted small mb-4" style="letter-spacing: 3px;">ADMIN ENROLLMENT</p>
            <form action="proses_register.php" method="POST">
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" class="form-control" name="nama" placeholder="FULL NAME" required>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" name="username" placeholder="USERNAME" required>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" class="form-control" name="password" placeholder="PASSWORD" required>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-gold">Create Account</button>
                    <a href="login.php" class="btn btn-link">Already have an account? Login</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>