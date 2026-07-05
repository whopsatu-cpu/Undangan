<?php
require_once __DIR__ . '/includes/functions.php';
$set = get_all_settings($pdo);

$gallery = $pdo->query("SELECT * FROM gallery ORDER BY sort_order ASC, id ASC")->fetchAll();
$wishes = $pdo->query("SELECT * FROM rsvp WHERE message IS NOT NULL AND message != '' ORDER BY id DESC LIMIT 12")->fetchAll();

$allowedLayouts = ['modern', 'jawa', 'sunda', 'bali', 'minang'];
$themeLayout = s($set, 'theme_layout', 'modern');
if (!in_array($themeLayout, $allowedLayouts, true)) {
    $themeLayout = 'modern';
}

$groomName = s($set, 'groom_name', 'Mempelai Pria');
$brideName = s($set, 'bride_name', 'Mempelai Wanita');
$resepsiDate = s($set, 'resepsi_date', date('Y-m-d'));
$resepsiTime = s($set, 'resepsi_time', '');
$akadTime = explode('-', s($set, 'akad_time', ''))[0] ?? '00:00';
$targetDateTime = $resepsiDate . 'T' . trim(preg_replace('/[^0-9:].*/', '', $resepsiTime !== '' ? $resepsiTime : '00:00'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= htmlspecialchars($groomName . ' & ' . $brideName) ?> — Undangan Pernikahan</title>
<meta name="description" content="Undangan pernikahan <?= htmlspecialchars($groomName . ' & ' . $brideName) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;1,500;1,600&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/themes.css') ?>">
<style>
  :root{
    --c-primary: <?= htmlspecialchars(s($set,'theme_primary_color','#1f3b2c')) ?>;
    --c-gold: <?= htmlspecialchars(s($set,'theme_gold_color','#c8a13a')) ?>;
    --c-bg: <?= htmlspecialchars(s($set,'theme_bg_color','#f7f3e8')) ?>;
  }
</style>
</head>
<body class="theme-<?= htmlspecialchars($themeLayout) ?>">

<!-- ============ COVER ============ -->
<div id="cover">
  <canvas id="cover-canvas"></canvas>
  <div class="cover-content">
    <div class="eyebrow"><?= htmlspecialchars(s($set,'hero_greeting','Undangan Pernikahan')) ?></div>
    <div class="ornament">
      <svg viewBox="0 0 60 20" fill="none"><path d="M0 10H22M38 10H60" stroke="#c8a13a" stroke-width="1"/><circle cx="30" cy="10" r="6" stroke="#c8a13a" stroke-width="1"/></svg>
    </div>
    <h1 class="cover-names"><?= htmlspecialchars(explode(' ', $groomName)[0]) ?> &amp; <?= htmlspecialchars(explode(' ', $brideName)[0]) ?></h1>
    <div class="cover-to">
      Kepada Bapak/Ibu/Saudara/i
      <strong class="guest-name">Tamu Undangan</strong>
    </div>
    <button id="btn-open-invitation" class="btn-open">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8l9 6 9-6M3 8v10a1 1 0 001 1h16a1 1 0 001-1V8M3 8l9-5 9 5"/></svg>
      Buka Undangan
    </button>
  </div>
</div>

<!-- ============ HERO ============ -->
<section id="hero">
  <canvas id="hero-canvas"></canvas>
  <div class="hero-overlay"></div>
  <div class="hero-corner-motif tl" aria-hidden="true"></div>
  <div class="hero-corner-motif br" aria-hidden="true"></div>
  <div class="hero-inner">
    <div class="eyebrow"><?= htmlspecialchars(s($set,'hero_greeting','Undangan Pernikahan')) ?></div>
    <h1 class="hero-names"><?= htmlspecialchars(s($set,'groom_nickname', $groomName)) ?><span class="hero-amp">&amp;</span><?= htmlspecialchars(s($set,'bride_nickname', $brideName)) ?></h1>
    <div class="hero-date"><?= format_tanggal_indonesia($resepsiDate) ?></div>

    <div class="countdown" id="countdown" data-target="<?= htmlspecialchars($targetDateTime) ?>">
      <div class="box"><span class="num d-day">0</span><span class="lbl">Hari</span></div>
      <div class="box"><span class="num d-hour">00</span><span class="lbl">Jam</span></div>
      <div class="box"><span class="num d-min">00</span><span class="lbl">Menit</span></div>
      <div class="box"><span class="num d-sec">00</span><span class="lbl">Detik</span></div>
    </div>
  </div>
  <div class="scroll-cue"><span></span>Gulir ke bawah</div>
</section>

<!-- ============ OPENING QUOTE ============ -->
<section class="section" id="opening">
  <div class="section-inner reveal">
    <div class="ornament"><svg viewBox="0 0 60 20" fill="none"><path d="M0 10H22M38 10H60" stroke="#c8a13a" stroke-width="1"/><circle cx="30" cy="10" r="6" stroke="#c8a13a" stroke-width="1"/></svg></div>
    <p class="quote-text">"<?= nl2br(htmlspecialchars(s($set,'opening_quote'))) ?>"</p>
    <div class="quote-source"><?= htmlspecialchars(s($set,'opening_quote_source')) ?></div>
  </div>
</section>

<!-- ============ COUPLE ============ -->
<section class="section" id="couple">
  <div class="section-inner reveal">
    <div class="eyebrow">Mempelai</div>
    <h2 class="section-title">Kedua Mempelai</h2>
    <div class="couple-grid">
      <div class="person">
        <div class="person-photo <?= empty(s($set,'groom_photo')) ? 'placeholder' : '' ?>">
          <?php if (!empty(s($set,'groom_photo'))): ?>
            <img src="<?= img_url(s($set,'groom_photo')) ?>" alt="Foto <?= htmlspecialchars($groomName) ?>">
          <?php else: ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
          <?php endif; ?>
        </div>
        <div class="person-name"><?= htmlspecialchars($groomName) ?></div>
        <div class="person-parents"><?= htmlspecialchars(s($set,'groom_parents')) ?></div>
      </div>
      <div class="couple-amp">&amp;</div>
      <div class="person">
        <div class="person-photo <?= empty(s($set,'bride_photo')) ? 'placeholder' : '' ?>">
          <?php if (!empty(s($set,'bride_photo'))): ?>
            <img src="<?= img_url(s($set,'bride_photo')) ?>" alt="Foto <?= htmlspecialchars($brideName) ?>">
          <?php else: ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
          <?php endif; ?>
        </div>
        <div class="person-name"><?= htmlspecialchars($brideName) ?></div>
        <div class="person-parents"><?= htmlspecialchars(s($set,'bride_parents')) ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ LOVE STORY ============ -->
<section class="section" id="story">
  <div class="section-inner reveal">
    <div class="eyebrow">Kisah Kami</div>
    <h2 class="section-title">Sepenggal Cerita</h2>
    <p class="story-text"><?= nl2br(htmlspecialchars(s($set,'love_story'))) ?></p>
  </div>
</section>

<!-- ============ EVENTS ============ -->
<section class="section" id="events">
  <div class="section-inner reveal">
    <div class="eyebrow">Waktu &amp; Tempat</div>
    <h2 class="section-title">Acara Pernikahan</h2>
    <div class="event-grid">
      <div class="event-card">
        <h3>Akad Nikah</h3>
        <div class="event-day"><?= format_tanggal_indonesia(s($set,'akad_date',$resepsiDate)) ?></div>
        <div class="event-time"><?= htmlspecialchars(s($set,'akad_time')) ?></div>
        <div class="event-venue"><?= htmlspecialchars(s($set,'akad_venue')) ?></div>
        <div class="event-address"><?= nl2br(htmlspecialchars(s($set,'akad_address'))) ?></div>
      </div>
      <div class="event-card">
        <h3>Resepsi</h3>
        <div class="event-day"><?= format_tanggal_indonesia($resepsiDate) ?></div>
        <div class="event-time"><?= htmlspecialchars($resepsiTime) ?></div>
        <div class="event-venue"><?= htmlspecialchars(s($set,'resepsi_venue')) ?></div>
        <div class="event-address"><?= nl2br(htmlspecialchars(s($set,'resepsi_address'))) ?></div>
      </div>
    </div>
    <?php if (!empty(s($set,'maps_link'))): ?>
    <a class="btn-maps" href="<?= htmlspecialchars(s($set,'maps_link')) ?>" target="_blank" rel="noopener">
      Lihat Lokasi di Peta
    </a>
    <?php endif; ?>
  </div>
</section>

<!-- ============ GALLERY ============ -->
<section class="section" id="gallery">
  <div class="section-inner reveal">
    <div class="eyebrow">Momen</div>
    <h2 class="section-title">Galeri Foto</h2>
    <?php if ($gallery): ?>
    <div class="gallery-grid">
      <?php foreach ($gallery as $g): ?>
        <a href="<?= img_url($g['image_path']) ?>"><img src="<?= img_url($g['image_path']) ?>" alt="<?= htmlspecialchars($g['caption']) ?>" loading="lazy"></a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p class="gallery-empty">Galeri foto akan segera ditambahkan melalui halaman admin.</p>
    <?php endif; ?>
  </div>
</section>
<div id="lightbox">
  <button class="lb-close" aria-label="Tutup">&times;</button>
  <button class="lb-nav lb-prev" aria-label="Sebelumnya">&#10094;</button>
  <img src="" alt="Pratinjau foto">
  <button class="lb-nav lb-next" aria-label="Berikutnya">&#10095;</button>
</div>

<!-- ============ RSVP / WISHES ============ -->
<section class="section" id="rsvp">
  <div class="section-inner reveal">
    <div class="eyebrow">Konfirmasi Kehadiran</div>
    <h2 class="section-title">RSVP &amp; Ucapan</h2>
    <form id="rsvp-form" class="rsvp-form">
      <div>
        <label for="rsvp-name">Nama</label>
        <input type="text" id="rsvp-name" name="name" required maxlength="150" placeholder="Nama lengkap Anda">
      </div>
      <div>
        <label for="rsvp-attendance">Konfirmasi Kehadiran</label>
        <select id="rsvp-attendance" name="attendance">
          <option value="Hadir">Hadir</option>
          <option value="Ragu-ragu">Ragu-ragu</option>
          <option value="Tidak Hadir">Tidak Hadir</option>
        </select>
      </div>
      <div>
        <label for="rsvp-guests">Jumlah Tamu</label>
        <input type="number" id="rsvp-guests" name="guest_count" min="1" max="10" value="1">
      </div>
      <div>
        <label for="rsvp-message">Ucapan &amp; Doa</label>
        <textarea id="rsvp-message" name="message" rows="4" maxlength="500" placeholder="Tuliskan ucapan dan doa terbaik Anda..."></textarea>
      </div>
      <button type="submit" class="btn-submit">Kirim</button>
      <div id="rsvp-msg" class="form-msg"></div>
    </form>

    <?php if ($wishes): ?>
    <div class="wishes-list" id="wishes-list">
      <?php foreach ($wishes as $w): ?>
        <div class="wish-item">
          <span class="wname"><?= htmlspecialchars($w['name']) ?></span><span class="wtag"><?= htmlspecialchars($w['attendance']) ?></span>
          <div class="wmsg"><?= nl2br(htmlspecialchars($w['message'])) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="wishes-list" id="wishes-list"></div>
    <?php endif; ?>
  </div>
</section>

<!-- ============ GIFT ============ -->
<section class="section" id="gift">
  <div class="section-inner reveal">
    <div class="eyebrow">Tanda Kasih</div>
    <h2 class="section-title">Kirim Hadiah</h2>
    <p class="section-sub">Doa restu Anda adalah hadiah yang paling berarti bagi kami.</p>
    <div class="gift-card">
      <?php if (!empty(s($set,'gift_barcode'))): ?>
      <div class="gift-barcode"><img src="<?= img_url(s($set,'gift_barcode')) ?>" alt="Kode QRIS hadiah"></div>
      <?php endif; ?>
      <div class="gift-bank"><?= htmlspecialchars(s($set,'gift_bank_name')) ?></div>
      <div class="gift-number"><?= htmlspecialchars(s($set,'gift_account_number')) ?></div>
      <div class="gift-name">a.n. <?= htmlspecialchars(s($set,'gift_account_name')) ?></div>
      <button class="btn-copy" data-copy="<?= htmlspecialchars(s($set,'gift_account_number')) ?>">Salin Nomor Rekening</button>
      <?php if (!empty(s($set,'gift_address'))): ?>
      <div class="gift-address">Atau kirim kado ke:<br><?= nl2br(htmlspecialchars(s($set,'gift_address'))) ?></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============ CLOSING ============ -->
<section class="section" id="closing">
  <div class="section-inner reveal">
    <div class="ornament"><svg viewBox="0 0 60 20" fill="none"><path d="M0 10H22M38 10H60" stroke="#c8a13a" stroke-width="1"/><circle cx="30" cy="10" r="6" stroke="#c8a13a" stroke-width="1"/></svg></div>
    <h2 class="section-title">Terima Kasih</h2>
    <p><?= nl2br(htmlspecialchars(s($set,'closing_message'))) ?></p>
    <div class="closing-names"><?= htmlspecialchars($groomName) ?> &amp; <?= htmlspecialchars($brideName) ?></div>
    <div class="footer-note"><?= htmlspecialchars(s($set,'footer_text')) ?></div>
  </div>
</section>

<?php 
$music = s($set, 'background_music');
$isExternal = str_starts_with($music, 'http');
?>
<?php if (!empty(s($set,'background_music'))): ?>
<audio id="bg-music" loop>
  <source src="<?= img_url(s($set,'background_music')) ?>" type="audio/mpeg">
</audio>
<button id="music-toggle" aria-label="Putar Musik">Musik</button>
<?php endif; ?>

<script src="<?= base_url('assets/js/three-scene.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
// Fungsi untuk memutar musik setelah ada interaksi
function autoPlayMusic() {
    const audio = document.getElementById('bg-music');
    if (audio) {
        audio.play().catch(function(error) {
            console.log("Autoplay dicegah oleh browser, menunggu klik pengguna...");
        });
    }
}

// Tambahkan listener agar musik berbunyi saat pengunjung melakukan klik pertama di mana saja
document.body.addEventListener('click', function() {
    autoPlayMusic();
}, { once: true }); // {once: true} memastikan ini hanya berjalan satu kali saat klik pertama
</script>
</body>
</html>