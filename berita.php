<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$news = get_news_by_slug($slug);

if (!$news) {
    header("Location: index.php");
    exit();
}

// Increment view count
add_news_view($news['id']);

$photos = get_news_photos($news['id']);
$settings = get_all_settings();
$short_name = $settings['school_short_name'] ?? 'SMA Nusantara';
?>
<!doctype html>
<html lang="id" class="h-full scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= sanitize($news['title']) ?> - <?= sanitize($short_name) ?></title>
  <?php if (!empty($settings['favicon'])): ?>
  <link rel="icon" href="<?= sanitize($settings['favicon']) ?>">
  <?php endif; ?>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
    h1, h2, h3 {
      font-family: 'Sora', sans-serif;
    }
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

  <!-- Header / Navbar Minimalist -->
  <header class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <a href="index.php" class="flex items-center gap-2 text-royal font-bold hover:text-sky transition-colors text-sm">
        <?= svg_icon('arrow-left', 'w-4 h-4') ?> Kembali ke Beranda
      </a>
      <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest"><?= sanitize($short_name) ?> News</span>
    </div>
  </header>

  <!-- Main Content Container -->
  <main class="flex-grow max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <article class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden p-6 sm:p-10 space-y-6">
      
      <!-- Category & Date -->
      <div class="flex items-center gap-3 text-xs sm:text-sm font-semibold">
        <span class="bg-blue-50 text-royal px-3 py-1 rounded-full uppercase tracking-wider text-[11px]"><?= sanitize($news['category']) ?></span>
        <span class="text-gray-300">|</span>
        <span class="text-gray-400"><?= date('d F Y', strtotime($news['created_at'])) ?></span>
        <span class="text-gray-300">|</span>
        <span class="text-gray-400">👁️ <?= (int)$news['views'] + 1 ?> kali dilihat</span>
      </div>

      <!-- Title -->
      <h1 class="text-2xl sm:text-4xl font-extrabold text-gray-900 leading-tight">
        <?= sanitize($news['title']) ?>
      </h1>

      <!-- Thumbnail Image -->
      <?php if (!empty($news['thumbnail'])): ?>
      <div class="relative rounded-2xl overflow-hidden aspect-[16/9] shadow-lg shadow-blue-500/10 border border-gray-100">
        <img src="<?= sanitize($news['thumbnail']) ?>" loading="lazy" class="w-full h-full object-cover" alt="<?= sanitize($news['title']) ?>">
      </div>
      <?php endif; ?>

      <!-- Content Body -->
      <div class="prose max-w-none text-gray-600 text-sm sm:text-base leading-relaxed space-y-4 whitespace-pre-line">
        <?= sanitize($news['content']) ?>
      </div>

      <!-- Additional Photo Gallery -->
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
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white/50 text-xs py-6 border-t border-gray-800 text-center">
    <p>&copy; <?= date('Y') ?> <?= sanitize($settings['school_name'] ?? 'SMA Nusantara') ?>. All rights reserved.</p>
  </footer>

</body>
</html>
