# 🆔 KTP Scanner - OCR Indonesia

Aplikasi web untuk membaca data KTP Indonesia secara otomatis menggunakan teknologi OCR (Optical Character Recognition).

## ✨ Fitur

- 📤 **Upload File** - Upload foto KTP dari komputer
- 📷 **Scan Kamera** - Ambil foto KTP langsung dengan webcam
- 🤖 **OCR Otomatis** - Ekstraksi data KTP otomatis
- 📊 **Dashboard** - Statistik dan riwayat scan
- 💾 **Export Data** - Export hasil ke JSON
- 📋 **Riwayat** - Simpan riwayat scan di browser

## 🎯 Data yang Dapat Dibaca

1. NIK (16 digit)
2. Nama Lengkap
3. Tempat/Tanggal Lahir
4. Jenis Kelamin
5. Alamat
6. RT/RW
7. Kelurahan/Desa
8. Kecamatan
9. Agama
10. Status Perkawinan
11. Pekerjaan
12. Kewarganegaraan

## 🛠️ Teknologi

- **Backend**: PHP 8.0+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **OCR Engine**: Tesseract OCR
- **UI Framework**: Bootstrap 5
- **Icons**: Font Awesome 6

## 📋 Requirements

- PHP 8.0 atau lebih tinggi
- Extension GD (untuk image processing)
- Tesseract OCR terinstall
- Web server (Apache/Nginx)
- Browser modern (Chrome, Firefox, Edge)

## 🚀 Instalasi

1. **Clone atau download project**
   ```bash
   git clone [repository-url]
   cd ocr_php.ktp
   ```

2. **Install Tesseract OCR**
   - Download dari: https://github.com/UB-Mannheim/tesseract/wiki
   - Install dengan bahasa Indonesia (ind.traineddata)
   - Path default: `C:\Program Files\Tesseract-OCR\tesseract.exe`

3. **Konfigurasi PHP**
   - Pastikan extension GD aktif
   - Set `upload_max_filesize = 5M`
   - Set `memory_limit = 512M`

4. **Buat folder uploads**
   ```bash
   mkdir uploads
   chmod 777 uploads
   ```

5. **Akses aplikasi**
   ```
   http://localhost/ocr_php.ktp/
   ```

## 📖 Cara Menggunakan

### Upload File
1. Klik menu "Upload File"
2. Pilih atau drag & drop foto KTP
3. Klik "Proses OCR"
4. Tunggu hasil muncul
5. Export atau copy data jika perlu

### Scan Kamera
1. Klik menu "Scan Kamera"
2. Klik "Aktifkan Kamera"
3. Arahkan kamera ke KTP
4. Klik "Ambil Foto"
5. Klik "Proses OCR"
6. Lihat hasil

## 💡 Tips Foto yang Baik

✅ **DO:**
- Pencahayaan cukup dan merata
- Fokus tajam (tidak blur)
- KTP rata dan tidak bengkok
- Background kontras
- Semua teks terlihat jelas

❌ **DON'T:**
- Foto blur/kabur
- Terlalu gelap atau silau
- KTP miring/bengkok
- Ada bayangan
- Terpotong

## 📁 Struktur Project

```
ocr_php.ktp/
├── api/
│   └── ocr.php          # API OCR
├── assets/
│   ├── css/
│   │   └── style.css    # Styles
│   └── js/
│       ├── main.js      # Main JS
│       ├── upload.js    # Upload handler
│       └── camera.js    # Camera handler
├── pages/
│   ├── dashboard.php    # Dashboard
│   ├── upload.php       # Upload page
│   ├── camera.php       # Camera page
│   └── history.php      # History page
├── uploads/             # Upload folder
├── .htaccess           # Apache config
├── index.php           # Main entry
└── README.md           # Documentation
```

## 🔧 Troubleshooting

### Error "Tidak dapat mengakses kamera"
- Pastikan browser memiliki permission kamera
- Gunakan HTTPS atau localhost
- Cek apakah kamera tidak digunakan aplikasi lain

### Error "Gagal memproses gambar"
- Pastikan Tesseract terinstall
- Cek path Tesseract di `api/ocr.php`
- Pastikan extension GD aktif
- Cek permission folder uploads

### Hasil OCR tidak akurat
- Gunakan foto yang lebih jelas
- Pastikan pencahayaan baik
- Coba ambil foto ulang
- Pastikan KTP tidak bengkok

## 📊 Akurasi

Tingkat akurasi tergantung kualitas foto:
- **Foto Excellent**: 90-100% akurasi
- **Foto Bagus**: 70-89% akurasi
- **Foto Cukup**: 50-69% akurasi
- **Foto Buruk**: < 50% akurasi

## 🔒 Keamanan

- File upload langsung dihapus setelah OCR
- Data hanya disimpan di localStorage browser
- Tidak ada penyimpanan di server
- Validasi file type dan size

## 📝 License

MIT License - Bebas digunakan untuk project pribadi atau komersial

## 👨‍💻 Developer

Dibuat dengan ❤️ untuk memudahkan proses digitalisasi KTP

## 🆘 Support

Jika ada masalah atau pertanyaan:
1. Cek dokumentasi di README
2. Lihat troubleshooting guide
3. Buka issue di repository

---

**Catatan**: Aplikasi ini untuk keperluan development dan testing. Untuk production, tambahkan security layer dan validasi yang lebih ketat.
