# Link web http://ikan-hias-aqualife.my.id/aqualife
# AquaLife

![AquaLife Banner](https://github.com/user-attachments/assets/43da95d2-7a52-4ab5-99b3-a602ee30413e)

**AquaLife** adalah aplikasi edukasi interaktif tentang **perkembangbiakan ikan air tawar** dan **perawatan akuarium**. Aplikasi ini dirancang untuk pengguna pemula hingga menengah yang ingin belajar tentang jenis ikan, cara berkembang biak, dan pengelolaan akuarium secara praktis.

---

## Ide dan Tujuan Project

Tujuan dibuatnya AquaLife adalah untuk:

1. **Edukasi Perikanan**  
   Memberikan pemahaman tentang dua jenis perkembangbiakan ikan:  
   - **Ovipar:** Bertelur, embrio berkembang di luar tubuh induk.  
   - **Vivipar:** Melahirkan, embrio berkembang di dalam tubuh induk.

2. **Manajemen Data Ikan**  
   Pengguna bisa menambah, mengedit, dan menghapus data ikan yang mereka miliki, termasuk nama, jenis perkembangbiakan, dan deskripsi singkat.

3. **Laporan Digital**  
   Fitur export data ikan ke **PDF** atau **Excel**, sehingga bisa digunakan untuk laporan, dokumentasi, atau analisis lebih lanjut.

4. **User Experience Interaktif**  
   Dashboard dirancang modern dan responsif, dengan informasi edukasi yang jelas, tips perawatan akuarium, dan navigasi yang mudah.

---

## Fitur Utama

| Fitur | Deskripsi | Screenshot / GIF |
|-------|-----------|-----------------|
| **Dashboard Interaktif** | Menampilkan informasi umum, materi edukasi, dan tips perawatan akuarium. | ![Dashboard](https://github.com/user-attachments/assets/87f5e085-ed95-4e06-97bb-1b822da4fa2b) |
| **CRUD Data Ikan** | Pengguna login bisa menambah, edit, dan hapus data ikan. | ![CRUD GIF](assets/demo-crud.gif) |
| **Export PDF & Excel** | Unduh data ikan dalam format PDF atau Excel. | ![Export GIF](assets/demo-export.gif) |
| **User Authentication** | Login dan register user dengan session aman. | ![Login GIF](assets/demo-login.gif) |
| **Tips Perawatan Akuarium** | Tips harian untuk menjaga kualitas air dan kesehatan ikan. | ![Tips](https://github.com/user-attachments/assets/f2b493b1-e4a6-489b-bdad-fe8938d66539) |

---

## Alur Kerja

1. **Pengunjung umum** mengakses halaman dashboard tanpa login, bisa melihat materi edukasi dan tips.
2. **Pengguna terdaftar** login untuk mengakses fitur CRUD ikan dan export data.
3. Data ikan tersimpan dalam **database MySQL**, dengan relasi antar user.
4. Pengguna bisa mengelola data ikan pribadi dan mengekspor laporan kapan saja.

---

## Struktur Database

### Tabel `users`
| Kolom       | Tipe       | Keterangan                   |
|------------|------------|-------------------------------|
| id         | INT PK AI  | ID unik user                  |
| name       | VARCHAR    | Nama user                     |
| email      | VARCHAR    | Email login unik              |
| password   | VARCHAR    | Password hash                 |
| created_at | TIMESTAMP  | Waktu dibuat                  |
| updated_at | TIMESTAMP  | Waktu diupdate otomatis       |

### Tabel `fish`
| Kolom       | Tipe       | Keterangan                     |
|------------|------------|--------------------------------|
| id         | INT PK AI  | ID unik ikan                   |
| user_id    | INT FK     | ID pemilik user (relasi users) |
| name       | VARCHAR    | Nama ikan                       |
| type       | ENUM       | Ovipar / Vivipar                |
| description| TEXT       | Keterangan singkat ikan         |
| created_at | TIMESTAMP  | Waktu dibuat                    |
| updated_at | TIMESTAMP  | Waktu diupdate otomatis         |

---

## Teknologi yang Digunakan

- **PHP & MySQL** → Backend dan database
- **HTML5 & CSS3** → Struktur halaman dan tampilan modern
- **JavaScript (opsional)** → Untuk interaktivitas tambahan
- **FPDF & PhpSpreadsheet** → Export PDF & Excel
- **Session / Cookies** → Autentikasi aman pengguna

---

## Cara Menjalankan Project

1. Clone repository:
```bash
git clone https://github.com/username/AquaLife.git
