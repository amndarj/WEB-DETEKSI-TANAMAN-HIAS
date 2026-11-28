<?php
require __DIR__ . '/config.php';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$symptoms = $pdo->query("SELECT * FROM symptoms ORDER BY id")->fetchAll();
$diseases = $pdo->query("SELECT * FROM diseases ORDER BY id")->fetchAll();

$levels = [
    '0' => 'Tidak mengalami',
    '0.2' => 'Tidak tahu / belum yakin',
    '0.4' => 'Sedikit yakin',
    '0.6' => 'Cukup yakin',
    '0.8' => 'Yakin',
    '1' => 'Sangat yakin',
];

$results = [];
$chosenCount = 0;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answers = $_POST['confidence'] ?? [];
    if (!is_array($answers)) $answers = [];

    $cleanAnswers = [];
    foreach ($symptoms as $symptom) {
        $sid = (string)$symptom['id'];
        $value = isset($answers[$sid]) ? (string)$answers[$sid] : '0';
        if (!array_key_exists($value, $levels)) $value = '0';
        $cleanAnswers[(int)$sid] = (float)$value;
        if ((float)$value > 0) $chosenCount++;
    }

    if ($chosenCount === 0) {
        $error = 'Pilih setidaknya satu gejala dengan tingkat keyakinan di atas “Tidak mengalami”.';
    } else {
        $stmt = $pdo->query("
            SELECT kb.disease_id, kb.symptom_id, kb.mb, kb.md
            FROM knowledge_base kb
            ORDER BY kb.disease_id, kb.symptom_id
        ");
        $rules = $stmt->fetchAll();

        $byDisease = [];
        foreach ($rules as $rule) {
            $sid = (int)$rule['symptom_id'];
            $userCF = $cleanAnswers[$sid] ?? 0;
            if ($userCF <= 0) continue;

            $expertCF = (float)$rule['mb'] - (float)$rule['md'];
            $combinedEvidence = $expertCF * $userCF;
            $did = (int)$rule['disease_id'];

            if (!isset($byDisease[$did])) {
                $byDisease[$did] = [
                    'cf' => null,
                    'matched' => [],
                    'calculation' => []
                ];
            }

            $current = $byDisease[$did]['cf'];
            if ($current === null) {
                $combined = $combinedEvidence;
            } else {
                // Rumus kombinasi CF untuk dua evidence bernilai positif.
                $combined = $current + ($combinedEvidence * (1 - $current));
            }

            $byDisease[$did]['cf'] = $combined;
            $byDisease[$did]['matched'][] = [
                'symptom_id' => $sid,
                'user_cf' => $userCF,
                'expert_cf' => $expertCF,
                'evidence_cf' => $combinedEvidence
            ];
            $byDisease[$did]['calculation'][] = $combined;
        }

        $diseaseById = [];
        foreach ($diseases as $d) $diseaseById[(int)$d['id']] = $d;

        foreach ($byDisease as $did => $data) {
            if ($data['cf'] === null || !isset($diseaseById[$did])) continue;
            $data['disease'] = $diseaseById[$did];
            $data['percentage'] = max(0, min(1, $data['cf'])) * 100;
            $results[] = $data;
        }
        usort($results, fn($a, $b) => $b['cf'] <=> $a['cf']);
    }
}

$top = $results[0] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PlantCare — Sistem Pakar Tanaman Hias</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">✿</span><span>plant<span>care</span></span></a>
  <nav><a href="#beranda">Beranda</a><a href="#tentang">Tentang</a><a href="#konsultasi">Konsultasi</a><a href="#referensi">Panduan</a></nav>
  <a class="nav-cta" href="#konsultasi">Mulai deteksi <span>↗</span></a>
</header>

<main>
<section class="hero" id="beranda">
  <div class="hero-copy">
    <p class="eyebrow"><span></span> SISTEM PAKAR TANAMAN HIAS</p>
    <h1>Rawat tanamanmu dengan <em>lebih memahami.</em></h1>
    <p class="hero-text">Kenali kemungkinan masalah pada tanaman hias melalui gejala yang kamu amati. PlantCare membantu memberikan analisis awal dengan metode Certainty Factor.</p>
    <div class="hero-actions"><a class="button button-dark" href="#konsultasi">Mulai konsultasi <span>→</span></a><a class="text-link" href="#tentang">Pelajari sistemnya</a></div>
    <div class="hero-note"><span class="note-icon">✳</span><span>Kenali gejala · Pahami kemungkinan · Temukan langkah perawatan</span></div>
  </div>
  <div class="hero-art">
    <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
    <div class="art-label label-top">GROW WITH CARE <span>✳</span></div>
    <div class="plant-illustration">
      <div class="leaf leaf-a"></div><div class="leaf leaf-b"></div><div class="leaf leaf-c"></div><div class="leaf leaf-d"></div><div class="leaf leaf-e"></div><div class="leaf leaf-f"></div>
      <div class="stem stem-a"></div><div class="stem stem-b"></div>
      <div class="pot"><div class="pot-rim"></div></div>
    </div>
    <div class="art-label label-bottom">A LITTLE CARE GOES A LONG WAY</div>
    <span class="tiny-spark spark-a">✳</span><span class="tiny-spark spark-b">✧</span>
  </div>
</section>

<section class="intro-strip" id="tentang">
  <div><span class="strip-number">01 /</span><strong>Amati gejala</strong><small>Pilih kondisi yang terlihat pada tanaman.</small></div>
  <div><span class="strip-number">02 /</span><strong>Nilai keyakinan</strong><small>Tentukan seberapa yakin kamu terhadap gejala.</small></div>
  <div><span class="strip-number">03 /</span><strong>Lihat hasil analisis</strong><small>Sistem menghitung kemungkinan berdasarkan CF.</small></div>
</section>

<section class="consult-section" id="konsultasi">
  <div class="section-heading">
    <p class="eyebrow"><span></span> PLANT CHECK-UP</p>
    <h2>Bagaimana kondisi <em>tanamanmu?</em></h2>
    <p>Isi konsultasi berdasarkan pengamatan. Pilih “Tidak mengalami” jika gejala tidak ditemukan.</p>
  </div>

  <?php if ($error): ?><div class="alert"><?=h($error)?></div><?php endif; ?>

  <form method="post" action="#hasil" class="consult-form">
    <div class="form-top"><div><span class="form-kicker">FORM KONSULTASI</span><h3>Daftar gejala tanaman</h3></div><span class="question-count"><?=count($symptoms)?> GEJALA</span></div>
    <p class="form-instruction">Pilih tingkat keyakinan untuk setiap gejala yang diamati.</p>
    <div class="symptom-list">
      <?php foreach ($symptoms as $i => $symptom): ?>
      <div class="symptom-row">
        <div class="symptom-index"><?=str_pad((string)($i+1), 2, '0', STR_PAD_LEFT)?></div>
        <div class="symptom-copy"><strong><?=h($symptom['name'])?></strong><small><?=h($symptom['description'])?></small></div>
        <label class="select-wrap"><span class="sr-only">Tingkat keyakinan <?=h($symptom['name'])?></span>
          <select name="confidence[<?= (int)$symptom['id']?>]">
            <?php foreach ($levels as $value => $label): ?>
              <option value="<?=h($value)?>" <?=((string)($_POST['confidence'][$symptom['id']] ?? '0') === $value) ? 'selected' : ''?>><?=h($label)?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="form-bottom"><span><span class="required-dot">*</span> Jawaban digunakan untuk menghitung nilai kepastian sistem.</span><button class="button button-dark" type="submit">Analisis gejala <span>→</span></button></div>
  </form>
</section>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $top): ?>
<section class="result-section" id="hasil">
  <div class="section-heading result-heading">
    <p class="eyebrow"><span></span> ANALISIS SELESAI</p>
    <h2>Hasil pemeriksaan <em>tanamanmu.</em></h2>
    <p>Hasil berikut merupakan kemungkinan dengan nilai CF tertinggi dari gejala yang kamu masukkan.</p>
  </div>
  <div class="result-card">
    <div class="result-main">
      <span class="result-tag">KEMUNGKINAN TERTINGGI</span>
      <h3><?=h($top['disease']['name'])?></h3>
      <p><?=h($top['disease']['description'])?></p>
      <div class="score-line"><span>Tingkat keyakinan sistem</span><strong><?=number_format($top['percentage'], 2, ',', '.')?>%</strong></div>
      <div class="progress"><span style="width:<?=number_format($top['percentage'], 2, '.', '')?>%"></span></div>
    </div>
    <div class="result-side"><span class="side-flower">✿</span><small>HASIL CF</small><strong><?=number_format($top['cf'], 4, ',', '.')?></strong><small>Nilai kepastian</small></div>
  </div>
  <div class="result-details">
    <article class="detail-card"><span class="detail-number">A.</span><h4>Rekomendasi penanganan</h4><p><?=h($top['disease']['treatment'])?></p></article>
    <article class="detail-card"><span class="detail-number">B.</span><h4>Gejala yang berkontribusi</h4>
      <ul>
      <?php foreach ($top['matched'] as $match):
        $symptomName = '';
        foreach ($symptoms as $s) if ((int)$s['id'] === $match['symptom_id']) {$symptomName = $s['name']; break;}
      ?>
        <li><?=h($symptomName)?> <small>(CF evidence: <?=number_format($match['evidence_cf'], 3, ',', '.') ?>)</small></li>
      <?php endforeach; ?>
      </ul>
    </article>
  </div>
  <?php if (count($results) > 1): ?>
  <div class="comparison"><h4>Perbandingan kemungkinan lainnya</h4>
    <?php foreach (array_slice($results, 1) as $result): ?>
    <div class="comparison-row"><span><?=h($result['disease']['name'])?></span><div class="mini-progress"><span style="width:<?=number_format($result['percentage'],2,'.','')?>%"></span></div><strong><?=number_format($result['percentage'],2,',','.')?>%</strong></div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <p class="disclaimer">Catatan: hasil PlantCare merupakan informasi awal, bukan pengganti pemeriksaan langsung oleh ahli tanaman. Gejala yang mirip dapat disebabkan oleh faktor berbeda. Nilai pengetahuan pada versi awal ini masih berupa data simulasi dan perlu divalidasi oleh pakar.</p>
  <a class="button button-outline" href="index.php#konsultasi">← Konsultasi ulang</a>
</section>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $chosenCount > 0): ?>
<section class="result-section" id="hasil"><div class="alert">Belum ada aturan pengetahuan yang cocok dengan gejala yang dipilih. Coba gejala lain.</div></section>
<?php endif; ?>

<section class="guide-section" id="referensi">
  <div class="guide-heading"><div><p class="eyebrow"><span></span> PLANT NOTES</p><h2>Memahami <em>masalah tanaman.</em></h2></div><p>Kenali beberapa masalah yang menjadi cakupan awal basis pengetahuan PlantCare.</p></div>
  <div class="guide-grid">
    <?php foreach ($diseases as $index => $disease): ?>
    <article class="guide-card"><span class="guide-index">0<?=($index+1)?></span><span class="guide-flower"><?=['❋','✿','❀','✳','❃','✾'][$index%6]?></span><h3><?=h($disease['name'])?></h3><p><?=h($disease['description'])?></p></article>
    <?php endforeach; ?>
  </div>
</section>
</main>
<footer class="site-footer"><a class="brand" href="#beranda"><span class="brand-mark">✿</span><span>plant<span>care</span></span></a><p>Sistem Pakar Deteksi Masalah Tanaman Hias · Metode Certainty Factor</p><small>Project akademik — berjalan secara lokal</small></footer>
</body>
</html>
