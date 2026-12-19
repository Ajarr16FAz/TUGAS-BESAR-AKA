<?php
require 'fungsi.php';

$algo  = in_array($_GET['algo'] ?? '', ['iteratif', 'rekursif']) ? $_GET['algo'] : 'keduanya';
$kunci = ($_GET['kunci'] ?? '') === 'waktu' ? 'waktu' : 'jarak';
$kasus = in_array($_GET['kasus'] ?? '', ['terbaik', 'acak']) ? $_GET['kasus'] : 'terburuk';
$teks  = is_string($_GET['ukuran'] ?? null) ? $_GET['ukuran'] : '1,10,100,1000,10000';

// ukuran input: 1 sampai 100000, maksimal 15 nilai
$ukuran = array_filter(array_map('intval', explode(',', $teks)), fn($n) => $n >= 1 && $n <= 100000);
$ukuran = array_slice(array_unique($ukuran), 0, 15);
sort($ukuran);

$pakai = $algo === 'keduanya' ? ['iteratif', 'rekursif'] : [$algo];
$hasil = [];
if (isset($_GET['jalankan'])) {
    foreach ($ukuran as $n) {
        $data = buatData($n, $kunci);          // tidak ikut dihitung waktunya
        $target = pilihTarget($data, $kasus, $kunci);
        $baris = ['n' => $n];
        foreach ($pakai as $a) {
            $baris[$a] = $a === 'iteratif'
                ? ukur(fn() => cariIteratif($data, $target, $kunci))
                : ukur(fn() => cariRekursif($data, $target, $kunci, 0, $n - 1));
        }
        $idx = cariIteratif($data, $target, $kunci);
        $baris['ketemu'] = $idx < 0 ? 'Tidak ada' : $data[$idx]['id'] . ' - ' . $data[$idx]['tujuan'];
        $hasil[] = $baris;
    }
}
function pilihan(array $opsi, string $aktif): string {
    $html = '';
    foreach ($opsi as $o) $html .= "<option" . ($o === $aktif ? ' selected' : '') . ">$o</option>";
    return $html;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cari Paket - Binary Search</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root{
  --kertas:#f4ecdd; --kardus:#d9b98a; --tinta:#2b2118; --lakban:#ff5a36;
  --laut:#1f6f78; --putih:#fffaf0; --garis:#2b211833;
}
*{box-sizing:border-box}
body{
  margin:0; color:var(--tinta); font-family:'DM Sans',sans-serif;
  background:
    radial-gradient(circle at 12% 8%, #ffd9a855 0, transparent 40%),
    radial-gradient(circle at 90% 30%, #9fd8d044 0, transparent 38%),
    var(--kertas);
}
.wrap{max-width:920px;margin:0 auto;padding:40px 20px 80px}

header{position:relative;margin-bottom:34px}
.stempel{
  display:inline-block; font-family:'DM Mono',monospace; font-size:12px; letter-spacing:.14em;
  text-transform:uppercase; border:2px solid var(--lakban); color:var(--lakban);
  padding:4px 10px; border-radius:6px; transform:rotate(-3deg); margin-bottom:14px;
}
h1{
  font-family:'Bricolage Grotesque',sans-serif; font-weight:800;
  font-size:clamp(34px,6vw,60px); line-height:.98; margin:0 0 12px; letter-spacing:-.02em;
}
h1 em{font-style:normal;background:linear-gradient(transparent 62%,#ff5a3655 62%);padding:0 4px}
.sub{max-width:560px;margin:0;font-size:17px;line-height:1.55;opacity:.8}

/* kartu seperti label paket */
.label{
  position:relative; background:var(--putih); border-radius:18px; padding:28px 26px 24px;
  box-shadow:0 2px 0 var(--garis), 6px 8px 0 #2b211812;
  border:2px solid var(--tinta);
}
.label::before{ /* lakban */
  content:''; position:absolute; top:-14px; left:50%; width:130px; height:28px;
  transform:translateX(-50%) rotate(-2deg);
  background:repeating-linear-gradient(135deg,#d9b98acc 0 10px,#e6cba0cc 10px 20px);
  border-radius:3px;
}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.field label{
  display:block; font-family:'DM Mono',monospace; font-size:11px; letter-spacing:.12em;
  text-transform:uppercase; margin-bottom:7px; opacity:.65;
}
select,input{
  width:100%; font:500 16px 'DM Sans',sans-serif; color:var(--tinta);
  background:var(--kertas); border:2px solid var(--tinta); border-radius:12px;
  padding:11px 13px; outline:none; transition:transform .15s, box-shadow .15s;
}
select:focus,input:focus{transform:translateY(-2px);box-shadow:0 4px 0 var(--lakban)}
.full{grid-column:1/-1}
.barisbawah{display:flex;gap:14px;align-items:end;flex-wrap:wrap;margin-top:6px}
.barisbawah .field{flex:1;min-width:240px}
button{
  font:700 16px 'DM Sans',sans-serif; cursor:pointer; color:#fff; background:var(--lakban);
  border:2px solid var(--tinta); border-radius:12px; padding:12px 26px;
  box-shadow:4px 4px 0 var(--tinta); transition:transform .12s, box-shadow .12s;
}
button:hover{transform:translate(-2px,-2px);box-shadow:6px 6px 0 var(--tinta)}
button:active{transform:translate(3px,3px);box-shadow:1px 1px 0 var(--tinta)}
.petunjuk{font-size:13px;opacity:.6;margin:12px 0 0}

h2{font-family:'Bricolage Grotesque',sans-serif;font-size:26px;margin:46px 0 14px;letter-spacing:-.01em}
h2 small{font-family:'DM Mono',monospace;font-size:12px;font-weight:400;opacity:.55;margin-left:8px;letter-spacing:.08em}

.tabelkotak{background:var(--putih);border:2px solid var(--tinta);border-radius:16px;overflow:hidden;
  box-shadow:6px 8px 0 #2b211812;overflow-x:auto}
table{border-collapse:collapse;width:100%;min-width:560px}
th{
  font-family:'DM Mono',monospace;font-size:11px;letter-spacing:.12em;text-transform:uppercase;
  text-align:right;padding:13px 16px;background:var(--tinta);color:var(--kertas);font-weight:500;
}
td{padding:12px 16px;text-align:right;font-family:'DM Mono',monospace;font-size:14px;border-top:1px dashed var(--garis)}
th:first-child,td:first-child{text-align:left}
th:last-child,td:last-child{text-align:left;font-family:'DM Sans',sans-serif}
tr:nth-child(even) td{background:#f4ecdd66}
td.cepat{font-weight:500;color:var(--laut)}
td.cepat::after{content:' ●';font-size:9px;vertical-align:2px}
td.n{font-weight:500}
.keterangan{font-size:13px;opacity:.65;margin-top:10px}

.grafikkotak{background:var(--putih);border:2px solid var(--tinta);border-radius:16px;padding:20px;
  box-shadow:6px 8px 0 #2b211812}

@media (max-width:700px){ .grid{grid-template-columns:1fr} }
</style>
</head>
<body>
<div class="wrap">

<header>
  <span class="stempel">Resi · Binary Search</span>
  <h1>Cari paketmu di antara <em>ribuan</em> data.</h1>
  <p class="sub">Bandingkan Binary Search iteratif dan rekursif pada data pengiriman yang sudah diurutkan, lalu lihat seberapa cepat masing-masing bekerja.</p>
</header>

<form class="label">
  <div class="grid">
    <div class="field"><label>Algoritma</label><select name="algo"><?= pilihan(['keduanya', 'iteratif', 'rekursif'], $algo) ?></select></div>
    <div class="field"><label>Urut berdasarkan</label><select name="kunci"><?= pilihan(['jarak', 'waktu'], $kunci) ?></select></div>
    <div class="field"><label>Kasus</label><select name="kasus"><?= pilihan(['terburuk', 'terbaik', 'acak'], $kasus) ?></select></div>
  </div>
  <div class="barisbawah" style="margin-top:18px">
    <div class="field"><label>Ukuran input (pisahkan koma)</label><input name="ukuran" value="<?= htmlspecialchars($teks) ?>"></div>
    <button name="jalankan" value="1">Cari sekarang →</button>
  </div>
  <p class="petunjuk">Ukuran 1 sampai 100.000, maksimal 15 nilai. Kasus terburuk = paket yang dicari tidak ada.</p>
</form>

<?php if ($hasil): ?>
<h2>Hasil pengukuran <small>WAKTU PER PENCARIAN</small></h2>
<div class="tabelkotak">
<table>
  <tr><th>n</th><?php foreach ($pakai as $a) echo "<th>$a (ns)</th>"; ?><th>Paket ditemukan</th></tr>
  <?php foreach ($hasil as $b):
    $tercepat = count($pakai) > 1 ? min($b['iteratif'], $b['rekursif']) : null; ?>
  <tr>
    <td class="n"><?= number_format($b['n'], 0, ',', '.') ?></td>
    <?php foreach ($pakai as $a): ?>
      <td class="<?= $tercepat !== null && $b[$a] === $tercepat ? 'cepat' : '' ?>"><?= number_format($b[$a], 1) ?></td>
    <?php endforeach ?>
    <td><?= htmlspecialchars($b['ketemu']) ?></td>
  </tr>
  <?php endforeach ?>
</table>
</div>
<?php if (count($pakai) > 1): ?><p class="keterangan">● = lebih cepat pada ukuran input tersebut.</p><?php endif ?>

<h2>Grafik running time <small>NS vs N</small></h2>
<div class="grafikkotak"><canvas id="grafik"></canvas></div>
<script>
const hasil = <?= json_encode($hasil) ?>;
const warna = {iteratif:'#ff5a36', rekursif:'#1f6f78'};
Chart.defaults.font.family = "'DM Mono', monospace";
Chart.defaults.color = '#2b2118';
new Chart(document.getElementById('grafik'), {
  type: 'line',
  data: {
    labels: hasil.map(h => h.n),
    datasets: <?= json_encode($pakai) ?>.map(a => ({
      label: a, data: hasil.map(h => h[a]),
      borderColor: warna[a], backgroundColor: warna[a],
      borderWidth: 3, tension: .3, pointRadius: 5, pointHoverRadius: 7
    }))
  },
  options: {
    plugins: {legend: {labels: {usePointStyle: true, boxWidth: 8}}},
    scales: {
      x: {title: {display: true, text: 'Ukuran input (n)'}, grid: {color: '#2b211810'}},
      y: {beginAtZero: true, title: {display: true, text: 'Waktu (ns)'}, grid: {color: '#2b211815'}}
    }
  }
});
</script>
<?php endif ?>

</div>
</body>
</html>
