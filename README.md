# link website http://ikan-hias-aqualife.my.id/aqualife
# AquaLife

AquaLife adalah **aplikasi edukasi interaktif tentang perikanan air tawar**, khususnya mengenai **perkembangbiakan ikan** dan dasar-dasar **perawatan akuarium**. Aplikasi ini juga menyediakan fitur manajemen data ikan untuk pengguna yang sudah mendaftar, termasuk kemampuan untuk **CRUD data ikan** dan **export data ke PDF atau Excel**.

---

## Fitur Utama

1. **Dashboard Edukasi**
   - Informasi umum tentang perkembangbiakan ikan: Ovipar dan Vivipar.
   - Materi edukasi lengkap dengan gambar dan penjelasan.
   - Tips dasar perawatan akuarium untuk pemula.

2. **Manajemen Data Ikan**
   - Tambah, edit, dan hapus data ikan.
   - Catat jenis ikan dan keterangan singkat.
   - Data disimpan per pengguna, sehingga aman dan terorganisir.

3. **Export Data**
   - Export data ikan ke **PDF** untuk laporan.
   - Export data ke **Excel** untuk pengolahan lebih lanjut.

4. **Akses Pengguna**
   - Login dan register dengan akun individual.
   - Tampilan dashboard berbeda antara **pengguna login** dan **pengunjung umum**.

5. **UI Modern**
   - Tampilan responsif, bersih, dan profesional.
   - Mode gelap dan terang bisa ditambahkan dengan mudah.
   - Tombol, tabel, dan card sudah dirancang agar user-friendly.

---

## Screenshots

### Dashboard Utama (Sebelum Login)
<img width="1366" height="768" alt="Screenshot (488)" src="https://github.com/user-attachments/assets/43da95d2-7a52-4ab5-99b3-a602ee30413e" />

### Dashboard Utama (Setelah Login)
<img width="1366" height="768" alt="Screenshot (497)" src="https://github.com/user-attachments/assets/87f5e085-ed95-4e06-97bb-1b822da4fa2b" />

### Halaman Ovipar
<img width="1366" height="768" alt="Screenshot (496)" src="https://github.com/user-attachments/assets/6bc3e08f-f4ac-46d5-a0f4-be4e4f67ad6a" />

### Halaman Vivipar
<img width="1366" height="768" alt="Screenshot (495)" src="https://github.com/user-attachments/assets/94a15d0d-d2de-4c33-b269-47786555ab2c" />

### Tips Perawatan Akuarium
<img width="1366" height="768" alt="Screenshot (494)" src="https://github.com/user-attachments/assets/f2b493b1-e4a6-489b-bdad-fe8938d66539" />

### Halaman Data Ikan
<img width="1366" height="768" alt="Screenshot (493)" src="https://github.com/user-attachments/assets/1d70a765-8169-4996-b1ed-45a5484e1705" />

### CRUD Data Ikan
<img width="1366" height="768" alt="Screenshot (492)" src="https://github.com/user-attachments/assets/c1327e18-4925-4052-a4b4-41e618dfaa1e" />

### Export PDF dan Excel
<img width="1366" height="768" alt="Screenshot (491)" src="https://github.com/user-attachments/assets/1b114852-0c6d-4479-89d8-6b0fe045fbf3" />

### Halaman Login
<img width="1366" height="768" alt="Screenshot (490)" src="https://github.com/user-attachments/assets/39addfab-86e0-4913-9de5-7ba923b06b3f" />

### Halaman Register
<img width="1366" height="768" alt="Screenshot (489)" src="https://github.com/user-attachments/assets/aaf99fa8-669d-405b-af8b-d944ecd2d4c1" />

---

## Teknologi yang Digunakan

- **PHP** (Backend)
- **MySQL** (Database)
- **HTML5, CSS3** (Frontend)
- **JavaScript** (Opsional untuk interaktivitas)
- **FPDF / PhpSpreadsheet** untuk export PDF & Excel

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
| type       | ENUM       | Ovipar atau Vivipar             |
| description| TEXT       | Keterangan singkat ikan         |
| created_at | TIMESTAMP  | Waktu dibuat                    |
| updated_at | TIMESTAMP  | Waktu diupdate otomatis         |

---

## Cara Menjalankan

1. Clone repository:
   ```bash
   git clone https://github.com/username/AquaLife.git
