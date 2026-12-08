# TP10DPBO2526C1

## Deskripsi Tema
Aplikasi ini mengelola data operasional sebuah klinik kesehatan (**Klinik Sehat**), mencakup pengelolaan unit poliklinik, dokter, pasien, serta pencatatan riwayat kunjungan dan biaya pemeriksaan.
## Struktur Direktori

```text
TP 10/
├── project/
│   ├── config/
│   │   └── database.php         
│   ├── database/
│   │   └── db_klinik_sehat.sql  
│   ├── Models/
│   │   ├── PoliModel.php         
│   │   ├── DokterModel.php       
│   │   ├── PasienModel.php      
│   │   └── KunjunganModel.php   
│   ├── ViewModels/
│   │   ├── BaseViewModel.php     
│   │   ├── DashboardViewModel.php
│   │   ├── PoliViewModel.php
│   │   ├── DokterViewModel.php
│   │   ├── PasienViewModel.php
│   │   └── KunjunganViewModel.php
│   ├── Views/                    
│   │   ├── layout.html
│   │   ├── dashboard.html
│   │   ├── poli_list.html
│   │   ├── poli_form.html
│   │   ├── dokter_list.html
│   │   ├── dokter_form.html
│   │   ├── pasien_list.html
│   │   ├── pasien_form.html
│   │   ├── kunjungan_list.html
│   │   └── kunjungan_form.html
│   └── index.php                
└── dokumentasi                  
```

## Skema Database (`db_klinik_sehat`)

1. **`poli`** (`id_poli` PK, `nama_poli`, `lokasi_ruang`, `keterangan`)
2. **`dokter`** (`id_dokter` PK, `nama_dokter`, `spesialisasi`, `no_hp`, `id_poli` FK -> `poli.id_poli`)
3. **`pasien`** (`id_pasien` PK, `nama_pasien`, `tanggal_lahir`, `jenis_kelamin`, `no_telepon`, `alamat`)
4. **`kunjungan`** (`id_kunjungan` PK, `id_pasien` FK -> `pasien.id_pasien`, `id_dokter` FK -> `dokter.id_dokter`, `tanggal_kunjungan`, `keluhan`, `diagnosa`, `biaya`)

Relasi Foreign Key (`ON DELETE RESTRICT ON UPDATE CASCADE`):
- `dokter.id_poli` -> `poli.id_poli`
- `kunjungan.id_pasien` -> `pasien.id_pasien`
- `kunjungan.id_dokter` -> `dokter.id_dokter`

## Fitur Utama

- **CRUD Lengkap** untuk seluruh 4 tabel (`poli`, `dokter`, `pasien`, `kunjungan`) beserta halaman ringkasan **Dashboard**.
- **Pure HTML Data Binding**: Seluruh file di `Views/*.html` bebas tag PHP dan menggunakan placeholder `{{...}}` yang diikat oleh `ViewModels/` menggunakan `file_get_contents()` dan `str_replace()`.
- **Sanitasi Output (Anti-XSS)**: Seluruh data dinamis dari database maupun input pengguna disanitasi menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **Proteksi Relasi Foreign Key**: Penghapusan data induk (`poli`, `dokter`, `pasien`) yang masih direferensikan ditangani dengan pesan peringatan yang ramah.
