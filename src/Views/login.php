<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Susukan Girang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');

        body { 
            background: radial-gradient(circle at top left, #4f46e5, #1e3a8a, #0f172a);
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            margin: 0;
            overflow: hidden;
        }
        body::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(79, 70, 229, 0.15);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            z-index: -1;
        }

        .login-card { 
            width: 100%; 
            max-width: 420px; 
            padding: 40px; 
            border-radius: 32px; 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .brand-logo {
            width: 90px;
            height: 90px;
            object-fit: contain;
            margin-bottom: 20px;
            filter: drop-shadow(0 8px 12px rgba(0,0,0,0.15));
        }

        .welcome-text {
            color: #1e293b;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .form-label {
            color: #475569;
            font-weight: 600;
            margin-left: 4px;
        }

        .input-group-text {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #64748b;
            border-radius: 12px 0 0 12px;
        }

        .form-control {
            border-radius: 0 12px 12px 0;
            padding: 12px;
            border-color: #e2e8f0;
            background-color: #f8fafc;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            border-color: #4f46e5;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            border: none;
            padding: 14px;
            border-radius: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca 0%, #312e81 100%);
            transform: translateY(-2px);
            box-shadow: 0 15px 20px -3px rgba(79, 70, 229, 0.5);
        }

        .alert {
            border-radius: 16px;
            border: none;
            font-weight: 600;
        }

        .back-link {
            color: #64748b;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #4f46e5;
        }
    </style>
</head>
<body>

<div class="login-card text-center">
    <div class="mb-2">
        <img src="assets/images/logo.png" alt="Logo Susukan Girang" class="brand-logo" 
             onerror="this.src='https://ui-avatars.com/api/?name=SG&background=4f46e5&color=fff&size=128'">
        <h3 class="welcome-text mb-1">Panel Admin</h3>
        <p class="text-muted small px-4">Selamat datang kembali! Silakan masuk ke akun Anda.</p>
    </div>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-<?= $_SESSION['msg_type']; ?> alert-dismissible fade show py-2 small mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['msg']; ?>
            <button type="button" class="btn-close" style="font-size: 0.5rem;" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php 
            unset($_SESSION['msg']); 
            unset($_SESSION['msg_type']); 
        ?>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="mb-3 text-start">
            <label class="form-label small">Username</label>
            <div class="input-group shadow-sm">
                <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                <input type="text" name="username" class="form-control" placeholder="admin_susukan" required autocomplete="off">
            </div>
        </div>
        
        <div class="mb-4 text-start">
            <label class="form-label small">Password</label>
            <div class="input-group shadow-sm">
                <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" name="submit_login" class="btn btn-primary w-100 mb-3">
            Masuk ke Dashboard <i class="fas fa-arrow-right ms-2"></i>
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>