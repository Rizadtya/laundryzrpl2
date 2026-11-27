# 🧺 Sistem Informasi Manajemen Laundry (ASAS KK RPL XII)

Aplikasi web berbasis **Laravel** dan **Tailwind CSS** untuk mengelola data jenis layanan laundry, pencatatan transaksi pelanggan, pembaruan status pengerjaan cucian, serta rekapitulasi pendapatan secara otomatis.

## ✨ Fitur Utama
- **Autentikasi Multi-Role (Admin & Kasir):** Pembatasan hak akses berbasis role menggunakan middleware.
- **CRUD Data Layanan (Khusus Admin):** Mengelola paket layanan cuci beserta tarif per kg dan estimasi waktu selesai:
  - **Reguler:** Rp 7.000/kg (3–4 hari)
  - **Ekspress:** Rp 12.000/kg (1–2 hari)
  - **Superkilat:** Rp 25.000/kg (5 jam)
- **Pencatatan Transaksi & Relasi Database:** Menghitung total tarif otomatis berdasarkan berat cucian dan jenis layanan yang dipilih (`transaksis` berelasi dengan `layanans`).
- **Update Status Pengerjaan:** Mengubah status transaksi dari **Proses** menjadi **Selesai** serta menghitung total pendapatan dari transaksi yang telah selesai.

## 🛠️ Teknologi yang Digunakan
- **Backend:** PHP / Laravel
- **Database:** MySQL
- **Frontend:** Blade Template & Tailwind CSS

## 🚀 Cara Menjalankan Proyek di Lokal
1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/Rizadtya/laundryzrpl2.git](https://github.com/Rizadtya/laundryzrpl2.git)
   cd laundryzrpl2
