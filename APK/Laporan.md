# Implementasikan Binary Search Versi Iteratif dan Rekursif untuk Mencari Data Secara Cepat pada Data Pengiriman Paket yang Telah Diurutkan Berdasarkan Waktu Pengiriman atau Jarak Tempuh

**Kelompok F**

Anggota kelompok: 

1. Ahmas Said - 109082500045
2. Rifky Dzaky Ekasaputra - 109082500082
3.  M Azhar Nur h - 109082500049

---

## 1. Pendahuluan

### 1.1 Latar Belakang

Binary Search adalah algoritma pencarian pada data yang sudah terurut. Setiap langkah membuang separuh data, sehingga waktunya O(log n). Algoritma ini bisa ditulis secara **iteratif** (pakai perulangan) atau **rekursif** (fungsi memanggil dirinya sendiri). Kompleksitas waktunya sama, tetapi penelitian sebelumnya menunjukkan versi iteratif cenderung lebih cepat dan hemat memori (Lutfina & Ramadhan, 2019; Lutfina et al., 2022; Febriansyah et al., 2025).

### 1.2 Tujuan

Membuat aplikasi yang mengukur dan membandingkan waktu Binary Search iteratif dan rekursif pada data pengiriman paket yang diurutkan berdasarkan waktu pengiriman atau jarak tempuh.

## 2. Penjelasan Aplikasi

### 2.1 Gambaran Umum

Aplikasi web berbasis **PHP** bernama "Cari Paket - Binary Search". Cara kerjanya:

1. Pengguna memilih pengaturan di formulir.
2. Aplikasi membuat data paket yang sudah terurut sebanyak *n*.
3. Aplikasi mencari satu paket memakai Binary Search iteratif dan/atau rekursif, lalu mengukur waktunya.
4. Hasil ditampilkan dalam tabel dan grafik (waktu dalam nanodetik).

### 2.2 Pengaturan yang Bisa Dipilih

| Pengaturan | Pilihan |
|---|---|
| Algoritma | iteratif, rekursif, atau keduanya |
| Urut berdasarkan | jarak atau waktu |
| Kasus | terbaik (data di tengah), acak, terburuk (data tidak ada) |
| Ukuran input | angka dipisah koma, 1 sampai 100.000, maksimal 15 nilai |

### 2.3 Data Paket

Setiap paket berisi `id` (contoh PKT000001), `tujuan` (kota), `jarak`, dan `waktu`.

## 3. Struktur Program

### 3.1 Berkas

| Berkas | Fungsi |
|---|---|
| `fungsi.php` | Logika program: membuat data, kedua algoritma, dan pengukur waktu |
| `index.php` | Tampilan: formulir, tabel hasil, dan grafik (Chart.js) |

### 3.2 Fungsi Utama pada `fungsi.php`

- `buatData`: membuat data paket terurut (selalu sama setiap dijalankan agar hasil bisa diulang).
- `cariIteratif`: Binary Search dengan perulangan `while`.
- `cariRekursif`: Binary Search dengan pemanggilan fungsi berulang.
- `ukur`: mengukur waktu satu pencarian. Pencarian dijalankan 5.000 kali, diulang 7 kali, lalu diambil nilai tengahnya agar hasil stabil.
- `pilihTarget`: menentukan data yang dicari sesuai kasus yang dipilih.

## 4. Hasil yang Diharapkan

- Kedua versi sama-sama O(log n), jadi grafiknya naik sangat pelan.
- Versi **iteratif** biasanya sedikit lebih cepat karena tidak ada biaya pemanggilan fungsi.
- Versi **rekursif** lebih singkat dan mudah dibaca, tetapi memakai memori stack tambahan.
- Pada kasus terbaik selisihnya hampir tidak terlihat.

> *Tambahkan tangkapan layar tabel dan grafik dari aplikasi di bagian ini.*

## 6. Kesimpulan

Berdasarkan implementasi aplikasi "Cari Paket - Binary Search", dapat disimpulkan bahwa algoritma Binary Search mampu mencari data pengiriman paket secara cepat dan efisien pada data yang telah diurutkan. Metode iteratif dan rekursif memiliki kompleksitas waktu yang sama, yaitu O(log n).

Namun, metode iteratif cenderung lebih cepat dan hemat memori karena tidak membutuhkan pemanggilan fungsi berulang seperti metode rekursif. Melalui pengujian berbagai ukuran data dan kondisi pencarian, aplikasi ini dapat menunjukkan perbandingan kinerja kedua metode serta membuktikan bahwa keduanya efektif untuk pencarian data dalam jumlah besar.

## Daftar Pustaka

Febriansyah, M. F., Gunawan, Rhamadani, M., & Sutabri, T. (2025). Perbandingan pemanfaatan algoritma rekursif dan iteratif dalam penyelesaian struktur data pohon. *MIFORTEKH: Jurnal Manajemen Informatika & Teknologi, 5*(1), 46–56. https://journal.stiestekom.ac.id/index.php/mifortekh/article/download/742/558

Lutfina, E., Inayati, N., & Saraswati, G. W. (2022). Analisis perbandingan kinerja metode rekursif dan metode iteratif dalam algoritma linear search. *Komputika: Jurnal Sistem Komputer, 11*(2), 143–150. https://doi.org/10.34010/komputika.v11i2.5493

Lutfina, E., & Ramadhan, F. L. (2019). Perbandingan kinerja metode iteratif dan metode rekursif dalam algoritma binary search. *Prosiding SEMNASTIK 2019*. https://publikasi2.dinus.ac.id/index.php/semnastik/article/view/3029