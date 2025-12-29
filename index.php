<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if (password_verify($password, $data['password']) || $password == $data['password']) {
            $_SESSION['login'] = true;
            $_SESSION['role'] = $data['role'];
            $_SESSION['nama'] = $data['nama_lengkap'];
            $_SESSION['user_id'] = $data['id'];
            header("location:dashboard.php");
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login - KickOff Arena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* Background Image Lapangan Futsal (Contoh URL Unsplash) */
            background: url('https://images.unsplash.com/photo-1518605348435-2996d26148e8?q=80&w=1920&auto=format&fit=crop') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Overlay Gelap agar teks terbaca */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(10, 25, 60, 0.7); /* Navy Blue Tint */
            z-index: -1;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            text-align: center;
            position: relative;
        }
        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #1e3c72, #2a5298);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: -80px auto 20px auto; /* Naik ke atas card */
            box-shadow: 0 10px 20px rgba(30, 60, 114, 0.3);
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            background: #f8f9fa;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #1e3c72;
            background: #fff;
        }
        .btn-login {
            background: linear-gradient(to right, #00d25b, #00a849);
            border: none;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0, 210, 91, 0.4);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-icon">
            <i class="fas fa-futbol"></i>
        </div>
        <h3 class="fw-bold mb-1 text-dark">Selamat Datang</h3>
        <p class="text-muted mb-4 small">Sistem Manajemen KickOff Arena</p>

        <?php if(isset($error)) { echo "<div class='alert alert-danger py-2 text-start small'><i class='fas fa-exclamation-circle'></i> $error</div>"; } ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-secondary">USERNAME</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                    <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="Masukkan username" required>
                </div>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small fw-bold text-secondary">PASSWORD</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 btn-login">MASUK SEKARANG</button>
        </form>
        <div class="mt-4 text-muted small">
            &copy; 2024 KickOff Arena Futsal
        </div>
    </div>
</body>
</html>