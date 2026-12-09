# TP10DPBO2526C1

## JANJI
Saya Muhammad Ilal Zhafran dengan NIM 2502623 mengerjakan Tp 10 dalam mata kuliah DPBO untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## Deskripsi Tema
Aplikasi ini mengelola data akademik sekolah (**SMA Nusantara**), mencakup pengelolaan data guru, kelas beserta wali kelas, siswa, serta pencatatan nilai akademik per semester.

## Struktur Direktori

```text
TP 10/
├── project/
│   ├── config/
│   │   └── database.php           
│   ├── database/
│   │   └── db_sekolah_nusantara.sql 
│   ├── Models/
│   │   ├── GuruModel.php           
│   │   ├── KelasModel.php           
│   │   ├── SiswaModel.php          
│   │   └── NilaiModel.php          
│   ├── ViewModels/
│   │   ├── BaseViewModel.php        
│   │   ├── DashboardViewModel.php
│   │   ├── GuruViewModel.php
│   │   ├── KelasViewModel.php
│   │   ├── SiswaViewModel.php
│   │   └── NilaiViewModel.php
│   ├── Views/                      
│   │   ├── layout.html
│   │   ├── dashboard.html
│   │   ├── guru_list.html
│   │   ├── guru_form.html
│   │   ├── kelas_list.html
│   │   ├── kelas_form.html
│   │   ├── siswa_list.html
│   │   ├── siswa_form.html
│   │   ├── nilai_list.html
│   │   └── nilai_form.html
│   └── index.php                    
├── dokumentasi/                    
└── README.md
```
<img width="1310" height="822" alt="image" src="https://github.com/user-attachments/assets/358f90a8-be4c-49f1-a86c-54af1ac2f8c1" />

## Skema Database (`db_sekolah_nusantara`)

1. **`guru`** (`id_guru` PK, `nip`, `nama_guru`, `bidang_studi`, `no_hp`)
2. **`kelas`** (`id_kelas` PK, `nama_kelas`, `tingkat`, `ruangan`, `id_guru` FK -> `guru.id_guru`)
3. **`siswa`** (`id_siswa` PK, `nis`, `nama_siswa`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, `id_kelas` FK -> `kelas.id_kelas`)
4. **`nilai`** (`id_nilai` PK, `id_siswa` FK -> `siswa.id_siswa`, `id_guru` FK -> `guru.id_guru`, `mata_pelajaran`, `semester`, `nilai_angka`, `keterangan`)
   
   Relasi Foreign Key (`ON DELETE RESTRICT ON UPDATE CASCADE`):
- `kelas.id_guru` -> `guru.id_guru` (Wali Kelas)
- `siswa.id_kelas` -> `kelas.id_kelas` (Kelas Siswa)
- `nilai.id_siswa` -> `siswa.id_siswa` (Siswa Pemilik Nilai)
- `nilai.id_guru` -> `guru.id_guru` (Guru Pengampu)

## Fitur Utama

- **CRUD Lengkap** untuk seluruh 4 tabel (`guru`, `kelas`, `siswa`, `nilai`) beserta halaman ringkasan **Dashboard**.
- **Pure HTML Data Binding**: Seluruh file di `Views/*.html` bebas tag PHP dan menggunakan placeholder `{{...}}` yang diikat oleh `ViewModels/` menggunakan `file_get_contents()` dan `str_replace()`.
- **Sanitasi Output (Anti-XSS)**: Seluruh data dinamis dari database maupun input pengguna disanitasi menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **Proteksi Relasi Foreign Key**: Penghapusan data induk (`guru`, `kelas`, `siswa`) yang masih direferensikan ditangani dengan pesan peringatan yang jelas.

  ## Dokumentasi


https://github.com/user-attachments/assets/b6b90558-8a08-42f8-a7ad-f2150b0d5461



