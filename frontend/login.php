<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Campus Event</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
* { font-family: 'Poppins', sans-serif; }
body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: radial-gradient(circle at top left, #dbeafe 0%, transparent 25%),
                radial-gradient(circle at bottom right, #ede9fe 0%, transparent 25%),
                #f8fafc;
}
.login-container {
    width: 100%;
    max-width: 1100px;
    min-height: 650px;
    display: flex;
    background: white;
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.10);
}
.left-side {
    width: 50%;
    position: relative;
    background: url("https://telkomuniversity.ac.id/wp-content/uploads/2018/09/13_lite-event-2018-1.jpg") center/cover no-repeat;
}
.overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(rgba(59,130,246,0.65), rgba(139,92,246,0.75));
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 50px;
}
.overlay h1 { font-size: 42px; font-weight: 700; }
.overlay p { font-size: 17px; opacity: 0.95; }
.right-side {
    width: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 50px;
}
.form-box { width: 100%; max-width: 400px; }
.logo {
    width: 80px;
    height: 80px;
    border-radius: 22px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 32px;
    box-shadow: 0 10px 25px rgba(59,130,246,0.25);
}
.form-control {
    height: 55px;
    border-radius: 16px;
    border: 1px solid #e5e7eb;
    background: #fafafa;
}
.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59,130,246,0.15);
}
.input-group-text {
    border-radius: 16px 0 0 16px;
    border: 1px solid #e5e7eb;
    background: #f9fafb;
}
.btn-login {
    height: 55px;
    border: none;
    border-radius: 16px;
    font-weight: 600;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
}
.btn-login:hover { transform: translateY(-2px); }
.role-info {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 14px;
    padding: 12px 16px;
    font-size: 13px;
    color: #0369a1;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}
@media (max-width: 768px) {
    .login-container { flex-direction: column; margin: 20px; }
    .left-side { width: 100%; height: 280px; }
    .right-side { width: 100%; padding: 35px; }
    .overlay { padding: 30px; }
    .overlay h1 { font-size: 32px; }
}
</style>
</head>
<body>
<div class="login-container">
    <div class="left-side">
        <div class="overlay">
            <h1>Campus Event</h1>
            <p>Kelola event kampus dengan lebih mudah, cepat, dan modern.</p>
        </div>
    </div>
    <div class="right-side">
        <div class="form-box">
            <div class="logo mb-4"><i class="fas fa-calendar-check"></i></div>
            <h3 class="fw-bold mb-2">Selamat Datang</h3>
            <p class="text-muted mb-4">Login untuk melanjutkan ke dashboard</p>
            <div class="role-info">
                <i class="fas fa-info-circle"></i>
                Login otomatis diarahkan sesuai role akun kamu
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input id="email" type="email" class="form-control" placeholder="Masukkan Email">
            </div>
            <div class="input-group mb-4">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input id="password" type="password" class="form-control" placeholder="Masukkan Password">
            </div>
            <button onclick="login()" class="btn btn-login text-white w-100">
                <i class="fas fa-sign-in-alt me-2"></i> Login
            </button>
            <div class="text-center mt-4">
                Belum punya akun? <a href="register.php" class="fw-bold text-decoration-none">Register</a>
            </div>
        </div>
    </div>
</div>
<script>
function login() {
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    
    if (!email || !password) {
        alert("Email dan password harus diisi!");
        return;
    }
    
    fetch("http://localhost:5000/api/login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email: email, password: password })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (data.user.is_banned) {
                alert("Akun Anda diblokir! Alasan: " + (data.user.alasan_ban || "Pelanggaran"));
                return;
            }
            localStorage.setItem("user", JSON.stringify(data.user));
            const userRole = (data.user.role || "").toLowerCase().trim();
            if (userRole === "admin") location.href = "dashboard.php";
            else if (userRole === "pengelola") location.href = "dashboard_pengelola.php";
            else location.href = "dashboard_user.php";
        } else {
            alert(data.message || "Login gagal, periksa email/password");
        }
    })
    .catch(err => alert("Error login: " + err));
}
</script>
</body>
</html>