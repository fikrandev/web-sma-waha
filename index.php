<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Fetch dynamic data
$settings = get_all_settings();
$hero_banners = get_hero_banners();
$stats = get_stats();
$marquees = get_marquee_items();
$about_features = get_about_features();
$about_cards = get_about_cards();
$programs_akademik = get_programs('akademik');
$programs_ekskul = get_programs('ekskul');
$programs_fasilitas = get_programs('fasilitas');
$testimonials = get_testimonials();
$gallery = get_gallery();
$contact_info = get_contact_info();
$social_links = get_social_links();

$whatsapp_url = 'https://wa.me/628123456789';
foreach ($social_links as $sl) {
    if (strtolower($sl['name']) === 'whatsapp' || strtolower($sl['icon']) === 'phone') {
        $whatsapp_url = $sl['url'];
        break;
    }
}

// Helpers
function setting_val($settings, $key, $default = '') {
    return (isset($settings[$key]) && trim((string)$settings[$key]) !== '') ? $settings[$key] : $default;
}

$school_name = setting_val($settings, 'school_name', 'SMA Negeri 1 Nusantara');
$short_name = setting_val($settings, 'school_short_name', 'SMA Nusantara');
$tagline = setting_val($settings, 'tagline', 'Membentuk generasi unggul...');
$hero_welcome_prefix = setting_val($settings, 'hero_welcome_prefix', 'Selamat Datang di');
$cta_text = setting_val($settings, 'cta_button_text', 'Daftar Sekarang');
$cta_raw_url = trim((string)($settings['cta_button_url'] ?? ''));
$cta_safe_url = ($cta_raw_url !== '' && safe_url($cta_raw_url, '') !== '') ? safe_url($cta_raw_url) : '';
$footer_programs = array_slice(get_programs(), 0, 5);

function render_program_card($p) {
    $hasPhoto = !empty($p['photo_path']);
    ob_start();
    if ($hasPhoto): ?>
    <div class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100 flex flex-col group">
      <div class="relative aspect-[16/10] overflow-hidden bg-gray-100">
        <img src="<?= sanitize($p['photo_path']) ?>" loading="lazy" alt="<?= sanitize($p['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        <div class="absolute bottom-3 left-3 w-10 h-10 rounded-xl <?= sanitize($p['icon_bg'] ?: 'bg-white/95') ?> backdrop-blur-sm shadow-md flex items-center justify-center text-lg">
          <?php if (!empty($p['emoji'])): ?>
            <?= sanitize($p['emoji']) ?>
          <?php else: ?>
            <?= svg_icon($p['icon'] ?: 'star', 'w-5 h-5 ' . sanitize($p['icon_color'] ?: 'text-royal')) ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="p-6 flex-1 flex flex-col">
        <h3 class="font-bold text-gray-900 text-base"><?= sanitize($p['title']) ?></h3>
        <p class="text-gray-500 text-sm mt-2 leading-relaxed"><?= sanitize($p['description']) ?></p>
      </div>
    </div>
    <?php else: ?>
    <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
      <div class="w-12 h-12 rounded-xl <?= sanitize($p['icon_bg'] ?: 'bg-blue-50') ?> flex items-center justify-center mb-4 text-xl">
        <?php if (!empty($p['emoji'])): ?>
          <?= sanitize($p['emoji']) ?>
        <?php else: ?>
          <?= svg_icon($p['icon'] ?: 'star', 'w-6 h-6 ' . sanitize($p['icon_color'] ?: 'text-royal')) ?>
        <?php endif; ?>
      </div>
      <h3 class="font-bold text-gray-900"><?= sanitize($p['title']) ?></h3>
      <p class="text-gray-500 text-sm mt-2"><?= sanitize($p['description']) ?></p>
    </div>
    <?php endif;
    return ob_get_clean();
}
?>
<!doctype html>
<html lang="id" class="h-full scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= sanitize($school_name) ?></title>
  <?php if (!empty($settings['favicon'])): ?>
  <link rel="icon" href="<?= sanitize($settings['favicon']) ?>">
  <?php endif; ?>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/landing.css">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            royal: '#1a3a8f',
            sky: '#3b82f6',
            gold: '#facc15',
            amber: '#f59e0b',
            cream: '#fef9c3',
          }
        }
      }
    }
  </script>
</head>

<body class="h-full bg-white">
  <div id="app" class="w-full h-full overflow-auto">
    <!-- NAVBAR -->
    <nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-500 bg-transparent">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20">
          <div class="flex items-center gap-2 sm:gap-3">
            <?php if (!empty($settings['logo'])): ?>
              <img src="<?= sanitize($settings['logo']) ?>" class="h-9 sm:h-11 object-contain" alt="Logo">
            <?php else: ?>
              <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-yellow-400 to-amber-500 flex items-center justify-center shadow-lg">
                <?= svg_icon('graduation-cap', 'w-5 h-5 sm:w-6 sm:h-6 text-royal') ?>
              </div>
            <?php endif; ?>
            <span class="text-white font-bold text-base sm:text-lg" style="font-family: 'Sora', sans-serif;">
              <?= sanitize($short_name) ?>
            </span>
          </div>
          <div class="hidden md:flex items-center gap-8">
            <a href="#beranda" class="nav-link text-white/80 hover:text-white text-sm font-medium">Beranda</a>
            <a href="#tentang" class="nav-link text-white/80 hover:text-white text-sm font-medium">Tentang</a>
            <a href="#program" class="nav-link text-white/80 hover:text-white text-sm font-medium">Program</a>
            <a href="#galeri" class="nav-link text-white/80 hover:text-white text-sm font-medium">Galeri</a>
            <a href="#berita" class="nav-link text-white/80 hover:text-white text-sm font-medium">Berita</a>
            <a href="#kontak" class="nav-link text-white/80 hover:text-white text-sm font-medium">Kontak</a>
            <?php if ($cta_safe_url): ?>
            <a href="<?= $cta_safe_url ?>" target="_blank" rel="noopener noreferrer" class="btn-primary text-royal font-bold text-sm px-5 py-2.5 rounded-full inline-flex items-center gap-1.5">
              <?= sanitize($cta_text) ?>
            </a>
            <?php else: ?>
            <button class="btn-primary text-royal font-bold text-sm px-5 py-2.5 rounded-full" onclick="document.getElementById('kontak').scrollIntoView({behavior:'smooth'})">
              <?= sanitize($cta_text) ?>
            </button>
            <?php endif; ?>
          </div>
          <button class="md:hidden text-white p-2" onclick="toggleMobile()">
            <?= svg_icon('menu', 'w-6 h-6') ?>
          </button>
        </div>
      </div>
      <!-- Mobile Menu -->
      <div id="mobile-menu" class="md:hidden hidden bg-royal/95 backdrop-blur-lg border-t border-white/10">
        <div class="px-6 py-4 flex flex-col gap-3">
          <a href="#beranda" onclick="closeMobile()" class="text-white/80 hover:text-white py-2 text-sm font-medium">Beranda</a>
          <a href="#tentang" onclick="closeMobile()" class="text-white/80 hover:text-white py-2 text-sm font-medium">Tentang</a>
          <a href="#program" onclick="closeMobile()" class="text-white/80 hover:text-white py-2 text-sm font-medium">Program</a>
          <a href="#galeri" onclick="closeMobile()" class="text-white/80 hover:text-white py-2 text-sm font-medium">Galeri</a>
          <a href="#berita" onclick="closeMobile()" class="text-white/80 hover:text-white py-2 text-sm font-medium">Berita</a>
          <a href="#kontak" onclick="closeMobile()" class="text-white/80 hover:text-white py-2 text-sm font-medium">Kontak</a>
          <?php if ($cta_safe_url): ?>
          <a href="<?= $cta_safe_url ?>" target="_blank" rel="noopener noreferrer" onclick="closeMobile()" class="btn-primary text-royal font-bold text-sm px-5 py-2.5 rounded-full mt-2 text-center">
            <?= sanitize($cta_text) ?>
          </a>
          <?php else: ?>
          <button class="btn-primary text-royal font-bold text-sm px-5 py-2.5 rounded-full mt-2" onclick="closeMobile(); document.getElementById('kontak').scrollIntoView({behavior:'smooth'})">
            <?= sanitize($cta_text) ?>
          </button>
          <?php endif; ?>
        </div>
      </div>
    </nav>

    <!-- HERO -->
    <section id="beranda" class="hero-bg relative overflow-hidden" style="min-height: 100%;">
      <?php if (!empty($hero_banners)): ?>
        <!-- Full-bleed School Building / Hero Photo Slideshow -->
        <div id="hero-bg-slider" class="absolute inset-0 z-0 overflow-hidden">
          <?php foreach ($hero_banners as $idx => $banner): ?>
            <div class="hero-bg-slide absolute inset-0 transition-opacity duration-1000 ease-in-out <?= $idx === 0 ? 'opacity-100' : 'opacity-0' ?>" data-slide-idx="<?= $idx ?>" data-title="<?= sanitize($banner['title']) ?>">
              <img src="<?= sanitize($banner['photo_path']) ?>" alt="<?= sanitize($banner['title'] ?: $school_name) ?>" class="w-full h-full object-cover object-center scale-[1.01]">
            </div>
          <?php endforeach; ?>
          <!-- Royal Blue Left-to-Right Blend Overlay -->
          <div class="absolute inset-0" style="background: linear-gradient(95deg, rgba(15,37,87,0.97) 0%, rgba(26,58,143,0.92) 38%, rgba(26,58,143,0.58) 64%, rgba(15,37,87,0.18) 100%);"></div>
          <div class="absolute inset-0 bg-gradient-to-t from-[#0f2557]/80 via-transparent to-[#0f2557]/40 md:hidden"></div>
        </div>
      <?php else: ?>
        <div class="blob-shape w-72 h-72 top-10 right-10" style="top:5%; right:5%;"></div>
        <div class="blob-shape w-96 h-96" style="bottom:10%; left:-5%; animation-delay: 4s;"></div>
        <div class="absolute top-20 right-20 w-3 h-3 rounded-full bg-yellow-400/40 anim-float"></div>
        <div class="absolute top-40 right-40 w-2 h-2 rounded-full bg-blue-300/30 anim-float delay-2"></div>
        <div class="absolute bottom-32 left-20 w-4 h-4 rounded-full bg-yellow-400/20 anim-float delay-4"></div>
      <?php endif; ?>
      
      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center" style="min-height: 100vh; padding-top: 120px; padding-bottom: 90px;">
        <div class="grid <?= !empty($hero_banners) ? 'lg:grid-cols-12' : 'lg:grid-cols-2' ?> gap-8 lg:gap-12 items-center">
          <div class="<?= !empty($hero_banners) ? 'lg:col-span-7' : '' ?>">
            <?php if (!empty($settings['hero_banner_text'])): ?>
            <div class="anim-fade-up inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/25 rounded-full px-4 py-2 mb-5 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
              <span class="text-white text-xs sm:text-sm font-medium"><?= sanitize($settings['hero_banner_text']) ?></span>
            </div>
            <?php endif; ?>

            <?php if (!empty($hero_welcome_prefix)): ?>
            <p class="anim-fade-up delay-1 text-lg sm:text-2xl font-bold text-white/95 mb-1" style="font-family: 'Sora', sans-serif;">
              <?= sanitize($hero_welcome_prefix) ?>
            </p>
            <?php endif; ?>

            <h1 class="anim-fade-up delay-1 text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight drop-shadow-sm" style="font-family: 'Sora', sans-serif;">
              <?php
                $parts = explode(' ', trim($school_name));
                if (count($parts) >= 2) {
                    $firstPart = implode(' ', array_slice($parts, 0, min(2, count($parts) - 1)));
                    $restPart = implode(' ', array_slice($parts, min(2, count($parts) - 1)));
                    echo '<span class="text-yellow-400">' . sanitize($firstPart) . '</span> <span class="text-white">' . sanitize($restPart) . '</span>';
                } else {
                    echo '<span class="text-yellow-400">' . sanitize($school_name) . '</span>';
                }
              ?>
            </h1>
            <p class="anim-fade-up delay-2 mt-4 sm:mt-5 text-base sm:text-lg text-blue-50/95 leading-relaxed max-w-xl drop-shadow-sm">
              <?= sanitize($tagline) ?>
            </p>
            <div class="anim-fade-up delay-3 flex flex-wrap gap-3 sm:gap-4 mt-8">
              <?php if ($cta_safe_url): ?>
              <a href="<?= $cta_safe_url ?>" target="_blank" rel="noopener noreferrer" class="btn-primary anim-pulse-glow text-royal font-bold text-sm sm:text-base px-6 sm:px-8 py-3.5 sm:py-4 rounded-full inline-flex items-center gap-2 shadow-xl">
                <?= sanitize($cta_text) ?> <?= svg_icon('arrow-right', 'w-4 h-4 sm:w-5 sm:h-5') ?>
              </a>
              <?php else: ?>
              <button onclick="document.getElementById('kontak').scrollIntoView({behavior:'smooth'})" class="btn-primary anim-pulse-glow text-royal font-bold text-sm sm:text-base px-6 sm:px-8 py-3.5 sm:py-4 rounded-full flex items-center gap-2 shadow-xl">
                <?= sanitize($cta_text) ?> <?= svg_icon('arrow-right', 'w-4 h-4 sm:w-5 sm:h-5') ?>
              </button>
              <?php endif; ?>
              <a href="#tentang" class="bg-white/15 hover:bg-white/25 backdrop-blur-md text-white border border-white/30 font-semibold text-sm sm:text-base px-6 py-3.5 sm:py-4 rounded-full inline-flex items-center gap-2 transition-all">
                Pelajari Lebih Lanjut
              </a>
            </div>
          </div>

          <?php if (empty($hero_banners)): ?>
          <!-- Default Illustration Fallback when no Hero Building Photos uploaded yet -->
          <div class="anim-scale-in delay-4 flex justify-center order-first lg:order-none mb-8 lg:mb-0">
            <div class="relative">
              <div class="w-80 h-80 rounded-3xl bg-gradient-to-br from-blue-500/30 to-yellow-400/20 backdrop-blur-sm border border-white/20 overflow-hidden relative shadow-2xl anim-float">
                <div class="w-full h-full flex items-center justify-center p-6 text-center">
                  <div>
                    <div class="w-24 h-24 mx-auto rounded-2xl bg-gradient-to-br from-yellow-400 to-amber-500 flex items-center justify-center mb-4 shadow-2xl">
                      <?= svg_icon('book-open', 'w-12 h-12 text-royal') ?>
                    </div>
                    <p class="text-white font-bold text-xl" style="font-family:'Sora',sans-serif;"><?= sanitize($settings['hero_illustration_title'] ?? 'Raih Mimpimu') ?></p>
                    <p class="text-blue-200 text-sm mt-1"><?= sanitize($settings['hero_illustration_subtitle'] ?? 'Bersama Kami') ?></p>
                  </div>
                </div>
              </div>
              <div class="absolute -top-4 -right-4 w-16 h-16 rounded-xl bg-yellow-400 flex items-center justify-center shadow-lg anim-float delay-2">
                <?= svg_icon('trophy', 'w-8 h-8 text-royal') ?>
              </div>
              <div class="absolute -bottom-4 -left-4 w-14 h-14 rounded-xl bg-white/90 flex items-center justify-center shadow-lg anim-float delay-4">
                <?= svg_icon('users', 'w-7 h-7 text-royal') ?>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>
        
        <!-- Stats & Optional Slide Indicators -->
        <div class="mt-12 lg:mt-16 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
          <div id="stat-students" class="anim-fade-up delay-5 grid grid-cols-3 gap-3 sm:gap-4 max-w-2xl w-full">
            <?php foreach($stats as $stat): ?>
            <div class="text-center bg-royal/45 backdrop-blur-md rounded-2xl p-3.5 sm:p-4 border border-white/20 shadow-lg">
              <p class="counter text-2xl sm:text-3xl font-extrabold text-yellow-400" data-target="<?= (int)$stat['stat_value'] ?>">0</p>
              <p class="text-blue-100 text-xs sm:text-sm mt-1 font-medium"><?= sanitize($stat['stat_label']) ?></p>
            </div>
            <?php endforeach; ?>
          </div>

          <?php if (!empty($hero_banners) && count($hero_banners) > 1): ?>
          <div class="flex items-center gap-2 bg-black/30 backdrop-blur-md px-3.5 py-2 rounded-full border border-white/15 self-start sm:self-end">
            <?php foreach ($hero_banners as $idx => $banner): ?>
              <button type="button" class="hero-bg-dot h-2 rounded-full transition-all <?= $idx === 0 ? 'w-6 bg-yellow-400' : 'w-2 bg-white/50 hover:bg-white/80' ?>" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
      
      <!-- Wave divider -->
      <div class="absolute bottom-0 left-0 w-full z-10 pointer-events-none">
        <svg viewbox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" preserveaspectratio="none" style="display:block;width:100%;height:60px;">
          <path d="M0,60 C360,120 1080,0 1440,60 L1440,120 L0,120 Z" fill="white" />
        </svg>
      </div>
    </section>

    <!-- MARQUEE -->
    <?php if (!empty($marquees)): ?>
    <section class="bg-white py-6 overflow-hidden border-b border-gray-100">
      <div class="marquee-track">
        <?php for($i=0; $i<2; $i++): ?>
        <div class="flex items-center gap-8 px-4">
          <?php foreach($marquees as $m): ?>
          <span class="flex items-center gap-2 text-royal/60 font-semibold text-sm whitespace-nowrap">
            <?= svg_icon($m['icon'], 'w-4 h-4 ' . $m['icon_color']) ?> <?= sanitize($m['text']) ?>
          </span>
          <span class="text-yellow-400">✦</span>
          <?php endforeach; ?>
        </div>
        <?php endfor; ?>
      </div>
    </section>
    <?php endif; ?>

    <!-- TENTANG -->
    <section id="tentang" class="bg-white py-16 sm:py-24 relative overflow-hidden">
      <div class="absolute top-10 right-10 w-48 h-48 bg-yellow-400/5 rounded-full blur-3xl"></div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <div class="scroll-reveal">
            <span class="inline-block bg-blue-50 text-royal font-semibold text-xs px-4 py-1.5 rounded-full mb-4"><?= sanitize(setting_val($settings, 'about_badge', 'TENTANG KAMI')) ?></span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight" style="font-family:'Sora',sans-serif;">
              <?= setting_val($settings, 'about_title', 'Lebih dari <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">30 Tahun</span> Mencetak Generasi Terbaik') ?>
            </h2>
            <p class="mt-4 text-gray-600 leading-relaxed"><?= sanitize(setting_val($settings, 'about_description', '')) ?></p>
            
            <div class="mt-8 grid grid-cols-2 gap-4">
              <?php foreach($about_features as $f): 
                $bg = $f['icon_style'] === 'gold' ? 'bg-gradient-to-br from-yellow-400 to-amber-500' : 'bg-gradient-to-br from-royal to-sky';
                $col = $f['icon_style'] === 'gold' ? 'text-royal' : 'text-white';
              ?>
              <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl <?= $bg ?> flex items-center justify-center flex-shrink-0">
                  <?= svg_icon($f['icon'], 'w-5 h-5 ' . $col) ?>
                </div>
                <div>
                  <p class="font-bold text-gray-900 text-sm"><?= sanitize($f['title']) ?></p>
                  <p class="text-gray-500 text-xs mt-0.5"><?= sanitize($f['description']) ?></p>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          
          <div class="scroll-reveal grid grid-cols-2 gap-4">
            <?php foreach($about_cards as $idx => $c): 
              $is_mt = ($idx % 2 != 0) ? 'mt-8' : '';
              if($c['card_style'] === 'blue') {
                $cls = "bg-gradient-to-br from-royal to-blue-700 text-white border-none";
                $icol = "text-yellow-400";
                $tcol = "text-blue-200";
                $vcol = "text-white";
              } elseif($c['card_style'] === 'gold') {
                $cls = "bg-gradient-to-br from-yellow-400 to-amber-500 text-royal border-none";
                $icol = "text-royal";
                $tcol = "text-royal/70";
                $vcol = "text-royal";
              } else {
                $cls = "bg-gray-50 border border-gray-200";
                $icol = "text-sky";
                $tcol = "text-gray-500";
                $vcol = "text-gray-900";
              }
            ?>
            <div class="<?= $cls ?> rounded-2xl p-6 card-hover <?= $is_mt ?>">
              <?= svg_icon($c['icon'], 'w-8 h-8 mb-3 ' . $icol) ?>
              <p class="font-bold text-2xl <?= $vcol ?>" style="font-family:'Sora',sans-serif;"><?= sanitize($c['value']) ?></p>
              <p class="<?= $tcol ?> text-sm mt-1"><?= sanitize($c['label']) ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- PROGRAM -->
    <section id="program" class="bg-gray-50 py-16 sm:py-24 relative overflow-hidden">
      <div class="absolute bottom-0 left-0 w-64 h-64 bg-royal/5 rounded-full blur-3xl"></div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-reveal">
          <span class="inline-block bg-yellow-100 text-amber-700 font-semibold text-xs px-4 py-1.5 rounded-full mb-4"><?= sanitize(setting_val($settings, 'program_badge', 'PROGRAM UNGGULAN')) ?></span>
          <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900" style="font-family:'Sora',sans-serif;">
            <?= setting_val($settings, 'program_title', 'Program yang <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">Membentuk Masa Depan</span>') ?>
          </h2>
        </div>
        
        <!-- Tabs -->
        <div class="scroll-reveal flex flex-wrap justify-center gap-2 mt-10" id="program-tabs">
          <button onclick="switchTab('akademik')" class="tab-btn tab-active px-5 py-2.5 rounded-full text-sm font-semibold transition-all" data-tab="akademik">🎓 Akademik</button>
          <button onclick="switchTab('ekskul')" class="tab-btn bg-white border border-gray-200 text-gray-600 px-5 py-2.5 rounded-full text-sm font-semibold transition-all hover:border-royal/30" data-tab="ekskul">⚽ Ekstrakurikuler</button>
          <button onclick="switchTab('fasilitas')" class="tab-btn bg-white border border-gray-200 text-gray-600 px-5 py-2.5 rounded-full text-sm font-semibold transition-all hover:border-royal/30" data-tab="fasilitas">🏫 Fasilitas</button>
        </div>
        
        <!-- Tab Content -->
        <div id="tab-content" class="mt-8">
          <!-- Akademik -->
          <div id="tab-akademik" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach($programs_akademik as $p) echo render_program_card($p); ?>
          </div>
          
          <!-- Ekskul -->
          <div id="tab-ekskul" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 hidden">
            <?php foreach($programs_ekskul as $p) echo render_program_card($p); ?>
          </div>
          
          <!-- Fasilitas -->
          <div id="tab-fasilitas" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 hidden">
            <?php foreach($programs_fasilitas as $p) echo render_program_card($p); ?>
          </div>
        </div>
      </div>
    </section>

    <!-- TESTIMONIAL -->
    <section id="testimoni" class="bg-white py-16 sm:py-24 overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-10 scroll-reveal">
          <div>
            <span class="inline-block bg-blue-50 text-royal font-semibold text-xs px-4 py-1.5 rounded-full mb-3"><?= sanitize(setting_val($settings, 'testimonial_badge', 'TESTIMONI')) ?></span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900" style="font-family:'Sora',sans-serif;"><?= sanitize(setting_val($settings, 'testimonial_title', 'Kata Mereka')) ?></h2>
          </div>
          <button onclick="document.getElementById('modal-tambah-testimoni').classList.remove('hidden')" class="bg-royal text-white px-6 py-3 rounded-full font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 hover:-translate-y-0.5 transition-all text-sm flex items-center gap-2 shrink-0">
            <?= svg_icon('plus', 'w-4 h-4') ?> Tambah Testimoni
          </button>
        </div>

        <div class="relative scroll-reveal group">
          <!-- Slider Container -->
          <div id="testimoni-slider" class="flex overflow-x-auto snap-x snap-mandatory gap-6 pb-8 hide-scrollbar scroll-smooth">
            <?php 
            $active_testimonials = array_filter($testimonials, function($t) { return $t['is_active'] == 1; });
            $active_testimonials = array_values($active_testimonials);
            if(empty($active_testimonials)): ?>
            <div class="w-full text-center py-10 text-gray-500">Belum ada testimoni. Jadilah yang pertama!</div>
            <?php else: ?>
            <?php foreach($active_testimonials as $index => $t): 
              if($t['card_style'] === 'blue') {
                $bg = "bg-gradient-to-br from-royal to-blue-700 text-white";
                $ibg = "bg-yellow-400 text-royal";
                $tcol = "text-blue-200";
                $mcol = "text-blue-100";
                $ncol = "text-white";
                $scol = "text-yellow-400";
              } elseif($t['card_style'] === 'gold') {
                $bg = "bg-gradient-to-br from-yellow-400 to-amber-500 text-royal";
                $ibg = "bg-royal text-white";
                $tcol = "text-royal/60";
                $mcol = "text-royal/80";
                $ncol = "text-royal";
                $scol = "text-royal";
              } else {
                $bg = "bg-gray-50 border border-gray-200 text-gray-900";
                $ibg = "bg-royal text-white";
                $tcol = "text-gray-500";
                $mcol = "text-gray-600";
                $ncol = "text-gray-900";
                $scol = "text-yellow-400";
              }
              
              $words = explode(' ', $t['message']);
              $is_long = count($words) > 20;
              $short_msg = $is_long ? implode(' ', array_slice($words, 0, 20)) . '...' : $t['message'];
            ?>
            <div class="snap-center shrink-0 w-[88vw] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] <?= $bg ?> rounded-2xl p-6 card-hover relative overflow-hidden" data-index="<?= $index ?>">
              <div class="absolute top-3 right-4 text-5xl opacity-10 font-serif pointer-events-none">"</div>
              <div class="flex items-start gap-4">
                <?php if (!empty($t['photo_path'])): ?>
                <img src="<?= sanitize($t['photo_path']) ?>" loading="lazy" alt="<?= sanitize($t['name']) ?>" class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover border-2 border-white/50 shadow-md shrink-0">
                <?php else: ?>
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full <?= $ibg ?> flex items-center justify-center font-bold text-lg sm:text-xl shadow-md shrink-0">
                  <?= sanitize($t['initials']) ?>
                </div>
                <?php endif; ?>
                <div class="min-w-0 flex-1">
                  <p class="font-bold text-sm sm:text-base <?= $ncol ?> truncate"><?= sanitize($t['name']) ?></p>
                  <p class="<?= $tcol ?> text-xs truncate"><?= sanitize($t['role']) ?></p>
                  <div class="flex gap-0.5 mt-1 mb-2.5 text-sm <?= $scol ?>">
                    <?php for($i=0; $i<$t['rating']; $i++) echo '★'; ?>
                  </div>
                  <p class="<?= $mcol ?> text-sm leading-relaxed"><?= sanitize($short_msg) ?></p>
                  <?php if($is_long): ?>
                  <div class="hidden" id="full-testi-<?= $index ?>"><?= sanitize($t['message']) ?></div>
                  <div class="hidden" id="name-testi-<?= $index ?>"><?= sanitize($t['name']) ?></div>
                  <div class="hidden" id="role-testi-<?= $index ?>"><?= sanitize($t['role']) ?></div>
                  <div class="hidden" id="initials-testi-<?= $index ?>"><?= sanitize($t['initials']) ?></div>
                  <div class="hidden" id="photo-testi-<?= $index ?>"><?= sanitize($t['photo_path'] ?? '') ?></div>
                  <button onclick="openDetailTestimoni(<?= $index ?>)" class="text-xs font-bold mt-2 hover:underline opacity-85 hover:opacity-100 <?= $ncol ?>">Selengkapnya</button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <?php endforeach; endif; ?>
          </div>
          
          <?php if(!empty($active_testimonials) && count($active_testimonials) > 1): ?>
          <!-- Arrows (Hidden on mobile, visible on hover desktop) -->
          <button onclick="slideTestimoni(-1)" class="absolute top-1/2 -translate-y-1/2 -left-5 w-12 h-12 bg-white rounded-full shadow-[0_4px_20px_rgba(0,0,0,0.1)] text-royal flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hidden sm:flex border border-gray-100 hover:bg-gray-50 hover:scale-105">
            <?= svg_icon('arrow-left', 'w-6 h-6') ?>
          </button>
          <button onclick="slideTestimoni(1)" class="absolute top-1/2 -translate-y-1/2 -right-5 w-12 h-12 bg-white rounded-full shadow-[0_4px_20px_rgba(0,0,0,0.1)] text-royal flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hidden sm:flex border border-gray-100 hover:bg-gray-50 hover:scale-105">
            <?= svg_icon('arrow-right', 'w-6 h-6') ?>
          </button>
          
          <!-- Dots (Fixed 3 dots) -->
          <div class="flex justify-center gap-2 mt-4" id="testimoni-dots">
            <button onclick="goToTestimoniDot(0)" class="w-8 h-2.5 rounded-full bg-royal transition-all testimoni-dot"></button>
            <button onclick="goToTestimoniDot(1)" class="w-2.5 h-2.5 rounded-full bg-gray-200 hover:bg-gray-300 transition-all testimoni-dot"></button>
            <button onclick="goToTestimoniDot(2)" class="w-2.5 h-2.5 rounded-full bg-gray-200 hover:bg-gray-300 transition-all testimoni-dot"></button>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Modal Detail Testimoni -->
    <div id="modal-detail-testimoni" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-[150] flex items-center justify-center hidden opacity-0 transition-opacity duration-300 px-4">
      <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300" id="modal-detail-testimoni-content">
        <div class="p-6 relative">
          <button onclick="closeDetailTestimoni()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-full p-2 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
          <div class="flex items-center gap-4 mb-5">
            <img id="detail-testimoni-photo" src="" alt="" class="w-16 h-16 rounded-full object-cover border-2 border-royal/20 shadow shrink-0 hidden">
            <div id="detail-testimoni-initials" class="w-16 h-16 rounded-full bg-blue-100 text-royal flex items-center justify-center font-bold text-xl shrink-0">
            </div>
            <div>
              <h4 id="detail-testimoni-name" class="font-bold text-gray-900 text-lg"></h4>
              <p id="detail-testimoni-role" class="text-royal text-sm font-medium"></p>
            </div>
          </div>
          <div class="relative">
            <div class="absolute -top-4 -left-2 text-6xl text-gray-100 font-serif leading-none">"</div>
            <p id="detail-testimoni-message" class="text-gray-700 leading-relaxed relative z-10 text-sm md:text-base"></p>
          </div>
        </div>
      </div>
    </div>

    <!-- GALERI -->
    <section id="galeri" class="bg-gray-50 py-16 sm:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-reveal">
          <span class="inline-block bg-yellow-100 text-amber-700 font-semibold text-xs px-4 py-1.5 rounded-full mb-4"><?= sanitize(setting_val($settings, 'gallery_badge', 'GALERI')) ?></span>
          <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900" style="font-family:'Sora',sans-serif;">
            <?= setting_val($settings, 'gallery_title', 'Momen <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">Berharga</span>') ?>
          </h2>
        </div>
        <div class="scroll-reveal grid grid-cols-2 lg:grid-cols-4 gap-4 mt-10">
          <?php foreach($gallery as $g):
            $coverImg = $g['resolved_cover'] ?? ($g['cover_photo'] ?? '');
            $photoCount = (int)($g['photo_count'] ?? 0);
          ?>
          <div class="group relative rounded-2xl overflow-hidden aspect-square bg-gradient-to-br <?= sanitize($g['gradient_from'] ?: 'from-royal') ?> <?= sanitize($g['gradient_to'] ?: 'to-blue-600') ?> card-hover cursor-pointer shadow-sm" onclick="openPublicGalleryPhotos(<?= (int)$g['id'] ?>)">
            <?php if (!empty($coverImg)): ?>
              <img src="<?= sanitize($coverImg) ?>" loading="lazy" alt="<?= sanitize($g['title']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
              <?php if ($photoCount > 0): ?>
              <span class="absolute top-3 right-3 bg-black/50 backdrop-blur-sm text-white text-[11px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1">
                <?= svg_icon('camera', 'w-3.5 h-3.5') ?> <?= $photoCount ?> Foto
              </span>
              <?php endif; ?>
              <div class="absolute bottom-0 left-0 right-0 p-4 text-white text-left">
                <p class="font-bold text-sm sm:text-base leading-snug line-clamp-1"><?= sanitize($g['title']) ?></p>
                <p class="text-white/80 text-xs mt-0.5 line-clamp-1"><?= sanitize($g['subtitle']) ?></p>
              </div>
            <?php else: ?>
              <div class="absolute inset-0 flex flex-col items-center justify-center <?= sanitize($g['text_color'] ?: 'text-white') ?> p-4 text-center">
                <?= svg_icon($g['icon'] ?: 'camera', 'w-10 h-10 mb-2 group-hover:scale-110 transition-transform ' . sanitize($g['icon_color'] ?: 'text-yellow-400')) ?>
                <p class="font-bold text-sm"><?= sanitize($g['title']) ?></p>
                <p class="<?= sanitize($g['subtitle_color'] ?: 'text-blue-200') ?> text-xs mt-1"><?= sanitize($g['subtitle']) ?></p>
              </div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <?php
    $news_list = get_news(3); // Fetch latest 3 news items
    if (!empty($news_list)):
    ?>
    <!-- BERITA & INFO -->
    <section id="berita" class="bg-gray-50 py-16 sm:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16 scroll-reveal">
          <span class="bg-blue-50 text-royal font-semibold text-xs px-4 py-1.5 rounded-full uppercase"><?= sanitize(setting_val($settings, 'news_badge', 'Berita & Info')) ?></span>
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 mt-3 leading-tight" style="font-family:'Sora',sans-serif;">
            <?= setting_val($settings, 'news_title', 'Informasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">Terbaru & Kegiatan</span> Sekolah') ?>
          </h2>
          <p class="text-gray-500 mt-4 text-base sm:text-lg"><?= sanitize(setting_val($settings, 'news_subtitle', 'Ikuti terus perkembangan, prestasi, dan agenda kegiatan seru di sekolah kami.')) ?></p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
          <?php foreach ($news_list as $news): 
            $excerpt = strlen(strip_tags($news['content'])) > 100 ? substr(strip_tags($news['content']), 0, 100) . '...' : strip_tags($news['content']);
            $has_thumb = !empty($news['thumbnail']);
            $thumb = $has_thumb ? sanitize($news['thumbnail']) : '';
          ?>
          <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 flex flex-col h-full hover:shadow-2xl transition-all duration-300 scroll-reveal">
            <!-- Thumbnail with Blue Shadow on Hover -->
            <div class="relative overflow-hidden aspect-[16/10] group bg-gradient-to-br from-royal to-sky flex items-center justify-center">
              <?php if ($has_thumb): ?>
              <img src="<?= $thumb ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500 rounded-t-2xl shadow-lg shadow-blue-500/20 hover:shadow-blue-500/40" alt="<?= sanitize($news['title']) ?>">
              <?php else: ?>
              <div class="text-white/70 flex flex-col items-center gap-2">
                <?= svg_icon('image', 'w-10 h-10') ?>
              </div>
              <?php endif; ?>
              <span class="absolute top-4 left-4 bg-royal/90 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase backdrop-blur-sm">
                <?= sanitize($news['category']) ?>
              </span>
            </div>
            
            <div class="p-6 flex flex-col flex-1">
              <div class="flex items-center gap-3 text-xs text-gray-400 mb-3 font-medium">
                <span class="flex items-center gap-1">
                  <?= svg_icon('calendar', 'w-3.5 h-3.5') ?>
                  <?= date('d M Y', strtotime($news['created_at'])) ?>
                </span>
                <span class="w-1.5 h-1.5 bg-gray-300 rounded-full"></span>
                <span class="flex items-center gap-1">
                  👁️ <?= (int)$news['views'] ?> views
                </span>
              </div>
              <h3 class="text-lg font-bold text-gray-900 hover:text-royal transition-colors mb-2 line-clamp-2" style="font-family:'Sora',sans-serif;">
                <a href="berita.php?slug=<?= sanitize($news['slug']) ?>"><?= sanitize($news['title']) ?></a>
              </h3>
              <p class="text-gray-500 text-sm leading-relaxed mb-4 flex-1 line-clamp-3"><?= sanitize($excerpt) ?></p>
              
              <a href="berita.php?slug=<?= sanitize($news['slug']) ?>" class="inline-flex items-center gap-1.5 text-royal font-bold text-sm hover:gap-2 transition-all group">
                Baca Selengkapnya
                <?= svg_icon('arrow-right', 'w-4 h-4 transition-transform group-hover:translate-x-0.5') ?>
              </a>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="text-center mt-12 scroll-reveal">
          <a href="berita.php" class="inline-flex items-center gap-2 bg-royal hover:bg-blue-800 text-white font-bold text-sm px-7 py-3.5 rounded-full shadow-lg shadow-royal/25 hover:-translate-y-0.5 transition-all">
            Lihat Semua Berita <?= svg_icon('arrow-right', 'w-4 h-4') ?>
          </a>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <!-- CTA -->
    <section class="relative overflow-hidden py-16 sm:py-24">
      <div class="absolute inset-0 hero-bg"></div>
      <div class="blob-shape w-80 h-80" style="top: -10%; right: -5%;"></div>
      <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="scroll-reveal">
          <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-4 py-2 mb-6">
            <?= svg_icon('bell', 'w-4 h-4 text-yellow-400') ?>
            <span class="text-white/90 text-xs sm:text-sm font-medium"><?= sanitize($settings['cta_banner_text'] ?? '') ?></span>
          </div>
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight" style="font-family:'Sora',sans-serif;">
            <?= $settings['cta_title'] ?? '' ?>
          </h2>
          <p class="mt-4 text-blue-100/80 text-base sm:text-lg max-w-2xl mx-auto">
            <?= sanitize($settings['cta_description'] ?? '') ?>
          </p>
          <div class="flex flex-wrap justify-center gap-4 mt-8">
            <?php if ($cta_safe_url): ?>
            <a href="<?= $cta_safe_url ?>" target="_blank" rel="noopener noreferrer" class="btn-primary anim-pulse-glow text-royal font-bold text-base px-8 py-4 rounded-full inline-flex items-center gap-2">
              <?= sanitize($cta_text) ?> <?= svg_icon('arrow-right', 'w-5 h-5') ?>
            </a>
            <?php else: ?>
            <button onclick="document.getElementById('kontak').scrollIntoView({behavior:'smooth'})" class="btn-primary anim-pulse-glow text-royal font-bold text-base px-8 py-4 rounded-full flex items-center gap-2">
              <?= sanitize($cta_text) ?> <?= svg_icon('arrow-right', 'w-5 h-5') ?>
            </button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- KONTAK -->
    <section id="kontak" class="bg-white py-16 sm:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
          <div class="scroll-reveal">
            <span class="inline-block bg-blue-50 text-royal font-semibold text-xs px-4 py-1.5 rounded-full mb-4"><?= sanitize(setting_val($settings, 'contact_badge', 'KONTAK')) ?></span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900" style="font-family:'Sora',sans-serif;"><?= sanitize(setting_val($settings, 'contact_title', 'Hubungi Kami')) ?></h2>
            <p class="text-gray-500 mt-3"><?= sanitize(setting_val($settings, 'contact_subtitle', 'Punya pertanyaan atau butuh bantuan? Jangan ragu untuk menghubungi tim kami.')) ?></p>
            
            <div class="mt-8 space-y-5">
              <?php foreach($contact_info as $ci): 
                $bg = $ci['icon_style'] === 'gold' ? 'bg-gradient-to-br from-yellow-400 to-amber-500' : 'bg-gradient-to-br from-royal to-sky';
                $col = $ci['icon_style'] === 'gold' ? 'text-royal' : 'text-white';
              ?>
              <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl <?= $bg ?> flex items-center justify-center flex-shrink-0">
                  <?= svg_icon($ci['icon'], 'w-5 h-5 ' . $col) ?>
                </div>
                <div>
                  <p class="font-bold text-gray-900 text-sm"><?= sanitize($ci['label']) ?></p>
                  <p class="text-gray-500 text-sm"><?= sanitize($ci['value']) ?></p>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          
          <div class="scroll-reveal">
            <form onsubmit="handleContact(event)" class="bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100">
              <div class="space-y-4">
                <div>
                  <label for="contact-name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                  <input id="contact-name" type="text" placeholder="Masukkan nama Anda" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none transition-all text-sm">
                </div>
                <div>
                  <label for="contact-email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                  <input id="contact-email" type="email" placeholder="email@contoh.com" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none transition-all text-sm">
                </div>
                <div>
                  <label for="contact-wa" class="block text-sm font-semibold text-gray-700 mb-1">No. WhatsApp</label>
                  <input id="contact-wa" type="tel" placeholder="0812xxxxxxxx" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none transition-all text-sm">
                </div>
                <div>
                  <label for="contact-message" class="block text-sm font-semibold text-gray-700 mb-1">Pesan</label>
                  <textarea id="contact-message" rows="4" placeholder="Tulis pesan Anda..." required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none transition-all text-sm resize-none"></textarea>
                </div>
                <button type="submit" id="contact-btn" class="w-full btn-primary text-royal font-bold py-3 rounded-xl text-sm flex items-center justify-center gap-2">
                  Kirim Pesan <?= svg_icon('send', 'w-4 h-4') ?>
                </button>
                <p id="contact-success" class="hidden text-green-600 text-sm text-center font-medium mt-2">✓ Pesan berhasil dikirim!</p>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- GOOGLE MAPS -->
    <?php if (!empty($settings['google_maps_embed'])): ?>
    <section id="lokasi" class="bg-white pb-16 sm:pb-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 scroll-reveal">
        <div class="w-full h-80 sm:h-[450px] rounded-3xl overflow-hidden shadow-2xl border border-gray-100 bg-gray-100 relative map-container">
          <div class="absolute inset-0 flex items-center justify-center text-gray-400 -z-0">Memuat Peta...</div>
          <div class="relative z-10 w-full h-full">
            <?= $settings['google_maps_embed'] ?>
          </div>
          <style>
            .map-container iframe {
              width: 100% !important;
              height: 100% !important;
              border: none !important;
            }
          </style>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
          <div>
            <div class="flex items-center gap-2 mb-4">
              <?php if (!empty($settings['logo'])): ?>
                <img src="<?= sanitize($settings['logo']) ?>" loading="lazy" class="h-10 object-contain" alt="Logo">
              <?php else: ?>
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-yellow-400 to-amber-500 flex items-center justify-center">
                  <?= svg_icon('graduation-cap', 'w-5 h-5 text-royal') ?>
                </div>
              <?php endif; ?>
              <span class="font-bold text-lg" style="font-family:'Sora',sans-serif;"><?= sanitize($short_name) ?></span>
            </div>
            <p class="text-gray-400 text-sm leading-relaxed"><?= sanitize($settings['footer_description'] ?? '') ?></p>
          </div>
          <div>
            <h4 class="font-bold text-sm mb-4">Navigasi</h4>
            <div class="space-y-2">
              <a href="#beranda" class="block text-gray-400 hover:text-yellow-400 transition-colors text-sm">Beranda</a>
              <a href="#tentang" class="block text-gray-400 hover:text-yellow-400 transition-colors text-sm">Tentang</a>
              <a href="#program" class="block text-gray-400 hover:text-yellow-400 transition-colors text-sm">Program</a>
              <a href="#berita" class="block text-gray-400 hover:text-yellow-400 transition-colors text-sm">Berita</a>
              <a href="#kontak" class="block text-gray-400 hover:text-yellow-400 transition-colors text-sm">Kontak</a>
            </div>
          </div>
          <div>
            <h4 class="font-bold text-sm mb-4">Program</h4>
            <div class="space-y-2">
              <?php foreach($footer_programs as $fp): ?>
              <a href="#program" class="block text-gray-400 hover:text-yellow-400 transition-colors text-sm"><?= sanitize($fp['title']) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
          <div>
            <h4 class="font-bold text-sm mb-4">Ikuti Kami</h4>
            <div class="flex gap-3">
              <?php foreach($social_links as $sl): ?>
              <a href="<?= safe_url($sl['url']) ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center hover:bg-yellow-400 hover:text-royal transition-all cursor-pointer">
                <?= svg_icon($sl['icon'], 'w-5 h-5') ?>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center">
          <p class="text-gray-500 text-sm"><?= sanitize($settings['footer_text'] ?? '') ?></p>
        </div>
      </div>
    </footer>
  </div>
  
  <!-- Floating WhatsApp Button -->
  <div class="fixed bottom-6 right-6 z-40 flex flex-col items-end gap-3">
    <a href="<?= safe_url($whatsapp_url) ?>" target="_blank" rel="noopener noreferrer" class="group relative flex items-center gap-3 bg-[#25D366] text-white p-3 sm:px-5 sm:py-3.5 rounded-full shadow-xl shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:-translate-y-1 active:scale-95 transition-all duration-300" aria-label="Chat WhatsApp">
      <!-- Ping effect -->
      <span class="absolute inset-0 rounded-full border-2 border-[#25D366] animate-[ping_2s_cubic-bezier(0,0,0.2,1)_infinite] opacity-50 group-hover:hidden"></span>
      
      <!-- Better WhatsApp SVG Icon -->
      <svg class="w-6 h-6 sm:w-7 sm:h-7 pointer-events-none group-hover:rotate-6 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.012c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
      </svg>
      <span class="hidden sm:block font-bold text-sm tracking-wide" style="font-family:'Sora',sans-serif;"><?= sanitize(setting_val($settings, 'wa_button_text', 'Hubungi Kami')) ?></span>
    </a>
  </div>

  <!-- Premium Swipeable Banner Modal -->
  <div id="banner-modal" class="fixed inset-0 bg-black/95 backdrop-blur-md z-50 flex flex-col items-center justify-center hidden opacity-0 transition-opacity duration-300">
    <button id="banner-modal-close" class="absolute top-6 right-6 text-white hover:text-yellow-400 transition-all cursor-pointer p-2 rounded-full bg-white/10 hover:bg-white/20 z-50">
      <svg class="w-6 h-6 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    
    <!-- Left Arrow -->
    <button id="banner-modal-prev" class="absolute left-6 text-white hover:text-yellow-400 transition-all cursor-pointer p-3 rounded-full bg-white/10 hover:bg-white/20 hidden md:block z-50">
      <svg class="w-6 h-6 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
    </button>
    
    <!-- Image Content Box -->
    <div class="w-full max-w-2xl px-6 relative flex flex-col items-center">
      <div class="relative w-full aspect-square md:max-h-[70vh] rounded-2xl overflow-hidden shadow-2xl border border-white/10 bg-black flex items-center justify-center">
        <img id="banner-modal-img" src="" class="max-w-full max-h-full object-contain select-none pointer-events-none transition-transform duration-300 ease-out" alt="Banner Zoom">
      </div>
      <p id="banner-modal-title" class="text-white text-center font-bold font-heading text-lg mt-4" style="font-family:'Sora',sans-serif;"></p>
    </div>
    
    <!-- Right Arrow -->
    <button id="banner-modal-next" class="absolute right-6 text-white hover:text-yellow-400 transition-all cursor-pointer p-3 rounded-full bg-white/10 hover:bg-white/20 hidden md:block z-50">
      <svg class="w-6 h-6 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
    </button>
    
    <!-- Carousel Dots for Modal -->
    <div id="banner-modal-dots" class="absolute bottom-6 flex gap-2">
      <!-- Dots injected dynamically -->
    </div>
  </div>
  <!-- Modal Tambah Testimoni Publik -->
  <div id="modal-tambah-testimoni" class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm z-50 flex items-center justify-center hidden px-4 py-6 overflow-y-auto">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden animate-[fade-in-up_0.3s_ease-out] my-auto">
      <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <h3 class="font-bold text-gray-900 text-lg font-heading" style="font-family:'Sora',sans-serif;">Kirim Testimoni</h3>
        <button type="button" onclick="document.getElementById('modal-tambah-testimoni').classList.add('hidden')" class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-full transition-all">
          <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
        </button>
      </div>
      <form id="form-testimoni-publik" class="p-6" enctype="multipart/form-data">
        <div class="space-y-4">
          <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-2xl border border-gray-100">
            <div class="w-16 h-16 rounded-full bg-royal/10 text-royal flex items-center justify-center overflow-hidden shrink-0 border-2 border-royal/20">
              <img id="publik-testi-photo-preview" src="" alt="Preview" class="w-full h-full object-cover hidden">
              <span id="publik-testi-photo-placeholder"><?= svg_icon('camera', 'w-6 h-6') ?></span>
            </div>
            <div class="flex-1 min-w-0">
              <label class="block text-sm font-semibold text-gray-700 mb-1">Foto Profil (Opsional)</label>
              <input id="publik-testi-photo" type="file" name="photo" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-royal/10 file:text-royal hover:file:bg-royal/20 cursor-pointer">
              <p class="text-[11px] text-gray-400 mt-1">Foto akan tampil berbentuk lingkaran di samping testimoni Anda (maks 3MB).</p>
            </div>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
            <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none text-sm transition-all">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Status / Angkatan <span class="text-red-500">*</span></label>
            <input type="text" name="role" required placeholder="Contoh: Alumni 2023 atau Orang Tua Siswa" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none text-sm transition-all">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Rating <span class="text-red-500">*</span></label>
            <select name="rating" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none text-sm transition-all text-amber-500 font-bold">
              <option value="5">★★★★★ (Sangat Puas)</option>
              <option value="4">★★★★☆ (Puas)</option>
              <option value="3">★★★☆☆ (Cukup)</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Ulasan / Pesan <span class="text-red-500">*</span></label>
            <textarea name="message" required rows="4" placeholder="Ceritakan pengalaman Anda..." class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none text-sm transition-all resize-none"></textarea>
          </div>
        </div>
        <div id="testimoni-feedback" class="mt-4 hidden p-3 rounded-xl text-sm font-medium text-center"></div>
        <div class="mt-6">
          <button type="submit" id="btn-submit-testimoni" class="w-full bg-royal text-white py-3.5 rounded-xl font-bold hover:bg-blue-800 transition-colors shadow-lg shadow-royal/30 flex items-center justify-center gap-2">
            Kirim Testimoni <?= svg_icon('send', 'w-4 h-4') ?>
          </button>
        </div>
        <p class="text-center text-xs text-gray-400 mt-4">Testimoni akan ditinjau oleh admin sebelum ditampilkan.</p>
      </form>
    </div>
  </div>

  <!-- Modal Galeri Publik -->
  <div id="modal-public-gallery" class="fixed inset-0 bg-gray-900/95 backdrop-blur-md z-[100] flex-col hidden opacity-0 transition-opacity duration-300 flex">
    <div class="flex justify-between items-center p-4 md:p-6 text-white border-b border-white/10 shrink-0">
      <div>
        <h3 id="public-gallery-title" class="font-bold text-lg md:text-2xl font-heading" style="font-family:'Sora',sans-serif;">Galeri</h3>
        <p id="public-gallery-subtitle" class="text-xs md:text-sm text-gray-300"></p>
      </div>
      <button onclick="closePublicGallery()" class="text-white/70 hover:text-white p-2 rounded-full hover:bg-white/10 transition-all">
        <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    
    <div class="flex-1 overflow-y-auto p-4 md:p-8">
      <div id="public-gallery-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 max-w-7xl mx-auto">
        <!-- Load photos via JS -->
      </div>
      <div id="public-gallery-empty" class="hidden text-center text-white/50 py-20">
        <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <p>Belum ada foto untuk momen ini.</p>
      </div>
    </div>
  </div>

  <!-- Modal View Full Photo -->
  <div id="modal-view-photo" class="fixed inset-0 bg-black/95 backdrop-blur-md z-[110] flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
    <button onclick="closeViewPhoto()" class="absolute top-4 right-4 md:top-6 md:right-6 text-white/70 hover:text-white p-2 rounded-full hover:bg-white/10 transition-all z-[120]">
      <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div class="w-full h-full flex flex-col items-center justify-center p-4">
      <img id="view-photo-img" src="" class="max-w-full max-h-[80vh] object-contain rounded-lg shadow-2xl">
      <p id="view-photo-caption" class="text-white mt-4 text-center max-w-2xl font-medium"></p>
    </div>
  </div>

  <script src="assets/js/landing.js"></script>
  <script>
    // Public Gallery Functions
    let isPublicGalleryOpen = false;

    window.openPublicGalleryPhotos = function(galleryId) {
      if(isPublicGalleryOpen) return;
      
      const modal = document.getElementById('modal-public-gallery');
      const grid = document.getElementById('public-gallery-grid');
      const emptyState = document.getElementById('public-gallery-empty');
      const title = document.getElementById('public-gallery-title');
      const subtitle = document.getElementById('public-gallery-subtitle');
      
      grid.innerHTML = '<div class="col-span-full text-center text-white py-10"><div class="inline-block w-8 h-8 border-4 border-white/20 border-t-white rounded-full animate-spin"></div></div>';
      emptyState.classList.add('hidden');
      
      modal.classList.remove('hidden');
      // delay for transition
      setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.classList.add('opacity-100');
        isPublicGalleryOpen = true;
      }, 10);
      
      fetch(`api_public.php?action=get_gallery_photos&id=${galleryId}`)
        .then(response => response.json())
        .then(res => {
          if(res.success && res.data) {
            title.textContent = res.data.gallery.title;
            subtitle.textContent = res.data.gallery.subtitle;
            
            grid.innerHTML = '';
            
            if(res.data.photos && res.data.photos.length > 0) {
              res.data.photos.forEach(photo => {
                const rawPath = photo.photo_path || '';
                const rawCaption = photo.caption || res.data.gallery.title || '';
                const imgPath = sanitizeHTML(rawPath);
                const caption = sanitizeHTML(rawCaption);
                
                const item = document.createElement('div');
                item.className = 'group relative aspect-square rounded-2xl overflow-hidden cursor-pointer bg-white/5 border border-white/10 hover:border-white/30 transition-all';
                item.onclick = () => openViewPhoto(rawPath, rawCaption);
                
                item.innerHTML = `
                  <img src="${imgPath}" alt="${caption}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                  <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                    <p class="text-white text-sm font-medium line-clamp-2">${caption}</p>
                  </div>
                `;
                grid.appendChild(item);
              });
            } else {
              emptyState.classList.remove('hidden');
            }
          } else {
            grid.innerHTML = `<div class="col-span-full text-center text-red-400 py-10">${res.message || 'Gagal memuat galeri.'}</div>`;
          }
        })
        .catch(err => {
          grid.innerHTML = `<div class="col-span-full text-center text-red-400 py-10">Koneksi gagal.</div>`;
        });
    };

    window.closePublicGallery = function() {
      const modal = document.getElementById('modal-public-gallery');
      modal.classList.remove('opacity-100');
      modal.classList.add('opacity-0');
      setTimeout(() => {
        modal.classList.add('hidden');
        isPublicGalleryOpen = false;
      }, 300);
    };

    window.openViewPhoto = function(src, caption) {
      const modal = document.getElementById('modal-view-photo');
      const img = document.getElementById('view-photo-img');
      const cap = document.getElementById('view-photo-caption');
      
      img.src = src;
      cap.textContent = caption;
      
      modal.classList.remove('hidden');
      setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.classList.add('opacity-100');
      }, 10);
    };

    window.closeViewPhoto = function() {
      const modal = document.getElementById('modal-view-photo');
      modal.classList.remove('opacity-100');
      modal.classList.add('opacity-0');
      setTimeout(() => {
        modal.classList.add('hidden');
        document.getElementById('view-photo-img').src = '';
      }, 300);
    };

    function sanitizeHTML(str) {
      const temp = document.createElement('div');
      temp.textContent = str;
      return temp.innerHTML;
    }
  </script>
</body>
</html>