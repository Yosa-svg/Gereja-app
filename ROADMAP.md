# Roadmap — Aplikasi Jadwal Gereja

Sistem manajemen jadwal ibadah berbasis web untuk input jadwal, pencarian, manajemen pendeta, kalender, dan laporan.

---

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel |
| Frontend | Tailwind CSS + Alpine.js |
| UI Components | Flowbite |
| Kalender | FullCalendar |
| Database | MySQL |
| Hosting | ArenHost |

---

## Ringkasan

| | |
|---|---|
| Total fase | 9 |
| Estimasi total | ~12 hari |
| Tabel database | 4 |
| Role pengguna | 2 (Admin, Operator) |

---

## Phase 1 — Setup Project

**Estimasi: 1 hari**

> Membuat struktur dasar aplikasi siap pakai.

**Task:**
- Install Laravel
- Setup Tailwind CSS
- Setup authentication
- Setup layout dashboard
- Setup navbar & sidebar
- Setup database

**Hasil:**
- Login berhasil
- Dashboard tampil
- Layout admin selesai

---

## Phase 2 — Database Design

**Estimasi: 1 hari**

> Merancang skema database aplikasi.

### Tabel `users`
| Kolom | Keterangan |
|---|---|
| id | Primary key |
| name | Nama pengguna |
| email | Email login |
| password | Hash password |
| role | Admin / Operator |

### Tabel `jadwals`
| Kolom | Keterangan |
|---|---|
| id | Primary key |
| nama_ibadah | Nama kegiatan ibadah |
| tanggal | Tanggal ibadah |
| jam | Waktu ibadah |
| nama_pendeta | Pendeta yang memimpin |
| nama_imam | Imam (opsional) |
| nama_gereja | Nama gereja |
| keterangan | Catatan tambahan |
| created_at | Timestamp |

### Tabel `gerejas`
| Kolom | Keterangan |
|---|---|
| id | Primary key |
| nama_gereja | Nama gereja |
| alamat | Alamat lengkap |
| telepon | Nomor telepon |

### Tabel `pendetas`
| Kolom | Keterangan |
|---|---|
| id | Primary key |
| nama_pendeta | Nama pendeta |
| telepon | Nomor telepon |
| alamat | Alamat |

---

## Phase 3 — Dashboard UI

**Estimasi: 2 hari**

> Membuat dashboard modern, clean, dan responsif.

**Fitur dashboard:**
- Statistik ringkas
- Jadwal hari ini
- Upcoming ibadah
- Kalender mini
- Search cepat

**UI:**
- Sidebar kiri
- Navbar atas
- Responsive mobile
- Dark mode (opsional)

---

## Phase 4 — CRUD Jadwal

**Estimasi: 2–3 hari**

> Admin dapat mengelola jadwal ibadah secara penuh.

**Fitur:**
- Tambah jadwal
- Edit jadwal
- Hapus jadwal
- Detail jadwal
- Validasi form

**Field form input:**
- Tanggal, bulan, tahun
- Nama ibadah
- Nama pendeta
- Nama imam (opsional)
- Jam
- Nama gereja
- Keterangan

---

## Phase 5 — Search & Filter

**Estimasi: 1 hari**

> Mempermudah pencarian dan penyaringan jadwal.

**Fitur:**
- Search nama ibadah
- Filter bulan & tahun
- Filter pendeta
- Filter gereja
- Pagination
- Realtime search

---

## Phase 6 — Kalender Interaktif

**Estimasi: 2 hari**

> Menampilkan jadwal dalam tampilan kalender menggunakan FullCalendar.

**Fitur:**
- View bulanan
- Klik tanggal untuk detail
- Pop-up detail ibadah
- Tambah jadwal langsung dari kalender

---

## Phase 7 — Role Management

> Membatasi akses berdasarkan peran pengguna.

| Role | Akses |
|---|---|
| Admin | Akses penuh ke semua fitur |
| Operator | Input jadwal saja |

---

## Phase 8 — Laporan & Export

**Estimasi: 1 hari**

> Membuat laporan jadwal yang bisa dicetak dan diekspor.

**Fitur:**
- Export PDF
- Print jadwal
- Filter laporan
- Rekap bulanan

---

## Phase 9 — Deployment

**Estimasi: 1 hari**

> Aplikasi online dan siap diakses publik.

**Task:**
- Setup hosting (ArenHost)
- Setup database
- Setup domain
- Setup SSL
- Upload project Laravel

---

## Estimasi Total

| Phase | Deskripsi | Estimasi |
|---|---|---|
| 1 | Setup Project | 1 hari |
| 2 | Database Design | 1 hari |
| 3 | Dashboard UI | 2 hari |
| 4 | CRUD Jadwal | 2–3 hari |
| 5 | Search & Filter | 1 hari |
| 6 | Kalender Interaktif | 2 hari |
| 7 | Role Management | – |
| 8 | Laporan & Export | 1 hari |
| 9 | Deployment | 1 hari |
| | **Total** | **~12 hari** |

---

## Struktur Menu Dashboard

| Menu | Icon |
|---|---|
| Dashboard | 🏠 |
| Jadwal Ibadah | 📅 |
| Kalender | 🗓️ |
| Pendeta | 👤 |
| Data Gereja | ⛪ |
| Laporan | 📄 |
| Pengaturan | ⚙️ |
| Logout | 🚪 |

---

## Struktur Folder Laravel

```
app/
resources/
  views/
    layouts/
    dashboard/
    jadwal/
    pendeta/
    gereja/
    laporan/
routes/
  web.php
public/
database/
  migrations/
  seeders/
```

---

## Konsep Tampilan

- **Style:** Clean, modern, minimalis, professional
- **Warna utama:** Putih, navy, slate
- **Aksen:** Gold

---

## Rencana Versi 2

Fitur yang direncanakan untuk pengembangan selanjutnya:

- Notifikasi WhatsApp
- Multi gereja
- Mobile app
- QR attendance
- Livestream integration
- API Android
