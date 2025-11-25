# 🚀 Aplikasi Laundry Hakaroka  
Sistem Manajemen Laundry Berbasis Web

Aplikasi Laundry Hakaroka adalah platform web untuk mempermudah manajemen pesanan laundry, mulai dari pembuatan pesanan, pengelolaan antrian, hingga proses pengerjaan menggunakan visualisasi animasi. Aplikasi ini dirancang untuk meningkatkan efisiensi operasional laundry dan memberikan pengalaman pelanggan yang lebih baik.

---

## 📌 Fitur Utama
- Form input pesanan lengkap  
- Sistem antrian otomatis  
- Pengelolaan proses cuci–kering–setrika  
- Estimasi waktu proses otomatis  
- Riwayat pesanan  
- Struk otomatis terkirim ke WhatsApp pelanggan  
- Integrasi pembayaran tunai & QRIS  
- Animasi implicit & explicit untuk visualisasi proses  

---

# 📁 Struktur Menu Utama

## 1️⃣ TAMBAH (Input Pesanan Baru)
Admin mengisi form berikut:

### **Form Input**
- Nama pelanggan  
- Nomor HP  
- Berat pakaian (kg)  
- Jumlah pakaian  
- Jenis pesanan:  
  - **CKS** – Cuci Kering Setrika  
  - **CKL** – Cuci Kering Lipat  
  - **S** – Setrika  
- Parfum: **A** atau **B**  
- Keterangan tambahan  
- Total pesanan  
- Pembayaran:
  - Tunai  
  - QRIS  
- Status pembayaran:
  - Lunas  
  - Belum Lunas  

### **Tombol: _BUAT PESANAN_**
Mengirim data ke halaman konfirmasi.

### **Card Konfirmasi (Struk)**
Menampilkan ringkasan pesanan sebelum diproses.

### **Tombol: _PROSES_**
- Data disimpan ke database  
- Pesanan masuk antrian proses  
- Struk otomatis dikirim ke WhatsApp pelanggan  

---

## 2️⃣ PESANAN
Terdapat dua halaman:

### **2.1 List Pesanan**
Berisi daftar seluruh pesanan aktif:
- Informasi pelanggan  
- Detail pesanan  
- Nomor antrian  
- Status pembayaran  
- Estimasi proses  

### **2.2 Riwayat Pesanan**
Berisi:
- Pesanan selesai diproses  
- Pesanan yang siap diambil  
- Riwayat berdasarkan tanggal atau nama pelanggan  

---

## 3️⃣ PROSES
Terdiri dari dua halaman utama:

---

### **3.1 Antrian Proses Pesanan**
- Menggunakan **implicit animation**  
- Admin menekan tombol _Proses Pesanan_ sesuai antrian teratas  
- Status otomatis berubah jika satu tahap selesai  
- Antrian menyesuaikan otomatis  

---

### **3.2 Status Proses Pesanan**
Visualisasi proses laundry menggunakan **explicit animation**, meliputi:

🧺 **Mesin Cuci (3 unit)**  
💨 **Mesin Pengering (3 unit)**  
🧼 **Meja Setrika (3 unit)**  

Pesanan akan diproses secara otomatis sesuai mesin yang sedang kosong.

---

## ⏱ Estimasi Waktu Proses
| Tahap        | Durasi    |
|--------------|-----------|
| Cuci         | 40 menit  |
| Pengering    | 60 menit  |
| Setrika      | 30 menit  |
| Lipat        | 20 menit  |

### **Alur Proses Berdasarkan Jenis Pesanan**
- **CKS** → Cuci → Pengering → Setrika  
- **CKL** → Cuci → Pengering → Lipat  
- **S** → Setrika  

---

# 🛠 Teknologi yang Digunakan
- HTML / CSS / JavaScript  
- Framework (opsional: Vue, React, Flutter Web)  
- API / Backend (Node.js, Supabase, atau lainnya sesuai implementasi)  
- Database (Supabase / Firebase / MySQL)  

---
# 🗄️ Database Schema (SQL)

Berikut struktur tabel utama yang digunakan dalam aplikasi:

```sql
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20),
    weight_kg DECIMAL(5,2),
    item_count INT,
    service_type ENUM('cks', 'ckl', 's') DEFAULT 'cks',
    parfum_type ENUM('A', 'B') DEFAULT 'A',
    description TEXT,
    total_price DECIMAL(10,2) NOT NULL,
    payment_method ENUM('tunai', 'qris') DEFAULT 'tunai',
    payment_status ENUM('lunas', 'belum lunas') DEFAULT 'belum lunas',
    status ENUM('Diterima', 'Diproses', 'Selesai', 'Diambil') DEFAULT 'Diterima',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    pickup_date DATE
);

# 📦 Instalasi & Menjalankan Proyek

```bash
# Clone repository
git clone https://github.com/username/laundry-hakaroka.git

# Masuk ke folder project
cd laundry-hakaroka

# Install dependencies
npm install

# Jalankan aplikasi
npm run dev

