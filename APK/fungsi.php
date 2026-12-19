<?php
// Membuat n paket, diacak lalu diurutkan berdasarkan kunci (waktu / jarak)
function buatData(int $n, string $kunci): array
{
    mt_srand(42); // data selalu sama agar hasil bisa diulang
    $data = [];
    $jarak = 0;
    $waktu = strtotime('2026-01-01 00:00');
    $kota = ['Bandung', 'Jakarta', 'Bogor', 'Semarang', 'Surabaya'];
    for ($i = 1; $i <= $n; $i++) {
        $jarak += mt_rand(1, 5);        // selalu naik, jadi nilainya unik
        $waktu += mt_rand(1, 60) * 60;
        $data[] = [
            'id' => sprintf('PKT%06d', $i),
            'tujuan' => $kota[mt_rand(0, 4)],
            'jarak' => $jarak,
            'waktu' => $waktu
        ];
    }
    shuffle($data);
    usort($data, fn($a, $b) => $a[$kunci] <=> $b[$kunci]);
    return $data;
}

// Mengembalikan indeks data, atau -1 jika tidak ada
function cariIteratif(array $data, int $target, string $kunci): int
{
    $kiri = 0;
    $kanan = count($data) - 1;
    while ($kiri <= $kanan) {
        $tengah = intdiv($kiri + $kanan, 2);
        if ($data[$tengah][$kunci] === $target)
            return $tengah;
        if ($data[$tengah][$kunci] < $target)
            $kiri = $tengah + 1;
        else
            $kanan = $tengah - 1;
    }
    return -1;
}

function cariRekursif(array $data, int $target, string $kunci, int $kiri, int $kanan): int
{
    if ($kiri > $kanan)
        return -1;
    $tengah = intdiv($kiri + $kanan, 2);
    if ($data[$tengah][$kunci] === $target)
        return $tengah;
    if ($data[$tengah][$kunci] < $target)
        return cariRekursif($data, $target, $kunci, $tengah + 1, $kanan);
    return cariRekursif($data, $target, $kunci, $kiri, $tengah - 1);
}

// Rata-rata waktu satu pencarian (nanodetik), diambil median dari 7 percobaan
function ukur(callable $cari, int $ulang = 5000): float
{
    $hasil = [];
    for ($p = 0; $p < 7; $p++) {
        $mulai = hrtime(true);
        for ($i = 0; $i < $ulang; $i++)
            $cari();
        $hasil[] = (hrtime(true) - $mulai) / $ulang;
    }
    sort($hasil);
    return $hasil[3];
}

// Nilai yang dicari sesuai skenario
function pilihTarget(array $data, string $kasus, string $kunci): int
{
    $n = count($data);
    if ($kasus === 'terbaik')
        return $data[intdiv($n - 1, 2)][$kunci]; // ada di tengah
    if ($kasus === 'terburuk')
        return $data[$n - 1][$kunci] + 1;       // tidak ada
    return $data[mt_rand(0, $n - 1)][$kunci];                          // acak
}
