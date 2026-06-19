<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Peserta - Campus Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*{
    font-family:'Poppins',sans-serif;
    box-sizing:border-box;
}

:root{
    --blue:#3b82f6;
    --purple:#8b5cf6;
    --green:#22c55e;
    --orange:#f97316;
    --pink:#ec4899;
    --dark:#111827;
    --muted:#6b7280;
    --bg:#f8fafc;
    --white:#ffffff;
}

body{
    min-height:100vh;
    background:
        radial-gradient(circle at top left,#dbeafe 0%,transparent 25%),
        radial-gradient(circle at bottom right,#ede9fe 0%,transparent 25%),
        var(--bg);
}

/* ===== NAVBAR ===== */
.navbar-custom{
    background:rgba(255,255,255,.90);
    backdrop-filter:blur(20px);
    border-bottom:1px solid #eef2f7;
    box-shadow:0 4px 24px rgba(0,0,0,.05);
    padding:14px 0;
    position:sticky;
    top:0;
    z-index:100;
}

.brand-icon{
    width:42px;
    height:42px;
    border-radius:13px;
    background:linear-gradient(135deg,var(--blue),var(--purple));
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:18px;
    box-shadow:0 6px 16px rgba(59,130,246,.30);
}

.user-pill{
    background:linear-gradient(135deg,#ede9fe,#dbeafe);
    border-radius:999px;
    padding:8px 18px;
    font-size:14px;
    font-weight:600;
    color:var(--purple);
    display:flex;
    align-items:center;
    gap:8px;
}

.btn-logout{
    height:40px;
    border-radius:12px;
    border:1.5px solid #e5e7eb;
    background:white;
    color:var(--muted);
    font-size:14px;
    font-weight:500;
    padding:0 16px;
    transition:.2s;
}

.btn-logout:hover{
    border-color:#fca5a5;
    color:#ef4444;
    background:#fff5f5;
}

/* ===== HERO BANNER ===== */
.hero-banner{
    background:linear-gradient(135deg,var(--blue) 0%,var(--purple) 100%);
    border-radius:28px;
    padding:40px 44px;
    color:white;
    position:relative;
    overflow:hidden;
    animation:fadeUp .6s ease;
}

.hero-banner::before{
    content:'';
    position:absolute;
    width:320px;
    height:320px;
    background:rgba(255,255,255,.07);
    border-radius:50%;
    top:-80px;
    right:-60px;
}

.hero-banner::after{
    content:'';
    position:absolute;
    width:200px;
    height:200px;
    background:rgba(255,255,255,.05);
    border-radius:50%;
    bottom:-60px;
    left:30%;
}

.hero-title{
    font-size:30px;
    font-weight:800;
    margin-bottom:6px;
}

.hero-sub{
    font-size:15px;
    opacity:.85;
    margin-bottom:22px;
}

.hero-btn{
    background:white;
    color:var(--blue);
    border:none;
    border-radius:14px;
    padding:12px 26px;
    font-weight:700;
    font-size:14px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:8px;
    transition:.25s;
    box-shadow:0 6px 20px rgba(0,0,0,.15);
}

.hero-btn:hover{
    transform:translateY(-2px);
    color:var(--blue);
}

.hero-badge{
    position:absolute;
    top:28px;
    right:44px;
    background:rgba(255,255,255,.18);
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.30);
    border-radius:14px;
    padding:10px 18px;
    font-size:13px;
    font-weight:600;
}

/* ===== STAT CARDS ===== */
.stat-card{
    background:white;
    border-radius:22px;
    padding:24px;
    box-shadow:0 8px 32px rgba(0,0,0,.07);
    display:flex;
    align-items:center;
    gap:18px;
    transition:.3s;
    animation:fadeUp .6s ease;
    height:100%;
}

.stat-card:hover{
    transform:translateY(-4px);
    box-shadow:0 16px 48px rgba(0,0,0,.10);
}

.stat-icon{
    width:56px;
    height:56px;
    border-radius:16px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:22px;
    flex-shrink:0;
}

.si-blue{ background:#dbeafe; color:#2563eb; }
.si-green{ background:#dcfce7; color:#16a34a; }
.si-purple{ background:#ede9fe; color:#7c3aed; }

.stat-num{
    font-size:32px;
    font-weight:800;
    color:var(--dark);
    line-height:1;
}

.stat-label{
    font-size:13px;
    color:var(--muted);
    margin-top:4px;
}

/* ===== SECTION HEADER ===== */
.section-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
}

.section-title{
    font-size:18px;
    font-weight:700;
    color:var(--dark);
}

.see-all{
    font-size:13px;
    font-weight:600;
    color:var(--blue);
    text-decoration:none;
}

.see-all:hover{ text-decoration:underline; }

/* ===== EVENT CARDS ===== */
.event-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(290px,1fr));
    gap:20px;
}

.event-card{
    background:white;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 8px 32px rgba(0,0,0,.07);
    transition:.3s;
    animation:fadeUp .6s ease;
    display:flex;
    flex-direction:column;
}

.event-card:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 50px rgba(0,0,0,.12);
}

.event-card-img{
    height:130px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:42px;
    position:relative;
}

.event-card-body{
    padding:20px;
    flex:1;
    display:flex;
    flex-direction:column;
}

.event-tag{
    display:inline-flex;
    align-items:center;
    gap:5px;
    font-size:11px;
    font-weight:600;
    padding:5px 12px;
    border-radius:999px;
    margin-bottom:10px;
    width:fit-content;
}

.tag-seminar{ background:#dbeafe; color:#1d4ed8; }
.tag-workshop{ background:#dcfce7; color:#15803d; }
.tag-lomba{ background:#fef9c3; color:#a16207; }
.tag-pelatihan{ background:#ede9fe; color:#6d28d9; }
.tag-default{ background:#f3f4f6; color:#374151; }

.event-name{
    font-size:15px;
    font-weight:700;
    color:var(--dark);
    margin-bottom:8px;
    line-height:1.4;
}

.event-meta{
    font-size:12px;
    color:var(--muted);
    display:flex;
    align-items:center;
    gap:5px;
    margin-bottom:5px;
}

.event-meta i{
    width:14px;
    color:var(--blue);
}

.kuota-bar{
    height:6px;
    border-radius:999px;
    background:#f3f4f6;
    margin:12px 0 6px;
    overflow:hidden;
}

.kuota-fill{
    height:100%;
    border-radius:999px;
    background:linear-gradient(90deg,var(--blue),var(--purple));
}

.kuota-text{
    font-size:11px;
    color:var(--muted);
}

.btn-daftar{
    margin-top:auto;
    padding-top:14px;
}

.btn-daftar a{
    display:block;
    text-align:center;
    background:linear-gradient(135deg,var(--blue),#6366f1);
    color:white;
    border-radius:12px;
    padding:10px;
    font-size:13px;
    font-weight:600;
    text-decoration:none;
    transition:.2s;
}

.btn-daftar a:hover{
    transform:translateY(-1px);
    box-shadow:0 6px 16px rgba(59,130,246,.35);
    color:white;
}

/* ===== RIWAYAT CARDS ===== */
.riwayat-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
    gap:20px;
}

.riwayat-card{
    background:white;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 8px 32px rgba(0,0,0,.07);
    transition:.3s;
}

.riwayat-card:hover{
    transform:translateY(-3px);
    box-shadow:0 16px 40px rgba(0,0,0,.12);
}

.riwayat-header{
    padding:16px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #f0f0f0;
}

.riwayat-body{
    padding:20px;
}

.riwayat-title{
    font-size:16px;
    font-weight:700;
    color:var(--dark);
    margin-bottom:12px;
}

.riwayat-meta{
    font-size:13px;
    color:var(--muted);
    margin-bottom:8px;
    display:flex;
    align-items:center;
    gap:8px;
}

.riwayat-meta i{
    width:16px;
    color:var(--blue);
}

.btn-batal{
    width:100%;
    padding:10px;
    border-radius:14px;
    background:#fee2e2;
    color:#dc2626;
    border:none;
    font-weight:600;
    font-size:13px;
    transition:.2s;
}

.btn-batal:hover{
    background:#fecaca;
    transform:translateY(-1px);
}

/* ===== EMPTY STATE ===== */
.empty-state{
    text-align:center;
    padding:48px 20px;
    color:var(--muted);
}

.empty-state i{
    font-size:48px;
    opacity:.25;
    margin-bottom:14px;
    display:block;
}

.empty-state p{
    font-size:14px;
}

/* ===== QUICK ACCESS ===== */
.quick-card{
    background:white;
    border-radius:20px;
    box-shadow:0 8px 32px rgba(0,0,0,.07);
    padding:24px;
    text-align:center;
    transition:.3s;
    text-decoration:none;
    display:block;
    animation:fadeUp .6s ease;
}

.quick-card:hover{
    transform:translateY(-4px);
    box-shadow:0 16px 40px rgba(0,0,0,.10);
}

.quick-icon{
    width:60px;
    height:60px;
    border-radius:18px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:24px;
    margin:0 auto 14px;
}

.quick-label{
    font-size:13px;
    font-weight:600;
    color:var(--dark);
}

/* ===== LOADING SKELETON ===== */
.skeleton{
    background:linear-gradient(90deg,#f3f4f6 25%,#e5e7eb 50%,#f3f4f6 75%);
    background-size:200% 100%;
    animation:shimmer 1.4s infinite;
    border-radius:8px;
}

@keyframes shimmer{
    0%{ background-position:200% 0; }
    100%{ background-position:-200% 0; }
}

@keyframes fadeUp{
    from{ opacity:0; transform:translateY(24px); }
    to{ opacity:1; transform:translateY(0); }
}

/* Stagger */
.stat-card:nth-child(1){ animation-delay:.05s; }
.stat-card:nth-child(2){ animation-delay:.10s; }
.stat-card:nth-child(3){ animation-delay:.15s; }

.event-card:nth-child(1){ animation-delay:.05s; }
.event-card:nth-child(2){ animation-delay:.12s; }
.event-card:nth-child(3){ animation-delay:.19s; }
.event-card:nth-child(4){ animation-delay:.26s; }

@media(max-width:768px){
    .hero-title{ font-size:22px; }
    .hero-badge{ display:none; }
    .hero-banner{ padding:28px; }
    .event-grid{ grid-template-columns:1fr; }
    .riwayat-grid{ grid-template-columns:1fr; }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar-custom">
    <div class="container d-flex justify-content-between align-items-center">

        <a class="d-flex align-items-center gap-2 text-decoration-none" href="dashboard_user.php">
            <div class="brand-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <span class="fw-bold text-dark">Campus Event</span>
        </a>

        <div class="d-flex align-items-center gap-2">
            <div class="user-pill">
                <i class="fas fa-user-circle"></i>
                <span id="namaUser">Peserta</span>
            </div>
            <button class="btn-logout" onclick="logout()">
                <i class="fas fa-sign-out-alt me-1"></i>Keluar
            </button>
        </div>

    </div>
</nav>

<div class="container py-4">

    <!-- HERO -->
    <div class="hero-banner mb-4">
        <div class="hero-badge">
            <i class="fas fa-star me-1"></i> Peserta Aktif
        </div>
        <div class="hero-title" id="greetUser">Halo, Selamat Datang!</div>
        <div class="hero-sub">Temukan dan ikuti event kampus terbaru di sini.</div>
        <a href="event.php" class="hero-btn">
            <i class="fas fa-compass"></i>
            Jelajahi Semua Event
        </a>
    </div>

    <!-- STATS -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon si-blue">
                    <i class="fas fa-calendar-days"></i>
                </div>
                <div>
                    <div id="statTotalEvent" class="stat-num">-</div>
                    <div class="stat-label">Total Event Tersedia</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon si-green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div id="statTerdaftar" class="stat-num">-</div>
                    <div class="stat-label">Event Saya Ikuti</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon si-purple">
                    <i class="fas fa-fire"></i>
                </div>
                <div>
                    <div id="statPopuler" class="stat-num" style="font-size:16px;font-weight:700;">-</div>
                    <div class="stat-label">Event Paling Populer</div>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK ACCESS -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <a href="event.php" class="quick-card">
                <div class="quick-icon" style="background:#dbeafe;color:#2563eb;">
                    <i class="fas fa-calendar-days"></i>
                </div>
                <div class="quick-label">Semua Event</div>
            </a>
        </div>

        <div class="col-6 col-md-3">
            <a href="event.php?kategori=Seminar" class="quick-card">
                <div class="quick-icon" style="background:#dcfce7;color:#16a34a;">
                    <i class="fas fa-chalkboard-user"></i>
                </div>
                <div class="quick-label">Seminar</div>
            </a>
        </div>

        <div class="col-6 col-md-3">
            <a href="event.php?kategori=Workshop" class="quick-card">
                <div class="quick-icon" style="background:#ede9fe;color:#7c3aed;">
                    <i class="fas fa-screwdriver-wrench"></i>
                </div>
                <div class="quick-label">Workshop</div>
            </a>
        </div>

        <div class="col-6 col-md-3">
            <a href="event.php?kategori=Lomba" class="quick-card">
                <div class="quick-icon" style="background:#fef9c3;color:#a16207;">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="quick-label">Lomba</div>
            </a>
        </div>
    </div>

    <!-- EVENT TERBARU -->
    <div class="section-header">
        <div class="section-title">
            <i class="fas fa-bolt text-warning me-2"></i>Event Terbaru
        </div>
        <a href="event.php" class="see-all">Lihat Semua →</a>
    </div>

    <div id="eventGrid" class="event-grid mb-5">
        <!-- Skeleton loading akan diganti JavaScript -->
        <div class="skeleton-card" style="background:white;border-radius:22px;padding:20px;">
            <div class="skeleton" style="height:130px;border-radius:14px;margin-bottom:14px;"></div>
            <div class="skeleton" style="height:14px;width:60%;margin-bottom:8px;"></div>
            <div class="skeleton" style="height:20px;width:85%;margin-bottom:8px;"></div>
            <div class="skeleton" style="height:12px;width:70%;"></div>
        </div>
    </div>

    <!-- RIWAYAT PENDAFTARAN -->
    <div class="section-header">
        <div class="section-title">
            <i class="fas fa-history text-primary me-2"></i>Riwayat Pendaftaran Saya
        </div>
    </div>

    <div id="riwayatContainer">
        <div id="riwayatGrid" class="riwayat-grid"></div>
        <div id="riwayatKosong" class="empty-state" style="display:none;">
            <i class="fas fa-calendar-times"></i>
            <p class="text-secondary fw-medium mb-1">Kamu belum mendaftar event apapun.</p>
            <p class="text-muted small mb-4">Yuk cari kegiatan menarik dan ikut bergabung sekarang!</p>
            <a href="event.php" class="btn btn-primary rounded-pill px-4 py-2">
                <i class="fas fa-search me-2"></i>Cari Event Sekarang
            </a>
        </div>
    </div>

</div>

<script>
// ==================== VARIABEL GLOBAL ====================
let __currentUser = null;
let currentUserId = null;

// ==================== AUTHENTICATION GUARD ====================
function checkAuth() {
    __currentUser = JSON.parse(localStorage.getItem("user"));
    
    if (!__currentUser) {
        alert("Silakan login terlebih dahulu.");
        location.href = "login.php";
        return false;
    }
    
    if (__currentUser.role !== "peserta") {
        alert("Akses Ditolak! Halaman ini khusus untuk peserta.");
        if (__currentUser.role === "admin") {
            location.href = "dashboard.php";
        } else if (__currentUser.role === "pengelola") {
            location.href = "dashboard_pengelola.php";
        } else {
            location.href = "login.php";
        }
        return false;
    }
    
    currentUserId = __currentUser._id;
    return true;
}

// ==================== LOGOUT ====================
function logout() {
    if (confirm("Yakin ingin keluar?")) {
        localStorage.removeItem("user");
        location.href = "login.php";
    }
}

// ==================== UPDATE USER INFO ====================
function updateUserInfo() {
    if (__currentUser) {
        document.getElementById("namaUser").innerText = __currentUser.nama || "Peserta";
        document.getElementById("greetUser").innerHTML = `Halo, ${__currentUser.nama || "Peserta"}!`;
    }
}

// ==================== LOAD STATISTIK ====================
function loadStats() {
    if (!currentUserId) return;
    
    fetch(`http://localhost:5000/api/user/stats/${currentUserId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById("statTotalEvent").innerText = data.totalEvents || 0;
                document.getElementById("statTerdaftar").innerText = data.myRegistrations || 0;
                document.getElementById("statPopuler").innerHTML = data.popularEvent || "-";
            }
        })
        .catch(err => console.error("Gagal load stats:", err));
}

// ==================== RENDER EVENT GRID ====================
function renderEventGrid(events) {
    if (!events || events.length === 0) {
        document.getElementById("eventGrid").innerHTML = `
            <div class="empty-state" style="grid-column:1/-1;">
                <i class="fas fa-folder-open"></i>
                <p>Belum ada event tersedia</p>
            </div>
        `;
        return;
    }
    
    let html = "";
    events.forEach(event => {
        // Hitung persentase kuota
        const kuotaAwal = event.kuota_awal || event.kuota;
        const sisaKuota = event.kuota;
        const persenKuota = kuotaAwal > 0 ? ((kuotaAwal - sisaKuota) / kuotaAwal) * 100 : 0;
        
        // Tentukan warna background berdasarkan kategori
        const kategori = (event.kategori || "").toLowerCase();
        let bgColor = "linear-gradient(135deg, #3b82f6, #8b5cf6)";
        if (kategori.includes("seminar")) bgColor = "linear-gradient(135deg, #3b82f6, #06b6d4)";
        else if (kategori.includes("workshop")) bgColor = "linear-gradient(135deg, #10b981, #14b8a6)";
        else if (kategori.includes("lomba")) bgColor = "linear-gradient(135deg, #f59e0b, #ef4444)";
        
        html += `
            <div class="event-card">
                <div class="event-card-img" style="background: ${bgColor};">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="event-card-body">
                    <div class="event-tag tag-${kategori || 'default'}">${event.kategori || 'Event'}</div>
                    <div class="event-name">${escapeHtml(event.nama_event)}</div>
                    <div class="event-meta"><i class="fas fa-calendar-day"></i> ${event.tanggal || '-'}</div>
                    <div class="event-meta"><i class="fas fa-location-dot"></i> ${escapeHtml(event.lokasi) || '-'}</div>
                    <div class="kuota-bar"><div class="kuota-fill" style="width:${persenKuota}%"></div></div>
                    <div class="kuota-text">Sisa Kuota: ${sisaKuota} / ${kuotaAwal}</div>
                    <div class="btn-daftar"><a href="detail_event.php?id=${event._id}">Detail & Daftar</a></div>
                </div>
            </div>
        `;
    });
    document.getElementById("eventGrid").innerHTML = html;
}

// ==================== LOAD EVENTS ====================
function loadEvents() {
    fetch("http://localhost:5000/api/events")
        .then(res => res.json())
        .then(events => {
            // Ambil 4 event terbaru (berdasarkan _id terbesar = terbaru)
            const latestEvents = events.slice(-4).reverse();
            renderEventGrid(latestEvents);
        })
        .catch(err => {
            console.error("Gagal load events:", err);
            document.getElementById("eventGrid").innerHTML = `
                <div class="empty-state" style="grid-column:1/-1;">
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                    <p>Gagal memuat data event</p>
                </div>
            `;
        });
}

// ==================== LOAD RIWAYAT PENDAFTARAN ====================
function loadRiwayat() {
    if (!currentUserId) return;
    
    fetch(`http://localhost:5000/api/my-registrations/${currentUserId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.registrations.length > 0) {
                document.getElementById("riwayatGrid").style.display = "grid";
                document.getElementById("riwayatKosong").style.display = "none";
                
                let html = "";
                data.registrations.forEach(reg => {
                    // Tentukan warna badge berdasarkan kategori
                    const kategori = (reg.kategori || "").toLowerCase();
                    let badgeClass = "bg-primary";
                    let emoji = "🎉";
                    
                    if (kategori.includes("lomba")) {
                        badgeClass = "bg-warning text-dark";
                        emoji = "🏆";
                    } else if (kategori.includes("seminar")) {
                        badgeClass = "bg-info text-white";
                        emoji = "🎓";
                    } else if (kategori.includes("workshop")) {
                        badgeClass = "bg-success text-white";
                        emoji = "🛠️";
                    }
                    
                    html += `
                        <div class="riwayat-card">
                            <div class="riwayat-header">
                                <span class="badge ${badgeClass} rounded-pill px-3 py-1 small">${reg.kategori || 'Event'}</span>
                                <span style="font-size: 1.5rem;">${emoji}</span>
                            </div>
                            <div class="riwayat-body">
                                <div class="riwayat-title">${escapeHtml(reg.nama_event)}</div>
                                <div class="riwayat-meta">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>${reg.tanggal || '-'}</span>
                                </div>
                                <div class="riwayat-meta mb-3">
                                    <i class="fas fa-location-dot"></i>
                                    <span>${escapeHtml(reg.lokasi) || '-'}</span>
                                </div>
                                <button class="btn-batal" onclick="batalIkutEvent('${reg.registration_id}')">
                                    <i class="fas fa-minus-circle me-1"></i> Batalkan Keikutsertaan
                                </button>
                            </div>
                        </div>
                    `;
                });
                document.getElementById("riwayatGrid").innerHTML = html;
            } else {
                document.getElementById("riwayatGrid").style.display = "none";
                document.getElementById("riwayatGrid").innerHTML = "";
                document.getElementById("riwayatKosong").style.display = "block";
            }
        })
        .catch(err => {
            console.error("Gagal memuat riwayat:", err);
            document.getElementById("riwayatGrid").innerHTML = "";
            document.getElementById("riwayatKosong").style.display = "block";
        });
}

// ==================== BATAL IKUT EVENT ====================
function batalIkutEvent(registrationId) {
    if (confirm("Apakah Anda yakin ingin membatalkan pendaftaran event ini? Kuota akan dikembalikan.")) {
        fetch(`http://localhost:5000/api/register-event/${registrationId}`, { 
            method: "DELETE" 
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if (data.success) {
                loadRiwayat(); // Reload riwayat
                loadStats();   // Reload statistik
                loadEvents();  // Reload event untuk update kuota
            }
        })
        .catch(err => {
            alert("Gagal membatalkan pendaftaran");
            console.error(err);
        });
    }
}

// ==================== ESCAPE HTML ====================
function escapeHtml(str) {
    if (!str) return '';
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// ==================== INITIALIZATION ====================
function init() {
    if (!checkAuth()) return;
    
    updateUserInfo();
    loadStats();
    loadEvents();
    loadRiwayat();
}

// Jalankan init saat halaman loading
init();
</script>

</body>
</html>