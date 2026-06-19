<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar Online Event - Campus Event</title>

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

.register-card{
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

.form-control{
    height:55px;
    border-radius:16px;
    border:1px solid #e5e7eb;
    background:#fafafa;
}

.form-control:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 4px rgba(59,130,246,.15);
}

.input-group-text{
    border-radius:16px 0 0 16px;
    border:1px solid #e5e7eb;
    background:#f9fafb;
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

    <div class="card register-card col-lg-6 mx-auto">

        <div class="card-header-custom">

            <div class="logo">
                <i class="fas fa-user-check"></i>
            </div>

            <h2 class="mt-4 fw-bold">
                Daftar Online Event
            </h2>

            <p class="text-muted mb-0">
                Lengkapi data peserta untuk mengikuti event
            </p>

        </div>

        <div class="card-body-custom">

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fas fa-user"></i>
                </span>

                <input
                id="nama_peserta"
                class="form-control"
                placeholder="Masukkan Nama Peserta">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fas fa-id-card"></i>
                </span>

                <input
                id="nim"
                class="form-control"
                placeholder="Masukkan NIM">
            </div>

            <div class="input-group mb-4">
                <span class="input-group-text">
                    <i class="fas fa-envelope"></i>
                </span>

                <input
                id="email"
                type="email"
                class="form-control"
                placeholder="Masukkan Email">
            </div>

            <div class="d-flex gap-2">

                <button
                onclick="daftarEvent()"
                class="btn btn-success text-white flex-fill">

                    <i class="fas fa-check-circle me-1"></i>
                    Daftar Sekarang

                </button>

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
    const __currentUser = JSON.parse(localStorage.getItem("user"));

if (!__currentUser || (__currentUser.role || "").toLowerCase().trim() !== "peserta") {
    alert("Silakan login sebagai peserta terlebih dahulu.");
    location.href = "login.php";
}

const event_id = new URLSearchParams(window.location.search).get("id");

function daftarEvent() {
  fetch("http://localhost:5000/api/register-event", {
    method:"POST",
    headers:{
      "Content-Type":"application/json"
    },
    body:JSON.stringify({
      event_id:event_id,
      user_id: __currentUser._id,
      nama_peserta:document.getElementById("nama_peserta").value,
      nim:document.getElementById("nim").value,
      email:document.getElementById("email").value
    })
  })
  .then(res=>res.json())
  .then(data=>{
    alert(data.message);
    location.href="dashboard_user.php";
  })
  .catch(err=>{
    alert("Gagal mendaftar event");
    console.log(err);
  });
}
</script>

</body>
</html>