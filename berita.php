<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$settings = get_all_settings();
$short_name = $settings['school_short_name'] ?? 'SMA Nusantara';
$school_name = $settings['school_name'] ?? 'SMA Negeri 1 Nusantara';

$is_detail = ($slug !== '');
$news = null;
$photos = [];
$related_news = [];
$all_news = [];
$filter_cat = trim((string)($_GET['category'] ?? ''));
$search_q = trim((string)($_GET['q'] ?? ''));

if ($is_detail) {
    $news = get_news_by_slug($slug);
    if (!$news) {
        header("Location: berita.php");
        exit();
    }
    add_news_view($news['id']);
    $photos = get_news_photos($news['id']);
    $db = getDB();
    $stmtRel = $db->prepare("SELECT * FROM news WHERE is_active = 1 AND id != ? ORDER BY created_at DESC LIMIT 3");
    $stmtRel->execute([$news['id']]);
    $related_news = $stmtRel->fetchAll();
} else {
    $db = getDB();
    $sql = "SELECT * FROM news WHERE is_active = 1";
    $params = [];
    if ($filter_cat !== '') {
        $sql .= " AND category = ?";
        $params[] = $filter_cat;
    }
    if ($search_q !== '') {
        $sql .= " AND (title LIKE ? OR content LIKE ?)";
        $params[] = '%' . $search_q . '%';
        $params[] = '%' . $search_q . '%';
    }
    $sql .= " ORDER BY created_at DESC";
    $stmtList = $db->prepare($sql);
    $stmtList->execute($params);
    $all_news = $stmtList->fetchAll();
}
?>
<!doctype html>
<html lang="id" class="h-full scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $is_detail ? sanitize($news['title']) . ' - ' : 'Semua Berita & Kegiatan - ' ?><?= sanitize($short_name) ?></title>
  <?php if (!empty($settings['favicon'])): ?>
  <link rel="icon" href="<?= sanitize($settings['favicon']) ?>">
  <?php endif; ?>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    h1, h2, h3 { font-family: 'Sora', sans-serif; }
  </style>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            royal: '#1a3a8f',
            sky: '#3b82f6',
            gold: '#facc15',
            amber: '#f59e0b',
          }
        }
      }
    }
  </script>
</head>
<body class="bg-gray-50 min-h-full flex flex-col">

  <!-- Header / Navbar -->
  <header class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-4">
        <a href="index.php" class="flex items-center gap-2 text-royal font-bold hover:text-sky transition-colors text-sm">
          <?= svg_icon('arrow-left', 'w-4 h-4') ?> Beranda
        </a>
        <?php if ($is_detail): ?>
        <span class="text-gray-300">/</span>
        <a href="berita.php" class="text-gray-600 hover:text-royal font-semibold text-sm transition-colors">Semua Berita</a>
        <?php endif; ?>
      </div>
      <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest truncate"><?= sanitize($short_name) ?> News</span>
    </div>
  </header>

  <?php if ($is_detail): ?>
  <!-- DETAIL BERITA -->
  <main class="flex-grow max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    <article class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden p-6 sm:p-10 space-y-6">
      <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm font-semibold">
        <span class="bg-blue-50 text-royal px-3 py-1 rounded-full uppercase tracking-wider text-[11px]"><?= sanitize($news['category']) ?></span>
        <span class="text-gray-300">|</span>
        <span class="text-gray-400 flex items-center gap-1"><?= svg_icon('calendar', 'w-4 h-4') ?> <?= date('d F Y', strtotime($news['created_at'])) ?></span>
        <span class="text-gray-300">|</span>
        <span class="text-gray-400">👁️ <?= (int)$news['views'] + 1 ?> kali dilihat</span>
      </div>

      <h1 class="text-2xl sm:text-4xl font-extrabold text-gray-900 leading-tight">
        <?= sanitize($news['title']) ?>
      </h1>

      <?php if (!empty($news['thumbnail'])): ?>
      <div class="relative rounded-2xl overflow-hidden aspect-[16/9] shadow-lg shadow-blue-500/10 border border-gray-100">
        <img src="<?= sanitize($news['thumbnail']) ?>" loading="lazy" class="w-full h-full object-cover" alt="<?= sanitize($news['title']) ?>">
      </div>
      <?php endif; ?>

      <div class="prose max-w-none text-gray-600 text-sm sm:text-base leading-relaxed space-y-4 whitespace-pre-line">
        <?= sanitize($news['content']) ?>
      </div>

      <?php if (!empty($photos)): ?>
      <div class="pt-8 border-t border-gray-100">
        <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
          <?= svg_icon('image', 'w-5 h-5 text-royal') ?> Galeri Dokumentasi Foto
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
          <?php foreach ($photos as $photo): ?>
          <div class="bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden flex flex-col group hover:shadow-md transition-shadow">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="<?= sanitize($photo['photo_path']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= sanitize($photo['caption']) ?>">
            </div>
            <?php if (!empty($photo['caption'])): ?>
            <div class="p-4 bg-white border-t border-gray-50 flex-grow">
              <p class="text-xs sm:text-sm text-gray-600 font-medium italic text-center">
                &ldquo; <?= sanitize($photo['caption']) ?> &rdquo;
              </p>
            </div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </article>

    <?php if (!empty($related_news)): ?>
    <section>
      <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-gray-900">Berita Lainnya</h2>
        <a href="berita.php" class="text-sm font-bold text-royal hover:underline inline-flex items-center gap-1">Lihat Semua <?= svg_icon('arrow-right', 'w-4 h-4') ?></a>
      </div>
      <div class="grid sm:grid-cols-3 gap-5">
        <?php foreach ($related_news as $rn): ?>
        <a href="berita.php?slug=<?= sanitize($rn['slug']) ?>" class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all group flex flex-col">
          <div class="aspect-[16/10] bg-gradient-to-br from-royal to-sky overflow-hidden flex items-center justify-center">
            <?php if (!empty($rn['thumbnail'])): ?>
              <img src="<?= sanitize($rn['thumbnail']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= sanitize($rn['title']) ?>">
            <?php else: ?>
              <span class="text-white/70"><?= svg_icon('image', 'w-8 h-8') ?></span>
            <?php endif; ?>
          </div>
          <div class="p-4 flex-1 flex flex-col">
            <span class="text-[10px] font-bold uppercase text-royal mb-1"><?= sanitize($rn['category']) ?></span>
            <h3 class="font-bold text-sm text-gray-900 group-hover:text-royal line-clamp-2"><?= sanitize($rn['title']) ?></h3>
            <span class="text-xs text-gray-400 mt-auto pt-2"><?= date('d M Y', strtotime($rn['created_at'])) ?></span>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
  </main>

  <?php else: ?>
  <!-- HALAMAN DAFTAR SEMUA BERITA -->
  <section class="bg-gradient-to-br from-[#0f2557] via-royal to-blue-700 text-white py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <span class="inline-block bg-white/15 backdrop-blur-sm border border-white/20 text-yellow-300 font-semibold text-xs px-4 py-1.5 rounded-full uppercase mb-3">
        <?= sanitize($settings['news_badge'] ?? 'Berita & Info') ?>
      </span>
      <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight">Semua Berita &amp; Kegiatan</h1>
      <p class="text-blue-100 text-sm sm:text-base mt-2 max-w-2xl mx-auto">
        <?= sanitize($settings['news_subtitle'] ?? 'Ikuti terus perkembangan, prestasi, dan agenda kegiatan sekolah kami.') ?>
      </p>

      <form method="GET" action="berita.php" class="mt-6 max-w-xl mx-auto flex gap-2">
        <?php if ($filter_cat !== ''): ?>
          <input type="hidden" name="category" value="<?= sanitize($filter_cat) ?>">
        <?php endif; ?>
        <div class="relative flex-1">
          <input type="text" name="q" value="<?= sanitize($search_q) ?>" placeholder="Cari judul atau isi berita..." class="w-full pl-10 pr-4 py-3 rounded-full text-gray-900 text-sm outline-none focus:ring-2 focus:ring-yellow-400 shadow-lg">
          <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"><?= svg_icon('search', 'w-4 h-4') ?></span>
        </div>
        <button type="submit" class="bg-yellow-400 hover:bg-amber-400 text-royal font-bold text-sm px-6 py-3 rounded-full shadow-lg transition-colors">Cari</button>
      </form>
    </div>
  </section>

  <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Category Filter Pills -->
    <?php $categories = ['', 'Berita', 'Kegiatan', 'Prestasi', 'Pengumuman']; ?>
    <div class="flex flex-wrap items-center justify-center gap-2 mb-10">
      <?php foreach ($categories as $cat):
        $active = ($filter_cat === $cat);
        $url = 'berita.php' . ($cat !== '' ? '?category=' . urlencode($cat) . ($search_q !== '' ? '&q=' . urlencode($search_q) : '') : ($search_q !== '' ? '?q=' . urlencode($search_q) : ''));
      ?>
      <a href="<?= $url ?>" class="px-5 py-2 rounded-full text-sm font-semibold transition-all <?= $active ? 'bg-royal text-white shadow-md shadow-royal/25' : 'bg-white text-gray-600 border border-gray-200 hover:border-royal/40 hover:text-royal' ?>">
        <?= $cat === '' ? 'Semua' : sanitize($cat) ?>
      </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($all_news)): ?>
      <div class="bg-white rounded-3xl border border-gray-100 p-12 text-center">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-blue-50 text-royal flex items-center justify-center mb-4">
          <?= svg_icon('newspaper', 'w-8 h-8') ?>
        </div>
        <h3 class="font-bold text-gray-900 text-lg">Belum ada berita ditemukan</h3>
        <p class="text-sm text-gray-500 mt-1">Coba kata kunci atau kategori lain, atau kembali lagi nanti.</p>
        <?php if ($filter_cat !== '' || $search_q !== ''): ?>
        <a href="berita.php" class="inline-block mt-4 text-sm font-bold text-royal hover:underline">Reset Pencarian</a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($all_news as $item):
          $plain = strip_tags($item['content']);
          $excerpt = safe_strlen($plain) > 110 ? substr($plain, 0, 110) . '...' : $plain;
        ?>
        <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 flex flex-col hover:shadow-xl transition-all duration-300 group">
          <a href="berita.php?slug=<?= sanitize($item['slug']) ?>" class="relative aspect-[16/10] bg-gradient-to-br from-royal to-sky overflow-hidden flex items-center justify-center">
            <?php if (!empty($item['thumbnail'])): ?>
              <img src="<?= sanitize($item['thumbnail']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= sanitize($item['title']) ?>">
            <?php else: ?>
              <span class="text-white/70"><?= svg_icon('image', 'w-10 h-10') ?></span>
            <?php endif; ?>
            <span class="absolute top-3 left-3 bg-royal/90 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase backdrop-blur-sm">
              <?= sanitize($item['category']) ?>
            </span>
          </a>
          <div class="p-6 flex flex-col flex-1">
            <div class="flex items-center gap-3 text-xs text-gray-400 mb-3 font-medium">
              <span class="flex items-center gap-1"><?= svg_icon('calendar', 'w-3.5 h-3.5') ?> <?= date('d M Y', strtotime($item['created_at'])) ?></span>
              <span class="w-1.5 h-1.5 bg-gray-300 rounded-full"></span>
              <span>👁️ <?= (int)$item['views'] ?> views</span>
            </div>
            <h2 class="text-lg font-bold text-gray-900 group-hover:text-royal transition-colors mb-2 line-clamp-2">
              <a href="berita.php?slug=<?= sanitize($item['slug']) ?>"><?= sanitize($item['title']) ?></a>
            </h2>
            <p class="text-gray-500 text-sm leading-relaxed mb-4 flex-1 line-clamp-3"><?= sanitize($excerpt) ?></p>
            <a href="berita.php?slug=<?= sanitize($item['slug']) ?>" class="inline-flex items-center gap-1.5 text-royal font-bold text-sm hover:gap-2 transition-all">
              Baca Selengkapnya <?= svg_icon('arrow-right', 'w-4 h-4') ?>
            </a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
  <?php endif; ?>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white/50 text-xs py-6 border-t border-gray-800 text-center">
    <p>&copy; <?= date('Y') ?> <?= sanitize($school_name) ?>. All rights reserved.</p>
  </footer>

</body>
</html>
