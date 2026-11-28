<?php
require __DIR__ . '/config.php';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$symptoms = $pdo->query("SELECT * FROM symptoms ORDER BY id")->fetchAll();
$diseases = $pdo->query("SELECT * FROM diseases ORDER BY id")->fetchAll();

$levels = [
    '0' => 'Tidak ditemukan',
    '0.5' => 'Kurang terlihat',
    '1' => 'Terlihat jelas',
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
        $error = 'Pilih setidaknya satu gejala dengan jawaban "Tidak ditemukan", "Kurang terlihat" atau "Terlihat jelas".';
    } else {
        $stmt = $pdo->query("
            SELECT kb.disease_id, kb.symptom_id, kb.mb, kb.md
            FROM knowledge_base kb
            ORDER BY kb.disease_id, kb.symptom_id
        ");
        $rules = $stmt->fetchAll();

        // Siapkan seluruh masalah agar hasil akhir dapat membandingkan
        // kelima masalah, termasuk yang memperoleh nilai CF 0.
        $byDisease = [];
        foreach ($diseases as $disease) {
            $did = (int)$disease['id'];
            $byDisease[$did] = [
                'cf' => 0.0,
                'matched' => [],
                'calculation' => []
            ];
        }

        foreach ($rules as $rule) {
            $sid = (int)$rule['symptom_id'];
            $userCF = $cleanAnswers[$sid] ?? 0;
            if ($userCF <= 0) continue;

            $expertCF = (float)$rule['mb'] - (float)$rule['md'];
            $combinedEvidence = $expertCF * $userCF;
            $did = (int)$rule['disease_id'];

            $current = $byDisease[$did]['cf'];

            // Rumus kombinasi CF untuk evidence positif.
            $combined = $current + ($combinedEvidence * (1 - $current));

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
            if (!isset($diseaseById[$did])) continue;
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
  <title>TANAMI - Sistem Pakar Tanaman Hias</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">

<style>
/* Penyesuaian navbar dan jarak hero Tanami */
.site-header nav a {
  color: #879d7b;
  transition: color .2s ease;
}
.site-header nav a:hover,
.site-header nav a:focus-visible {
  color: #294832;
}
.hero {
  padding-top: 48px !important;
}
@media (max-width: 760px) {
  .hero {
    padding-top: 34px !important;
  }
}
</style>


<style>
/* ABOUT SECTION - TANAMI: compact botanical visual */
.tanami-about {
  /* Extend the soft background into the gap above and below this section. */
  margin-top: -58px;
  padding: 112px max(6.5vw, 28px) 96px;
  background: #f1f0e7;
  color: #294832;
}
.about-topline {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  padding-bottom: 15px;
  border-bottom: 1px solid #c9cebf;
  color: #71806a;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.5px;
}
.about-layout {
  display: grid;
  grid-template-columns: minmax(0, 1.08fr) minmax(360px, .92fr);
  align-items: center;
  gap: clamp(34px, 4vw, 58px);
  padding: 38px 0 8px;
}
.about-copy h2 {
  max-width: 560px;
  margin: 15px 0 19px;
  color: #294832;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(38px, 4.6vw, 62px);
  line-height: 1.07;
}
.about-copy h2 em { color: #879d7b; }
.about-lead {
  max-width: 560px;
  margin: 0;
  color: #405b46;
  font-size: 16px;
  line-height: 1.75;
}
.about-description {
  max-width: 550px;
  margin: 14px 0 0;
  color: #647363;
  font-size: 13px;
  line-height: 1.8;
}
.about-link {
  display: inline-flex;
  gap: 22px;
  align-items: center;
  margin-top: 22px;
  padding-bottom: 7px;
  border-bottom: 1px solid #78906d;
  color: #294832;
  font-size: 13px;
  font-weight: 700;
  text-decoration: none;
}
.about-visual {
  position: relative;
  width: 100%;
  max-width: 430px;
  min-height: 320px;
  justify-self: stretch;
  overflow: hidden;
  padding: 28px 30px 23px;
  border: 1px solid #d5dacb;
  border-radius: 46% 46% 18px 18px / 34% 34% 18px 18px;
  background: linear-gradient(145deg, #e8ebdc 0%, #dce3ce 100%);
}
.about-visual::before,
.about-visual::after {
  content: "";
  position: absolute;
  border: 1px solid rgba(113, 137, 99, .35);
  border-radius: 50%;
  pointer-events: none;
}
.about-visual::before {
  width: 245px;
  height: 245px;
  right: -68px;
  top: 28px;
}
.about-visual::after {
  width: 185px;
  height: 185px;
  right: -39px;
  top: 58px;
}
.about-visual-label {
  position: relative;
  z-index: 2;
  color: #71806a;
  font-size: 9px;
  font-weight: 700;
  letter-spacing: 1.6px;
}
.about-visual-stats {
  position: relative;
  z-index: 2;
  display: flex;
  gap: 27px;
  margin-top: 30px;
}
.about-visual-stat {
  display: flex;
  flex-direction: column;
  gap: 4px;
}
.about-visual-stat strong {
  color: #31563d;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 42px;
  line-height: 1;
}
.about-visual-stat span {
  max-width: 92px;
  color: #52634f;
  font-size: 9px;
  font-weight: 700;
  line-height: 1.45;
  letter-spacing: .8px;
  text-transform: uppercase;
}
.about-leaf-art {
  position: absolute;
  width: 195px;
  height: 225px;
  right: 3px;
  bottom: 18px;
  z-index: 1;
  opacity: .88;
}
.about-visual-quote {
  position: relative;
  z-index: 2;
  max-width: 245px;
  margin: 25px 0 0;
  padding-top: 12px;
  border-top: 1px solid rgba(113, 137, 99, .4);
  color: #52634f;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 14px;
  font-style: italic;
  line-height: 1.45;
}
@media (max-width: 760px) {
  .tanami-about {
    margin-top: -30px;
    padding: 76px 22px 62px;
  }
  .about-topline { font-size: 8px; }
  .about-layout {
    grid-template-columns: 1fr;
    gap: 28px;
    padding: 32px 0 0;
  }
  .about-visual {
    justify-self: center;
    width: 100%;
    max-width: 420px;
    min-height: 310px;
  }
}
@media (max-width: 420px) {
  .about-visual { padding: 25px 24px; }
  .about-visual-stats { gap: 18px; }
  .about-leaf-art { right: -18px; opacity: .72; }
}
</style>

</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">✿</span><span>TANAMI</span></a>
  <nav><a href="#beranda">Beranda</a><a href="#tentang">Tentang</a><a href="#konsultasi">Konsultasi</a><a href="#referensi">Panduan</a></nav>
</header>


<main>
<section class="hero" id="beranda">
  <div class="hero-copy">
    <p class="eyebrow"><span></span> SISTEM PAKAR TANAMAN HIAS</p>
    <h1>Rawat tanamanmu dengan <em>lebih memahami.</em></h1>
    <p class="hero-text">Kenali kemungkinan masalah pada tanaman hias melalui gejala yang kamu amati. TANAMI membantu memberikan analisis awal dengan metode Certainty Factor.</p>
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

<section class="tanami-about" id="tentang">
  <div class="about-topline">
    <span>01 — ABOUT TANAMI</span>
    <span>GROW WITH UNDERSTANDING</span>
  </div>

  <div class="about-layout">
    <div class="about-copy">
      <p class="eyebrow"><span></span> MENGENAL TANAMI</p>
      <h2>Merawat dengan <em>memahami.</em></h2>
      <p class="about-lead">
        Tanami adalah sistem pakar berbasis web yang membantu
        mengenali kemungkinan masalah pada tanaman hias
        berdasarkan gejala yang kamu amati.
      </p>
      <p class="about-description">
        Dengan metode <strong>Certainty Factor</strong>, Tanami
        menganalisis gejala dan menghitung tingkat keyakinan
        untuk memberikan informasi awal serta rekomendasi
        penanganan yang dapat membantu proses perawatan tanaman.
      </p>
      <a class="about-link" href="#konsultasi">
        Kenali kondisi tanamanmu <span>↗</span>
      </a>
    </div>

    <aside class="about-visual" aria-label="Ringkasan data TANAMI">
      <span class="about-visual-label">TANAMI / PLANT NOTES</span>
      <div class="about-visual-stats">
        <div class="about-visual-stat">
          <strong>05</strong>
          <span>Jenis masalah tanaman</span>
        </div>
        <div class="about-visual-stat">
          <strong>15</strong>
          <span>Gejala dianalisis</span>
        </div>
      </div>

      <svg class="about-leaf-art" viewBox="0 0 175 205" fill="none" aria-hidden="true">
        <path d="M89 198C91 151 91 105 111 25" stroke="#496B4C" stroke-width="2" stroke-linecap="round"/>
        <path d="M104 78C66 77 43 51 49 14C83 19 111 39 104 78Z" fill="#829B75"/>
        <path d="M96 115C123 78 151 76 169 89C155 122 127 139 96 115Z" fill="#6F8C65"/>
        <path d="M91 151C57 119 30 123 16 145C38 172 66 177 91 151Z" fill="#9BAF8B"/>
        <path d="M104 79L70 25M97 115L155 91M91 151L30 145" stroke="#496B4C" stroke-width="1.2" stroke-linecap="round" opacity=".65"/>
      </svg>

      <p class="about-visual-quote">“Every plant tells a story. Learn to understand it.”</p>
    </aside>
  </div>
</section>

<section class="consult-section" id="konsultasi">
  <div class="section-heading">
    <p class="eyebrow"><span></span> PLANT CHECK-UP</p>
    <h2>Bagaimana kondisi <em>tanamanmu?</em></h2>
  </div>

  <?php if ($error): ?><div class="alert"><?=h($error)?></div><?php endif; ?>

  <form method="post" action="#hasil" class="consult-form">
    <div class="form-top"><div><span class="form-kicker">FORM KONSULTASI</span><h3>Daftar gejala tanaman</h3></div><span class="question-count"><?=count($symptoms)?> GEJALA</span></div>
    <p class="form-instruction">Pilih salah satu jawaban untuk setiap gejala yang diamati</p>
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
  <p class="disclaimer">Catatan: hasil TANAMI merupakan informasi awal, bukan pengganti pemeriksaan langsung oleh ahli tanaman. Gejala yang mirip dapat disebabkan oleh faktor berbeda. Nilai pengetahuan pada versi awal ini masih berupa data simulasi dan perlu divalidasi oleh pakar.</p>
  <a class="button button-outline" href="index.php#konsultasi">← Konsultasi ulang</a>
</section>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $chosenCount > 0): ?>
<section class="result-section" id="hasil"><div class="alert">Belum ada aturan pengetahuan yang cocok dengan gejala yang dipilih. Coba gejala lain.</div></section>
<?php endif; ?>

<section class="guide-section" id="referensi">
  <div class="guide-heading"><div><p class="eyebrow"><span></span> PLANT NOTES</p><h2>Memahami <em>masalah tanaman.</em></h2></div><p></p></div>
  <div class="guide-grid">
    <?php foreach ($diseases as $index => $disease): ?>
    <article class="guide-card"><span class="guide-index">0<?=($index+1)?></span><span class="guide-flower"><?=['❋','✿','❀','✳','❃','✾'][$index%6]?></span><h3><?=h($disease['name'])?></h3><p><?=h($disease['description'])?></p></article>
    <?php endforeach; ?>
  </div>
</section>
</main>
<footer class="site-footer"><a class="brand" href="#beranda"><span class="brand-mark">✿</span><span>TANAMI</span></a><p>Sistem Pakar Deteksi Masalah Tanaman Hias · Metode Certainty Factor</p><small>© 2026 TANAMI</small></footer>
</body>
</html>
