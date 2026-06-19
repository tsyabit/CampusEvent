<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Pengelola Event - Campus Event</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    * { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
    
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }
    
    /* ===== SIDEBAR STYLE ===== */
    .sidebar {
        background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        min-height: 100vh;
        color: #fff;
        box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
    }
    
    .sidebar .nav-link {
        color: #cbd5e1;
        border-radius: 12px;
        margin-bottom: 8px;
        padding: 12px 20px;
        transition: all 0.3s;
        font-weight: 500;
    }
    
    .sidebar .nav-link:hover {
        background: rgba(59,130,246,0.2);
        color: #fff;
        transform: translateX(5px);
    }
    
    .sidebar .nav-link.active {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: #fff;
        box-shadow: 0 4px 12px rgba(59,130,246,0.3);
    }
    
    .sidebar .nav-link i {
        width: 24px;
        margin-right: 10px;
    }
    
    .logo-sidebar {
        font-size: 24px;
        font-weight: 800;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        padding: 20px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    /* ===== MAIN CONTENT ===== */
    .main-content {
        padding: 30px;
    }
    
    .welcome-card {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        border-radius: 24px;
        padding: 35px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }
    
    .welcome-card::before {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        top: -50px;
        right: -50px;
    }
    
    .welcome-card::after {
        content: '';
        position: absolute;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
        bottom: -30px;
        left: -30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        transition: all 0.3s;
        height: 100%;
        border: none;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.12);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 15px;
    }
    
    .event-table-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        margin-top: 30px;
    }
    
    .btn-custom {
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-custom-primary {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: white;
        border: none;
    }
    
    .btn-custom-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59,130,246,0.4);
        color: white;
    }
    
    .btn-custom-danger {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        border: none;
    }
    
    .btn-custom-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239,68,68,0.4);
        color: white;
    }
    
    .badge-custom {
        padding: 6px 14px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 12px;
    }
    
    .badge-aktif { background: #dcfce7; color: #15803d; }
    .badge-habis { background: #fee2e2; color: #b91c1c; }
    .badge-seminar { background: #dbeafe; color: #1d4ed8; }
    .badge-workshop { background: #ede9fe; color: #6d28d9; }
    .badge-lomba { background: #fef9c3; color: #a16207; }
    
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .fade-up {
        animation: fadeUp 0.6s ease;
    }
</style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar p-0">
            <div class="logo-sidebar">
                <i class="fas fa-calendar-check me-2"></i>
                Campus Event
            </div>
            <nav class="nav flex-column px-3 mt-4">
                <a class="nav-link active" href="dashboard_pengelola.php">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                <a class="nav-link" href="event_pengelola.php">
                    <i class="fas fa-calendar-alt"></i> Kelola Event Saya
                </a>
                <a class="nav-link" href="tambah_event.php">
                    <i class="fas fa-plus-circle"></i> Buat Event Baru
                </a>
            </nav>
            
            <div class="position-absolute bottom-0 p-3 w-100" style="left: 0;">
                <hr class="border-secondary">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary rounded-circle p-2 me-2 text-center" style="width:45px; height:45px;">
                        <i class="fas fa-user-tie text-white"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold text-white" id="namaPengelola">Pengelola</h6>
                        <small class="text-muted">Event Organizer</small>
                    </div>
                </div>
                <button onclick="logout()" class="btn btn-outline-danger btn-sm w-100 rounded-pill mb-3">
                    <i class="fas fa-sign-out-alt me-2"></i>Keluar
                </button>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-9 col-lg-10 main-content">
            
            <!-- Welcome Card -->
            <div class="welcome-card fade-up">
                <h2 class="fw-bold mb-2" id="greetingText">Selamat Datang Kembali!</h2>
                <p class="mb-0 opacity-75">Pantau dan kelola event kampus yang Anda buat dengan mudah.</p>
            </div>

            <!-- Statistik Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card fade-up">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3 class="fw-bold mb-1" id="totalEventSaya">0</h3>
                        <p class="text-muted mb-0">Total Event Saya</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card fade-up">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #16a34a;">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="fw-bold mb-1" id="totalPendaftar">0</h3>
                        <p class="text-muted mb-0">Total Pendaftar</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card fade-up">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="fw-bold mb-1" id="rataPendaftar">0</h3>
                        <p class="text-muted mb-0">Rata-rata/Event</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card fade-up">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #fce7f3, #fbcfe8); color: #db2777;">
                            <i class="fas fa-fire"></i>
                        </div>
                        <h3 class="fw-bold mb-1" id="eventTerpopuler">-</h3>
                        <p class="text-muted mb-0">Event Terpopuler</p>
                    </div>
                </div>
            </div>

            <!-- Daftar Event Saya -->
            <div class="event-table-card fade-up">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-list-ul text-primary me-2"></i>
                        Daftar Event Saya
                    </h5>
                    <a href="tambah_event.php" class="btn btn-custom-primary btn-custom">
                        <i class="fas fa-plus me-2"></i>Buat Event Baru
                    </a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th>No</th>
                                <th>Nama Event</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Kuota</th>
                                <th>Pendaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelEventSaya">
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="fas fa-spinner fa-spin me-2"></i>Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ==================== AUTHENTICATION GUARD ====================
const __currentUser = JSON.parse(localStorage.getItem("user"));

if (!__currentUser || __currentUser.role !== "pengelola") {
    alert("Akses Ditolak! Halaman ini khusus untuk Pengelola Event.");
    if (__currentUser?.role === "admin") {
        location.href = "dashboard.php";
    } else if (__currentUser?.role === "peserta") {
        location.href = "dashboard_user.php";
    } else {
        location.href = "login.php";
    }
}

// Tampilkan nama pengelola
document.getElementById("namaPengelola").innerText = __currentUser.nama || "Pengelola";

// Greeting berdasarkan waktu
function setGreeting() {
    const hour = new Date().getHours();
    let greeting = "";
    if (hour < 12) greeting = "Selamat Pagi ☀️";
    else if (hour < 18) greeting = "Selamat Siang 🌤️";
    else greeting = "Selamat Malam 🌙";
    document.getElementById("greetingText").innerHTML = `${greeting}, ${__currentUser.nama || "Pengelola"}!`;
}
setGreeting();

// ==================== LOGOUT ====================
function logout() {
    if (confirm("Yakin ingin keluar?")) {
        localStorage.removeItem("user");
        location.href = "login.php";
    }
}

// ==================== AMBIL DATA STATISTIK ====================
async function loadStats() {
    try {
        const response = await fetch(`http://localhost:5000/api/pengelola/dashboard/${__currentUser._id}`);
        const data = await response.json();
        
        if (data.success) {
            document.getElementById("totalEventSaya").innerText = data.totalEvent || 0;
            document.getElementById("totalPendaftar").innerText = data.totalPendaftaran || 0;
            
            // Hitung rata-rata pendaftar per event
            const avg = data.totalEvent > 0 ? Math.round(data.totalPendaftaran / data.totalEvent) : 0;
            document.getElementById("rataPendaftar").innerText = avg;
        }
    } catch (error) {
        console.error("Gagal load statistik:", error);
    }
}

// ==================== AMBIL EVENT MILIK PENGELOLA ====================
async function loadMyEvents() {
    try {
        const response = await fetch("http://localhost:5000/api/events");
        const allEvents = await response.json();
        
        // Filter event milik pengelola ini
        const myEvents = allEvents.filter(event => event.id_pengelola === __currentUser._id);
        
        if (myEvents.length === 0) {
            document.getElementById("tabelEventSaya").innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="fas fa-folder-open me-2"></i>
                        Belum ada event yang Anda buat. 
                        <a href="tambah_event.php" class="text-primary">Buat event sekarang</a>
                    </td>
                </tr>
            `;
            return;
        }
        
        // Ambil jumlah pendaftar untuk setiap event
        let html = "";
        let no = 1;
        
        for (const event of myEvents) {
            // Ambil jumlah pendaftar untuk event ini
            const regResponse = await fetch(`http://localhost:5000/api/my-registrations/count?eventId=${event._id}`);
            const regData = await regResponse.json();
            const jumlahPendaftar = regData.count || 0;
            
            const kuota = event.kuota;
            const kuotaBadge = kuota > 0 
                ? `<span class="badge-custom badge-aktif">${kuota} kursi</span>`
                : `<span class="badge-custom badge-habis">Kuota Habis</span>`;
            
            // Badge kategori
            let kategoriBadge = "";
            const kategori = (event.kategori || "").toLowerCase();
            if (kategori === "seminar") kategoriBadge = "badge-seminar";
            else if (kategori === "workshop") kategoriBadge = "badge-workshop";
            else if (kategori === "lomba") kategoriBadge = "badge-lomba";
            else kategoriBadge = "badge-seminar";
            
            html += `
                <tr>
                    <td>${no++}</td>
                    <td><strong>${escapeHtml(event.nama_event)}</strong></td>
                    <td><span class="badge-custom ${kategoriBadge}">${event.kategori || '-'}</span></td>
                    <td>${event.tanggal || '-'}</td>
                    <td><i class="fas fa-location-dot text-primary me-1"></i> ${escapeHtml(event.lokasi) || '-'}</td>
                    <td>${kuotaBadge}</td>
                    <td>
                        <span class="fw-bold text-primary">${jumlahPendaftar}</span>
                        <small class="text-muted"> peserta</small>
                    </td>
                    <td>
                        <a href="edit_event.php?id=${event._id}" class="btn btn-sm btn-warning me-1" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="hapusEvent('${event._id}')" class="btn btn-sm btn-danger" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                        <a href="detail_event.php?id=${event._id}" class="btn btn-sm btn-info text-white mt-1" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            `;
        }
        
        document.getElementById("tabelEventSaya").innerHTML = html;
        
        // Hitung event terpopuler
        const eventDenganPendaftar = [];
        for (const event of myEvents) {
            const regResponse = await fetch(`http://localhost:5000/api/my-registrations/count?eventId=${event._id}`);
            const regData = await regResponse.json();
            eventDenganPendaftar.push({
                nama: event.nama_event,
                count: regData.count || 0
            });
        }
        
        eventDenganPendaftar.sort((a, b) => b.count - a.count);
        if (eventDenganPendaftar.length > 0 && eventDenganPendaftar[0].count > 0) {
            document.getElementById("eventTerpopuler").innerHTML = eventDenganPendaftar[0].nama;
        } else {
            document.getElementById("eventTerpopuler").innerHTML = "-";
        }
        
    } catch (error) {
        console.error("Gagal load event:", error);
        document.getElementById("tabelEventSaya").innerHTML = `
            <tr>
                <td colspan="8" class="text-center text-danger py-5">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Gagal memuat data event
                </td>
            </tr>
        `;
    }
}

// ==================== HAPUS EVENT ====================
async function hapusEvent(eventId) {
    if (confirm("Apakah Anda yakin ingin menghapus event ini? Semua data pendaftar juga akan hilang!")) {
        try {
            const response = await fetch(`http://localhost:5000/api/events/${eventId}`, {
                method: "DELETE"
            });
            const data = await response.json();
            
            if (data.success) {
                alert("Event berhasil dihapus!");
                loadMyEvents();
                loadStats();
            } else {
                alert("Gagal menghapus event: " + data.message);
            }
        } catch (error) {
            alert("Terjadi kesalahan saat menghapus event");
            console.error(error);
        }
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

// ==================== INIT ====================
async function init() {
    await loadStats();
    await loadMyEvents();
}

init();
</script>

</body>
</html>