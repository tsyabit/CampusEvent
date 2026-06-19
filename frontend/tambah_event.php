<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Event - Campus Event</title>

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

.event-card{
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(20px);
    border:none;
    border-radius:24px;
    box-shadow:0 10px 40px rgba(0,0,0,.08);
    overflow:hidden;
    animation:fadeUp .6s ease;
}

.card-header-custom{
    background:white;
    border-bottom:1px solid #eef2f7;
    padding:35px;
    text-align:center;
}

.logo{
    width:90px;
    height:90px;
    margin:auto;
    border-radius:24px;
    background:linear-gradient(135deg,#3b82f6,#8b5cf6);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:35px;
    box-shadow:0 10px 25px rgba(59,130,246,.25);
}

.card-body-custom{
    padding:35px;
}

.form-control,
.form-select{
    min-height:55px;
    border-radius:16px;
    border:1px solid #e5e7eb;
    background:#fafafa;
}

.form-control:focus,
.form-select:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 4px rgba(59,130,246,.15);
}

.input-group-text{
    border-radius:16px 0 0 16px;
    border:1px solid #e5e7eb;
    background:#f9fafb;
}

textarea.form-control{
    min-height:130px;
    resize:none;
}

.btn{
    border-radius:16px;
    font-weight:500;
    min-height:55px;
}

.btn-primary{
    background:linear-gradient(135deg,#3b82f6,#6366f1);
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

    <div class="card event-card col-lg-7 mx-auto">

        <div class="card-header-custom">

            <div class="logo">
                <i class="fas fa-calendar-plus"></i>
            </div>

            <h2 class="mt-4 fw-bold">
                Tambah Event
            </h2>

            <p class="text-muted mb-0">
                Tambahkan data event baru ke sistem Campus Event
            </p>

        </div>

        <div class="card-body-custom">

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fas fa-calendar-check"></i>
                </span>

                <input
                id="nama_event"
                class="form-control"
                placeholder="Nama Event">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fas fa-layer-group"></i>
                </span>

                <select id="kategori" class="form-select">
                    <option value="">Pilih Kategori</option>
                    <option>Seminar</option>
                    <option>Workshop</option>
                    <option>Lomba</option>
                </select>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fas fa-calendar-day"></i>
                </span>

                <input
                id="tanggal"
                type="date"
                class="form-control">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fas fa-location-dot"></i>
                </span>

                <input
                id="lokasi"
                class="form-control"
                placeholder="Lokasi Event">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fas fa-users"></i>
                </span>

                <input
                id="kuota"
                type="number"
                class="form-control"
                placeholder="Kuota Peserta">
            </div>

            <div class="input-group mb-4">
                <span class="input-group-text align-items-start pt-3">
                    <i class="fas fa-align-left"></i>
                </span>

                <textarea
                id="deskripsi"
                class="form-control"
                placeholder="Deskripsi Event"></textarea>
            </div>

            <div class="d-flex gap-2">

                <button
                onclick="tambahEvent()"
                class="btn btn-primary text-white flex-fill">

                    <i class="fas fa-save me-1"></i>
                    Simpan Event

                </button>

                <a
                href="event.php"
                class="btn btn-secondary px-4 d-flex align-items-center">

                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

<script>
const __currentUser = JSON.parse(localStorage.getItem("user"));

if (!__currentUser || (__currentUser.role !== "admin" && __currentUser.role !== "pengelola")) {
    alert("Akses Ditolak! Hanya Admin atau Pengelola yang dapat mengakses halaman ini.");
    location.href = "login.php";
}

function tambahEvent() {
  fetch("http://localhost:5000/api/events", {
    method:"POST",
    headers:{
      "Content-Type":"application/json"
    },
    body:JSON.stringify({
      nama_event:document.getElementById("nama_event").value,
      kategori:document.getElementById("kategori").value,
      tanggal:document.getElementById("tanggal").value,
      lokasi:document.getElementById("lokasi").value,
      kuota:Number(document.getElementById("kuota").value),
      deskripsi:document.getElementById("deskripsi").value,
      id_pengelola: __currentUser._id
    })
  })
  .then(res=>res.json())
  .then(data=>{
    alert(data.message);
    location.href="dashboard_pengelola.php";
  })
  .catch(err=>{
    alert("Gagal menambahkan event");
    console.log(err);
  });
}
</script>

</body>
</html>