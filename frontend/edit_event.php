<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Campus Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left,#dbeafe 0%,transparent 25%), radial-gradient(circle at bottom right,#ede9fe 0%,transparent 25%), #f8fafc;
        }
        .event-card {
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(20px);
            border: none;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card event-card p-4 p-sm-5">
                
                <div class="text-center mb-4">
                    <div class="avatar-stat bg-warning bg-opacity-10 text-warning d-inline-flex p-3 rounded-circle mb-3">
                        <i class="fas fa-pen-to-square fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">Edit Event</h3>
                    <p class="text-muted small">Perbarui data pelaksanaan event kampus</p>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-medium text-muted">Nama Event</label>
                    <input id="nama_event" type="text" class="form-control" placeholder="Nama Event">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-medium text-muted">Kategori</label>
                    <select id="kategori" class="form-select">
                        <option value="Akademik">Akademik</option>
                        <option value="Non-Akademik">Non-Akademik</option>
                        <option value="Seminar">Seminar</option>
                        <option value="Workshop">Workshop</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-medium text-muted">Tanggal Pelaksanaan</label>
                    <input id="tanggal" type="date" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-medium text-muted">Lokasi</label>
                    <input id="lokasi" type="text" class="form-control" placeholder="Lokasi Gedung / Ruangan">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-medium text-muted">Kuota Peserta</label>
                    <input id="kuota" type="number" class="form-control" placeholder="Maksimal Peserta">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-medium text-muted">Deskripsi</label>
                    <textarea id="deskripsi" rows="3" class="form-control" placeholder="Deskripsi ringkas event"></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button onclick="simpanPerubahan()" class="btn btn-warning text-white flex-fill fw-semibold">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="event.php" class="btn btn-secondary px-4 d-flex align-items-center">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// 1. Ambil ID Event dari URL Parameter
const __currentUser = JSON.parse(localStorage.getItem("user"));
const idEvent = new URLSearchParams(window.location.search).get("id");
if (!__currentUser || (__currentUser.role !== "admin" && __currentUser.role !== "pengelola")) {
    alert("Akses Ditolak! Hanya Admin atau Pengelola yang dapat mengakses halaman ini.");
    location.href = "login.php";
}

// 2. Fetch data lama dari database untuk dimasukkan ke dalam form input
fetch("http://localhost:5000/api/events/" + idEvent)
.then(res => res.json())
.then(event => {
    document.getElementById("nama_event").value = event.nama_event;
    document.getElementById("kategori").value = event.kategori;
    document.getElementById("tanggal").value = event.tanggal;
    document.getElementById("lokasi").value = event.lokasi;
    document.getElementById("kuota").value = event.kuota;
    document.getElementById("deskripsi").value = event.deskripsi;
})
.catch(err => alert("Gagal memuat data event"));

// 3. Fungsi mengirimkan data baru menggunakan method PUT
function simpanPerubahan() {
    fetch("http://localhost:5000/api/events/" + idEvent, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            nama_event: document.getElementById("nama_event").value,
            kategori: document.getElementById("kategori").value,
            tanggal: document.getElementById("tanggal").value,
            lokasi: document.getElementById("lokasi").value,
            kuota: Number(document.getElementById("kuota").value),
            deskripsi: document.getElementById("deskripsi").value
        })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            alert(data.message);
            location.href = "dashboard_pengelola.php"; 
        } else {
            alert("Gagal memperbarui data");
        }
    })
    .catch(err => console.error(err));
}
</script>
</body>
</html>