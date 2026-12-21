<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAuth();
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin CMS - <?= sanitize(APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Sora', sans-serif; }
        
        /* Modal transitions */
        .modal-enter { opacity: 0; transform: scale(0.95); }
        .modal-enter-active { opacity: 1; transform: scale(1); transition: all 0.2s ease-out; }
        .modal-exit { opacity: 1; transform: scale(1); }
        .modal-exit-active { opacity: 0; transform: scale(0.95); transition: all 0.2s ease-in; }
    </style>
</head>
<body class="h-full flex overflow-hidden">
    
    <!-- Mobile Sidebar Backdrop -->
    <div id="mobile-sidebar-backdrop" onclick="toggleAdminSidebar(false)" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-30 hidden md:hidden"></div>

    <!-- Sidebar -->
    <div id="admin-sidebar" class="fixed inset-y-0 left-0 md:static w-64 bg-royal text-white flex flex-col transform -translate-x-full md:translate-x-0 transition-transform duration-200 h-full shadow-xl z-40">
        <div class="h-20 flex items-center px-6 border-b border-white/10 bg-black/10">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-gold to-amber flex items-center justify-center mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-royal" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
            </div>
            <span class="text-xl font-bold font-heading text-white tracking-wide">CMS Admin</span>
        </div>
        <div class="flex-1 overflow-y-auto py-4">
            <nav class="space-y-1 px-3" id="sidebar-nav">
                <a href="#dashboard" class="nav-btn bg-white/10 text-gold group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="dashboard">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="#settings" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="settings">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pengaturan Umum
                </a>
                <a href="#stats" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="stats">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Statistik & Marquee
                </a>
                <a href="#about" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="about">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Tentang Kami
                </a>
                <a href="#programs" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="programs">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Program Unggulan
                </a>
                <a href="#testimonials" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="testimonials">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Testimoni
                </a>
                <a href="#gallery" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="gallery">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Galeri
                </a>
                <a href="#news" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="news">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2m2 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Berita & Info
                </a>
                <a href="#banners" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="banners">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Foto Gedung / Hero
                </a>
                <a href="#socials" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="socials">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    Kelola Medsos
                </a>
                <a href="#messages" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="messages">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Pesan Masuk
                </a>
                <div class="pt-3 mt-3 border-t border-white/10">
                    <a href="#account" class="nav-btn text-white/70 hover:bg-white/5 hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors" data-target="account">
                        <svg class="mr-3 flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        Ganti Password
                    </a>
                </div>
            </nav>
        </div>
        <div class="flex-shrink-0 flex bg-black/20 p-4">
            <a href="logout.php" class="flex-shrink-0 w-full group block">
                <div class="flex items-center">
                    <div class="inline-flex h-9 w-9 rounded-lg bg-red-500/10 text-red-400 items-center justify-center group-hover:bg-red-500 group-hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-white">Keluar</p>
                        <p class="text-xs font-medium text-white/50 group-hover:text-white/80">Akhiri sesi</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col w-0 overflow-hidden bg-gray-50/50">
        <div class="relative z-10 flex-shrink-0 flex h-20 bg-white shadow-sm border-b border-gray-100">
            <div class="flex-1 px-4 sm:px-8 flex justify-between items-center">
                <div class="flex-1 flex items-center gap-3">
                    <button type="button" onclick="toggleAdminSidebar()" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100" aria-label="Menu">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-xl sm:text-2xl font-bold font-heading text-gray-900" id="page-title">Dashboard</h1>
                </div>
                <div class="ml-4 flex items-center md:ml-6">
                    <a href="<?= sanitize(APP_URL) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-royal/5 text-royal hover:bg-royal/10 hover:text-royal-800 px-4 py-2 rounded-lg text-sm font-bold transition-colors">
                        Lihat Website 
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none p-8" id="main-content">
            
            <!-- Toast Notification (pointer-events-none when hidden so it NEVER blocks + Tambah buttons!) -->
            <div id="toast" class="fixed top-24 right-8 transform translate-x-12 opacity-0 pointer-events-none transition-all duration-300 z-50 bg-green-50 text-green-800 border border-green-200 px-6 py-4 rounded-xl shadow-lg flex items-center gap-3">
                <div class="bg-green-100 rounded-full p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                </div>
                <span id="toast-message" class="font-medium text-sm">Tersimpan</span>
            </div>

            <!-- View: Dashboard -->
            <div id="view-dashboard" class="view-section space-y-8">
                <!-- Welcome Banner -->
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0f2557] via-royal to-blue-600 text-white p-6 sm:p-8 shadow-xl shadow-royal/20">
                    <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-yellow-400/15 blur-2xl pointer-events-none"></div>
                    <div class="absolute right-20 -bottom-16 w-48 h-48 rounded-full bg-sky/20 blur-2xl pointer-events-none"></div>
                    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <div>
                            <span class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/20 text-yellow-300 text-xs font-bold px-3 py-1 rounded-full mb-3">
                                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span> Panel Manajemen Website
                            </span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold font-heading">Halo, <span id="dash-admin-name"><?= sanitize($_SESSION['admin_name']) ?></span>!</h2>
                            <p class="text-blue-100/90 text-sm mt-1.5 max-w-2xl">Kelola foto gedung hero, program unggulan, galeri, berita, testimoni, dan pengaturan website sekolah dalam satu tempat.</p>
                        </div>
                        <div class="flex flex-wrap gap-2.5 shrink-0">
                            <button type="button" onclick="goToAdminTab('banners')" class="bg-yellow-400 hover:bg-amber-400 text-royal font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl shadow-md transition-all">Foto Gedung Hero</button>
                            <button type="button" onclick="goToAdminTab('news')" class="bg-white/15 hover:bg-white/25 border border-white/25 text-white font-semibold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all">Kelola Berita</button>
                            <button type="button" onclick="goToAdminTab('account')" class="bg-white/15 hover:bg-white/25 border border-white/25 text-white font-semibold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all">Ganti Password</button>
                        </div>
                    </div>
                </div>

                <!-- 6 Stat Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <button type="button" onclick="goToAdminTab('programs')" class="text-left bg-white hover:border-royal/40 rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 transition-all hover:shadow-md group">
                        <div class="w-13 h-13 p-3.5 rounded-2xl bg-blue-50 text-royal group-hover:bg-royal group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Program Unggulan</p>
                            <p class="text-2xl font-extrabold font-heading text-gray-900 mt-0.5" id="dash-prog">-</p>
                        </div>
                    </button>

                    <button type="button" onclick="goToAdminTab('testimonials')" class="text-left bg-white hover:border-amber-400/60 rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between gap-4 transition-all hover:shadow-md group">
                        <div class="flex items-center gap-4">
                            <div class="p-3.5 rounded-2xl bg-amber-50 text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Testimoni</p>
                                <p class="text-2xl font-extrabold font-heading text-gray-900 mt-0.5" id="dash-testi">-</p>
                            </div>
                        </div>
                        <span id="dash-testi-pending-badge" class="hidden px-2.5 py-1 rounded-full bg-yellow-100 text-amber-800 text-xs font-bold">0 Pending</span>
                    </button>

                    <button type="button" onclick="goToAdminTab('news')" class="text-left bg-white hover:border-indigo-400/60 rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 transition-all hover:shadow-md group">
                        <div class="p-3.5 rounded-2xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2m2 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Berita &amp; Info</p>
                            <p class="text-2xl font-extrabold font-heading text-gray-900 mt-0.5" id="dash-news">-</p>
                        </div>
                    </button>

                    <button type="button" onclick="goToAdminTab('gallery')" class="text-left bg-white hover:border-emerald-400/60 rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 transition-all hover:shadow-md group">
                        <div class="p-3.5 rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Album Galeri</p>
                            <p class="text-2xl font-extrabold font-heading text-gray-900 mt-0.5" id="dash-gallery">-</p>
                        </div>
                    </button>

                    <button type="button" onclick="goToAdminTab('banners')" class="text-left bg-white hover:border-purple-400/60 rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 transition-all hover:shadow-md group">
                        <div class="p-3.5 rounded-2xl bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Foto Gedung Hero</p>
                            <p class="text-2xl font-extrabold font-heading text-gray-900 mt-0.5" id="dash-banners">-</p>
                        </div>
                    </button>

                    <button type="button" onclick="goToAdminTab('messages')" class="text-left bg-gradient-to-br from-royal to-sky rounded-2xl shadow-lg shadow-royal/20 p-5 flex items-center gap-4 text-white transition-all hover:shadow-xl">
                        <div class="p-3.5 rounded-2xl bg-white/20 flex items-center justify-center">
                            <svg class="h-6 w-6 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-blue-100 font-semibold uppercase tracking-wide">Pesan Belum Dibaca</p>
                            <p class="text-2xl font-extrabold font-heading text-white mt-0.5" id="dash-msg">-</p>
                        </div>
                    </button>
                </div>

                <!-- Two Column Activity Panels -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Testimoni Menunggu Persetujuan -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold font-heading text-gray-900 text-base">Testimoni Menunggu Persetujuan</h3>
                                <p class="text-xs text-gray-500">Klik Posting untuk langsung menayangkan di website.</p>
                            </div>
                            <button type="button" onclick="goToAdminTab('testimonials')" class="text-xs font-bold text-royal hover:underline">Lihat Semua</button>
                        </div>
                        <div id="dash-pending-testimonials" class="divide-y divide-gray-100 p-2">
                            <p class="text-center text-sm text-gray-400 py-8">Memuat...</p>
                        </div>
                    </div>

                    <!-- Pesan Masuk Terbaru -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold font-heading text-gray-900 text-base">Pesan Masuk Terbaru</h3>
                                <p class="text-xs text-gray-500">Kiriman terbaru dari formulir Hubungi Kami.</p>
                            </div>
                            <button type="button" onclick="goToAdminTab('messages')" class="text-xs font-bold text-royal hover:underline">Lihat Semua</button>
                        </div>
                        <div id="dash-recent-messages" class="divide-y divide-gray-100 p-2">
                            <p class="text-center text-sm text-gray-400 py-8">Memuat...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View: Settings -->
            <div id="view-settings" class="view-section hidden">
                <form id="form-settings" class="space-y-8" enctype="multipart/form-data">
                    <!-- General Settings -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="text-lg font-bold font-heading text-gray-900">Identitas Sekolah & Pengaturan Umum</h3>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Logo Baru (Kosongkan jika tidak diubah)</label>
                                <input type="file" name="logo" accept="image/*" class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-royal/20 outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-royal/10 file:text-royal hover:file:bg-royal/20">
                                <div class="mt-3 bg-gray-50 border border-gray-200 rounded-lg p-2 w-max hidden preview-container" id="logo-preview-container">
                                    <p class="text-xs text-gray-400 mb-1 font-medium">Preview Logo:</p>
                                    <img id="logo-preview" src="" class="h-12 w-auto object-contain hidden" alt="Logo Preview">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Favicon Baru (Ikon Tab Browser)</label>
                                <input type="file" name="favicon" accept="image/x-icon,image/png,image/svg+xml" class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-royal/20 outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-100 file:text-amber-700 hover:file:bg-amber-200">
                                <div class="mt-3 bg-gray-50 border border-gray-200 rounded-lg p-2 w-max hidden preview-container" id="favicon-preview-container">
                                    <p class="text-xs text-gray-400 mb-1 font-medium">Preview Favicon:</p>
                                    <img id="favicon-preview" src="" class="h-10 w-10 object-contain hidden" alt="Favicon Preview">
                                </div>
                            </div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama Sekolah Lengkap</label><input type="text" name="school_name" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama Singkat (Navbar)</label><input type="text" name="school_short_name" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Tagline Beranda</label><textarea name="tagline" rows="2" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></textarea></div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Banner Pengumuman (Atas Judul)</label><input type="text" name="hero_banner_text" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Teks Pembuka Hero (Di Atas Nama Sekolah)</label><input type="text" name="hero_welcome_prefix" placeholder="Selamat Datang di" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol Floating WhatsApp</label><input type="text" name="wa_button_text" placeholder="Hubungi Kami" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Judul Ilustrasi Hero (Saat Tanpa Foto Gedung)</label><input type="text" name="hero_illustration_title" placeholder="Raih Mimpimu" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Subjudul Ilustrasi Hero</label><input type="text" name="hero_illustration_subtitle" placeholder="Bersama Kami" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                        </div>
                    </div>

                    <!-- Judul & Badge Tiap Bagian Landing Page -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-8">
                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="text-lg font-bold font-heading text-gray-900">Judul &amp; Label Bagian Landing Page</h3>
                            <p class="text-xs text-gray-500 mt-1">Ubah teks badge, judul, dan subjudul untuk setiap bagian di halaman depan. Judul mendukung tag <code>&lt;span class="..."&gt;</code> untuk aksen warna.</p>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Badge Program</label><input type="text" name="program_badge" placeholder="PROGRAM UNGGULAN" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Judul Bagian Program</label><input type="text" name="program_title" placeholder="Program yang Membentuk Masa Depan" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm font-mono text-xs focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>

                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Badge Testimoni</label><input type="text" name="testimonial_badge" placeholder="TESTIMONI" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Judul Bagian Testimoni</label><input type="text" name="testimonial_title" placeholder="Kata Mereka" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>

                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Badge Galeri</label><input type="text" name="gallery_badge" placeholder="GALERI" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Judul Bagian Galeri</label><input type="text" name="gallery_title" placeholder="Momen Berharga" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm font-mono text-xs focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>

                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Badge Berita &amp; Info</label><input type="text" name="news_badge" placeholder="Berita & Info" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Judul Bagian Berita</label><input type="text" name="news_title" placeholder="Informasi Terbaru & Kegiatan Sekolah" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm font-mono text-xs focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Subjudul Bagian Berita</label><input type="text" name="news_subtitle" placeholder="Ikuti terus perkembangan, prestasi, dan agenda kegiatan seru di sekolah kami." class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>

                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Badge Kontak</label><input type="text" name="contact_badge" placeholder="KONTAK" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Judul Bagian Kontak</label><input type="text" name="contact_title" placeholder="Hubungi Kami" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Subjudul Bagian Kontak</label><input type="text" name="contact_subtitle" placeholder="Punya pertanyaan atau butuh bantuan? Jangan ragu untuk menghubungi tim kami." class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                        </div>
                    </div>
                    
                    <!-- Call To Action -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-8">
                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="text-lg font-bold font-heading text-gray-900">Bagian Call To Action (Bawah)</h3>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Teks Badge Kecil</label><input type="text" name="cta_banner_text" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol Daftar</label><input type="text" name="cta_button_text" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Link Tujuan Tombol "Daftar Sekarang" (Opsional)</label>
                                <input type="url" name="cta_button_url" placeholder="https://ppdb.sekolahanda.sch.id (Kosongkan agar mengarah ke Formulir Pesan/Kontak)" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none">
                                <p class="text-xs text-gray-400 mt-1">* Jika diisi link pendaftaran, klik tombol "Daftar Sekarang" akan membuka link tersebut. Jika dikosongkan, otomatis menuju bagian Pesan / Kontak.</p>
                            </div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Judul CTA (Gunakan &lt;span class="text-yellow-400"&gt; untuk teks kuning)</label><input type="text" name="cta_title" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm font-mono text-xs focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label><textarea name="cta_description" rows="2" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></textarea></div>
                        </div>
                    </div>

                    <!-- Informasi Kontak -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-8">
                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="text-lg font-bold font-heading text-gray-900">Informasi Kontak (Formulir Hubungi Kami)</h3>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Alamat Sekolah</label><input type="text" name="contact_address" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label><input type="text" name="contact_phone" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="contact_email" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp</label><input type="text" name="contact_whatsapp" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></div>
                        </div>
                    </div>

                    <!-- Peta Lokasi -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-8">
                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="text-lg font-bold font-heading text-gray-900">Peta Lokasi (Google Maps)</h3>
                        </div>
                        <div class="p-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Embed Google Maps (Iframe)</label>
                            <textarea name="google_maps_embed" rows="3" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm font-mono focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none" placeholder='<iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'></textarea>
                            <div class="mt-3 text-xs text-gray-500 bg-blue-50/50 border border-blue-100 p-3 rounded-lg leading-relaxed">
                                <strong>Petunjuk Mendapatkan Kode Embed:</strong>
                                <ol class="list-decimal pl-4 mt-1 space-y-1">
                                    <li>Buka <strong>Google Maps</strong> di browser Anda dan cari lokasi sekolah.</li>
                                    <li>Klik tombol <strong>Bagikan</strong> (Share), lalu pilih tab <strong>Sematkan Peta</strong> (Embed a map).</li>
                                    <li>Klik <strong>Salin HTML</strong> (Copy HTML) dan tempel (paste) kodenya ke dalam kotak di atas.</li>
                                    <li>Kosongkan kotak ini jika tidak ingin menampilkan peta.</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Website -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-8">
                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="text-lg font-bold font-heading text-gray-900">Pengaturan Footer</h3>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat Footer</label>
                                <input type="text" name="footer_description" placeholder="Mencetak generasi unggul sejak 1994." class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Teks Hak Cipta (Copyright)</label>
                                <input type="text" name="footer_text" placeholder="© 2025 SMA Negeri 1 Nusantara. All rights reserved." class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="bg-royal text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 hover:-translate-y-0.5 transition-all">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- View: Stats & Marquee -->
            <div id="view-stats" class="view-section hidden space-y-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold font-heading text-gray-900">Statistik Utama (Hero Counter)</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Angka statistik yang muncul di bagian bawah Hero.</p>
                        </div>
                        <button type="button" onclick="openModal('stat')" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="pointer-events-none">Tambah Statistik</span>
                        </button>
                    </div>
                    <div class="p-6">
                        <ul id="stats-list" class="grid grid-cols-1 md:grid-cols-3 gap-6"></ul>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold font-heading text-gray-900">Teks Berjalan (Marquee)</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Daftar pencapaian &amp; label berjalan di bawah bagian Hero.</p>
                        </div>
                        <button type="button" onclick="openModal('marquee')" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="pointer-events-none">Tambah Marquee</span>
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teks &amp; Icon</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="marquee-list" class="bg-white divide-y divide-gray-200"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- View: Tentang Kami -->
            <div id="view-about" class="view-section hidden space-y-8">
                <!-- Teks Utama Tentang Kami -->
                <form id="form-about-settings" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="text-lg font-bold font-heading text-gray-900">Teks Bagian Tentang Kami</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Ubah label, judul utama, dan paragraf deskripsi profil sekolah.</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Badge Kecil</label>
                                <input type="text" name="about_badge" placeholder="TENTANG KAMI" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Utama (Mendukung &lt;span class="..."&gt;)</label>
                                <input type="text" name="about_title" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm font-mono text-xs focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Tentang Sekolah</label>
                            <textarea name="about_description" rows="3" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none"></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-royal text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all">Simpan Teks Tentang</button>
                        </div>
                    </div>
                </form>

                <!-- Fitur Keunggulan (Sisi Kiri) -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold font-heading text-gray-900">Poin Keunggulan (Sisi Kiri)</h3>
                            <p class="text-xs text-gray-500 mt-0.5">4 poin keunggulan utama seperti Visi Unggul, Inovatif, Berkarakter, Berprestasi.</p>
                        </div>
                        <button type="button" onclick="openModal('about-feature')" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="pointer-events-none">Tambah Poin</span>
                        </button>
                    </div>
                    <div class="p-6">
                        <div id="about-features-list" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                    </div>
                </div>

                <!-- Kartu Info Highlight (Sisi Kanan) -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold font-heading text-gray-900">Kartu Info Highlight (Sisi Kanan)</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Kartu ringkas seperti Akreditasi A+, Rasio Guru-Siswa, Digital Learning, Luas Kampus.</p>
                        </div>
                        <button type="button" onclick="openModal('about-card')" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="pointer-events-none">Tambah Kartu</span>
                        </button>
                    </div>
                    <div class="p-6">
                        <div id="about-cards-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4"></div>
                    </div>
                </div>
            </div>

            <!-- View: Programs -->
            <div id="view-programs" class="view-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                        <h3 class="text-lg font-bold font-heading text-gray-900">Daftar Program Unggulan</h3>
                        <button type="button" onclick="openModal('program')" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="pointer-events-none">Tambah</span>
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="programs-list" class="bg-white divide-y divide-gray-200"></tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- View: Testimonials -->
            <div id="view-testimonials" class="view-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                        <h3 class="text-lg font-bold font-heading text-gray-900">Testimoni Alumni & Orang Tua</h3>
                        <button type="button" onclick="openModal('testimonial')" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="pointer-events-none">Tambah</span>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6" id="testimonials-list"></div>
                </div>
            </div>
            
            <!-- View: Gallery -->
            <div id="view-gallery" class="view-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                        <h3 class="text-lg font-bold font-heading text-gray-900">Galeri Momen</h3>
                        <button type="button" onclick="openModal('gallery')" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="pointer-events-none">Tambah</span>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 p-6" id="gallery-list"></div>
                </div>
            </div>

            <!-- View: Messages -->
            <div id="view-messages" class="view-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                        <h3 class="text-lg font-bold font-heading text-gray-900">Kotak Masuk (Form Kontak)</h3>
                        <button onclick="loadMessages()" class="text-royal hover:bg-royal/10 p-2 rounded-lg transition-colors" title="Refresh">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>
                    <div class="divide-y divide-gray-100" id="messages-list"></div>
                </div>
            </div>
            
            <!-- View: News -->
            <div id="view-news" class="view-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex flex-wrap justify-between items-center gap-3">
                        <div>
                            <h3 class="text-lg font-bold font-heading text-gray-900">Daftar Berita &amp; Info</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Kelola berita, lihat pratinjau halaman berita, dan atur galeri dokumentasi berita.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="../berita.php" target="_blank" rel="noopener noreferrer" class="bg-white border border-gray-200 text-royal hover:bg-blue-50 px-3.5 py-2 rounded-lg text-sm font-bold transition-all inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Halaman Berita
                            </a>
                            <button type="button" onclick="openNewsModal()" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span class="pointer-events-none">Tambah Berita</span>
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Berita</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Views</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="news-list" class="bg-white divide-y divide-gray-200">
                                <tr><td colspan="4" class="px-6 py-6 text-center text-sm text-gray-400">Memuat berita...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- View: Banners -->
            <div id="view-banners" class="view-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex flex-wrap justify-between items-center gap-3">
                        <div>
                            <h3 class="text-lg font-bold font-heading text-gray-900">Foto Gedung Sekolah / Banner Hero (Bagian Atas)</h3>
                            <p class="text-xs text-gray-500 mt-1">Foto di sini tampil sebagai <strong>latar belakang gedung sekolah penuh</strong> di bagian atas halaman depan dengan efek gradasi biru di sisi kiri. Saran ukuran: <strong>Landscape 16:9 (misal 1600×900 px)</strong>. Jika diunggah lebih dari 1 foto, akan berganti otomatis.</p>
                        </div>
                        <button type="button" onclick="openBannerModal()" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2 shrink-0">
                            <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="pointer-events-none">Tambah Foto Gedung</span>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="banners-list-grid">
                            <!-- Banners will be loaded here dynamically via JS -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- View: Socials -->
            <div id="view-socials" class="view-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold font-heading text-gray-900">Kelola Media Sosial & WhatsApp</h3>
                            <p class="text-xs text-gray-500 mt-1">Kelola tautan media sosial dan nomor WhatsApp untuk tombol chat dinamis di pojok kanan bawah websitemu.</p>
                        </div>
                        <button type="button" onclick="openSocialModal()" class="bg-royal text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="pointer-events-none">Tambah Medsos</span>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="socials-list-grid">
                            <!-- Social links will be loaded here dynamically via JS -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- View: Account / Change Password -->
            <div id="view-account" class="view-section hidden">
                <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="text-lg font-bold font-heading text-gray-900">Keamanan Akun &amp; Ganti Password Admin</h3>
                        <p class="text-xs text-gray-500 mt-1">Ganti nama tampilan dan password login panel admin website Anda.</p>
                    </div>
                    <form id="form-change-password" class="p-6 space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                                <input type="text" id="account-username" readonly class="w-full bg-gray-100 border border-gray-200 rounded-lg p-2.5 text-sm text-gray-500 outline-none cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tampilan Admin</label>
                                <input type="text" name="name" id="account-name" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none">
                            </div>
                        </div>
                        <hr class="border-gray-100">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password Lama <span class="text-red-500">*</span></label>
                            <input type="password" name="current_password" required placeholder="Masukkan password saat ini" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru <span class="text-red-500">*</span></label>
                            <input type="password" name="new_password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru <span class="text-red-500">*</span></label>
                            <input type="password" name="confirm_password" required minlength="6" placeholder="Ketik ulang password baru" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none">
                        </div>
                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="bg-royal hover:bg-blue-800 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-lg shadow-royal/25 transition-all">
                                Simpan Password Baru
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <!-- Modals -->
    <div id="modal-overlay" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-40 hidden opacity-0 transition-opacity"></div>

    <!-- Modal Banner Slider -->
    <div id="modal-banner" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg pointer-events-auto transform scale-95 opacity-0 transition-all duration-200" id="modal-banner-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Foto Gedung / Banner Hero</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-banner" class="p-6 space-y-4">
                <input type="hidden" name="id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul / Keterangan Foto (Opsional)</label>
                    <input type="text" name="title" placeholder="Contoh: Gedung Utama SMA Wachid Hasyim 1" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil (Sort Order)</label>
                    <input type="number" name="sort_order" value="0" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Gedung / Hero (Disarankan Landscape 16:9)</label>
                    <input type="file" name="banner_photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-royal/10 file:text-royal hover:file:bg-royal/20 transition-all cursor-pointer">
                    <p class="text-[11px] text-gray-400 mt-1">* Kompresi otomatis aktif (maks 1600px) agar foto gedung tetap tajam dan ringan.</p>
                </div>
                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50 transition-all">Batal</button>
                    <button type="submit" class="bg-royal text-white px-5 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/20 hover:shadow-royal/30 transition-all">Simpan Banner</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Media Sosial -->
    <div id="modal-social" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg pointer-events-auto transform scale-95 opacity-0 transition-all duration-200" id="modal-social-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Media Sosial / WhatsApp</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-social" class="p-6 space-y-4">
                <input type="hidden" name="id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Media Sosial</label>
                    <input type="text" name="name" required placeholder="Contoh: WhatsApp, Facebook, Instagram" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Icon (SVG Feather/Sistem)</label>
                    <select name="icon" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                        <option value="phone">phone (WhatsApp)</option>
                        <option value="facebook">facebook (Facebook)</option>
                        <option value="instagram">instagram (Instagram)</option>
                        <option value="youtube">youtube (YouTube)</option>
                        <option value="twitter">twitter (Twitter)</option>
                        <option value="globe">globe (Website Lain)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">URL Tautan / Nomor WhatsApp</label>
                    <input type="text" name="url" required placeholder="Contoh: https://wa.me/628123456789 atau https://instagram.com/akun" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                    <p class="text-[11px] text-gray-400 mt-1">* Gunakan format tautan lengkap dimulai dengan http:// atau https://</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="sort_order" value="0" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="is_active" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50 transition-all">Batal</button>
                    <button type="submit" class="bg-royal text-white px-5 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/20 hover:shadow-royal/30 transition-all">Simpan Medsos</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Program -->
    <div id="modal-program" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg pointer-events-auto transform scale-95 opacity-0 transition-all duration-200 overflow-y-auto max-h-[90vh]" id="modal-program-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Program Unggulan</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-program" class="p-6 space-y-4" enctype="multipart/form-data">
                <input type="hidden" name="id">
                <input type="hidden" name="existing_photo">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="category" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="akademik">Akademik</option>
                            <option value="ekskul">Ekstrakurikuler</option>
                            <option value="fasilitas">Fasilitas</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                        <input type="text" name="title" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="3" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none"></textarea>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-3.5 space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Foto Kegiatan / Fasilitas (Opsional, 1 Foto)</label>
                    <input type="file" name="photo" id="program-photo-input" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-royal/10 file:text-royal hover:file:bg-royal/20 cursor-pointer">
                    <div id="program-photo-preview-wrap" class="hidden pt-2 flex items-center gap-3">
                        <img id="program-photo-preview" src="" class="h-16 w-24 object-cover rounded-lg border border-gray-200">
                        <label class="inline-flex items-center gap-1.5 text-xs text-red-600 font-medium cursor-pointer">
                            <input type="checkbox" name="remove_photo" value="1" id="program-remove-photo" class="rounded"> Hapus foto ini
                        </label>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Icon SVG</label>
                        <select name="icon" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="">-- Tidak Pakai / Opsional --</option>
                            <optgroup label="Akademik & Belajar">
                                <option value="graduation-cap">Topi Toga (Akademik)</option>
                                <option value="book-open">Buku Terbuka (Belajar)</option>
                                <option value="languages">Bahasa (Languages)</option>
                                <option value="code">Kode (Programming)</option>
                                <option value="microscope">Mikroskop (Lab Biologi/IPA)</option>
                                <option value="flask-conical">Tabung Reaksi (Lab Sains)</option>
                                <option value="lightbulb">Lampu Ide (Kreatif/KIR)</option>
                                <option value="cpu">Prosesor / Robotika (STEM)</option>
                            </optgroup>
                            <optgroup label="Fasilitas">
                                <option value="building">Gedung Sekolah</option>
                                <option value="landmark">Aula / Masjid / Gedung Utama</option>
                                <option value="laptop">Laptop (Komputer)</option>
                                <option value="monitor">Monitor (Lab Komputer)</option>
                                <option value="wifi">WiFi (Internet)</option>
                                <option value="trees">Taman / Green Campus</option>
                                <option value="camera">Studio / Multimedia</option>
                                <option value="video">Audio Visual / Ruang Film</option>
                            </optgroup>
                            <optgroup label="Prestasi & Ekstrakurikuler">
                                <option value="trophy">Piala (Prestasi)</option>
                                <option value="award">Medali (Penghargaan)</option>
                                <option value="target">Target/Panah (Fokus/Olahraga)</option>
                                <option value="music">Nada Musik (Seni/Ekskul)</option>
                                <option value="palette">Palet Seni (Seni Rupa)</option>
                                <option value="tent">Tenda (Pramuka/Outdoor)</option>
                                <option value="compass">Kompas (Pecinta Alam)</option>
                                <option value="activity">Kesehatan / PMR / Olahraga</option>
                                <option value="rocket">Roket (Inovasi)</option>
                            </optgroup>
                            <optgroup label="Umum">
                                <option value="users">Orang/Grup (Komunitas)</option>
                                <option value="globe">Bola Dunia (Global)</option>
                                <option value="star">Bintang (Unggulan)</option>
                                <option value="sparkles">Binar (Kreativitas)</option>
                                <option value="heart">Hati (Peduli)</option>
                                <option value="briefcase">Karier / Kewirausahaan</option>
                                <option value="shield-check">Keamanan / Karakter</option>
                            </optgroup>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Emoji (Ganti Icon)</label>
                        <select name="emoji" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="">-- Tidak Pakai Emoji --</option>
                            <optgroup label="Olahraga & Fisik">
                                <option value="⚽">⚽ Sepak Bola / Futsal</option>
                                <option value="🏀">🏀 Basket</option>
                                <option value="🏸">🏸 Bulu Tangkis</option>
                                <option value="🥋">🥋 Bela Diri (Karate/Silat)</option>
                                <option value="🏃">🏃 Atletik</option>
                            </optgroup>
                            <optgroup label="Seni & Kreativitas">
                                <option value="🎨">🎨 Seni Rupa</option>
                                <option value="🎭">🎭 Teater / Drama</option>
                                <option value="🎵">🎵 Paduan Suara / Musik</option>
                                <option value="🎸">🎸 Musik / Band</option>
                                <option value="💃">💃 Tari Tradisional/Modern</option>
                            </optgroup>
                            <optgroup label="Akademik & Klub">
                                <option value="💻">💻 Komputer / Coding</option>
                                <option value="🔬">🔬 Sains / Biologi / KIR</option>
                                <option value="📚">📚 Membaca / Literasi</option>
                                <option value="🗣️">🗣️ Debat / Bahasa</option>
                                <option value="🌱">🌱 Pecinta Alam</option>
                                <option value="🏕️">🏕️ Pramuka / Kemah</option>
                                <option value="🚑">🚑 PMR / Kesehatan</option>
                            </optgroup>
                            <optgroup label="Lainnya">
                                <option value="🏆">🏆 Juara / Kompetisi</option>
                                <option value="🎓">🎓 Kelulusan</option>
                                <option value="🏫">🏫 Gedung Sekolah</option>
                            </optgroup>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bg Color Class</label>
                        <select name="icon_bg" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="">-- Default (Bening/Abu) --</option>
                            <option value="bg-blue-50">Biru Muda (Soft)</option>
                            <option value="bg-blue-100">Biru (Medium)</option>
                            <option value="bg-royal">Royal Blue (Dark)</option>
                            <option value="bg-yellow-50">Kuning Muda (Soft)</option>
                            <option value="bg-amber-100">Amber (Medium)</option>
                            <option value="bg-green-50">Hijau Muda (Soft)</option>
                            <option value="bg-green-100">Hijau (Medium)</option>
                            <option value="bg-red-50">Merah Muda (Soft)</option>
                            <option value="bg-purple-50">Ungu Muda (Soft)</option>
                            <option value="bg-gray-100">Abu-abu (Soft)</option>
                            <option value="bg-white">Putih Solid</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Icon Color Class</label>
                        <select name="icon_color" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="">-- Default (Sesuai Teks) --</option>
                            <option value="text-royal">Royal Blue (Utama)</option>
                            <option value="text-blue-600">Biru Terang</option>
                            <option value="text-amber-500">Amber / Gold (Aksen)</option>
                            <option value="text-yellow-500">Kuning</option>
                            <option value="text-green-600">Hijau</option>
                            <option value="text-red-600">Merah</option>
                            <option value="text-purple-600">Ungu</option>
                            <option value="text-gray-600">Abu-abu</option>
                            <option value="text-white">Putih</option>
                        </select>
                    </div>
                </div>
                <div class="pt-4 text-right">
                    <button type="submit" class="bg-royal text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Testimonial -->
    <div id="modal-testimonial" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg pointer-events-auto transform scale-95 opacity-0 transition-all duration-200 overflow-y-auto max-h-[90vh]" id="modal-testimonial-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Testimoni</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-testimonial" class="p-6 space-y-4" enctype="multipart/form-data">
                <input type="hidden" name="id">
                <input type="hidden" name="existing_photo">
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-3.5 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-royal/10 text-royal flex items-center justify-center overflow-hidden shrink-0 border-2 border-royal/20">
                        <img id="testi-photo-preview" src="" class="w-full h-full object-cover hidden">
                        <span id="testi-photo-placeholder" class="text-xs font-bold">FOTO</span>
                    </div>
                    <div class="flex-1 min-w-0 space-y-1.5">
                        <label class="block text-sm font-medium text-gray-700">Foto Profil Pemberi Testimoni (Opsional)</label>
                        <input type="file" name="photo" id="testi-photo-input" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-royal/10 file:text-royal hover:file:bg-royal/20 cursor-pointer">
                        <label id="testi-remove-photo-wrap" class="hidden inline-flex items-center gap-1.5 text-xs text-red-600 font-medium cursor-pointer">
                            <input type="checkbox" name="remove_photo" value="1" id="testi-remove-photo" class="rounded"> Hapus foto profil
                        </label>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama</label><input type="text" name="name" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Inisial (Maks 2)</label><input type="text" name="initials" required maxlength="2" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Peran / Status</label><input type="text" name="role" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none"></div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                        <select name="rating" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="5">5 Bintang</option>
                            <option value="4">4 Bintang</option>
                            <option value="3">3 Bintang</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                    <textarea name="message" rows="3" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Style Kartu</label>
                        <select name="card_style" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="white">Putih Bersih (Default)</option>
                            <option value="blue">Royal Blue</option>
                            <option value="gold">Gold</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="is_active" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="1">Aktif (Tampil di Web)</option>
                            <option value="0">Menunggu (Sembunyikan)</option>
                        </select>
                    </div>
                </div>
                <div class="pt-4 text-right">
                    <button type="submit" class="bg-royal text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Gallery -->
    <div id="modal-gallery" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg pointer-events-auto transform scale-95 opacity-0 transition-all duration-200 overflow-y-auto max-h-[90vh]" id="modal-gallery-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Album Galeri</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-gallery" class="p-6 space-y-4" enctype="multipart/form-data">
                <input type="hidden" name="id">
                <input type="hidden" name="existing_cover">
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-3.5 space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Foto Cover Galeri (1 Gambar Utama)</label>
                    <input type="file" name="cover_photo" id="gallery-cover-input" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-royal/10 file:text-royal hover:file:bg-royal/20 cursor-pointer">
                    <p class="text-[11px] text-gray-400">* Anda juga bisa memilih cover langsung dari foto yang sudah diunggah di menu <strong>Kelola Foto</strong>.</p>
                    <div id="gallery-cover-preview-wrap" class="hidden pt-2 flex items-center gap-3">
                        <img id="gallery-cover-preview" src="" class="h-16 w-16 object-cover rounded-lg border border-gray-200">
                        <label class="inline-flex items-center gap-1.5 text-xs text-red-600 font-medium cursor-pointer">
                            <input type="checkbox" name="remove_cover" value="1" id="gallery-remove-cover" class="rounded"> Hapus cover kustom
                        </label>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Judul</label><input type="text" name="title" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Sub Judul</label><input type="text" name="subtitle" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none"></div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Icon Cadangan (Jika Tanpa Foto)</label>
                        <select name="icon" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="camera">Kamera (camera)</option>
                            <option value="image">Gambar (image)</option>
                            <option value="graduation-cap">Wisuda (graduation-cap)</option>
                            <option value="trophy">Prestasi / Piala (trophy)</option>
                            <option value="music">Seni / Musik (music)</option>
                            <option value="tent">Camping / Outbound (tent)</option>
                            <option value="palette">Seni Rupa (palette)</option>
                            <option value="building">Gedung (building)</option>
                            <option value="users">Kegiatan Siswa (users)</option>
                            <option value="star">Momen Spesial (star)</option>
                        </select>
                    </div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label><input type="number" name="sort_order" value="0" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none"></div>
                </div>
                <details class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                    <summary class="text-xs font-semibold text-gray-600 cursor-pointer">Pengaturan Warna Cadangan (Opsional, bila tanpa cover foto)</summary>
                    <div class="grid grid-cols-2 gap-3 mt-3">
                        <div><label class="block text-xs font-medium text-gray-600 mb-1">Icon Color</label><input type="text" name="icon_color" value="text-yellow-400" class="w-full border border-gray-300 rounded-lg p-2 text-xs outline-none"></div>
                        <div><label class="block text-xs font-medium text-gray-600 mb-1">Gradient Dari</label><input type="text" name="gradient_from" value="from-royal" class="w-full border border-gray-300 rounded-lg p-2 text-xs outline-none"></div>
                        <div><label class="block text-xs font-medium text-gray-600 mb-1">Gradient Ke</label><input type="text" name="gradient_to" value="to-blue-600" class="w-full border border-gray-300 rounded-lg p-2 text-xs outline-none"></div>
                        <div><label class="block text-xs font-medium text-gray-600 mb-1">Teks Utama</label><input type="text" name="text_color" value="text-white" class="w-full border border-gray-300 rounded-lg p-2 text-xs outline-none"></div>
                        <div class="col-span-2"><label class="block text-xs font-medium text-gray-600 mb-1">Teks Sub</label><input type="text" name="subtitle_color" value="text-blue-200" class="w-full border border-gray-300 rounded-lg p-2 text-xs outline-none"></div>
                    </div>
                </details>
                <div class="pt-4 text-right">
                    <button type="submit" class="bg-royal text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal News -->
    <div id="modal-news" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl pointer-events-auto transform scale-95 opacity-0 transition-all duration-200 overflow-y-auto max-h-[90vh]" id="modal-news-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Berita & Info</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-news" class="p-6 space-y-4" enctype="multipart/form-data">
                <input type="hidden" name="id">
                <input type="hidden" name="existing_thumbnail">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Berita</label>
                        <input type="text" name="title" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori / Jenis</label>
                        <select name="category" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                            <option value="Berita">Berita Umum</option>
                            <option value="Kegiatan">Kegiatan</option>
                            <option value="Prestasi">Prestasi</option>
                            <option value="Pengumuman">Pengumuman</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Thumbnail Utama</label>
                    <input type="file" name="thumbnail" class="w-full border border-gray-300 rounded-lg p-2 text-sm outline-none">
                    <div id="thumb-preview-container" class="mt-2 hidden">
                        <img id="thumb-preview" class="h-20 w-auto rounded border" src="">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konten / Isi Berita</label>
                    <textarea name="content" rows="6" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none" placeholder="Tulis isi berita di sini..."></textarea>
                </div>
                
                <div class="pt-4 text-right">
                    <button type="submit" class="bg-royal text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all">Simpan Berita</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Manage News Photos -->
    <div id="modal-news-photos" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl pointer-events-auto transform scale-95 opacity-0 transition-all duration-200 overflow-y-auto max-h-[90vh]" id="modal-news-photos-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <div>
                    <h3 class="font-bold font-heading text-gray-900 text-lg">Kelola Galeri Foto Berita</h3>
                    <p class="text-xs text-gray-500 mt-0.5" id="gallery-news-title"></p>
                </div>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            
            <div class="p-6 space-y-6">
                <!-- Drag and Drop Zone -->
                <div id="gallery-drag-drop-zone" class="border-2 border-dashed border-gray-300 hover:border-royal rounded-2xl p-8 flex flex-col items-center justify-center gap-3 bg-gray-50/50 hover:bg-royal/5 transition-all cursor-pointer">
                    <svg class="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <div class="text-center">
                        <p class="text-sm font-bold text-gray-700">Drag & Drop foto di sini, atau <span class="text-royal">klik untuk memilih</span></p>
                        <p class="text-xs text-gray-400 mt-1">Maksimal 10 foto sekaligus. Kompresi otomatis ke maks 500KB.</p>
                    </div>
                    <input type="file" id="gallery-file-input" multiple accept="image/*" class="hidden">
                </div>

                <!-- Gallery Photos List -->
                <div>
                    <h4 class="font-bold text-sm text-gray-800 mb-4 flex items-center gap-2">
                        Foto Saat Ini / Terpilih <span id="gallery-count-badge" class="bg-blue-50 text-royal text-xs px-2.5 py-0.5 rounded-full font-bold">0 / 10</span>
                    </h4>
                    
                    <div id="gallery-photos-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <!-- Dynamic items loaded here -->
                    </div>
                </div>
                
                <div class="pt-4 border-t border-gray-100 flex justify-between items-center">
                    <p class="text-xs text-gray-400">* Keterangan kosong otomatis mengikuti kategori / judul berita.</p>
                    <button id="btn-save-gallery" onclick="saveGalleryPhotos()" class="bg-royal text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                        Simpan Galeri Foto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Manage Gallery Photos -->
    <div id="modal-gallery-photos" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl pointer-events-auto transform scale-95 opacity-0 transition-all duration-200 overflow-y-auto max-h-[90vh]" id="modal-gallery-photos-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <div>
                    <h3 class="font-bold font-heading text-gray-900 text-lg">Kelola Galeri Foto</h3>
                    <p class="text-xs text-gray-500 mt-0.5" id="gallery-manage-title"></p>
                </div>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            
            <div class="p-6 space-y-6">
                <!-- Drag and Drop Zone -->
                <div id="gallery-manage-drag-drop-zone" class="border-2 border-dashed border-gray-300 hover:border-royal rounded-2xl p-8 flex flex-col items-center justify-center gap-3 bg-gray-50/50 hover:bg-royal/5 transition-all cursor-pointer">
                    <svg class="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <div class="text-center">
                        <p class="text-sm font-bold text-gray-700">Drag & Drop foto di sini, atau <span class="text-royal">klik untuk memilih</span></p>
                        <p class="text-xs text-gray-400 mt-1">Maksimal 10 foto sekaligus. Kompresi otomatis ke maks 500KB.</p>
                    </div>
                    <input type="file" id="gallery-manage-file-input" multiple accept="image/*" class="hidden">
                </div>

                <!-- Gallery Photos List -->
                <div>
                    <h4 class="font-bold text-sm text-gray-800 mb-4 flex items-center gap-2">
                        Foto Saat Ini / Terpilih <span id="gallery-manage-count-badge" class="bg-blue-50 text-royal text-xs px-2.5 py-0.5 rounded-full font-bold">0 / 10</span>
                    </h4>
                    
                    <div id="gallery-manage-photos-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <!-- Dynamic items loaded here -->
                    </div>
                </div>
                
                <div class="pt-4 border-t border-gray-100 flex justify-between items-center">
                    <p class="text-xs text-gray-400">* Keterangan kosong otomatis mengikuti judul galeri.</p>
                    <button id="btn-save-manage-gallery" onclick="saveGalleryManagePhotos()" class="bg-royal text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-lg shadow-royal/30 hover:shadow-royal/50 transition-all flex items-center gap-2">
                        Simpan Galeri Foto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Stat -->
    <div id="modal-stat" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md pointer-events-auto transform scale-95 opacity-0 transition-all duration-200" id="modal-stat-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Statistik Utama</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-stat-modal" class="p-6 space-y-4">
                <input type="hidden" name="id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Label Statistik</label>
                    <input type="text" name="stat_label" required placeholder="Contoh: Siswa Aktif" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Angka Target</label>
                        <input type="number" name="stat_value" required placeholder="1200" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                        <input type="number" name="sort_order" value="0" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="bg-royal text-white px-5 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/20">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Marquee -->
    <div id="modal-marquee" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg pointer-events-auto transform scale-95 opacity-0 transition-all duration-200" id="modal-marquee-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Item Marquee</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-marquee" class="p-6 space-y-4">
                <input type="hidden" name="id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Teks Marquee</label>
                    <input type="text" name="text" required placeholder="Contoh: Akreditasi A" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Icon SVG</label>
                        <select name="icon" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                            <option value="award">Medali (award)</option>
                            <option value="trophy">Piala (trophy)</option>
                            <option value="star">Bintang (star)</option>
                            <option value="globe">Globe (globe)</option>
                            <option value="heart">Hati (heart)</option>
                            <option value="laptop">Laptop (laptop)</option>
                            <option value="graduation-cap">Toga (graduation-cap)</option>
                            <option value="book-open">Buku (book-open)</option>
                            <option value="sparkles">Kilau (sparkles)</option>
                            <option value="rocket">Roket (rocket)</option>
                            <option value="shield">Perisai (shield)</option>
                            <option value="check-circle">Centang (check-circle)</option>
                            <option value="target">Target (target)</option>
                            <option value="users">Komunitas (users)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Warna Icon</label>
                        <select name="icon_color" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                            <option value="text-amber-500">Amber / Emas</option>
                            <option value="text-sky">Biru Langit (Sky)</option>
                            <option value="text-royal">Royal Blue</option>
                            <option value="text-red-400">Merah</option>
                            <option value="text-green-500">Hijau</option>
                            <option value="text-purple-500">Ungu</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                        <input type="number" name="sort_order" value="0" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="is_active" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                            <option value="1">Aktif (Tampil)</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="bg-royal text-white px-5 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/20">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal About Feature -->
    <div id="modal-about-feature" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg pointer-events-auto transform scale-95 opacity-0 transition-all duration-200" id="modal-about-feature-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Poin Keunggulan (Tentang Kami)</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-about-feature" class="p-6 space-y-4">
                <input type="hidden" name="id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Poin</label>
                    <input type="text" name="title" required placeholder="Contoh: Visi Unggul" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                    <input type="text" name="description" required placeholder="Contoh: Menjadi sekolah bertaraf internasional" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Icon SVG</label>
                        <select name="icon" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                            <option value="target">Target</option>
                            <option value="sparkles">Sparkles</option>
                            <option value="heart-handshake">Karakter</option>
                            <option value="rocket">Roket</option>
                            <option value="award">Medali</option>
                            <option value="trophy">Piala</option>
                            <option value="star">Bintang</option>
                            <option value="shield">Perisai</option>
                            <option value="book-open">Buku</option>
                            <option value="graduation-cap">Toga</option>
                            <option value="globe">Globe</option>
                            <option value="check-circle">Centang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Style Warna</label>
                        <select name="icon_style" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                            <option value="gold">Emas (Gold)</option>
                            <option value="blue">Biru (Royal)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                        <input type="number" name="sort_order" value="0" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="bg-royal text-white px-5 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/20">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal About Card -->
    <div id="modal-about-card" class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 pointer-events-none">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg pointer-events-auto transform scale-95 opacity-0 transition-all duration-200" id="modal-about-card-content">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <h3 class="font-bold font-heading text-gray-900">Form Kartu Info (Tentang Kami)</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
            </div>
            <form id="form-about-card" class="p-6 space-y-4">
                <input type="hidden" name="id">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nilai / Angka Utama</label>
                        <input type="text" name="value" required placeholder="Contoh: A+, 1:15, 5 Ha" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Label Keterangan</label>
                        <input type="text" name="label" required placeholder="Contoh: Akreditasi" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Icon SVG</label>
                        <select name="icon" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                            <option value="book-open">Buku (book-open)</option>
                            <option value="users">Pengguna (users)</option>
                            <option value="wifi">WiFi (wifi)</option>
                            <option value="map-pin">Lokasi (map-pin)</option>
                            <option value="graduation-cap">Toga (graduation-cap)</option>
                            <option value="trophy">Piala (trophy)</option>
                            <option value="award">Medali (award)</option>
                            <option value="star">Bintang (star)</option>
                            <option value="laptop">Laptop (laptop)</option>
                            <option value="globe">Globe (globe)</option>
                            <option value="trees">Lingkungan (trees)</option>
                            <option value="clock">Waktu (clock)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Style Kartu</label>
                        <select name="card_style" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                            <option value="blue">Royal Blue</option>
                            <option value="gold">Gold / Emas</option>
                            <option value="light">Putih / Abu Terang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                        <input type="number" name="sort_order" value="0" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-royal">
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="bg-royal text-white px-5 py-2 rounded-lg text-sm font-bold shadow-lg shadow-royal/20">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script>
    const APP_URL = '<?= sanitize(APP_URL) ?>';
    const CSRF_TOKEN = '<?= sanitize(getCsrfToken()) ?>';

    $.ajaxSetup({
        headers: { 'X-CSRF-Token': CSRF_TOKEN }
    });

    $(document).ajaxError(function(event, xhr) {
        if (xhr.status === 401) {
            window.location.href = 'login.php';
            return;
        }
        try {
            const res = JSON.parse(xhr.responseText);
            if (res && res.message && typeof window.showToast === 'function') {
                window.showToast(res.message, true);
            }
        } catch (e) {
            if (xhr.status >= 400 && typeof window.showToast === 'function') {
                window.showToast('Terjadi kesalahan permintaan (' + xhr.status + ').', true);
            }
        }
    });

    window.toggleAdminSidebar = function(force) {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('mobile-sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        const shouldOpen = typeof force === 'boolean' ? force : sidebar.classList.contains('-translate-x-full');
        if (shouldOpen) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    };

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
    
    $(document).ready(function() {
        // Navigation Sidebar
        $('.nav-btn').on('click', function(e) {
            e.preventDefault();
            var target = $(this).data('target');
            
            $('.nav-btn').removeClass('bg-white/10 text-gold').addClass('text-white/70 hover:bg-white/5 hover:text-white');
            $(this).removeClass('text-white/70 hover:bg-white/5 hover:text-white').addClass('bg-white/10 text-gold');
            
            $('#page-title').text($(this).text().trim());
            $('.view-section').addClass('hidden');
            $('#view-' + target).removeClass('hidden');
            toggleAdminSidebar(false);

            // Save active tab
            localStorage.setItem('admin_active_tab', target);

            // Load data based on view
            if(target === 'dashboard') loadDashboardStats();
            if(target === 'settings') loadSettings();
            if(target === 'stats') { loadStats(); loadMarquee(); }
            if(target === 'about') { loadAboutSettings(); loadAboutFeatures(); loadAboutCards(); }
            if(target === 'programs') loadPrograms();
            if(target === 'testimonials') loadTestimonials();
            if(target === 'gallery') loadGallery();
            if(target === 'messages') loadMessages();
            if(target === 'news') loadNews();
            if(target === 'banners') loadBanners();
            if(target === 'socials') loadSocials();
            if(target === 'account') loadAdminProfile();
        });

        window.goToAdminTab = function(target) {
            $('.nav-btn[data-target="' + target + '"]').trigger('click');
        };

        $('#modal-overlay').on('click', function() { closeModals(); });


        // ==========================================
        // Helper Functions
        // ==========================================
        var toastTimer = null;
        window.showToast = function(msg, isError = false) {
            var t = $('#toast');
            $('#toast-message').text(msg);
            if(isError) {
                t.removeClass('bg-green-50 text-green-800 border-green-200').addClass('bg-red-50 text-red-800 border-red-200');
                t.find('.bg-green-100').removeClass('bg-green-100').addClass('bg-red-100');
                t.find('svg').removeClass('text-green-600').addClass('text-red-600');
            } else {
                t.removeClass('bg-red-50 text-red-800 border-red-200').addClass('bg-green-50 text-green-800 border-green-200');
                t.find('.bg-red-100').removeClass('bg-red-100').addClass('bg-green-100');
                t.find('svg').removeClass('text-red-600').addClass('text-green-600');
            }
            
            clearTimeout(toastTimer);
            t.removeClass('opacity-0 translate-x-12 pointer-events-none').addClass('opacity-100 translate-x-0');
            toastTimer = setTimeout(function() {
                t.removeClass('opacity-100 translate-x-0').addClass('opacity-0 translate-x-12 pointer-events-none');
            }, 3000);
        };

        window.openModal = function(type, data = null) {
            $('#modal-overlay').removeClass('hidden');
            setTimeout(() => $('#modal-overlay').removeClass('opacity-0').addClass('opacity-100'), 10);
            
            var modal = $('#modal-' + type);
            var content = $('#modal-' + type + '-content');
            modal.removeClass('hidden');
            
            // Reset form if exists
            var form = $('#form-' + type);
            if(form.length === 0) form = modal.find('form');
            if(form.length > 0) {
                form[0].reset();
                form.find('[name="id"]').val('');
                form.find('input[type="hidden"]').not('[name="id"]').val('');
            }

            // Reset previews for photo-enabled modals
            if(type === 'program') {
                $('#program-photo-preview-wrap').addClass('hidden');
                $('#program-photo-preview').attr('src', '');
                $('#program-remove-photo').prop('checked', false);
            }
            if(type === 'testimonial') {
                $('#testi-photo-preview').attr('src', '').addClass('hidden');
                $('#testi-photo-placeholder').removeClass('hidden');
                $('#testi-remove-photo-wrap').addClass('hidden');
                $('#testi-remove-photo').prop('checked', false);
            }
            if(type === 'gallery') {
                $('#gallery-cover-preview-wrap').addClass('hidden');
                $('#gallery-cover-preview').attr('src', '');
                $('#gallery-remove-cover').prop('checked', false);
            }

            // Fill data if edit
            if(data && form.length > 0) {
                for(var key in data) {
                    var el = form.find('[name="'+key+'"]');
                    if(el.length && el.attr('type') !== 'file' && el.attr('type') !== 'checkbox') {
                        el.val(data[key]);
                    }
                }
                if(type === 'program' && data.photo_path) {
                    form.find('[name="existing_photo"]').val(data.photo_path);
                    $('#program-photo-preview').attr('src', '../' + data.photo_path);
                    $('#program-photo-preview-wrap').removeClass('hidden');
                }
                if(type === 'testimonial' && data.photo_path) {
                    form.find('[name="existing_photo"]').val(data.photo_path);
                    $('#testi-photo-preview').attr('src', '../' + data.photo_path).removeClass('hidden');
                    $('#testi-photo-placeholder').addClass('hidden');
                    $('#testi-remove-photo-wrap').removeClass('hidden');
                }
                if(type === 'gallery' && data.cover_photo) {
                    form.find('[name="existing_cover"]').val(data.cover_photo);
                    $('#gallery-cover-preview').attr('src', '../' + data.cover_photo);
                    $('#gallery-cover-preview-wrap').removeClass('hidden');
                }
            }
            
            setTimeout(() => {
                content.removeClass('scale-95 opacity-0').addClass('scale-100 opacity-100');
            }, 10);
        };

        // Live file previews for Program, Testimoni, Gallery modals
        $('#program-photo-input').on('change', function(e) {
            var file = e.target.files[0];
            if(file && file.type.startsWith('image/')) {
                var r = new FileReader();
                r.onload = function(ev) {
                    $('#program-photo-preview').attr('src', ev.target.result);
                    $('#program-photo-preview-wrap').removeClass('hidden');
                    $('#program-remove-photo').prop('checked', false);
                };
                r.readAsDataURL(file);
            }
        });

        $('#testi-photo-input').on('change', function(e) {
            var file = e.target.files[0];
            if(file && file.type.startsWith('image/')) {
                var r = new FileReader();
                r.onload = function(ev) {
                    $('#testi-photo-preview').attr('src', ev.target.result).removeClass('hidden');
                    $('#testi-photo-placeholder').addClass('hidden');
                    $('#testi-remove-photo-wrap').removeClass('hidden');
                    $('#testi-remove-photo').prop('checked', false);
                };
                r.readAsDataURL(file);
            }
        });

        $('#gallery-cover-input').on('change', function(e) {
            var file = e.target.files[0];
            if(file && file.type.startsWith('image/')) {
                var r = new FileReader();
                r.onload = function(ev) {
                    $('#gallery-cover-preview').attr('src', ev.target.result);
                    $('#gallery-cover-preview-wrap').removeClass('hidden');
                    $('#gallery-remove-cover').prop('checked', false);
                };
                r.readAsDataURL(file);
            }
        });

        window.closeModals = function() {
            $('#modal-overlay').removeClass('opacity-100').addClass('opacity-0');
            $('#modal-news-content, #modal-news-photos-content, #modal-testimonial-content, #modal-program-content, #modal-gallery-content, #modal-gallery-photos-content, #modal-banner-content, #modal-social-content, #modal-stat-content, #modal-marquee-content, #modal-about-feature-content, #modal-about-card-content')
                .removeClass('scale-100 opacity-100')
                .addClass('scale-95 opacity-0');
            
            setTimeout(() => {
                $('#modal-overlay').addClass('hidden');
                $('#modal-news, #modal-news-photos, #modal-testimonial, #modal-program, #modal-gallery, #modal-gallery-photos, #modal-banner, #modal-social, #modal-stat, #modal-marquee, #modal-about-feature, #modal-about-card').addClass('hidden');
            }, 200);
        };

        // ==========================================
        // Data Loaders
        // ==========================================
        function loadDashboardStats() {
            $.get('api.php?action=dashboard_stats&t=' + Date.now(), function(res) {
                if(res.success && res.data) {
                    var d = res.data;
                    $('#dash-prog').text(d.total_programs ?? 0);
                    $('#dash-testi').text(d.total_testimonials ?? 0);
                    $('#dash-news').text(d.total_news ?? 0);
                    $('#dash-gallery').text(d.total_gallery ?? 0);
                    $('#dash-banners').text(d.total_banners ?? 0);
                    $('#dash-msg').text(d.unread_messages ?? 0);

                    if ((d.pending_testimonials || 0) > 0) {
                        $('#dash-testi-pending-badge').text(d.pending_testimonials + ' Pending').removeClass('hidden');
                    } else {
                        $('#dash-testi-pending-badge').addClass('hidden');
                    }

                    // Render Pending Testimonials
                    var pList = d.pending_testimonials_list || [];
                    if (pList.length === 0) {
                        $('#dash-pending-testimonials').html('<p class="text-center text-sm text-gray-400 py-8">Semua testimoni sudah ditinjau.</p>');
                    } else {
                        var pHtml = '';
                        pList.forEach(function(item) {
                            var avatar = item.photo_path
                                ? `<img src="../${escapeHtml(item.photo_path)}" class="w-10 h-10 rounded-full object-cover shrink-0 border border-gray-200">`
                                : `<div class="w-10 h-10 rounded-full bg-royal/10 text-royal flex items-center justify-center font-bold text-xs shrink-0">${escapeHtml(item.initials)}</div>`;
                            pHtml += `
                            <div class="p-4 flex items-start gap-3 hover:bg-gray-50 rounded-xl transition-colors">
                                ${avatar}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-bold text-sm text-gray-900 truncate">${escapeHtml(item.name)}</p>
                                        <button type="button" onclick="toggleTestimonialStatus(${parseInt(item.id, 10)}, 1, true)" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold px-3 py-1 rounded-lg shrink-0 transition-colors">Posting</button>
                                    </div>
                                    <p class="text-xs text-gray-400">${escapeHtml(item.role)}</p>
                                    <p class="text-xs text-gray-600 mt-1 line-clamp-2">${escapeHtml(item.message)}</p>
                                </div>
                            </div>`;
                        });
                        $('#dash-pending-testimonials').html(pHtml);
                    }

                    // Render Recent Messages
                    var mList = d.recent_messages || [];
                    if (mList.length === 0) {
                        $('#dash-recent-messages').html('<p class="text-center text-sm text-gray-400 py-8">Belum ada pesan masuk.</p>');
                    } else {
                        var mHtml = '';
                        mList.forEach(function(item) {
                            var unreadDot = item.is_read == 0 ? '<span class="w-2 h-2 rounded-full bg-blue-500 inline-block mr-1.5"></span>' : '';
                            mHtml += `
                            <div class="p-4 hover:bg-gray-50 rounded-xl transition-colors cursor-pointer" onclick="goToAdminTab('messages')">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-bold text-sm text-gray-900 truncate">${unreadDot}${escapeHtml(item.name)}</p>
                                    <span class="text-[11px] text-gray-400 whitespace-nowrap">${escapeHtml(item.created_at)}</span>
                                </div>
                                <p class="text-xs text-gray-400 truncate">${escapeHtml(item.email)}${item.wa ? ' • ' + escapeHtml(item.wa) : ''}</p>
                                <p class="text-xs text-gray-600 mt-1 line-clamp-2">${escapeHtml(item.message)}</p>
                            </div>`;
                        });
                        $('#dash-recent-messages').html(mHtml);
                    }
                }
            });
        }

        function loadAdminProfile() {
            $.get('api.php?action=get_admin_profile&t=' + Date.now(), function(res) {
                if (res.success && res.data) {
                    $('#account-username').val(res.data.username || '');
                    $('#account-name').val(res.data.name || '');
                }
            });
        }

        $('#form-change-password').on('submit', function(e) {
            e.preventDefault();
            var form = this;
            var btn = $(this).find('button[type="submit"]');
            var origText = btn.text();
            var data = {};
            $(this).serializeArray().forEach(function(item) { data[item.name] = item.value; });

            if (data.new_password !== data.confirm_password) {
                showToast('Konfirmasi password baru tidak cocok.', true);
                return;
            }

            btn.text('Menyimpan...').prop('disabled', true);
            $.ajax({
                url: 'api.php?action=change_password',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if (res.success) {
                        showToast(res.message);
                        $('#dash-admin-name').text(data.name || $('#dash-admin-name').text());
                        form.reset();
                        loadAdminProfile();
                    } else {
                        showToast(res.message || 'Gagal mengganti password.', true);
                    }
                },
                complete: function() { btn.text(origText).prop('disabled', false); }
            });
        });

        const DEFAULT_SETTINGS = {
            hero_welcome_prefix: 'Selamat Datang di',
            hero_illustration_title: 'Raih Mimpimu',
            hero_illustration_subtitle: 'Bersama Kami',
            wa_button_text: 'Hubungi Kami',
            about_badge: 'TENTANG KAMI',
            about_title: 'Lebih dari <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">30 Tahun</span> Mencetak Generasi Terbaik',
            program_badge: 'PROGRAM UNGGULAN',
            program_title: 'Program yang <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">Membentuk Masa Depan</span>',
            testimonial_badge: 'TESTIMONI',
            testimonial_title: 'Kata Mereka',
            gallery_badge: 'GALERI',
            gallery_title: 'Momen <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">Berharga</span>',
            news_badge: 'Berita & Info',
            news_title: 'Informasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">Terbaru & Kegiatan</span> Sekolah',
            news_subtitle: 'Ikuti terus perkembangan, prestasi, dan agenda kegiatan seru di sekolah kami.',
            contact_badge: 'KONTAK',
            contact_title: 'Hubungi Kami',
            contact_subtitle: 'Punya pertanyaan atau butuh bantuan? Jangan ragu untuk menghubungi tim kami.',
            contact_address: 'Jl. Pendidikan No. 1, Kota Nusantara',
            contact_phone: '(021) 1234-5678',
            contact_email: 'info@smanusantara.sch.id',
            contact_whatsapp: '0812-3456-7890',
            footer_description: 'Mencetak generasi unggul sejak 1994.',
            footer_text: '© 2025 SMA Negeri 1 Nusantara. All rights reserved.'
        };

        function loadSettings() {
            $.get('api.php?action=get_settings&t=' + Date.now(), function(res) {
                if(res.success) {
                    var loadedMap = {};
                    res.data.forEach(function(item) {
                        loadedMap[item.setting_key] = item.setting_value;
                        var input = $('#form-settings [name="'+item.setting_key+'"]');
                        if (input.length && input.attr('type') !== 'file') {
                            input.val(item.setting_value);
                        }
                        
                        // Tampilkan preview untuk Logo dan Favicon jika nilainya tidak kosong
                        if (item.setting_key === 'logo' && item.setting_value) {
                            $('#logo-preview').attr('src', APP_URL + '/' + item.setting_value).removeClass('hidden');
                            $('#logo-preview-container').removeClass('hidden');
                        }
                        if (item.setting_key === 'favicon' && item.setting_value) {
                            $('#favicon-preview').attr('src', APP_URL + '/' + item.setting_value).removeClass('hidden');
                            $('#favicon-preview-container').removeClass('hidden');
                        }
                    });
                    // Isi nilai default untuk key yang belum tersimpan di DB agar mudah langsung diedit
                    Object.keys(DEFAULT_SETTINGS).forEach(function(key) {
                        var input = $('#form-settings [name="'+key+'"]');
                        if (input.length && input.attr('type') !== 'file' && (loadedMap[key] === undefined || loadedMap[key] === '')) {
                            input.val(DEFAULT_SETTINGS[key]);
                        }
                    });
                }
            });
        }

        // Live preview saat pengguna memilih file gambar baru
        $('#form-settings input[type="file"]').on('change', function(e) {
            var file = e.target.files[0];
            var name = $(this).attr('name');
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#' + name + '-preview').attr('src', e.target.result).removeClass('hidden');
                    $('#' + name + '-preview-container').removeClass('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        function loadStats() {
            $.get('api.php?action=get_stats&t=' + Date.now(), function(res) {
                if(res.success) {
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<p class="col-span-3 text-center text-sm text-gray-500 py-4">Belum ada statistik.</p>';
                    } else {
                        res.data.forEach(function(item) {
                            html += `
                            <form class="form-stat bg-gray-50 border border-gray-100 rounded-xl p-4 flex flex-col gap-3 relative">
                                <input type="hidden" name="id" value="${item.id}">
                                <input type="hidden" name="sort_order" value="${item.sort_order ?? 0}">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Label (Contoh: Siswa Aktif)</label>
                                    <input type="text" name="stat_label" value="${escapeHtml(item.stat_label)}" required class="w-full border border-gray-300 rounded-lg p-2 text-sm font-medium outline-none focus:border-royal">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Angka</label>
                                    <input type="number" name="stat_value" value="${item.stat_value}" required class="w-full border border-gray-300 rounded-lg p-2 text-sm font-bold font-heading text-amber-600 outline-none focus:border-royal">
                                </div>
                                <div class="mt-2 flex gap-2">
                                    <button type="submit" class="flex-1 bg-white border border-gray-200 text-gray-700 hover:bg-gray-100 hover:text-royal px-3 py-2 rounded-lg text-sm font-bold transition-all shadow-sm">Simpan</button>
                                    <button type="button" onclick="deleteData('stat', ${item.id})" class="bg-red-50 text-red-600 hover:bg-red-100 px-3 py-2 rounded-lg text-sm font-bold transition-all">Hapus</button>
                                </div>
                            </form>`;
                        });
                    }
                    $('#stats-list').html(html);
                }
            });
        }

        window.marqueeData = [];
        function loadMarquee() {
            $('#marquee-list').html('<tr><td colspan="4" class="text-center py-4 text-gray-500 text-sm">Memuat...</td></tr>');
            $.get('api.php?action=get_marquee&t=' + Date.now(), function(res) {
                if(res.success) {
                    marqueeData = res.data;
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<tr><td colspan="4" class="text-center py-4 text-gray-500 text-sm">Belum ada item marquee.</td></tr>';
                    } else {
                        res.data.forEach(function(item, index) {
                            var badge = item.is_active == 1
                                ? '<span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Aktif</span>'
                                : '<span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Nonaktif</span>';
                            html += `
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-gray-900">${escapeHtml(item.text)}</div>
                                    <div class="text-xs text-gray-500">Icon: <span class="font-mono">${escapeHtml(item.icon)}</span> (${escapeHtml(item.icon_color)})</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.sort_order}</td>
                                <td class="px-6 py-4 whitespace-nowrap">${badge}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button onclick="editMarquee(${index})" class="text-royal hover:text-blue-900 bg-blue-50 px-3 py-1 rounded-md mr-2">Edit</button>
                                    <button onclick="deleteData('marquee', ${item.id})" class="text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded-md">Hapus</button>
                                </td>
                            </tr>`;
                        });
                    }
                    $('#marquee-list').html(html);
                }
            });
        }
        window.editMarquee = function(index) { openModal('marquee', marqueeData[index]); };

        function loadAboutSettings() {
            $.get('api.php?action=get_settings&t=' + Date.now(), function(res) {
                if(res.success) {
                    var loadedMap = {};
                    res.data.forEach(function(item) {
                        loadedMap[item.setting_key] = item.setting_value;
                        var input = $('#form-about-settings [name="'+item.setting_key+'"]');
                        if (input.length) {
                            input.val(item.setting_value);
                        }
                    });
                    ['about_badge', 'about_title'].forEach(function(key) {
                        var input = $('#form-about-settings [name="'+key+'"]');
                        if (input.length && (loadedMap[key] === undefined || loadedMap[key] === '')) {
                            input.val(DEFAULT_SETTINGS[key]);
                        }
                    });
                }
            });
        }

        window.aboutFeaturesData = [];
        function loadAboutFeatures() {
            $('#about-features-list').html('<p class="col-span-2 text-center text-gray-500 text-sm py-4">Memuat...</p>');
            $.get('api.php?action=get_about_features&t=' + Date.now(), function(res) {
                if(res.success) {
                    aboutFeaturesData = res.data;
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<p class="col-span-2 text-center text-gray-500 text-sm py-4">Belum ada poin keunggulan.</p>';
                    } else {
                        res.data.forEach(function(item, index) {
                            var badgeCls = item.icon_style === 'gold' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-royal';
                            html += `
                            <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 flex items-start justify-between gap-4 hover:border-royal/40 transition-colors">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-bold font-mono ${badgeCls}">${escapeHtml(item.icon)}</span>
                                        <span class="text-xs text-gray-400">Urutan: ${item.sort_order}</span>
                                    </div>
                                    <h4 class="font-bold text-gray-900 text-sm">${escapeHtml(item.title)}</h4>
                                    <p class="text-xs text-gray-500">${escapeHtml(item.description)}</p>
                                </div>
                                <div class="flex gap-1.5 shrink-0">
                                    <button onclick="editAboutFeature(${index})" class="bg-white border border-gray-200 hover:border-royal text-royal px-2.5 py-1 rounded-lg text-xs font-bold">Edit</button>
                                    <button onclick="deleteData('about_feature', ${item.id})" class="bg-red-50 hover:bg-red-100 text-red-600 px-2.5 py-1 rounded-lg text-xs font-bold">Hapus</button>
                                </div>
                            </div>`;
                        });
                    }
                    $('#about-features-list').html(html);
                }
            });
        }
        window.editAboutFeature = function(index) { openModal('about-feature', aboutFeaturesData[index]); };

        window.aboutCardsData = [];
        function loadAboutCards() {
            $('#about-cards-list').html('<p class="col-span-4 text-center text-gray-500 text-sm py-4">Memuat...</p>');
            $.get('api.php?action=get_about_cards&t=' + Date.now(), function(res) {
                if(res.success) {
                    aboutCardsData = res.data;
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<p class="col-span-4 text-center text-gray-500 text-sm py-4">Belum ada kartu info.</p>';
                    } else {
                        res.data.forEach(function(item, index) {
                            var styleCls = item.card_style === 'blue' ? 'bg-royal text-white' : (item.card_style === 'gold' ? 'bg-amber-400 text-royal' : 'bg-gray-50 border border-gray-200 text-gray-900');
                            html += `
                            <div class="${styleCls} rounded-xl p-4 flex flex-col justify-between gap-3 relative shadow-sm">
                                <div>
                                    <div class="flex items-center justify-between text-xs opacity-75 mb-2">
                                        <span class="font-mono">${escapeHtml(item.icon)}</span>
                                        <span>#${item.sort_order}</span>
                                    </div>
                                    <p class="text-2xl font-bold font-heading">${escapeHtml(item.value)}</p>
                                    <p class="text-xs opacity-80 mt-0.5">${escapeHtml(item.label)}</p>
                                </div>
                                <div class="flex gap-2 pt-2 border-t border-black/10">
                                    <button onclick="editAboutCard(${index})" class="flex-1 bg-white/90 text-royal hover:bg-white py-1.5 rounded-lg text-xs font-bold shadow-sm">Edit</button>
                                    <button onclick="deleteData('about_card', ${item.id})" class="bg-red-500 text-white hover:bg-red-600 px-2.5 py-1.5 rounded-lg text-xs font-bold shadow-sm">Hapus</button>
                                </div>
                            </div>`;
                        });
                    }
                    $('#about-cards-list').html(html);
                }
            });
        }
        window.editAboutCard = function(index) { openModal('about-card', aboutCardsData[index]); };

        window.programsData = [];
        function loadPrograms() {
            $('#programs-list').html('<tr><td colspan="3" class="text-center py-4 text-gray-500">Loading...</td></tr>');
            $.get('api.php?action=get_programs', function(res) {
                if(res.success) {
                    programsData = res.data;
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<tr><td colspan="3" class="text-center py-4 text-gray-500 text-sm">Belum ada program.</td></tr>';
                    } else {
                        res.data.forEach(function(item, index) {
                            var iconHtml = item.photo_path
                                ? `<img src="../${escapeHtml(item.photo_path)}" class="h-12 w-16 object-cover rounded-lg border border-gray-200">`
                                : `<div class="flex-shrink-0 h-10 w-10 flex items-center justify-center rounded-lg ${escapeHtml(item.icon_bg || 'bg-gray-100')}">${item.emoji ? `<span class="text-xl">${escapeHtml(item.emoji)}</span>` : `<span class="text-xs text-gray-400">SVG</span>`}</div>`;
                            html += `
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">${iconHtml}</div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-gray-900">${escapeHtml(item.title)}</div>
                                            <div class="text-xs text-gray-500 truncate w-48 lg:w-64" title="${escapeHtml(item.description)}">${escapeHtml(item.description)}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 uppercase">${escapeHtml(item.category)}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button onclick="editProgram(${index})" class="text-royal hover:text-blue-900 bg-blue-50 px-3 py-1 rounded-md mr-2">Edit</button>
                                    <button onclick="deleteData('program', ${parseInt(item.id, 10)})" class="text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded-md">Hapus</button>
                                </td>
                            </tr>`;
                        });
                    }
                    $('#programs-list').html(html);
                }
            });
        }

        window.editProgram = function(index) {
            openModal('program', programsData[index]);
        };

        // Load Messages
        function loadMessages() {
            $('#messages-list').html('<div class="p-6 text-center text-gray-500">Loading...</div>');
            $.get('api.php?action=get_messages', function(res) {
                if(res.success) {
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<div class="p-8 text-center text-gray-500">Tidak ada pesan masuk.</div>';
                    } else {
                        res.data.forEach(function(item) {
                            var bgClass = item.is_read == 0 ? 'bg-blue-50/50' : 'bg-white';
                            var dot = item.is_read == 0 ? '<span class="w-2.5 h-2.5 bg-blue-500 rounded-full mt-1.5 flex-shrink-0"></span>' : '<span class="w-2.5 h-2.5 rounded-full mt-1.5 flex-shrink-0 bg-transparent"></span>';
                            var waDigits = item.wa ? String(item.wa).replace(/\D/g, '') : '';
                            
                            html += `
                            <div class="p-6 flex gap-4 ${bgClass} hover:bg-gray-50 transition-colors group">
                                ${dot}
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-1">
                                        <h4 class="font-bold text-gray-900 text-sm">${escapeHtml(item.name)} <span class="text-xs font-normal text-gray-500 ml-2">&lt;${escapeHtml(item.email)}&gt;${item.wa ? ' | WA: ' + escapeHtml(item.wa) : ''}</span></h4>
                                        <span class="text-xs text-gray-400 whitespace-nowrap">${escapeHtml(item.created_at)}</span>
                                    </div>
                                    <p class="text-sm text-gray-700 whitespace-pre-wrap">${escapeHtml(item.message)}</p>
                                    <div class="mt-3 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity flex-wrap">
                                        ${item.is_read == 0 ? `<button onclick="markRead(${parseInt(item.id, 10)})" class="text-xs text-royal bg-blue-50 px-2 py-1 rounded hover:bg-blue-100 font-medium">Tandai Dibaca</button>` : ''}
                                        <a href="mailto:${encodeURIComponent(item.email || '')}" class="text-xs text-gray-600 bg-gray-100 px-2 py-1 rounded hover:bg-gray-200 font-medium">Balas via Email</a>
                                        ${waDigits
                                            ? `<a href="https://wa.me/${waDigits}" target="_blank" rel="noopener noreferrer" class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded hover:bg-green-100 font-medium">Balas via WA</a>`
                                            : `<button onclick="alert('Nomor WA tidak dilampirkan oleh pengirim.')" class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded hover:bg-green-100 font-medium">Balas via WA</button>`
                                        }
                                        <button onclick="deleteData('message', ${parseInt(item.id, 10)})" class="text-xs text-red-600 bg-red-50 px-2 py-1 rounded hover:bg-red-100 font-medium ml-auto">Hapus</button>
                                    </div>
                                </div>
                            </div>`;
                        });
                    }
                    $('#messages-list').html(html);
                    loadDashboardStats(); // update counter
                }
            });
        }

        // Load Testimonials
        window.testimonialsData = [];
        function loadTestimonials() {
            $('#testimonials-list').html('<div class="col-span-3 text-center py-4 text-gray-500">Loading...</div>');
            $.get('api.php?action=get_testimonials&t=' + Date.now(), function(res) {
                if(res.success) {
                    testimonialsData = res.data;
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<div class="col-span-3 text-center py-4 text-gray-500 text-sm">Belum ada testimoni.</div>';
                    } else {
                        res.data.forEach(function(item, index) {
                            var styleClass = item.card_style === 'blue' ? 'bg-royal text-white' : (item.card_style === 'gold' ? 'bg-amber-400 text-royal' : 'bg-gray-50 border border-gray-200');
                            var itemId = parseInt(item.id, 10);
                            var actionBtn = item.is_active == 1
                                ? `<button onclick="toggleTestimonialStatus(${itemId}, 0)" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm transition-colors">Sembunyikan</button>`
                                : `<button onclick="toggleTestimonialStatus(${itemId}, 1)" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm transition-colors">Posting</button>`;
                            var avatarHtml = item.photo_path
                                ? `<img src="../${escapeHtml(item.photo_path)}" class="w-12 h-12 rounded-full object-cover border-2 border-white/50 shadow shrink-0">`
                                : `<div class="w-12 h-12 rounded-full bg-black/10 flex items-center justify-center font-bold text-sm shrink-0">${escapeHtml(item.initials)}</div>`;
                            html += `
                            <div class="rounded-xl p-6 relative ${styleClass} mt-4 flex flex-col justify-between gap-4">
                                ${item.is_active == 1 ? '<span class="absolute -top-3 left-4 bg-green-500 text-white text-[10px] px-2.5 py-0.5 rounded-full font-bold shadow">Aktif</span>' : '<span class="absolute -top-3 left-4 bg-yellow-500 text-white text-[10px] px-2.5 py-0.5 rounded-full font-bold shadow">Menunggu Persetujuan</span>'}
                                <div class="flex items-start gap-3.5">
                                    ${avatarHtml}
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-sm leading-tight truncate">${escapeHtml(item.name)}</div>
                                        <div class="text-xs opacity-80 truncate mb-2">${escapeHtml(item.role)}</div>
                                        <p class="text-sm opacity-90 leading-relaxed line-clamp-3">${escapeHtml(item.message)}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 pt-3 border-t border-black/10">
                                    ${actionBtn}
                                    <button onclick="editTestimonial(${index})" class="bg-white/95 text-royal hover:bg-white border border-gray-200/80 px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm transition-colors">Edit</button>
                                    <button onclick="deleteData('testimonial', ${itemId})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm transition-colors">Hapus</button>
                                </div>
                            </div>`;
                        });
                    }
                    $('#testimonials-list').html(html);
                }
            });
        }

        window.toggleTestimonialStatus = function(id, isActive, fromDashboard = false) {
            $.ajax({
                url: 'api.php?action=toggle_testimonial_status',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ id: id, is_active: isActive }),
                success: function(res) {
                    if(res.success) {
                        showToast(res.message);
                        if (fromDashboard) loadDashboardStats();
                        else loadTestimonials();
                    } else {
                        showToast(res.message || 'Gagal memperbarui status.', true);
                    }
                }
            });
        };

        window.editTestimonial = function(index) { openModal('testimonial', testimonialsData[index]); };

        // Load Gallery
        window.galleryData = [];
        function loadGallery() {
            $('#gallery-list').html('<div class="col-span-4 text-center py-4 text-gray-500">Loading...</div>');
            $.get('api.php?action=get_gallery&t=' + Date.now(), function(res) {
                if(res.success) {
                    galleryData = res.data;
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<div class="col-span-4 text-center py-4 text-gray-500 text-sm">Belum ada galeri.</div>';
                    } else {
                        res.data.forEach(function(item, index) {
                            var cover = item.resolved_cover || item.cover_photo || '';
                            var photoCount = parseInt(item.photo_count, 10) || 0;
                            var coverHtml = cover
                                ? `<img src="../${escapeHtml(cover)}" class="absolute inset-0 w-full h-full object-cover">
                                   <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent"></div>
                                   <span class="absolute top-2.5 right-2.5 bg-black/55 text-white text-[10px] font-bold px-2 py-0.5 rounded-full z-0">${photoCount} Foto</span>
                                   <div class="absolute bottom-3 left-3 right-3 text-white text-left z-0 pointer-events-none">
                                     <p class="text-sm font-bold line-clamp-1">${escapeHtml(item.title)}</p>
                                     <p class="text-xs text-white/80 line-clamp-1">${escapeHtml(item.subtitle)}</p>
                                   </div>`
                                : `<div class="${escapeHtml(item.text_color || 'text-white')} font-bold text-center z-0 pointer-events-none">
                                     <div class="mb-2 text-xs uppercase tracking-wider opacity-75">Tanpa Cover (${photoCount} Foto)</div>
                                     <p class="text-sm">${escapeHtml(item.title)}</p>
                                     <p class="text-xs ${escapeHtml(item.subtitle_color || 'text-blue-200')}">${escapeHtml(item.subtitle)}</p>
                                   </div>`;
                            html += `
                            <div class="aspect-square rounded-xl bg-gradient-to-br ${escapeHtml(item.gradient_from || 'from-royal')} ${escapeHtml(item.gradient_to || 'to-blue-600')} p-4 flex flex-col items-center justify-center relative group overflow-hidden shadow-sm">
                                ${coverHtml}
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-wrap items-center justify-center gap-2 z-10 backdrop-blur-sm p-3">
                                    <button onclick="manageGalleryPhotos(${parseInt(item.id, 10)})" class="bg-white text-royal hover:bg-blue-50 px-3 py-1.5 rounded-lg text-xs font-bold shadow w-full text-center">Kelola Foto</button>
                                    <button onclick="editGallery(${index})" class="bg-yellow-400 text-royal hover:bg-amber-400 px-3 py-1.5 rounded-lg text-xs font-bold shadow">Edit &amp; Cover</button>
                                    <button onclick="deleteData('gallery', ${parseInt(item.id, 10)})" class="bg-red-500 text-white hover:bg-red-600 px-3 py-1.5 rounded-lg text-xs font-bold shadow">Hapus</button>
                                </div>
                            </div>`;
                        });
                    }
                    $('#gallery-list').html(html);
                }
            });
        }

        window.editGallery = function(index) { openModal('gallery', galleryData[index]); };

        // Manage Gallery Photos JS
        var activeGalleryIdForPhotos = null;
        var activeGalleryItemForPhotos = null;
        var manageGalleryFiles = []; // Array of { file, src, photo_path, caption, id }

        window.manageGalleryPhotos = function(galleryId) {
            activeGalleryIdForPhotos = galleryId;
            manageGalleryFiles = [];
            
            $.get('api.php?action=get_gallery_detail&id=' + galleryId + '&t=' + Date.now(), function(res) {
                if(res.success && res.data && res.data.gallery) {
                    activeGalleryItemForPhotos = res.data.gallery;
                    $('#gallery-manage-title').text(res.data.gallery.title + " (" + res.data.gallery.subtitle + ")");
                    
                    if(res.data.photos && res.data.photos.length > 0) {
                        res.data.photos.forEach(function(p) {
                            manageGalleryFiles.push({
                                id: p.id,
                                photo_path: p.photo_path,
                                src: '../' + p.photo_path,
                                caption: p.caption || ''
                            });
                        });
                    }
                    renderManageGalleryPhotosGrid();
                    openModal('gallery-photos');
                } else {
                    showToast("Gagal mengambil data detail galeri.", true);
                }
            }).fail(function() {
                showToast("Koneksi gagal saat mengambil detail galeri.", true);
            });
        };

        window.setGalleryCover = function(photoId) {
            $.ajax({
                url: 'api.php?action=set_gallery_cover',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ gallery_id: activeGalleryIdForPhotos, photo_id: photoId }),
                success: function(res) {
                    if (res.success) {
                        if (activeGalleryItemForPhotos) activeGalleryItemForPhotos.cover_photo = res.cover_photo;
                        showToast(res.message);
                        renderManageGalleryPhotosGrid();
                        loadGallery();
                    } else {
                        showToast(res.message || 'Gagal mengatur cover.', true);
                    }
                }
            });
        };

        function renderManageGalleryPhotosGrid() {
            var html = '';
            $('#gallery-manage-count-badge').text(manageGalleryFiles.length + " / 10");
            var currentCover = activeGalleryItemForPhotos ? (activeGalleryItemForPhotos.cover_photo || '') : '';
            
            manageGalleryFiles.forEach(function(item, idx) {
                var imgSrc = escapeHtml(item.src || '');
                var captionPlaceholder = escapeHtml(activeGalleryItemForPhotos ? activeGalleryItemForPhotos.title : 'Keterangan Foto');
                var isCover = item.photo_path && currentCover && item.photo_path === currentCover;
                var coverBtn = item.id
                    ? (isCover
                        ? `<span class="absolute top-1.5 left-1.5 bg-yellow-400 text-royal text-[10px] font-extrabold px-2 py-0.5 rounded-full shadow">★ Cover</span>`
                        : `<button type="button" onclick="setGalleryCover(${parseInt(item.id, 10)})" class="absolute top-1.5 left-1.5 bg-black/65 hover:bg-yellow-400 hover:text-royal text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow transition-colors">Jadikan Cover</button>`)
                    : `<span class="absolute top-1.5 left-1.5 bg-blue-600/80 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">Baru</span>`;
                html += `
                <div class="relative bg-gray-50 border ${isCover ? 'border-yellow-400 ring-2 ring-yellow-300/50' : 'border-gray-100'} rounded-xl p-3 flex flex-col gap-2 group">
                    <div class="aspect-square rounded-lg overflow-hidden relative border border-gray-100">
                        <img src="${imgSrc}" class="w-full h-full object-cover">
                        ${coverBtn}
                        <button type="button" onclick="removeManageGalleryPhoto(${idx})" class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center font-bold text-xs shadow-md hover:bg-red-600 transition-colors pointer-events-auto">✕</button>
                    </div>
                    <input type="text" placeholder="${captionPlaceholder}" value="${escapeHtml(item.caption || '')}" onchange="updateManageGalleryCaption(${idx}, this.value)" class="w-full border border-gray-200 rounded p-1.5 text-xs outline-none focus:border-royal bg-white text-gray-700">
                </div>`;
            });
            $('#gallery-manage-photos-grid').html(html);
        }

        window.removeManageGalleryPhoto = function(idx) {
            manageGalleryFiles.splice(idx, 1);
            renderManageGalleryPhotosGrid();
        };

        window.updateManageGalleryCaption = function(idx, val) {
            manageGalleryFiles[idx].caption = val;
        };

        $(document).ready(function() {
            const dragZoneM = document.getElementById('gallery-manage-drag-drop-zone');
            const fileInputM = document.getElementById('gallery-manage-file-input');

            if(dragZoneM && fileInputM) {
                dragZoneM.addEventListener('click', () => fileInputM.click());

                dragZoneM.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dragZoneM.classList.add('bg-royal/5', 'border-royal');
                });

                dragZoneM.addEventListener('dragleave', () => {
                    dragZoneM.classList.remove('bg-royal/5', 'border-royal');
                });

                dragZoneM.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dragZoneM.classList.remove('bg-royal/5', 'border-royal');
                    handleManageGalleryFiles(e.dataTransfer.files);
                });

                fileInputM.addEventListener('change', (e) => {
                    handleManageGalleryFiles(e.target.files);
                });
            }
        });

        function handleManageGalleryFiles(files) {
            if(manageGalleryFiles.length >= 10) {
                alert('Maksimal 10 foto dalam galeri.');
                return;
            }
            
            const remaining = 10 - manageGalleryFiles.length;
            const toProcess = Math.min(files.length, remaining);

            for(let i=0; i < toProcess; i++) {
                const file = files[i];
                if(!file.type.startsWith('image/')) continue;

                compressImage(file, 500, function(compressedBlob, base64Src) {
                    manageGalleryFiles.push({
                        file: compressedBlob,
                        src: base64Src,
                        caption: ''
                    });
                    renderManageGalleryPhotosGrid();
                });
            }
            document.getElementById('gallery-manage-file-input').value = '';
        }

        window.saveGalleryManagePhotos = function() {
            const btn = $('#btn-save-manage-gallery');
            btn.text('Menyimpan Galeri...').prop('disabled', true);

            const formData = new FormData();
            formData.append('gallery_id', activeGalleryIdForPhotos);

            const existingPhotos = [];
            let newPhotoIndex = 0;

            manageGalleryFiles.forEach(function(item) {
                if(item.id) {
                    existingPhotos.push({ id: item.id, caption: item.caption });
                } else if(item.file) {
                    formData.append('photos[]', item.file, 'photo_' + newPhotoIndex + '.jpg');
                    formData.append('captions[]', item.caption);
                    newPhotoIndex++;
                }
            });

            formData.append('existing_photos_json', JSON.stringify(existingPhotos));

            $.ajax({
                url: 'api.php?action=save_gallery_photos',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    if(res.success) {
                        showToast(res.message);
                        closeModals();
                        loadGallery();
                    } else { showToast(res.message, true); }
                },
                complete: function() { btn.text('Simpan Galeri Foto').prop('disabled', false); }
            });
        };

        window.markRead = function(id) {
            $.ajax({
                url: 'api.php?action=mark_message_read',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({id: id}),
                success: function(res) {
                    if(res.success) loadMessages();
                }
            });
        };

        // Generic Delete
        window.deleteData = function(type, id) {
            if(confirm('Yakin ingin menghapus data ini?')) {
                $.ajax({
                    url: 'api.php?action=delete_' + type,
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({id: id}),
                    success: function(res) {
                        if(res.success) {
                            showToast(res.message);
                            if(type === 'stat') loadStats();
                            if(type === 'marquee') loadMarquee();
                            if(type === 'about_feature') loadAboutFeatures();
                            if(type === 'about_card') loadAboutCards();
                            if(type === 'program') loadPrograms();
                            if(type === 'testimonial') loadTestimonials();
                            if(type === 'gallery') loadGallery();
                            if(type === 'message') loadMessages();
                            if(type === 'banners') loadBanners();
                            if(type === 'socials') loadSocials();
                            if(type === 'news') loadNews();
                        } else {
                            showToast(res.message, true);
                        }
                    }
                });
            }
        };

        // ==========================================
        // Form Submissions
        // ==========================================
        $('#form-settings').on('submit', function(e) {
            e.preventDefault();
            var btn = $(this).find('button[type="submit"]');
            var origText = btn.text();
            btn.text('Menyimpan...').prop('disabled', true);

            var formData = new FormData(this);
            formData.append('action', 'update_settings');
            
            $.ajax({
                url: 'api.php?action=update_settings', 
                type: 'POST', 
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) { 
                    if(res.success) {
                        showToast(res.message);
                        // Reset file inputs
                        $('#form-settings input[type="file"]').val('');
                    } 
                },
                complete: function() { btn.text(origText).prop('disabled', false); }
            });
        });

        $(document).on('submit', '.form-stat', function(e) {
            e.preventDefault();
            var data = {};
            $(this).serializeArray().forEach(function(item) { data[item.name] = item.value; });
            
            $.ajax({
                url: 'api.php?action=save_stat', type: 'POST', contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) { if(res.success) showToast(res.message); else showToast(res.message, true); }
            });
        });

        $('#form-stat-modal').on('submit', function(e) {
            e.preventDefault();
            var data = {};
            $(this).serializeArray().forEach(function(item) { data[item.name] = item.value; });

            $.ajax({
                url: 'api.php?action=save_stat', type: 'POST', contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        showToast(res.message);
                        closeModals();
                        loadStats();
                    } else { showToast(res.message, true); }
                }
            });
        });

        $('#form-marquee').on('submit', function(e) {
            e.preventDefault();
            var data = {};
            $(this).serializeArray().forEach(function(item) { data[item.name] = item.value; });

            $.ajax({
                url: 'api.php?action=save_marquee', type: 'POST', contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        showToast(res.message);
                        closeModals();
                        loadMarquee();
                    } else { showToast(res.message, true); }
                }
            });
        });

        $('#form-about-settings').on('submit', function(e) {
            e.preventDefault();
            var btn = $(this).find('button[type="submit"]');
            var origText = btn.text();
            btn.text('Menyimpan...').prop('disabled', true);

            var data = {};
            $(this).serializeArray().forEach(function(item) { data[item.name] = item.value; });

            $.ajax({
                url: 'api.php?action=update_settings', type: 'POST', contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) showToast(res.message);
                    else showToast(res.message, true);
                },
                complete: function() { btn.text(origText).prop('disabled', false); }
            });
        });

        $('#form-about-feature').on('submit', function(e) {
            e.preventDefault();
            var data = {};
            $(this).serializeArray().forEach(function(item) { data[item.name] = item.value; });

            $.ajax({
                url: 'api.php?action=save_about_feature', type: 'POST', contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        showToast(res.message);
                        closeModals();
                        loadAboutFeatures();
                    } else { showToast(res.message, true); }
                }
            });
        });

        $('#form-about-card').on('submit', function(e) {
            e.preventDefault();
            var data = {};
            $(this).serializeArray().forEach(function(item) { data[item.name] = item.value; });

            $.ajax({
                url: 'api.php?action=save_about_card', type: 'POST', contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        showToast(res.message);
                        closeModals();
                        loadAboutCards();
                    } else { showToast(res.message, true); }
                }
            });
        });

        $('#form-program').on('submit', function(e) {
            e.preventDefault();
            var form = this;
            var btn = $(this).find('button[type="submit"]');
            var origText = btn.text();
            btn.text('Menyimpan...').prop('disabled', true);
            var file = form.querySelector('[name="photo"]')?.files?.[0];

            function sendProgram(compressedFile = null) {
                var formData = new FormData(form);
                if (compressedFile) {
                    formData.delete('photo');
                    formData.append('photo', compressedFile, 'prog_' + Date.now() + '.jpg');
                }
                $.ajax({
                    url: 'api.php?action=save_program', type: 'POST', data: formData,
                    contentType: false, processData: false,
                    success: function(res) { 
                        if(res.success) {
                            showToast(res.message);
                            closeModals();
                            loadPrograms();
                        } else { showToast(res.message, true); }
                    },
                    complete: function() { btn.text(origText).prop('disabled', false); }
                });
            }

            if (file && file.type.startsWith('image/')) {
                compressImage(file, 500, function(blob) { sendProgram(blob); });
            } else {
                sendProgram();
            }
        });

        $('#form-testimonial').on('submit', function(e) {
            e.preventDefault();
            var form = this;
            var btn = $(this).find('button[type="submit"]');
            var origText = btn.text();
            btn.text('Menyimpan...').prop('disabled', true);
            var file = form.querySelector('[name="photo"]')?.files?.[0];

            function sendTesti(compressedFile = null) {
                var formData = new FormData(form);
                if (compressedFile) {
                    formData.delete('photo');
                    formData.append('photo', compressedFile, 'testi_' + Date.now() + '.jpg');
                }
                $.ajax({
                    url: 'api.php?action=save_testimonial', type: 'POST', data: formData,
                    contentType: false, processData: false,
                    success: function(res) { 
                        if(res.success) {
                            showToast(res.message);
                            closeModals();
                            loadTestimonials();
                        } else { showToast(res.message, true); }
                    },
                    complete: function() { btn.text(origText).prop('disabled', false); }
                });
            }

            if (file && file.type.startsWith('image/')) {
                compressImage(file, 350, function(blob) { sendTesti(blob); }, 600);
            } else {
                sendTesti();
            }
        });

        $('#form-gallery').on('submit', function(e) {
            e.preventDefault();
            var form = this;
            var btn = $(this).find('button[type="submit"]');
            var origText = btn.text();
            btn.text('Menyimpan...').prop('disabled', true);
            var file = form.querySelector('[name="cover_photo"]')?.files?.[0];

            function sendGallery(compressedFile = null) {
                var formData = new FormData(form);
                if (compressedFile) {
                    formData.delete('cover_photo');
                    formData.append('cover_photo', compressedFile, 'cover_' + Date.now() + '.jpg');
                }
                $.ajax({
                    url: 'api.php?action=save_gallery', type: 'POST', data: formData,
                    contentType: false, processData: false,
                    success: function(res) { 
                        if(res.success) {
                            showToast(res.message);
                            closeModals();
                            loadGallery();
                        } else { showToast(res.message, true); }
                    },
                    complete: function() { btn.text(origText).prop('disabled', false); }
                });
            }

            if (file && file.type.startsWith('image/')) {
                compressImage(file, 500, function(blob) { sendGallery(blob); });
            } else {
                sendGallery();
            }
        });
        // ==========================================
        // News Functions
        // ==========================================
        var newsData = [];
        window.loadNews = function() {
            $('#news-list').html('<tr><td colspan="4" class="px-6 py-6 text-center text-sm text-gray-400">Memuat berita...</td></tr>');
            $.get('api.php?action=get_news&t=' + Date.now(), function(res) {
                if (res.success) {
                    newsData = res.data || [];
                    var html = '';
                    if (newsData.length === 0) {
                        html = '<tr><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada berita. Klik "+ Tambah Berita" untuk membuat berita pertama.</td></tr>';
                    } else {
                        newsData.forEach(function(item) {
                            var itemId = parseInt(item.id, 10);
                            var thumb = item.thumbnail
                                ? `<img src="../${escapeHtml(item.thumbnail)}" class="h-10 w-14 object-cover rounded-lg mr-3 border border-gray-200 shrink-0">`
                                : `<div class="h-10 w-14 bg-gray-100 rounded-lg flex items-center justify-center mr-3 text-[11px] text-gray-400 shrink-0">No Img</div>`;
                            html += `
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        ${thumb}
                                        <div class="min-w-0">
                                            <div class="text-sm font-bold text-gray-900 line-clamp-1">${escapeHtml(item.title)}</div>
                                            <div class="text-xs text-gray-500">${escapeHtml(item.created_at)}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="px-2.5 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold">${escapeHtml(item.category)}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">👁️ ${parseInt(item.views, 10) || 0} views</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <a href="../berita.php?slug=${encodeURIComponent(item.slug || '')}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-2.5 py-1 rounded-md font-bold transition-colors">Lihat</a>
                                    <button onclick="manageNewsPhotos(${itemId})" class="bg-blue-50 text-blue-600 hover:bg-blue-100 px-2.5 py-1 rounded-md font-bold transition-colors">Kelola Foto</button>
                                    <button onclick="editNews(${itemId})" class="text-royal hover:text-blue-900 bg-gray-100 hover:bg-gray-200 px-2.5 py-1 rounded-md font-bold transition-colors">Edit</button>
                                    <button onclick="deleteData('news', ${itemId})" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-md font-bold transition-colors">Hapus</button>
                                </td>
                            </tr>`;
                        });
                    }
                    $('#news-list').html(html);
                }
            });
        };

        window.openNewsModal = function() {
            openModal('news');
            $('#thumb-preview-container').addClass('hidden');
            $('#thumb-preview').attr('src', '');
        };

        window.editNews = function(id) {
            $.get('api.php?action=get_news_detail&id=' + id + '&t=' + Date.now(), function(res) {
                if(res.success) {
                    var n = res.data.news;
                    openModal('news');
                    var f = $('#form-news');
                    f.find('[name="id"]').val(n.id);
                    f.find('[name="title"]').val(n.title);
                    f.find('[name="category"]').val(n.category);
                    f.find('[name="content"]').val(n.content);
                    f.find('[name="existing_thumbnail"]').val(n.thumbnail);

                    if(n.thumbnail) {
                        $('#thumb-preview-container').removeClass('hidden');
                        $('#thumb-preview').attr('src', '../' + n.thumbnail);
                    } else {
                        $('#thumb-preview-container').addClass('hidden');
                    }
                }
            });
        };

        // ==========================================
        // News Gallery Manage Functions
        // ==========================================
        var activeNewsIdForPhotos = null;
        var activeNewsItemForPhotos = null;
        var galleryFiles = []; // Array of { file, src, caption, id }

        window.manageNewsPhotos = function(newsId) {
            console.log("Calling manageNewsPhotos with ID:", newsId);
            activeNewsIdForPhotos = newsId;
            galleryFiles = [];
            
            $.get('api.php?action=get_news_detail&id=' + newsId + '&t=' + Date.now(), function(res) {
                console.log("get_news_detail response:", res);
                if(res.success && res.data && res.data.news) {
                    activeNewsItemForPhotos = res.data.news;
                    $('#gallery-news-title').text(res.data.news.title + " (" + res.data.news.category + ")");
                    
                    if(res.data.photos && res.data.photos.length > 0) {
                        res.data.photos.forEach(function(p) {
                            galleryFiles.push({
                                id: p.id,
                                src: '../' + p.photo_path,
                                caption: p.caption || ''
                            });
                        });
                    }
                    renderGalleryPhotosGrid();
                    openModal('news-photos');
                } else {
                    console.error("Gagal memuat galeri berita, respon tidak lengkap:", res);
                    showToast("Gagal mengambil data detail berita.", true);
                }
            }).fail(function(xhr, status, error) {
                console.error("get_news_detail AJAX failed:", xhr.responseText, error);
                showToast("Koneksi gagal saat mengambil detail berita.", true);
            });
        };

        function renderGalleryPhotosGrid() {
            var html = '';
            $('#gallery-count-badge').text(galleryFiles.length + " / 10");
            
            galleryFiles.forEach(function(item, idx) {
                var imgSrc = escapeHtml(item.src || '');
                var captionPlaceholder = escapeHtml(activeNewsItemForPhotos ? (activeNewsItemForPhotos.category + " - " + activeNewsItemForPhotos.title) : 'Keterangan Foto');
                html += `
                <div class="relative bg-gray-50 border border-gray-100 rounded-xl p-3 flex flex-col gap-2 group">
                    <div class="aspect-square rounded-lg overflow-hidden relative border border-gray-100">
                        <img src="${imgSrc}" class="w-full h-full object-cover">
                        <button type="button" onclick="removeGalleryPhoto(${idx})" class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center font-bold text-xs shadow-md hover:bg-red-600 transition-colors pointer-events-auto">✕</button>
                    </div>
                    <input type="text" placeholder="${captionPlaceholder}" value="${escapeHtml(item.caption || '')}" onchange="updateGalleryCaption(${idx}, this.value)" class="w-full border border-gray-200 rounded p-1.5 text-xs outline-none focus:border-royal bg-white text-gray-700">
                </div>`;
            });
            $('#gallery-photos-grid').html(html);
        }

        window.removeGalleryPhoto = function(idx) {
            galleryFiles.splice(idx, 1);
            renderGalleryPhotosGrid();
        };

        window.updateGalleryCaption = function(idx, val) {
            galleryFiles[idx].caption = val;
        };

        // File Drag & Drop Setup
        $(document).ready(function() {
            const dragZone = document.getElementById('gallery-drag-drop-zone');
            const fileInput = document.getElementById('gallery-file-input');

            if(dragZone && fileInput) {
                dragZone.addEventListener('click', () => fileInput.click());

                dragZone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dragZone.classList.add('bg-royal/5', 'border-royal');
                });

                dragZone.addEventListener('dragleave', () => {
                    dragZone.classList.remove('bg-royal/5', 'border-royal');
                });

                dragZone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dragZone.classList.remove('bg-royal/5', 'border-royal');
                    const files = e.dataTransfer.files;
                    handleGalleryFiles(files);
                });

                fileInput.addEventListener('change', (e) => {
                    handleGalleryFiles(e.target.files);
                });
            }
        });

        function handleGalleryFiles(files) {
            if(galleryFiles.length >= 10) {
                alert('Maksimal 10 foto dalam galeri.');
                return;
            }
            
            const remaining = 10 - galleryFiles.length;
            const toProcess = Math.min(files.length, remaining);

            for(let i=0; i < toProcess; i++) {
                const file = files[i];
                if(!file.type.startsWith('image/')) continue;

                compressImage(file, 500, function(compressedBlob, base64Src) {
                    galleryFiles.push({
                        file: compressedBlob,
                        src: base64Src,
                        caption: ''
                    });
                    renderGalleryPhotosGrid();
                });
            }
            document.getElementById('gallery-file-input').value = '';
        }

        function compressImage(file, maxKb, callback, maxDim = 1200) {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = function(event) {
                const img = new Image();
                img.src = event.target.result;
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    let width = img.width;
                    let height = img.height;
                    
                    if (width > maxDim || height > maxDim) {
                        if (width > height) {
                            height = Math.round((height * maxDim) / width);
                            width = maxDim;
                        } else {
                            width = Math.round((width * maxDim) / height);
                            height = maxDim;
                        }
                    }

                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    let quality = 0.85;
                    let dataUrl = canvas.toDataURL('image/jpeg', quality);
                    let size = Math.round((dataUrl.length * 3) / 4) / 1024;

                    while (size > maxKb && quality > 0.1) {
                        quality -= 0.05;
                        dataUrl = canvas.toDataURL('image/jpeg', quality);
                        size = Math.round((dataUrl.length * 3) / 4) / 1024;
                    }

                    fetch(dataUrl)
                        .then(res => res.blob())
                        .then(blob => {
                            callback(blob, dataUrl);
                        });
                };
            };
        }

        window.saveGalleryPhotos = function() {
            const btn = $('#btn-save-gallery');
            btn.text('Menyimpan Galeri...').prop('disabled', true);

            const formData = new FormData();
            formData.append('news_id', activeNewsIdForPhotos);

            const existingPhotos = [];
            let newPhotoIndex = 0;

            galleryFiles.forEach(function(item) {
                if(item.id) {
                    existingPhotos.push({
                        id: item.id,
                        caption: item.caption
                    });
                } else if(item.file) {
                    formData.append('photos[]', item.file, 'photo_' + newPhotoIndex + '.jpg');
                    formData.append('captions[]', item.caption);
                    newPhotoIndex++;
                }
            });

            formData.append('existing_photos_json', JSON.stringify(existingPhotos));

            $.ajax({
                url: 'api.php?action=save_news_gallery',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    if(res.success) {
                        showToast(res.message);
                        closeModals();
                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    } else {
                        showToast(res.message, true);
                    }
                },
                complete: function() {
                    btn.text('Simpan Galeri Foto').prop('disabled', false);
                }
            });
        };

        $('#form-news').on('submit', function(e) {
            e.preventDefault();
            var btn = $(this).find('button[type="submit"]');
            var origText = btn.text();
            btn.text('Menyimpan Berita...').prop('disabled', true);

            var formData = new FormData(this);
            
            $.ajax({
                url: 'api.php?action=save_news', 
                type: 'POST', 
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) { 
                    if(res.success) {
                        showToast(res.message);
                        closeModals();
                        loadNews();
                    } else {
                        showToast(res.message, true);
                    }
                },
                complete: function() { btn.text(origText).prop('disabled', false); }
            });
        });

        // ==========================================
        // Banners Slide Management Functions
        // ==========================================
        window.bannersData = [];
        window.loadBanners = function() {
            var grid = $('#banners-list-grid');
            grid.html('<p class="text-center col-span-4 py-4 text-gray-500">Memuat banner...</p>');
            $.get('api.php?action=get_banners&t=' + Date.now(), function(res) {
                if(res.success) {
                    bannersData = res.data;
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<p class="text-center col-span-4 py-4 text-gray-500 text-sm">Belum ada banner slide. Klik "+ Tambah Banner" untuk menambahkan.</p>';
                    } else {
                        res.data.forEach(function(item, index) {
                            var titleStr = item.title ? escapeHtml(item.title) : '<span class="text-gray-400 italic">Tanpa Judul</span>';
                            html += `
                            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-4 flex flex-col gap-3 relative shadow-sm group hover:border-royal transition-all">
                                <div class="aspect-video rounded-xl overflow-hidden relative border border-gray-100 bg-white">
                                    <img src="../${escapeHtml(item.photo_path)}" class="w-full h-full object-cover">
                                </div>
                                <div class="space-y-1">
                                    <p class="text-xs font-bold text-gray-800 line-clamp-1">${titleStr}</p>
                                    <p class="text-[11px] text-gray-500">Urutan: ${parseInt(item.sort_order, 10) || 0}</p>
                                </div>
                                <div class="flex gap-2 mt-1">
                                    <button onclick="editBanner(${index})" class="flex-1 bg-white border border-gray-200 hover:border-royal hover:text-royal py-1.5 rounded-lg text-xs font-bold text-gray-600 transition-colors">Edit</button>
                                    <button onclick="deleteData('banners', ${parseInt(item.id, 10)})" class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors">Hapus</button>
                                </div>
                            </div>`;
                        });
                    }
                    grid.html(html);
                }
            });
        };

        window.openBannerModal = function() {
            openModal('banner');
            $('#form-banner')[0].reset();
            $('#form-banner').find('[name="id"]').val('');
        };

        window.editBanner = function(index) {
            var item = bannersData[index];
            if (!item) return;
            openModal('banner');
            var f = $('#form-banner');
            f.find('[name="id"]').val(item.id);
            f.find('[name="title"]').val(item.title);
            f.find('[name="sort_order"]').val(item.sort_order);
        };

        $('#form-banner').on('submit', function(e) {
            e.preventDefault();
            var form = this;
            var btn = $(this).find('button[type="submit"]');
            var origText = btn.text();
            btn.text('Menyimpan...').prop('disabled', true);

            var fileInput = form.querySelector('[name="banner_photo"]');
            var file = fileInput.files[0];

            function submitBannerForm(compressedFile = null) {
                var formData = new FormData(form);
                if(compressedFile) {
                    formData.delete('banner_photo');
                    formData.append('banner_photo', compressedFile, 'banner_' + Date.now() + '.jpg');
                }

                $.ajax({
                    url: 'api.php?action=save_banner',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if(res.success) {
                            showToast(res.message);
                            closeModals();
                            loadBanners();
                        } else {
                            showToast(res.message, true);
                        }
                    },
                    complete: function() {
                        btn.text(origText).prop('disabled', false);
                    }
                });
            }

            if(file) {
                compressImage(file, 700, function(blob) {
                    submitBannerForm(blob);
                }, 1600);
            } else {
                submitBannerForm();
            }
        });

        // ==========================================
        // Social Media Management Functions
        // ==========================================
        window.socialsData = [];
        window.loadSocials = function() {
            var grid = $('#socials-list-grid');
            grid.html('<p class="text-center col-span-3 py-4 text-gray-500">Memuat media sosial...</p>');
            $.get('api.php?action=get_socials&t=' + Date.now(), function(res) {
                if(res.success) {
                    socialsData = res.data;
                    var html = '';
                    if(res.data.length === 0) {
                        html = '<p class="text-center col-span-3 py-4 text-gray-500 text-sm">Belum ada tautan media sosial. Klik "+ Tambah Medsos" untuk menambahkan.</p>';
                    } else {
                        res.data.forEach(function(item, index) {
                            var statusBadge = item.is_active == 1 ? '<span class="px-2 py-0.5 bg-green-50 text-green-700 text-[10px] font-bold rounded-full border border-green-200">Aktif</span>' : '<span class="px-2 py-0.5 bg-gray-50 text-gray-500 text-[10px] font-bold rounded-full border border-gray-200">Nonaktif</span>';
                            html += `
                            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 flex flex-col justify-between relative shadow-sm hover:border-royal transition-all group">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-royal/10 text-royal flex items-center justify-center font-bold text-sm">
                                            ${escapeHtml((item.icon || '').toUpperCase().substring(0, 2))}
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-800 text-sm leading-tight">${escapeHtml(item.name)}</h4>
                                            <p class="text-xs text-gray-400 mt-0.5">Urutan: ${parseInt(item.sort_order, 10) || 0}</p>
                                        </div>
                                    </div>
                                    ${statusBadge}
                                </div>
                                <div class="mt-4">
                                    <p class="text-xs text-gray-500 truncate"><span class="font-bold text-gray-700">Tautan:</span> ${escapeHtml(item.url)}</p>
                                </div>
                                <div class="flex gap-2 mt-4 pt-4 border-t border-gray-100">
                                    <button onclick="editSocial(${index})" class="flex-1 bg-white border border-gray-200 hover:border-royal hover:text-royal py-1.5 rounded-lg text-xs font-bold text-gray-600 transition-colors">Edit</button>
                                    <button onclick="deleteData('socials', ${parseInt(item.id, 10)})" class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors">Hapus</button>
                                </div>
                            </div>`;
                        });
                    }
                    grid.html(html);
                }
            });
        };

        window.openSocialModal = function() {
            openModal('social');
            $('#form-social')[0].reset();
            $('#form-social').find('[name="id"]').val('');
        };

        window.editSocial = function(index) {
            var item = socialsData[index];
            if (!item) return;
            openModal('social');
            var f = $('#form-social');
            f.find('[name="id"]').val(item.id);
            f.find('[name="name"]').val(item.name);
            f.find('[name="icon"]').val(item.icon);
            f.find('[name="url"]').val(item.url);
            f.find('[name="sort_order"]').val(item.sort_order);
            f.find('[name="is_active"]').val(item.is_active ?? 1);
        };

        $('#form-social').on('submit', function(e) {
            e.preventDefault();
            var btn = $(this).find('button[type="submit"]');
            var origText = btn.text();
            btn.text('Menyimpan...').prop('disabled', true);

            var formData = new FormData(this);

            $.ajax({
                url: 'api.php?action=save_social',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    if(res.success) {
                        showToast(res.message);
                        closeModals();
                        loadSocials();
                    } else {
                        showToast(res.message, true);
                    }
                },
                complete: function() {
                    btn.text(origText).prop('disabled', false);
                }
            });
        });

        // Init Tab from localStorage (defined at the very end to prevent any Uncaught ReferenceError on load)
        var activeTab = localStorage.getItem('admin_active_tab') || 'dashboard';
        $('.nav-btn[data-target="' + activeTab + '"]').trigger('click');

    });
    </script>
</body>
</html>
