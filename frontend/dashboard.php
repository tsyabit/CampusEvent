<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - Campus Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:
    radial-gradient(circle at top left,#dbeafe 0%,transparent 25%),
    radial-gradient(circle at bottom right,#ede9fe 0%,transparent 25%),
    #f8fafc;
}

.navbar-custom{
    background:rgba(255,255,255,.85);
    backdrop-filter:blur(20px);
    border-bottom:1px solid #eef2f7;
    box-shadow:0 8px 30px rgba(0,0,0,.05);
}

.brand-icon{
    width:45px;
    height:45px;
    border-radius:14px;
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    box-shadow:0 10px 25px rgba(59,130,246,.25);
}

.btn{
    border-radius:16px;
    font-weight:500;
}

.btn-primary{
    background:linear-gradient(135deg,#3b82f6,#6366f1);
    border:none;
}

.btn-warning{
    background:linear-gradient(135deg,#f59e0b,#f97316);
    border:none;
    color:white;
}

.page-header{
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(20px);
    border:none;
    border-radius:24px;
    box-shadow:0 10px 40px rgba(0,0,0,.08);
    padding:32px;
    animation:fadeUp .6s ease;
}

.dashboard-card{
    background:white;
    border:none;
    border-radius:24px;
    box-shadow:0 10px 40px rgba(0,0,0,.08);
    padding:25px;
    height:100%;
    transition:.3s;
    animation:fadeUp .6s ease;
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.card-icon{
    width:58px;
    height:58px;
    border-radius:18px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:25px;
    margin-bottom:18px;
}

.icon-blue{
    background:#dbeafe;
    color:#2563eb;
}

.icon-green{
    background:#dcfce7;
    color:#16a34a;
}

.icon-purple{
    background:#ede9fe;
    color:#7c3aed;
}

.icon-orange{
    background:#ffedd5;
    color:#ea580c;
}

.card-title-text{
    color:#6b7280;
    font-size:15px;
    margin-bottom:8px;
}

.number{
    font-size:38px;
    font-weight:700;
    color:#111827;
}

.event-name{
    font-size:20px;
    font-weight:600;
    color:#111827;
}

.summary-section{
    background:white;
    border:none;
    border-radius:24px;
    box-shadow:0 10px 40px rgba(0,0,0,.08);
    padding:30px;
    animation:fadeUp .6s ease;
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>
</head>

<body>

<script>
// ===== GUARD: hanya admin yang boleh masuk =====
const __user = JSON.parse(localStorage.getItem("user"));
if (!__user) {
    location.href = "login.php";
} else if (__user.role !== "admin") {
    location.href = "dashboard_user.php";
}
</script>

<nav class="navbar navbar-expand-lg navbar-custom py-3">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark">
            <div class="brand-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            Campus Event Management
        </a>

        <div class="d-flex align-items-center gap-2">

            <!-- Info user yang login -->
            <div style="
                background:linear-gradient(135deg,#ede9fe,#dbeafe);
                border-radius:999px;
                padding:8px 18px;
                font-size:14px;
                font-weight:600;
                color:#7c3aed;
                display:flex;
                align-items:center;
                gap:8px;">
                <i class="fas fa-user-shield"></i>
                <span id="namaAdmin">Admin</span>
            </div>

            <a href="event.php" class="btn btn-primary px-4">
                <i class="fas fa-calendar-days me-1"></i>
                Daftar Event
            </a>
            
            <!-- Tombol logout -->
            <button onclick="logout()" style="
                height:40px;
                border-radius:12px;
                border:1.5px solid #e5e7eb;
                background:white;
                color:#6b7280;
                font-size:14px;
                font-weight:500;
                padding:0 16px;
                cursor:pointer;
                transition:.2s;"
                onmouseover="this.style.borderColor='#fca5a5';this.style.color='#ef4444';this.style.background='#fff5f5';"
                onmouseout="this.style.borderColor='#e5e7eb';this.style.color='#6b7280';this.style.background='white';">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </button>

        </div>

    </div>
</nav>

<div class="container py-4">

    <div class="page-header mb-4">

        <h2 class="fw-bold mb-1">
            Dashboard
        </h2>

        <p class="text-muted mb-0">
            Ringkasan data utama pada sistem Campus Event
        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-3">

            <div class="dashboard-card">

                <div class="card-icon icon-blue">
                    <i class="fas fa-calendar-days"></i>
                </div>

                <div class="card-title-text">
                    Total Event
                </div>

                <div id="totalEvent" class="number">
                    0
                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="dashboard-card">

                <div class="card-icon icon-green">
                    <i class="fas fa-users"></i>
                </div>

                <div class="card-title-text">
                    Total User
                </div>

                <div id="totalUser" class="number">
                    0
                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="dashboard-card">

                <div class="card-icon icon-purple">
                    <i class="fas fa-user-check"></i>
                </div>

                <div class="card-title-text">
                    Total Pendaftaran
                </div>

                <div id="totalPendaftaran" class="number">
                    0
                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="dashboard-card">

                <div class="card-icon icon-orange">
                    <i class="fas fa-fire"></i>
                </div>

                <div class="card-title-text">
                    Event Paling Ramai
                </div>

                <div id="eventPalingRamai" class="event-name">
                    -
                </div>

            </div>

        </div>

    </div>

    <div class="summary-section mt-4">

        <h5 class="fw-semibold mb-2">
            <i class="fas fa-chart-line text-primary me-2"></i>
            Ringkasan Sistem
        </h5>

        <p class="text-muted mb-0">
            Dashboard ini menampilkan statistik utama dari sistem, seperti jumlah event,
            jumlah user, jumlah pendaftaran, dan event dengan peserta terbanyak.
        </p>

    </div>

</div>
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-white border-danger shadow rounded-4 p-4">
                <h5 class="text-danger fw-bold mb-3"><i class="fas fa-user-slash"></i> Blokir Pengelola Scam</h5>
                <div class="mb-3">
                    <label class="form-label text-muted">ID / Email Pengelola</label>
                    <input type="text" id="banUserEmail" class="form-control" placeholder="Masukkan email pengelola">
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Alasan Bukti Tindakan Curang</label>
                    <textarea id="banAlasan" class="form-control" rows="3" placeholder="Contoh: Mengadakan event fiktif / berbayar palsu."></textarea>
                </div>
                <button onclick="prosesBlacklist()" class="btn btn-danger w-100 rounded-pill fw-bold">Blacklist & Blokir</button>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card bg-white shadow rounded-4 p-4">
                <h5 class="text-warning fw-bold mb-3"><i class="fas fa-journal-whills"></i> Catatan Dashboard Log Pengelola Curang (Blacklist)</h5>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-danger">
                            <tr>
                                <th>Nama Pengelola</th>
                                <th>Email</th>
                                <th>Catatan Kasus / Alasan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="logScamGrid">
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fungsi Admin untuk mem-banned pengelola via API Node.js ke MongoDB
function prosesBlacklist() {
    const email = document.getElementById("banUserEmail").value;
    const alasan = document.getElementById("banAlasan").value;

    if(!email || !alasan) return alert("Harap isi semua kolom!");

    fetch("http://localhost:5000/api/admin/blacklist-pengelola", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email: email, alasan_ban: alasan })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            alert("Pengelola berhasil diblokir & dimasukkan ke daftar hitam!");
            loadLogScam(); // Reload tabel log
        } else {
            alert(data.message);
        }
    });
}

// Mengambil data pengelola yang status banned-nya aktif dari MongoDB Compass
function loadLogScam() {
    fetch("http://localhost:5000/api/admin/banned-users")
    .then(res => res.json())
    .then(data => {
        let html = "";
        if(data.success && data.users.length > 0) {
            data.users.forEach(u => {
                html += `<tr>
                    <td><strong>${u.nama}</strong></td>
                    <td>${u.email}</td>
                    <td class="text-danger small">${u.alasan_ban || "Terindikasi Scam"}</td>
                    <td><span class="badge bg-danger">BANNED</span></td>
                </tr>`;
            });
        } else {
            html = `<tr><td colspan="4" class="text-center text-muted">Belum ada catatan pengelola curang.</td></tr>`;
        }
        document.getElementById("logScamGrid").innerHTML = html;
    });
}
loadLogScam();
</script>

<script>
// Tampilkan nama admin di navbar
const __currentUser = JSON.parse(localStorage.getItem("user"));
if (__currentUser) {
    document.getElementById("namaAdmin").innerText = __currentUser.nama || "Admin";
}

// Fungsi logout
function logout() {
    if (confirm("Yakin ingin keluar?")) {
        localStorage.removeItem("user");
        location.href = "login.php";
    }
}

// Fetch data dashboard
fetch("http://localhost:5000/api/dashboard")
.then(res => res.json())
.then(data => {

    document.getElementById("totalEvent").innerText =
    data.totalEvent;

    document.getElementById("totalUser").innerText =
    data.totalUser;

    document.getElementById("totalPendaftaran").innerText =
    data.totalPendaftaran;

    document.getElementById("eventPalingRamai").innerText =
    data.eventPalingRamai || "-";

})
.catch(err => {
    alert("Gagal mengambil data dashboard");
    console.log(err);
});


</script>

</body>
</html>