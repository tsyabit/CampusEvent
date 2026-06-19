<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Event - Campus Event</title>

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

.detail-card{
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(20px);
    border:none;
    border-radius:24px;
    box-shadow:0 10px 40px rgba(0,0,0,.08);
    overflow:hidden;
    animation:fadeUp .6s ease;
}

.detail-header{
    background:white;
    border-bottom:1px solid #eef2f7;
    padding:35px;
}

.icon-box{
    width:75px;
    height:75px;
    border-radius:22px;
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:32px;
    box-shadow:0 10px 25px rgba(59,130,246,.25);
}

.detail-body{
    padding:35px;
}

.info-box{
    background:#f9fafb;
    border:1px solid #eef2f7;
    border-radius:20px;
    padding:18px;
    margin-bottom:15px;
    display:flex;
    align-items:center;
    gap:15px;
}

.info-box i{
    width:45px;
    height:45px;
    border-radius:14px;
    background:#dbeafe;
    color:#2563eb;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:18px;
}

.info-label{
    font-size:14px;
    color:#6b7280;
    margin-bottom:2px;
}

.info-value{
    font-weight:600;
    color:#111827;
}

.description-box{
    background:#f9fafb;
    border:1px solid #eef2f7;
    border-radius:20px;
    padding:20px;
}

.btn{
    border-radius:16px;
    font-weight:500;
    height:55px;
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

<div class="container py-5">

    <div class="card detail-card col-lg-8 mx-auto">

        <div class="detail-header">
            <div class="d-flex align-items-center gap-3">

                <div class="icon-box">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <div>
                    <h2 id="nama_event" class="fw-bold mb-1"></h2>
                    <p class="text-muted mb-0">
                        Detail informasi event kampus
                    </p>
                </div>

            </div>
        </div>

        <div class="detail-body">

            <div class="row">

                <div class="col-md-6">
                    <div class="info-box">
                        <i class="fas fa-layer-group"></i>
                        <div>
                            <div class="info-label">Kategori</div>
                            <div id="kategori" class="info-value"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <i class="fas fa-calendar-day"></i>
                        <div>
                            <div class="info-label">Tanggal</div>
                            <div id="tanggal" class="info-value"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <i class="fas fa-location-dot"></i>
                        <div>
                            <div class="info-label">Lokasi</div>
                            <div id="lokasi" class="info-value"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <i class="fas fa-users"></i>
                        <div>
                            <div class="info-label">Kuota</div>
                            <div id="kuota" class="info-value"></div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="description-box mt-2">
                <h6 class="fw-semibold mb-2">
                    <i class="fas fa-align-left text-primary me-2"></i>
                    Deskripsi Event
                </h6>

                <p id="deskripsi" class="text-muted mb-0"></p>
            </div>

            <div class="d-flex gap-2 mt-4">

                <a
                id="btnDaftar"
                class="btn btn-success text-white flex-fill d-flex align-items-center justify-content-center">

                    <i class="fas fa-user-plus me-2"></i>
                    Daftar Online

                </a>

                <a
                href="dashboard_user.php"
                class="btn btn-secondary px-4 d-flex align-items-center">

                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

<script>
const id = new URLSearchParams(window.location.search).get("id");

fetch("http://localhost:5000/api/events/" + id)
.then(res => res.json())
.then(event => {
  document.getElementById("nama_event").innerText = event.nama_event;
  document.getElementById("kategori").innerText = event.kategori;
  document.getElementById("tanggal").innerText = event.tanggal;
  document.getElementById("lokasi").innerText = event.lokasi;
  document.getElementById("kuota").innerText = event.kuota + " Peserta";
  document.getElementById("deskripsi").innerText = event.deskripsi;
  document.getElementById("btnDaftar").href = "daftar_event.php?id=" + event._id;
})
.catch(err => {
  alert("Gagal mengambil detail event");
  console.log(err);
});
</script>

</body>
</html>