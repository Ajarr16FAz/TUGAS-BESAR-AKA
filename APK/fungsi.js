/* =====================================================================
   fungsi.php  →  JavaScript
   ===================================================================== */

/* ---- Pengganti mt_srand() / mt_rand() / shuffle() milik PHP ----
   PHP memakai Mersenne Twister (MT19937). Di sini dibuat ulang dengan
   cara yang sama agar data (kota tujuan, urutan acak, target acak) tetap
   persis seperti versi PHP untuk seed 42. */
const MT = { s: new Uint32Array(624), i: 624 };

function mtSrand(seed) {
  const s = MT.s;
  s[0] = seed >>> 0;
  for (let i = 1; i < 624; i++) {
    const p = s[i - 1] ^ (s[i - 1] >>> 30);
    s[i] = Math.imul(1812433253, p) + i;
  }
  MT.i = 624;
}

function mtReload() {
  const s = MT.s,
    N = 624,
    M = 397;
  for (let k = 0; k < N; k++) {
    const y = ((s[k] & 0x80000000) | (s[(k + 1) % N] & 0x7fffffff)) >>> 0;
    s[k] = s[(k + M) % N] ^ (y >>> 1) ^ (y & 1 ? 0x9908b0df : 0);
  }
}

function mtNext32() {
  if (MT.i >= 624) {
    mtReload();
    MT.i = 0;
  }
  let y = MT.s[MT.i++];
  y ^= y >>> 11;
  y ^= (y << 7) & 0x9d2c5680;
  y ^= (y << 15) & 0xefc60000;
  y ^= y >>> 18;
  return y >>> 0;
}

// mt_rand($min, $max)
function mt_rand(min, max) {
  const m = max - min + 1;
  let hasil = mtNext32();
  if ((m & (m - 1)) === 0) return min + (hasil & (m - 1));
  const batas = 0xffffffff - (0xffffffff % m) - 1;
  while (hasil > batas) hasil = mtNext32();
  return min + (hasil % m);
}

// shuffle($data)
function shuffle(arr) {
  let sisa = arr.length;
  while (--sisa > 0) {
    const j = mt_rand(0, sisa);
    if (j !== sisa) {
      const t = arr[sisa];
      arr[sisa] = arr[j];
      arr[j] = t;
    }
  }
}

// Membuat n paket, diacak lalu diurutkan berdasarkan kunci (waktu / jarak)
function buatData(n, kunci) {
  mtSrand(42); // data selalu sama agar hasil bisa diulang
  const data = [];
  let jarak = 0;
  let waktu = new Date(2026, 0, 1, 0, 0).getTime() / 1000;
  const kota = ["Bandung", "Jakarta", "Bogor", "Semarang", "Surabaya"];
  for (let i = 1; i <= n; i++) {
    jarak += mt_rand(1, 5); // selalu naik, jadi nilainya unik
    waktu += mt_rand(1, 60) * 60;
    data.push({
      id: "PKT" + String(i).padStart(6, "0"),
      tujuan: kota[mt_rand(0, 4)],
      jarak: jarak,
      waktu: waktu,
    });
  }
  shuffle(data);
  data.sort((a, b) => a[kunci] - b[kunci]);
  return data;
}

// Mengembalikan indeks data, atau -1 jika tidak ada
function cariIteratif(data, target, kunci) {
  let kiri = 0;
  let kanan = data.length - 1;
  while (kiri <= kanan) {
    const tengah = Math.floor((kiri + kanan) / 2);
    if (data[tengah][kunci] === target) return tengah;
    if (data[tengah][kunci] < target) kiri = tengah + 1;
    else kanan = tengah - 1;
  }
  return -1;
}

function cariRekursif(data, target, kunci, kiri, kanan) {
  if (kiri > kanan) return -1;
  const tengah = Math.floor((kiri + kanan) / 2);
  if (data[tengah][kunci] === target) return tengah;
  if (data[tengah][kunci] < target)
    return cariRekursif(data, target, kunci, tengah + 1, kanan);
  return cariRekursif(data, target, kunci, kiri, tengah - 1);
}

// Rata-rata waktu satu pencarian (nanodetik), diambil median dari 7 percobaan
let penampung = 0; // menampung hasil agar pemanggilan tidak dibuang oleh optimasi JS
function ukur(cari, ulang = 5000) {
  const hasil = [];
  for (let p = 0; p < 7; p++) {
    const mulai = performance.now();
    for (let i = 0; i < ulang; i++) penampung += cari();
    hasil.push(((performance.now() - mulai) * 1e6) / ulang);
  }
  hasil.sort((a, b) => a - b);
  return hasil[3];
}

// Nilai yang dicari sesuai skenario
function pilihTarget(data, kasus, kunci) {
  const n = data.length;
  if (kasus === "terbaik") return data[Math.floor((n - 1) / 2)][kunci]; // ada di tengah
  if (kasus === "terburuk") return data[n - 1][kunci] + 1; // tidak ada
  return data[mt_rand(0, n - 1)][kunci]; // acak
}
