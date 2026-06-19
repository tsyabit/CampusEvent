<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Event Saya - Campus Event</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { font-family: 'Poppins', sans-serif; }
    body {
        min-height: 100vh;
        background: radial-gradient(circle at top left,#dbeafe 0%,transparent 25%),
                    radial-gradient(circle at bottom right,#ede9fe 0%,transparent 25%),
                    #f8fafc;
    }
    .page-header, .table-card {
        background: rgba(255,255,255,.95);
        backdrop-filter: blur(20px);
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,.08);
        animation: fadeUp .6s ease;
    }
    .page-header { padding: 28px; margin-bottom: 24px; }
    .table-card { overflow: hidden; }
    .table thead th { background: #111827; color: white; border: none; padding: 16px; }
    .table td { padding: 16px; vertical-align: middle; }
    .btn { border-radius: 12px; font-weight: 500; }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>

<div class="container py-4">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1"><i class="fas fa-calendar-alt text-primary me-2"></i>Kelola Event Saya</h2>
            <p class="text-muted mb-0">Daftar event yang telah Anda buat sebagai pengelola</p>
        </div>
        <a href="tambah_event.php" class="btn btn-primary px-4">
            <i class="fas fa-plus me-2"></i>Buat Event Baru
        </a>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Event</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Kuota</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelEventSaya">
                    <tr><td colspan="7" class="text-center py-5">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const __currentUser = JSON.parse(localStorage.getItem("user"));
if (!__currentUser || __currentUser.role !== "pengelola") {
    alert("Akses Ditolak!");
    location.href = "login.php";
}

async function loadMyEvents() {
    try {
        const response = await fetch("http://localhost:5000/api/events");
        const allEvents = await response.json();
        const myEvents = allEvents.filter(e => e.id_pengelola === __currentUser._id);
        
        if (myEvents.length === 0) {
            document.getElementById("tabelEventSaya").innerHTML = `
                <tr><td colspan="7" class="text-center text-muted py-5">
                    <i class="fas fa-folder-open me-2"></i>Belum ada event. <a href="tambah_event.php">Buat event sekarang</a>
                </td></tr>`;
            return;
        }
        
        let html = "";
        myEvents.forEach((event, idx) => {
            html += `
                <tr>
                    <td>${idx + 1}</td>
                    <td><strong>${event.nama_event}</strong></td>
                    <td><span class="badge bg-info">${event.kategori}</span></td>
                    <td>${event.tanggal}</td>
                    <td><i class="fas fa-map-marker-alt text-danger me-1"></i>${event.lokasi}</td>
                    <td>${event.kuota}</td>
                    <td>
                        <a href="edit_event.php?id=${event._id}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <button onclick="hapusEvent('${event._id}')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        <a href="detail_event.php?id=${event._id}" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
            `;
        });
        document.getElementById("tabelEventSaya").innerHTML = html;
    } catch (error) {
        document.getElementById("tabelEventSaya").innerHTML = `<tr><td colspan="7" class="text-center text-danger">Gagal memuat data</td></tr>`;
    }
}

async function hapusEvent(id) {
    if (confirm("Hapus event ini?")) {
        await fetch(`http://localhost:5000/api/events/${id}`, { method: "DELETE" });
        loadMyEvents();
    }
}

loadMyEvents();
</script>
</body>
</html>