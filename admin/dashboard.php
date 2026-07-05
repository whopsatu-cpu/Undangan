<?php
require_once __DIR__ . '/includes/auth_check.php';

$set = get_all_settings($pdo);
$gallery = $pdo->query("SELECT * FROM gallery ORDER BY sort_order ASC, id ASC")->fetchAll();
$rsvps = $pdo->query("SELECT * FROM rsvp ORDER BY id DESC")->fetchAll();
$totalHadir = 0; $totalTidak = 0; $totalRagu = 0; $totalTamu = 0;
foreach ($rsvps as $r) {
    if ($r['attendance'] === 'Hadir') { $totalHadir++; $totalTamu += (int)$r['guest_count']; }
    elseif ($r['attendance'] === 'Tidak Hadir') $totalTidak++;
    else $totalRagu++;
}

$activeSection = $_GET['section'] ?? 'content';
$saved = isset($_GET['saved']);
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin — Undangan Pernikahan</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<div class="admin-shell">

  <aside class="admin-sidebar">
    <h2>Panel Admin</h2>
    <div class="sub">Masuk sebagai <?= htmlspecialchars($_SESSION['admin_username']) ?></div>

    <button class="nav-btn" data-target="content"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 6h16M4 12h16M4 18h10"/></svg>Konten &amp; Mempelai</button>
    <button class="nav-btn" data-target="photos"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-4 4-2-2-6 6"/></svg>Foto</button>
    <button class="nav-btn" data-target="events"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>Acara &amp; Lokasi</button>
    <button class="nav-btn" data-target="gallery"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="8" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/><rect x="13" y="13" width="8" height="8" rx="1"/></svg>Galeri Foto</button>
    <button class="nav-btn" data-target="musictheme"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="17" r="3"/><circle cx="18" cy="15" r="3"/><path d="M11 17V5l10-2v12"/></svg>Musik &amp; Tema</button>
    <button class="nav-btn" data-target="gift"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="8" width="18" height="13" rx="2"/><path d="M3 12h18M12 8v13M8 8a2.5 2.5 0 010-5c2 0 4 2 4 5M16 8a2.5 2.5 0 000-5c-2 0-4 2-4 5"/></svg>Hadiah Digital</button>
    <button class="nav-btn" data-target="rsvp"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 4h16v12H7l-3 3V4z"/></svg>RSVP &amp; Ucapan</button>
    <button class="nav-btn" data-target="account"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8" r="3.5"/><path d="M4 20c0-4 3.5-7 8-7s8 3 8 7"/></svg>Akun Admin</button>

    <div class="sidebar-footer">
      <a href="../index.php" target="_blank">&larr; Lihat Undangan</a>
      <a href="logout.php">Keluar</a>
    </div>
  </aside>

  <main class="admin-main">
    <?php if ($saved): ?><div class="alert alert-ok" style="margin-bottom:20px;">Perubahan berhasil disimpan.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error" style="margin-bottom:20px;"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <!-- ================= KONTEN & MEMPELAI ================= -->
    <section class="panel" id="panel-content">
      <div class="panel-head"><h1>Konten &amp; Mempelai</h1><p>Ubah nama mempelai, kalimat pembuka, dan kisah cinta yang tampil di halaman undangan.</p></div>
      <form method="post" action="save_settings.php">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="content">
        <div class="card">
          <h3>Mempelai Pria</h3>
          <div class="grid-2">
            <div class="field"><label>Nama Lengkap</label><input type="text" name="groom_name" value="<?= htmlspecialchars(s($set,'groom_name')) ?>"></div>
            <div class="field"><label>Nama Panggilan</label><input type="text" name="groom_nickname" value="<?= htmlspecialchars(s($set,'groom_nickname')) ?>"></div>
          </div>
          <div class="field"><label>Keterangan Orang Tua</label><input type="text" name="groom_parents" value="<?= htmlspecialchars(s($set,'groom_parents')) ?>"></div>
        </div>
        <div class="card">
          <h3>Mempelai Wanita</h3>
          <div class="grid-2">
            <div class="field"><label>Nama Lengkap</label><input type="text" name="bride_name" value="<?= htmlspecialchars(s($set,'bride_name')) ?>"></div>
            <div class="field"><label>Nama Panggilan</label><input type="text" name="bride_nickname" value="<?= htmlspecialchars(s($set,'bride_nickname')) ?>"></div>
          </div>
          <div class="field"><label>Keterangan Orang Tua</label><input type="text" name="bride_parents" value="<?= htmlspecialchars(s($set,'bride_parents')) ?>"></div>
        </div>
        <div class="card">
          <h3>Teks Pembuka &amp; Cerita</h3>
          <div class="field"><label>Label Sampul (Eyebrow)</label><input type="text" name="hero_greeting" value="<?= htmlspecialchars(s($set,'hero_greeting')) ?>"></div>
          <div class="field"><label>Kutipan Pembuka</label><textarea name="opening_quote"><?= htmlspecialchars(s($set,'opening_quote')) ?></textarea></div>
          <div class="field"><label>Sumber Kutipan</label><input type="text" name="opening_quote_source" value="<?= htmlspecialchars(s($set,'opening_quote_source')) ?>"></div>
          <div class="field"><label>Kisah Cinta</label><textarea name="love_story"><?= htmlspecialchars(s($set,'love_story')) ?></textarea></div>
          <div class="field"><label>Pesan Penutup</label><textarea name="closing_message"><?= htmlspecialchars(s($set,'closing_message')) ?></textarea></div>
          <div class="field"><label>Teks Footer</label><input type="text" name="footer_text" value="<?= htmlspecialchars(s($set,'footer_text')) ?>"></div>
        </div>
        <button class="btn" type="submit">Simpan Perubahan</button>
      </form>
    </section>

    <!-- ================= FOTO ================= -->
    <section class="panel" id="panel-photos">
      <div class="panel-head"><h1>Foto</h1><p>Unggah foto mempelai pria, mempelai wanita, dan foto sampul.</p></div>
      <form method="post" action="save_settings.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="photos">
        <?php
        $photoFields = [
          'groom_photo' => 'Foto Mempelai Pria',
          'bride_photo' => 'Foto Mempelai Wanita',
          'cover_photo' => 'Foto Sampul (opsional, latar tambahan)',
        ];
        foreach ($photoFields as $key => $label): ?>
        <div class="card">
          <h3><?= $label ?></h3>
          <?php if (!empty(s($set,$key))): ?>
          <div class="thumb-current">
            <img src="<?= img_url(s($set,$key)) ?>" alt="">
            <label style="display:flex;align-items:center;gap:6px;font-weight:400;"><input type="checkbox" name="remove_<?= $key ?>" value="1"> Hapus foto ini</label>
          </div>
          <?php endif; ?>
          <div class="field"><input type="file" name="<?= $key ?>" accept="image/*"></div>
          <div class="help">Format: JPG, PNG, WEBP. Maksimal 15MB.</div>
        </div>
        <?php endforeach; ?>
        <button class="btn" type="submit">Simpan Foto</button>
      </form>
    </section>

    <!-- ================= ACARA & LOKASI ================= -->
    <section class="panel" id="panel-events">
      <div class="panel-head"><h1>Acara &amp; Lokasi</h1><p>Atur tanggal, waktu, dan alamat acara akad serta resepsi.</p></div>
      <form method="post" action="save_settings.php">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="events">
        <div class="card">
          <h3>Akad Nikah</h3>
          <div class="grid-2">
            <div class="field"><label>Tanggal</label><input type="date" name="akad_date" value="<?= htmlspecialchars(s($set,'akad_date')) ?>"></div>
            <div class="field"><label>Jam</label><input type="text" name="akad_time" value="<?= htmlspecialchars(s($set,'akad_time')) ?>" placeholder="08:00 - 10:00 WIB"></div>
          </div>
          <div class="field"><label>Nama Tempat</label><input type="text" name="akad_venue" value="<?= htmlspecialchars(s($set,'akad_venue')) ?>"></div>
          <div class="field"><label>Alamat Lengkap</label><textarea name="akad_address"><?= htmlspecialchars(s($set,'akad_address')) ?></textarea></div>
        </div>
        <div class="card">
          <h3>Resepsi</h3>
          <div class="grid-2">
            <div class="field"><label>Tanggal</label><input type="date" name="resepsi_date" value="<?= htmlspecialchars(s($set,'resepsi_date')) ?>"></div>
            <div class="field"><label>Jam</label><input type="text" name="resepsi_time" value="<?= htmlspecialchars(s($set,'resepsi_time')) ?>" placeholder="11:00 - 14:00 WIB"></div>
          </div>
          <div class="field"><label>Nama Tempat</label><input type="text" name="resepsi_venue" value="<?= htmlspecialchars(s($set,'resepsi_venue')) ?>"></div>
          <div class="field"><label>Alamat Lengkap</label><textarea name="resepsi_address"><?= htmlspecialchars(s($set,'resepsi_address')) ?></textarea></div>
        </div>
        <div class="card">
          <h3>Peta</h3>
          <div class="field"><label>Tautan Google Maps</label><input type="text" name="maps_link" value="<?= htmlspecialchars(s($set,'maps_link')) ?>" placeholder="https://maps.google.com/..."></div>
          <div class="help">Buka Google Maps, cari lokasi, klik "Bagikan" lalu salin tautannya ke sini.</div>
        </div>
        <button class="btn" type="submit">Simpan Acara</button>
      </form>
    </section>

    <!-- ================= GALERI ================= -->
    <section class="panel" id="panel-gallery">
      <div class="panel-head"><h1>Galeri Foto</h1><p>Unggah beberapa foto sekaligus untuk ditampilkan di galeri undangan.</p></div>
      <div class="card">
        <h3>Unggah Foto Baru</h3>
        <form method="post" action="gallery_upload.php" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="field"><input type="file" name="gallery_photos[]" accept="image/*" multiple></div>
          <div class="help">Bisa pilih beberapa foto sekaligus. Format: JPG, PNG, WEBP.</div>
          <button class="btn" type="submit" style="margin-top:10px;">Unggah</button>
        </form>
      </div>
      <div class="card">
        <h3>Foto Tersimpan (<?= count($gallery) ?>)</h3>
        <?php if ($gallery): ?>
        <div class="gallery-manage-grid">
          <?php foreach ($gallery as $g): ?>
          <div class="gallery-manage-item">
            <img src="<?= img_url($g['image_path']) ?>" alt="">
            <form method="post" action="gallery_delete.php" onsubmit="return confirm('Hapus foto ini?');">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= $g['id'] ?>">
              <button type="submit" title="Hapus">&times;</button>
            </form>
          </div>
          <?php endforeach; ?>
        </div>
        <?php else: ?>
          <p class="help">Belum ada foto di galeri.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- ================= MUSIK & TEMA ================= -->
   <section class="panel" id="panel-musictheme">
      <div class="panel-head"><h1>Musik & Tema</h1><p>Atur musik latar dan warna tema undangan.</p></div>
      <form method="post" action="save_settings.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="musictheme">
        <div class="card">
  <h3>Musik Latar</h3>
  <?php if (!empty(s($set,'background_music'))): ?>
    <div class="thumb-current">
      <p>File saat ini: <code><?= basename(s($set,'background_music')) ?></code></p>
      <audio controls src="<?= img_url(s($set,'background_music')) ?>"></audio>
      <label><input type="checkbox" name="remove_background_music" value="1"> Hapus Musik</label>
    </div>
  <?php endif; ?>
  
  <div class="field">
  <label> https://www.bensound.com/royalty-free-music?tag[]=romantic&sort=relevance&type=free </label>
    <label>Upload Musik Baru (MP3/OGG/WAV):</label>
    <input type="file" name="background_music" accept="audio/*">
  </div>
</div>
        
               
     
        <div class="card">
          <h3>Gaya Pernikahan (Layout Tema)</h3>
          <p class="help" style="margin:-6px 0 16px;">Pilih gaya adat untuk mengubah ornamen, motif, dan bentuk elemen di halaman undangan — bukan cuma warna. Warna tetap bisa disesuaikan di bagian "Warna Tema" di bawah (akan terisi otomatis sesuai gaya saat pertama dipilih).</p>
          <?php
          $themeLayouts = [
            'modern' => [
              'label' => 'Modern Elegan',
              'desc'  => 'Gaya default: minimalis, garis halus, netral untuk semua budaya.',
              'colors'=> ['#1f3b2c', '#c8a13a', '#f7f3e8'],
            ],
            'jawa' => [
              'label' => 'Adat Jawa',
              'desc'  => 'Ornamen gunungan wayang, motif batik parang, nuansa sogan & emas kraton.',
              'colors'=> ['#4a2c1a', '#c8a13a', '#f2e8d5'],
            ],
            'sunda' => [
              'label' => 'Adat Sunda',
              'desc'  => 'Motif awan mega mendung khas Cirebon, nuansa hijau-tosca Parahyangan.',
              'colors'=> ['#164a4a', '#c8a13a', '#eef5f2'],
            ],
            'bali' => [
              'label' => 'Adat Bali',
              'desc'  => 'Ukiran pepatran melingkar, nuansa merah marun & emas khas pura.',
              'colors'=> ['#2b1010', '#d4af37', '#f5ece0'],
            ],
            'minang' => [
              'label' => 'Adat Minang',
              'desc'  => 'Siluet atap gonjong rumah gadang, motif songket, merah saga & emas.',
              'colors'=> ['#7a0e0e', '#d4af37', '#fbe9c9'],
            ],
          ];
          $currentLayout = s($set, 'theme_layout', 'modern');
          ?>
          <div class="theme-layout-grid">
            <?php foreach ($themeLayouts as $key => $t): ?>
            <label class="theme-layout-card <?= $currentLayout === $key ? 'selected' : '' ?>"
                   data-colors="<?= htmlspecialchars(implode(',', $t['colors'])) ?>">
              <input type="radio" name="theme_layout" value="<?= $key ?>" <?= $currentLayout === $key ? 'checked' : '' ?>>
              <span class="tlc-swatch">
                <?php foreach ($t['colors'] as $c): ?><span style="background:<?= htmlspecialchars($c) ?>"></span><?php endforeach; ?>
              </span>
              <span class="tlc-body">
                <strong><?= htmlspecialchars($t['label']) ?></strong>
                <small><?= htmlspecialchars($t['desc']) ?></small>
              </span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="card">
          <h3>Warna Tema</h3>
          <p class="help" style="margin-top:-8px;">Bisa disesuaikan manual di sini kapan saja, terpisah dari gaya di atas.</p>
          <div class="grid-2">
            <div class="field"><label>Warna Utama</label><input type="color" id="theme_primary_color" name="theme_primary_color" value="<?= htmlspecialchars(s($set,'theme_primary_color','#1f3b2c')) ?>"></div>
            <div class="field"><label>Warna Emas / Aksen</label><input type="color" id="theme_gold_color" name="theme_gold_color" value="<?= htmlspecialchars(s($set,'theme_gold_color','#c8a13a')) ?>"></div>
          </div>
          <div class="field"><label>Warna Latar</label><input type="color" id="theme_bg_color" name="theme_bg_color" value="<?= htmlspecialchars(s($set,'theme_bg_color','#f7f3e8')) ?>"></div>
        </div>
        <button class="btn" type="submit">Simpan</button>
      </form>
    </section>

    <!-- ================= HADIAH ================= -->
    <section class="panel" id="panel-gift">
      <div class="panel-head"><h1>Hadiah Digital</h1><p>Atur informasi rekening dan kode QRIS untuk hadiah pernikahan.</p></div>
      <form method="post" action="save_settings.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="gift">
        <div class="card">
          <h3>Rekening Bank</h3>
          <div class="grid-2">
            <div class="field"><label>Nama Bank</label><input type="text" name="gift_bank_name" value="<?= htmlspecialchars(s($set,'gift_bank_name')) ?>"></div>
            <div class="field"><label>Nomor Rekening</label><input type="text" name="gift_account_number" value="<?= htmlspecialchars(s($set,'gift_account_number')) ?>"></div>
          </div>
          <div class="field"><label>Atas Nama</label><input type="text" name="gift_account_name" value="<?= htmlspecialchars(s($set,'gift_account_name')) ?>"></div>
        </div>
        <div class="card">
          <h3>Kode QRIS / Barcode</h3>
          <?php if (!empty(s($set,'gift_barcode'))): ?>
          <div class="thumb-current">
            <img src="<?= img_url(s($set,'gift_barcode')) ?>" alt="">
            <label style="display:flex;align-items:center;gap:6px;font-weight:400;"><input type="checkbox" name="remove_gift_barcode" value="1"> Hapus</label>
          </div>
          <?php endif; ?>
          <div class="field"><input type="file" name="gift_barcode" accept="image/*"></div>
        </div>
        <div class="card">
          <h3>Alamat Pengiriman Kado</h3>
          <div class="field"><textarea name="gift_address"><?= htmlspecialchars(s($set,'gift_address')) ?></textarea></div>
        </div>
        <button class="btn" type="submit">Simpan</button>
      </form>
    </section>

    <!-- ================= RSVP ================= -->
    <section class="panel" id="panel-rsvp">
      <div class="panel-head"><h1>RSVP &amp; Ucapan</h1><p>Daftar konfirmasi kehadiran dan ucapan dari para tamu.</p></div>
      <div class="card" style="display:flex; gap:28px; flex-wrap:wrap;">
        <div><strong style="font-size:1.4rem;color:var(--ok);"><?= $totalHadir ?></strong><div class="help">Konfirmasi Hadir</div></div>
        <div><strong style="font-size:1.4rem;color:var(--err);"><?= $totalTidak ?></strong><div class="help">Tidak Hadir</div></div>
        <div><strong style="font-size:1.4rem;color:#a4761f;"><?= $totalRagu ?></strong><div class="help">Ragu-ragu</div></div>
        <div><strong style="font-size:1.4rem;color:var(--p);"><?= $totalTamu ?></strong><div class="help">Total Tamu (termasuk pendamping)</div></div>
      </div>
      <div class="card">
        <?php if ($rsvps): ?>
        <table>
          <thead><tr><th>Nama</th><th>Status</th><th>Jml</th><th>Ucapan</th><th>Waktu</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($rsvps as $r):
            $badgeClass = $r['attendance'] === 'Hadir' ? 'badge-hadir' : ($r['attendance'] === 'Tidak Hadir' ? 'badge-tidak' : 'badge-ragu');
          ?>
            <tr>
              <td><?= htmlspecialchars($r['name']) ?></td>
              <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($r['attendance']) ?></span></td>
              <td><?= (int)$r['guest_count'] ?></td>
              <td style="max-width:260px;"><?= nl2br(htmlspecialchars($r['message'])) ?></td>
              <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($r['created_at']))) ?></td>
              <td>
                <form method="post" action="rsvp_delete.php" onsubmit="return confirm('Hapus data ini?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= $r['id'] ?>">
                  <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php else: ?>
          <p class="help">Belum ada RSVP masuk.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- ================= AKUN ================= -->
    <section class="panel" id="panel-account">
      <div class="panel-head"><h1>Akun Admin</h1><p>Ubah username dan password untuk mengakses panel ini.</p></div>
      <form method="post" action="change_password.php" class="card">
        <?= csrf_field() ?>
        <div class="field"><label>Password Saat Ini</label><input type="password" name="current_password" required></div>
        <div class="field"><label>Username Baru</label><input type="text" name="new_username" value="<?= htmlspecialchars($_SESSION['admin_username']) ?>" required></div>
        <div class="field"><label>Password Baru (kosongkan jika tidak ingin mengubah)</label><input type="password" name="new_password"></div>
        <div class="field"><label>Konfirmasi Password Baru</label><input type="password" name="confirm_password"></div>
        <button class="btn" type="submit">Perbarui Akun</button>
      </form>
    </section>
  </main>
</div>

<script>
  // Pemilih Gaya Pernikahan (layout tema adat)
  const layoutCards = document.querySelectorAll('.theme-layout-card');
  const primaryInput = document.getElementById('theme_primary_color');
  const goldInput = document.getElementById('theme_gold_color');
  const bgInput = document.getElementById('theme_bg_color');
  layoutCards.forEach(card => {
    card.addEventListener('click', () => {
      layoutCards.forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      const colors = (card.dataset.colors || '').split(',');
      if (colors.length === 3 && primaryInput && goldInput && bgInput) {
        primaryInput.value = colors[0];
        goldInput.value = colors[1];
        bgInput.value = colors[2];
      }
    });
  });

  const navButtons = document.querySelectorAll('.nav-btn');
  const panels = document.querySelectorAll('.panel');
  const params = new URLSearchParams(window.location.search);
  const initial = params.get('section') || 'content';

  function activate(target) {
    navButtons.forEach(b => b.classList.toggle('active', b.dataset.target === target));
    panels.forEach(p => p.classList.toggle('active', p.id === 'panel-' + target));
  }
  navButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      activate(btn.dataset.target);
      const url = new URL(window.location);
      url.searchParams.set('section', btn.dataset.target);
      url.searchParams.delete('saved');
      url.searchParams.delete('error');
      history.replaceState(null, '', url);
    });
  });
  activate(document.getElementById('panel-' + initial) ? initial : 'content');
</script>
<script>
  // Cek apakah ada notifikasi yang muncul
  const alertBox = document.querySelector('.alert'); // Ganti '.alert' dengan class notifikasi Anda
  
  if (alertBox) {
    // Tunggu selama 3000 milidetik (3 detik)
    setTimeout(function() {
      // Hilangkan notifikasi dengan mengubah display menjadi 'none'
      alertBox.style.transition = "opacity 0.5s ease";
      alertBox.style.opacity = "0";
      
      // Hapus elemen dari tampilan setelah efek transisi selesai
      setTimeout(function() {
        alertBox.style.display = "none";
      }, 500);
    }, 3000); 
  }
</script>
<script>
  if (window.history.replaceState) {
    const url = new URL(window.location);
    url.searchParams.delete('saved');
    window.history.replaceState(null, '', url);
  }
</script>
</body>
</html>
