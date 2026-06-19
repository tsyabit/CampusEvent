const express = require("express");
const mongoose = require("mongoose");
const cors = require("cors");
const bcrypt = require("bcryptjs");

const app = express();

app.use(cors());
app.use(express.json());

// KONEKSI MONGODB COMPASS
mongoose.connect("mongodb://localhost:27017/campus_event_db")
.then(() => console.log("MongoDB Connected..."))
.catch(err => console.log("Koneksi MongoDB Gagal:", err));

// ==========================================
// DEFINISI SCHEMA / MODEL MONGOOSE
// ==========================================

const User = mongoose.model("User", {
    nama: String,
    email: String,
    password: String,
    role: String,         // 'peserta', 'pengelola', atau 'admin'
    is_banned: Boolean,   // true jika di-blacklist
    alasan_ban: String    // Alasan pemblokiran oleh admin
});

const Event = mongoose.model("Event", {
    nama_event: String,
    kategori: String,
    tanggal: String,
    lokasi: String,
    kuota: Number,
    kuota_awal: Number,   // Menyimpan kuota awal untuk perhitungan persentase
    deskripsi: String,
    id_pengelola: String  // Menyimpan ID pengelola yang membuat event
});

const Registration = mongoose.model("Registration", {
    event_id: String,
    user_id: String,      // Menyimpan ID peserta yang mendaftar
    nama_peserta: String,
    nim: String,
    email: String,
    tanggal_daftar: String
});

// ==========================================
// SEED ADMIN (OTOMATIS BUAT ADMIN JIKA BELUM ADA)
// ==========================================
async function seedAdmin() {
    try {
        const adminExists = await User.findOne({ email: "admin@campus.com" });
        if (!adminExists) {
            const salt = await bcrypt.genSalt(10);
            const hashedPassword = await bcrypt.hash("admin123", salt);
            
            const admin = new User({
                nama: "Super Admin",
                email: "admin@campus.com",
                password: hashedPassword,
                role: "admin",
                is_banned: false,
                alasan_ban: ""
            });
            await admin.save();
            console.log("✅ Admin berhasil dibuat: admin@campus.com / admin123");
        } else {
            console.log("ℹ️ Admin sudah ada di database");
        }
    } catch (error) {
        console.log("❌ Gagal membuat admin:", error);
    }
}

// ==========================================
// ROUTE / ENDPOINT API AUTHENTICATION
// ==========================================

// 1. ENDPOINT REGISTER
app.post("/api/register", async (req, res) => {
    try {
        const { nama, email, password, role } = req.body;
        
        if (!nama || !email || !password) {
            return res.json({ success: false, message: "Semua field harus diisi!" });
        }

        const userExists = await User.findOne({ email });
        if (userExists) {
            return res.json({ success: false, message: "Email sudah terdaftar!" });
        }

        const salt = await bcrypt.genSalt(10);
        const hashedPassword = await bcrypt.hash(password, salt);

        const newUser = new User({
            nama,
            email,
            password: hashedPassword,
            role: role || "peserta",
            is_banned: false,
            alasan_ban: ""
        });

        await newUser.save();
        res.json({ success: true, message: "Registrasi berhasil!" });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal melakukan registrasi" });
    }
});

// 2. ENDPOINT LOGIN
app.post("/api/login", async (req, res) => {
    try {
        const { email, password } = req.body;

        if (!email || !password) {
            return res.json({ success: false, message: "Email dan password harus diisi!" });
        }

        const user = await User.findOne({ email });

        if (!user) {
            return res.json({ success: false, message: "Email atau password salah" });
        }

        if (user.is_banned === true) {
            return res.json({ 
                success: false, 
                message: `Akun Anda ditangguhkan! Alasan: ${user.alasan_ban || 'Pelanggaran sistem.'}` 
            });
        }

        const validPassword = await bcrypt.compare(password, user.password);
        if (!validPassword) {
            return res.json({ success: false, message: "Email atau password salah" });
        }

        const userWithoutPassword = {
            _id: user._id,
            nama: user.nama,
            email: user.email,
            role: user.role,
            is_banned: user.is_banned,
            alasan_ban: user.alasan_ban
        };

        res.json({ success: true, user: userWithoutPassword });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Terjadi kesalahan pada server" });
    }
});

// ==========================================
// ROUTE / ENDPOINT CORE MANAJEMEN EVENT
// ==========================================

// GET SEMUA EVENT
app.get("/api/events", async (req, res) => {
    try {
        let query = {};
        
        if (req.query.kategori && req.query.kategori !== "") {
            query.kategori = req.query.kategori;
        }
        
        if (req.query.tanggal && req.query.tanggal !== "") {
            query.tanggal = req.query.tanggal;
        }
        
        const events = await Event.find(query);
        
        const eventsWithInitialQuota = events.map(event => {
            if (!event.kuota_awal) {
                return { ...event.toObject(), kuota_awal: event.kuota };
            }
            return event;
        });
        
        res.json(eventsWithInitialQuota);
    } catch (error) {
        console.error(error);
        res.status(500).json({ message: "Gagal mengambil data event" });
    }
});

// GET DETAIL EVENT
app.get("/api/events/:id", async (req, res) => {
    try {
        const event = await Event.findById(req.params.id);
        if (!event) return res.status(404).json({ message: "Event tidak ditemukan" });
        
        if (!event.kuota_awal) {
            return res.json({ ...event.toObject(), kuota_awal: event.kuota });
        }
        
        res.json(event);
    } catch (error) {
        console.error(error);
        res.status(500).json({ message: "Gagal mengambil detail event" });
    }
});

// TAMBAH EVENT BARU
app.post("/api/events", async (req, res) => {
    try {
        const { nama_event, kategori, tanggal, lokasi, kuota, deskripsi, id_pengelola } = req.body;
        
        if (!nama_event || !kategori || !tanggal || !lokasi || !kuota) {
            return res.json({ success: false, message: "Semua field harus diisi!" });
        }

        const newEvent = new Event({
            nama_event,
            kategori,
            tanggal,
            lokasi,
            kuota: Number(kuota),
            kuota_awal: Number(kuota),
            deskripsi: deskripsi || "",
            id_pengelola
        });
        
        await newEvent.save();
        res.json({ success: true, message: "Event berhasil ditambahkan!" });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal menambahkan event" });
    }
});

// UPDATE EVENT
app.put("/api/events/:id", async (req, res) => {
    try {
        const { nama_event, kategori, tanggal, lokasi, kuota, deskripsi } = req.body;
        
        const oldEvent = await Event.findById(req.params.id);
        
        const updateData = {
            nama_event,
            kategori,
            tanggal,
            lokasi,
            kuota: Number(kuota),
            deskripsi
        };
        
        if (oldEvent && oldEvent.kuota_awal === oldEvent.kuota) {
            updateData.kuota_awal = Number(kuota);
        }
        
        await Event.findByIdAndUpdate(req.params.id, updateData);
        res.json({ success: true, message: "Event berhasil diperbarui!" });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal memperbarui event" });
    }
});

// HAPUS EVENT
app.delete("/api/events/:id", async (req, res) => {
    try {
        await Registration.deleteMany({ event_id: req.params.id });
        await Event.findByIdAndDelete(req.params.id);
        
        res.json({ success: true, message: "Event berhasil dihapus!" });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal menghapus event" });
    }
});

// PROSES MENDAFTAR EVENT
app.post("/api/register-event", async (req, res) => {
    try {
        const { event_id, user_id, nama_peserta, nim, email } = req.body;

        if (!nama_peserta || !nim || !email) {
            return res.json({ success: false, message: "Semua data peserta harus diisi!" });
        }

        const existingRegistration = await Registration.findOne({ event_id, user_id });
        if (existingRegistration) {
            return res.json({ success: false, message: "Anda sudah mendaftar event ini!" });
        }

        const event = await Event.findById(event_id);
        if (!event) return res.json({ success: false, message: "Event tidak ditemukan" });
        if (event.kuota <= 0) return res.json({ success: false, message: "Kuota event sudah habis!" });

        await Event.findByIdAndUpdate(event_id, { $inc: { kuota: -1 } });

        const newRegistration = new Registration({
            event_id,
            user_id,
            nama_peserta,
            nim,
            email,
            tanggal_daftar: new Date().toLocaleDateString("id-ID")
        });

        await newRegistration.save();
        res.json({ success: true, message: "Pendaftaran event berhasil!" });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal melakukan pendaftaran event" });
    }
});

// ==========================================
// ENDPOINT RIWAYAT, STATISTIK, BLACKLIST
// ==========================================

// AMBIL RIWAYAT PENDAFTARAN USER
app.get("/api/my-registrations/:userId", async (req, res) => {
    try {
        const registrations = await Registration.find({ user_id: req.params.userId });
        const riwayatLengkap = [];
        
        for (let reg of registrations) {
            const eventDetails = await Event.findById(reg.event_id);
            if (eventDetails) {
                riwayatLengkap.push({
                    registration_id: reg._id,
                    nama_event: eventDetails.nama_event,
                    tanggal: eventDetails.tanggal,
                    lokasi: eventDetails.lokasi,
                    kategori: eventDetails.kategori
                });
            }
        }
        res.json({ success: true, registrations: riwayatLengkap });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal memuat riwayat" });
    }
});

// COUNT PENDAFTAR PER EVENT
app.get("/api/my-registrations/count", async (req, res) => {
    try {
        const eventId = req.query.eventId;
        const count = await Registration.countDocuments({ event_id: eventId });
        res.json({ count });
    } catch (error) {
        console.error(error);
        res.json({ count: 0 });
    }
});

// BATAL IKUT EVENT
app.delete("/api/register-event/:registrationId", async (req, res) => {
    try {
        const registration = await Registration.findById(req.params.registrationId);
        if (!registration) {
            return res.json({ success: false, message: "Data pendaftaran tidak ditemukan" });
        }

        await Event.findByIdAndUpdate(registration.event_id, { $inc: { kuota: 1 } });
        await Registration.findByIdAndDelete(req.params.registrationId);
        
        res.json({ success: true, message: "Berhasil membatalkan keikutsertaan event!" });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal membatalkan pendaftaran" });
    }
});

// ADMIN BLACKLIST PENGELOLA
app.post("/api/admin/blacklist-pengelola", async (req, res) => {
    try {
        const { email, alasan_ban } = req.body;
        
        if (!email || !alasan_ban) {
            return res.json({ success: false, message: "Email dan alasan harus diisi!" });
        }

        const pengelola = await User.findOne({ email, role: 'pengelola' });

        if (!pengelola) {
            return res.json({ success: false, message: "Akun pengelola tidak ditemukan!" });
        }

        await User.findByIdAndUpdate(pengelola._id, { is_banned: true, alasan_ban: alasan_ban });

        // Hapus semua event dari pengelola yang di-blacklist
        const events = await Event.find({ id_pengelola: pengelola._id.toString() });
        const eventIds = events.map(e => e._id);
        
        await Event.deleteMany({ id_pengelola: pengelola._id.toString() });
        await Registration.deleteMany({ event_id: { $in: eventIds } });

        res.json({ success: true, message: "Pengelola berhasil di-blacklist & semua eventnya dibersihkan!" });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal memproses blacklist" });
    }
});

// LOG DAFTAR HITAM
app.get("/api/admin/banned-users", async (req, res) => {
    try {
        const bannedUsers = await User.find({ role: 'pengelola', is_banned: true });
        res.json({ success: true, users: bannedUsers });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal memuat log blacklist" });
    }
});

// STATISTIK DASHBOARD ADMIN
app.get("/api/dashboard", async (req, res) => {
    try {
        const totalEvent = await Event.countDocuments();
        const totalUser = await User.countDocuments();
        const totalPendaftaran = await Registration.countDocuments();

        const ramai = await Registration.aggregate([
            { $group: { _id: "$event_id", total: { $sum: 1 } } },
            { $sort: { total: -1 } },
            { $limit: 1 }
        ]);

        let eventPalingRamai = "-";
        if (ramai.length > 0) {
            const event = await Event.findById(ramai[0]._id);
            if (event) eventPalingRamai = event.nama_event;
        }

        res.json({
            totalEvent,
            totalUser,
            totalPendaftaran,
            eventPalingRamai
        });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal memuat data dashboard" });
    }
});

// STATISTIK PENGELOLA
app.get("/api/pengelola/dashboard/:id_pengelola", async (req, res) => {
    try {
        const idPengelola = req.params.id_pengelola;
        
        const totalEventSaya = await Event.countDocuments({ id_pengelola: idPengelola });
        const events = await Event.find({ id_pengelola: idPengelola });
        const eventIds = events.map(ev => ev._id.toString());
        const totalPendaftarMasuk = await Registration.countDocuments({ event_id: { $in: eventIds } });

        res.json({
            success: true,
            totalEvent: totalEventSaya,
            totalPendaftaran: totalPendaftarMasuk
        });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal memuat statistik pengelola" });
    }
});

// GET ALL USERS
app.get("/api/users", async (req, res) => {
    try {
        const users = await User.find({}, { password: 0 });
        res.json({ success: true, users });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal memuat data user" });
    }
});

// STATISTIK USER
app.get("/api/user/stats/:userId", async (req, res) => {
    try {
        const totalEvents = await Event.countDocuments();
        const myRegistrations = await Registration.countDocuments({ user_id: req.params.userId });
        
        const popularEvent = await Registration.aggregate([
            { $group: { _id: "$event_id", total: { $sum: 1 } } },
            { $sort: { total: -1 } },
            { $limit: 1 }
        ]);
        
        let popularEventName = "-";
        if (popularEvent.length > 0) {
            const event = await Event.findById(popularEvent[0]._id);
            if (event) popularEventName = event.nama_event;
        }
        
        res.json({
            success: true,
            totalEvents,
            myRegistrations,
            popularEvent: popularEventName
        });
    } catch (error) {
        console.error(error);
        res.json({ success: false, message: "Gagal memuat statistik user" });
    }
});

// ==========================================
// RUNNING SERVER DAN SEED ADMIN
// ==========================================
const PORT = 5000;

setTimeout(() => {
    seedAdmin();
}, 1000);

app.listen(PORT, () => {
    console.log(`🚀 Server running on port ${PORT}`);
    console.log(`📝 API endpoint: http://localhost:${PORT}/api`);
});