<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar Event - Campus Event</title>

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

.page-header,
.filter-card,
.table-card{
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(20px);
    border:none;
    border-radius:24px;
    box-shadow:0 10px 40px rgba(0,0,0,.08);
    animation:fadeUp .6s ease;
}

.page-header{
    padding:28px;
}

.icon-box{
    width:60px;
    height:60px;
    border-radius:18px;
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:26px;
    box-shadow:0 10px 25px rgba(59,130,246,.25);
}

.form-control,
.form-select{
    height:52px;
    border-radius:16px;
    border:1px solid #e5e7eb;
    background:#fafafa;
}

.form-control:focus,
.form-select:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 4px rgba(59,130,246,.15);
}

.btn{
    border-radius:16px;
    font-weight:500;
}

.btn-primary{
    background:linear-gradient(135deg,#3b82f6,#6366f1);
    border:none;
}

.btn-success{
    background:linear-gradient(135deg,#22c55e,#16a34a);
    border:none;
}

.btn-secondary{
    background:#f3f4f6;
    color:#374151;
    border:none;
}

.btn-secondary:hover{
    background:#e5e7eb;
    color:#111827;
}

.table-card{
    overflow:hidden;
}

.table{
    margin-bottom:0;
}

.table thead th{
    background:#111827;
    color:white;
    border:none;
    padding:18px;
}

.table td{
    padding:18px;
    vertical-align:middle;
}

.badge-kategori{
    background:#dbeafe;
    color:#1d4ed8;
    padding:8px 14px;
    border-radius:999px;
    font-weight:500;
}

.badge-kuota{
    background:#dcfce7;
    color:#15803d;
    padding:8px 14px;
    border-radius:999px;
    font-weight:500;
}

.badge-kuota-habis{
    background:#fee2e2;
    color:#b91c1c;
    padding:8px 14px;
    border-radius:999px;
    font-weight:500;
}

.action-btn{
    width:38px;
    height:38px;
    display:inline-flex;
    justify-content:center;
    align-items:center;
    margin:2px;
    border-radius:12px;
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

<div class="container py-4">

    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">
                <div class="icon-box">
                    <i class="fas fa-calendar-days"></i>
                </div>

                <div>
                    <h2 class="fw-bold mb-1">Daftar Event</h2>
                    <p class="text-muted mb-0" id="subtitlePage">
                        Lihat seluruh event kampus yang tersedia
                    </p>
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a id="btnDashboard" href="dashboard_user.php" class="btn btn-secondary px-4">
                    <i class="fas fa-home me-1"></i>
                    Dashboard
                </a>

                <a id="btnTambahEvent" href="tambah_event.php" class="btn btn-primary px-4">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Event
                </a>
            </div>

        </div>
    </div>

    <div class="filter-card p-4 mb-4">
        <h5 class="fw-semibold mb-3">
            <i class="fas fa-filter text-primary me-2"></i>
            Filter Event
        </h5>

        <div class="row g-3">

            <div class="col-md-4">
                <select id="filterKategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    <option>Seminar</option>
                    <option>Workshop</option>
                    <option>Lomba</option>
                </select>
            </div>

            <div class="col-md-4">
                <input type="date" id="filterTanggal" class="form-control">
            </div>

            <div class="col-md-4">
                <button onclick="loadEvents()" class="btn btn-success w-100 h-100">
                    <i class="fas fa-search me-1"></i>
                    Filter Data
                </button>
            </div>

        </div>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Nama Event</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Kuota</th>
                        <th width="190">Aksi</th>
                    </tr>
                </thead>

                <tbody id="dataEvent"></tbody>

            </table>
        </div>
    </div>

</div>

<script>
const __currentUser = JSON.parse(localStorage.getItem("user"));
const user = __currentUser;
if (!user) {
    alert("Silakan login terlebih dahulu.");
    location.href = "login.php";
}

const isAdmin = user && user.role === "admin";
const isPengelola = user && user.role === "pengelola";

if (!isAdmin) {
    document.getElementById("btnTambahEvent").style.display = "none";
    document.getElementById("btnDashboard").href = "dashboard_user.php";
    document.getElementById("subtitlePage").innerText = "Lihat dan daftar event kampus yang tersedia";
} else {
    document.getElementById("btnDashboard").href = "dashboard.php";
    document.getElementById("subtitlePage").innerText = "Kelola dan lihat seluruh event kampus";
}

if (isPengelola) {
    document.getElementById("btnTambahEvent").style.display = "inline-flex";
} else {
    document.getElementById("btnTambahEvent").style.display = "none";
}

function loadEvents() {
    const kategori = document.getElementById("filterKategori").value;
    const tanggal = document.getElementById("filterTanggal").value;

    let url = "http://localhost:5000/api/events?";

    if (kategori) url += "kategori=" + encodeURIComponent(kategori) + "&";
    if (tanggal) url += "tanggal=" + encodeURIComponent(tanggal);

    fetch(url)
    .then(res => res.json())
    .then(events => {
        let html = "";

        if (!events || events.length === 0) {
            html = `
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="fas fa-folder-open me-2"></i>
                        Data event tidak ditemukan
                    </td>
                </tr>
            `;

            document.getElementById("dataEvent").innerHTML = html;
            return;
        }

        events.forEach(event => {
            const kuota = Number(event.kuota);

            const kuotaBadge = kuota > 0
                ? `<span class="badge-kuota">${kuota} Peserta</span>`
                : `<span class="badge-kuota-habis">Kuota Habis</span>`;

            const adminActions = isAdmin ? `
                <a href="edit_event.php?id=${event._id}"
                   class="btn btn-warning btn-sm action-btn text-white"
                   title="Edit">
                    <i class="fas fa-pen"></i>
                </a>

                <button onclick="hapusEvent('${event._id}')"
                        class="btn btn-danger btn-sm action-btn"
                        title="Hapus">
                    <i class="fas fa-trash"></i>
                </button>
            ` : "";

            html += `
                <tr>
                    <td>
                        <strong>${event.nama_event}</strong>
                    </td>

                    <td>
                        <span class="badge-kategori">${event.kategori}</span>
                    </td>

                    <td>${event.tanggal}</td>

                    <td>
                        <i class="fas fa-location-dot text-primary me-1"></i>
                        ${event.lokasi}
                    </td>

                    <td>
                        ${kuotaBadge}
                    </td>

                    <td>
                        <a href="detail_event.php?id=${event._id}"
                           class="btn btn-info btn-sm action-btn text-white"
                           title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>

                        ${adminActions}
                    </td>
                </tr>
            `;
        });

        document.getElementById("dataEvent").innerHTML = html;
    })
    .catch(err => {
        document.getElementById("dataEvent").innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-danger py-4">
                    Gagal mengambil data event
                </td>
            </tr>
        `;
        console.log(err);
    });
}

function hapusEvent(id) {
    // PERBAIKAN: Izinkan Admin ATAU Pengelola untuk menghapus event
    if (__currentUser.role !== "admin" && __currentUser.role !== "pengelola") {
        alert("Akses ditolak. Anda tidak memiliki akses untuk menghapus event.");
        return;
    }

    if (confirm("Apakah Anda yakin ingin menghapus event ini secara permanen?")) {
        fetch("http://localhost:5000/api/events/" + id, {
            method: "DELETE"
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                loadEvents(); // Muat ulang tabel
            } else {
                alert("Gagal menghapus: " + data.message);
            }
        })
        .catch(err => console.error("Error:", err));
    }
}

// Baca parameter kategori & tanggal dari URL
const urlParams = new URLSearchParams(window.location.search);
const kategoriDariURL = urlParams.get("kategori");
const tanggalDariURL  = urlParams.get("tanggal");

if (kategoriDariURL) {
    const select = document.getElementById("filterKategori");
    for (let i = 0; i < select.options.length; i++) {
        if (select.options[i].value === kategoriDariURL) {
            select.selectedIndex = i;
            break;
        }
    }
}

if (tanggalDariURL) {
    document.getElementById("filterTanggal").value = tanggalDariURL;
}

loadEvents();
</script>

</body>
</html>