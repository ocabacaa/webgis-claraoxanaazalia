## Pengembang

**Clara Oxana Azalia**
**NIM:** D1041231051

---

## Tujuan Pengembangan

Proyek ini dibuat sebagai media pembelajaran dan implementasi Sistem Informasi Geografis (SIG) berbasis web untuk pengelolaan data jalan dan parsil tanah di Kota Pontianak.

---

## Cara Menjalankan Aplikasi

1. Jalankan Laragon atau XAMPP.
2. Buat database MySQL.
3. Import struktur tabel yang diperlukan.
4. Atur koneksi database pada file `config/koneksi.php`.
5. Simpan project pada folder web server.
6. Buka browser dan akses:

```text
http://localhost:3000
```

---

## Cara Menggunakan

### Menambah Data Jalan

1. Klik ikon **Draw Polyline**.
2. Gambar jalan pada peta.
3. Masukkan nama jalan dan status jalan.
4. Data akan tersimpan ke database.

### Menambah Data Parsil Tanah

1. Klik ikon **Draw Polygon**.
2. Gambar area parsil tanah pada peta.
3. Masukkan nomor parsil dan status kepemilikan.
4. Data akan tersimpan ke database.

### Mengedit Atribut Data

1. Klik objek jalan atau parsil pada peta.
2. Sidebar edit akan muncul.
3. Ubah atribut yang diperlukan.
4. Klik **Simpan Perubahan**.

### Mengedit Geometri

1. Klik tombol **Edit Layers**.
2. Pilih objek yang ingin diubah.
3. Geser titik geometri sesuai kebutuhan.
4. Klik **Save**.
5. Geometri akan diperbarui secara otomatis.

### Menghapus Data

1. Klik objek jalan atau parsil pada peta.
2. Buka sidebar.
3. Klik **Hapus Data**.
4. Data akan dihapus dari database.

---

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran, penelitian, dan pengembangan Sistem Informasi Geografis (SIG) berbasis web.
