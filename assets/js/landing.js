/**
 * SMA Waha Landing Page - Main JavaScript
 * Uses Vanilla JS + jQuery for AJAX
 */
(function() {
  'use strict';

  // Cache DOM elements
  const app = document.getElementById('app');
  const navbar = document.getElementById('navbar');
  const mobileMenu = document.getElementById('mobile-menu');

  // ============================================
  // Mobile Menu
  // ============================================
  window.toggleMobile = function() {
    mobileMenu.classList.toggle('hidden');
  };
  window.closeMobile = function() {
    mobileMenu.classList.add('hidden');
  };

  // ============================================
  // Tab Switching (Program Section)
  // ============================================
  window.switchTab = function(tab) {
    document.querySelectorAll('.tab-btn').forEach(function(b) {
      b.classList.remove('tab-active');
      b.classList.add('bg-white', 'border', 'border-gray-200', 'text-gray-600');
    });
    var active = document.querySelector('[data-tab="' + tab + '"]');
    if (active) {
      active.classList.add('tab-active');
      active.classList.remove('bg-white', 'border', 'border-gray-200', 'text-gray-600');
    }

    ['akademik', 'ekskul', 'fasilitas'].forEach(function(t) {
      var el = document.getElementById('tab-' + t);
      if (el) el.classList.add('hidden');
    });

    var target = document.getElementById('tab-' + tab);
    if (target) {
      target.classList.remove('hidden');
      target.style.animation = 'fadeUp 0.5s ease-out';
    }
  };

  // ============================================
  // Navbar Scroll Effect
  // ============================================
  if (app && navbar) {
    app.addEventListener('scroll', function() {
      if (app.scrollTop > 50) {
        navbar.style.background = 'rgba(15,37,87,0.95)';
        navbar.style.backdropFilter = 'blur(12px)';
        navbar.style.boxShadow = '0 4px 30px rgba(0,0,0,0.15)';
      } else {
        navbar.style.background = 'transparent';
        navbar.style.backdropFilter = 'none';
        navbar.style.boxShadow = 'none';
      }
    });
  }

  // ============================================
  // Scroll Reveal (IntersectionObserver - performant)
  // ============================================
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.scroll-reveal').forEach(function(el) {
      observer.observe(el);
    });
  } else {
    // Fallback
    document.querySelectorAll('.scroll-reveal').forEach(function(el) {
      el.classList.add('visible');
    });
  }

  // ============================================
  // Counter Animation
  // ============================================
  var countersStarted = false;
  function animateCounters() {
    if (countersStarted) return;
    var statEl = document.getElementById('stat-students');
    if (!statEl) return;
    var rect = statEl.getBoundingClientRect();
    if (rect.top > window.innerHeight) return;
    countersStarted = true;

    document.querySelectorAll('.counter').forEach(function(el) {
      var target = parseInt(el.dataset.target);
      var duration = 2000;
      var start = performance.now();
      function tick(now) {
        var progress = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(eased * target).toLocaleString() + '+';
        if (progress < 1) requestAnimationFrame(tick);
      }
      requestAnimationFrame(tick);
    });
  }
  if (app) {
    app.addEventListener('scroll', animateCounters);
  }
  window.addEventListener('load', animateCounters);

  // ============================================
  // Contact Form (AJAX via jQuery or fetch)
  // ============================================
  window.handleContact = function(e) {
    e.preventDefault();
    var btn = document.getElementById('contact-btn');
    var nameVal = document.getElementById('contact-name').value.trim();
    var emailVal = document.getElementById('contact-email').value.trim();
    var waVal = document.getElementById('contact-wa').value.trim();
    var messageVal = document.getElementById('contact-message').value.trim();

    if (!nameVal || !emailVal || !waVal || !messageVal) {
      alert('Mohon lengkapi semua field.');
      return;
    }

    btn.innerHTML = '<span class="animate-spin inline-block w-4 h-4 border-2 border-royal/30 border-t-royal rounded-full"></span> Mengirim...';
    btn.disabled = true;

    // Use fetch API for AJAX
    fetch('api/contact.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name: nameVal, email: emailVal, wa: waVal, message: messageVal })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
      if (data.success) {
        btn.innerHTML = '✓ Terkirim!';
        document.getElementById('contact-success').classList.remove('hidden');
        setTimeout(function() {
          btn.innerHTML = 'Kirim Pesan <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>';
          btn.disabled = false;
          document.getElementById('contact-success').classList.add('hidden');
          document.getElementById('contact-name').value = '';
          document.getElementById('contact-email').value = '';
          document.getElementById('contact-wa').value = '';
          document.getElementById('contact-message').value = '';
        }, 2000);
      } else {
        btn.innerHTML = 'Gagal! Coba lagi';
        btn.disabled = false;
      }
    })
    .catch(function() {
      btn.innerHTML = 'Error! Coba lagi';
      setTimeout(function() {
        btn.innerHTML = 'Kirim Pesan';
        btn.disabled = false;
      }, 2000);
    });
  };

  // ============================================
  // Smooth Scroll for Anchor Links
  // ============================================
  document.querySelectorAll('a[href^="#"]').forEach(function(a) {
    a.addEventListener('click', function(e) {
      e.preventDefault();
      var target = document.querySelector(a.getAttribute('href'));
      if (target) target.scrollIntoView({ behavior: 'smooth' });
      closeMobile();
    });
  });

  // ============================================
  // Hero Full-Bleed Building Background Slideshow
  // ============================================
  const heroBgSlider = document.getElementById('hero-bg-slider');
  if (heroBgSlider) {
    const bgSlides = heroBgSlider.querySelectorAll('.hero-bg-slide');
    const bgDots = document.querySelectorAll('.hero-bg-dot');
    if (bgSlides.length > 1) {
      let currentBg = 0;
      let bgTimer = null;

      function showBgSlide(idx) {
        if (idx >= bgSlides.length) idx = 0;
        if (idx < 0) idx = bgSlides.length - 1;
        currentBg = idx;
        bgSlides.forEach((s, i) => {
          s.classList.toggle('opacity-100', i === currentBg);
          s.classList.toggle('opacity-0', i !== currentBg);
        });
        bgDots.forEach((d, i) => {
          if (i === currentBg) {
            d.classList.add('w-6', 'bg-yellow-400');
            d.classList.remove('w-2', 'bg-white/50');
          } else {
            d.classList.remove('w-6', 'bg-yellow-400');
            d.classList.add('w-2', 'bg-white/50');
          }
        });
      }

      function startBgTimer() {
        clearInterval(bgTimer);
        bgTimer = setInterval(() => showBgSlide(currentBg + 1), 5000);
      }

      bgDots.forEach((dot, idx) => {
        dot.addEventListener('click', () => {
          showBgSlide(idx);
          startBgTimer();
        });
      });

      startBgTimer();
    }
  }

  // ============================================
  // Hero Carousel Slider (Legacy Auto-sliding 2s)
  // ============================================
  const carousel = document.getElementById('hero-carousel');
  let startSlideShow, stopSlideShow;
  
  if (carousel) {
    const inner = carousel.querySelector('.carousel-inner');
    const dots = carousel.querySelectorAll('.carousel-dot');
    const totalSlides = dots.length;
    if (totalSlides > 1) {
      let currentSlide = 0;
      let slideInterval;

      function showSlide(index) {
        if (index >= totalSlides) index = 0;
        if (index < 0) index = totalSlides - 1;
        currentSlide = index;
        
        inner.style.transform = `translateX(-${currentSlide * 100}%)`;
        
        dots.forEach((dot, idx) => {
          if (idx === currentSlide) {
            dot.classList.add('bg-white', 'w-4');
            dot.classList.remove('bg-white/40');
          } else {
            dot.classList.remove('bg-white', 'w-4');
            dot.classList.add('bg-white/40');
          }
        });
      }

      startSlideShow = function() {
        stopSlideShow();
        slideInterval = setInterval(() => {
          showSlide(currentSlide + 1);
        }, 2000); // 2 seconds interval
      };

      stopSlideShow = function() {
        clearInterval(slideInterval);
      };

      dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => {
          stopSlideShow();
          showSlide(idx);
          startSlideShow();
        });
      });

      startSlideShow();
    }
  }

  // ============================================
  // Swipeable Banner Lightbox Modal (Premium Touch Swipe)
  // ============================================
  const bannerModal = document.getElementById('banner-modal');
  const bannerSlides = document.querySelectorAll('.banner-slide-item');
  if (bannerModal && bannerSlides.length > 0) {
    const modalImg = document.getElementById('banner-modal-img');
    const modalTitle = document.getElementById('banner-modal-title');
    const modalClose = document.getElementById('banner-modal-close');
    const modalPrev = document.getElementById('banner-modal-prev');
    const modalNext = document.getElementById('banner-modal-next');
    const modalDotsContainer = document.getElementById('banner-modal-dots');
    
    let modalIdx = 0;
    const modalBanners = [];

    bannerSlides.forEach((slide) => {
      modalBanners.push({
        img: slide.getAttribute('data-img'),
        title: slide.getAttribute('data-title') || ''
      });
    });

    if (modalBanners.length > 1) {
      modalDotsContainer.innerHTML = modalBanners.map((_, i) => 
        `<span class="modal-dot w-2 h-2 rounded-full bg-white/40 cursor-pointer transition-all" data-idx="${i}"></span>`
      ).join('');
    }

    function showModalSlide(index) {
      if (index >= modalBanners.length) index = 0;
      if (index < 0) index = modalBanners.length - 1;
      modalIdx = index;

      const item = modalBanners[modalIdx];
      
      modalImg.style.transform = 'scale(0.95)';
      modalImg.style.opacity = '0';
      
      setTimeout(() => {
        modalImg.src = item.img;
        modalTitle.textContent = item.title;
        modalImg.style.transform = 'scale(1)';
        modalImg.style.opacity = '1';
      }, 150);

      const modalDots = modalDotsContainer.querySelectorAll('.modal-dot');
      modalDots.forEach((dot, idx) => {
        if (idx === modalIdx) {
          dot.classList.add('bg-white', 'w-4');
          dot.classList.remove('bg-white/40');
        } else {
          dot.classList.remove('bg-white', 'w-4');
          dot.classList.add('bg-white/40');
        }
      });
    }

    bannerSlides.forEach((slide) => {
      slide.addEventListener('click', () => {
        if (typeof stopSlideShow === 'function') stopSlideShow();
        const idx = parseInt(slide.getAttribute('data-idx'));
        
        bannerModal.classList.remove('hidden');
        setTimeout(() => {
          bannerModal.classList.add('opacity-100');
        }, 10);
        
        showModalSlide(idx);
      });
    });

    function closeModal() {
      bannerModal.classList.remove('opacity-100');
      setTimeout(() => {
        bannerModal.classList.add('hidden');
        if (typeof startSlideShow === 'function') startSlideShow();
      }, 300);
    }

    modalClose.addEventListener('click', closeModal);
    bannerModal.addEventListener('click', (e) => {
      if (e.target === bannerModal) closeModal();
    });

    document.addEventListener('keydown', (e) => {
      if (bannerModal.classList.contains('hidden')) return;
      if (e.key === 'ArrowLeft') showModalSlide(modalIdx - 1);
      if (e.key === 'ArrowRight') showModalSlide(modalIdx + 1);
      if (e.key === 'Escape') closeModal();
    });

    modalPrev.addEventListener('click', () => showModalSlide(modalIdx - 1));
    modalNext.addEventListener('click', () => showModalSlide(modalIdx + 1));

    modalDotsContainer.addEventListener('click', (e) => {
      if (e.target.classList.contains('modal-dot')) {
        const idx = parseInt(e.target.getAttribute('data-idx'));
        showModalSlide(idx);
      }
    });

    // Touch Swipe Support
    let touchStartX = 0;
    let touchEndX = 0;

    bannerModal.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    bannerModal.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      handleSwipe();
    }, { passive: true });

    function handleSwipe() {
      const threshold = 50;
      if (touchEndX < touchStartX - threshold) {
        showModalSlide(modalIdx + 1);
      } else if (touchEndX > touchStartX + threshold) {
        showModalSlide(modalIdx - 1);
      }
    }
  }

  // ============================================
  // Testimoni Slider Logic
  // ============================================
  const testSlider = document.getElementById('testimoni-slider');
  if (testSlider) {
    const dotsContainer = document.getElementById('testimoni-dots');
    
    testSlider.addEventListener('scroll', () => {
      const dots = dotsContainer ? dotsContainer.querySelectorAll('.testimoni-dot') : [];
      if(!dots.length) return;
      
      let maxScrollLeft = testSlider.scrollWidth - testSlider.clientWidth;
      let scrollLeft = testSlider.scrollLeft;
      let scrollPercentage = maxScrollLeft > 0 ? scrollLeft / maxScrollLeft : 0;
      
      let activeIndex = 0;
      if (scrollPercentage > 0.33 && scrollPercentage <= 0.66) activeIndex = 1;
      if (scrollPercentage > 0.66) activeIndex = 2;
      
      dots.forEach((dot, index) => {
        if (index === activeIndex) {
          dot.classList.add('bg-royal', 'w-8');
          dot.classList.remove('bg-gray-200');
        } else {
          dot.classList.remove('bg-royal', 'w-8');
          dot.classList.add('bg-gray-200');
        }
      });
    }, { passive: true });

    window.goToTestimoniDot = function(index) {
      if (!testSlider) return;
      let maxScrollLeft = testSlider.scrollWidth - testSlider.clientWidth;
      let targetLeft = 0;
      if (index === 1) targetLeft = maxScrollLeft / 2;
      if (index === 2) targetLeft = maxScrollLeft;
      
      testSlider.scrollTo({ left: targetLeft, behavior: 'smooth' });
    };

    window.openDetailTestimoni = function(index) {
      const fullText = document.getElementById('full-testi-' + index)?.textContent || '';
      const name = document.getElementById('name-testi-' + index)?.textContent || '';
      const role = document.getElementById('role-testi-' + index)?.textContent || '';
      const initials = document.getElementById('initials-testi-' + index)?.textContent || '';
      const photo = document.getElementById('photo-testi-' + index)?.textContent?.trim() || '';
      
      document.getElementById('detail-testimoni-message').textContent = fullText;
      document.getElementById('detail-testimoni-name').textContent = name;
      document.getElementById('detail-testimoni-role').textContent = role;
      const photoEl = document.getElementById('detail-testimoni-photo');
      const initEl = document.getElementById('detail-testimoni-initials');
      if (photo && photoEl) {
        photoEl.src = photo;
        photoEl.alt = name;
        photoEl.classList.remove('hidden');
        initEl.classList.add('hidden');
      } else {
        if (photoEl) photoEl.classList.add('hidden');
        initEl.textContent = initials;
        initEl.classList.remove('hidden');
      }
      
      const modal = document.getElementById('modal-detail-testimoni');
      modal.classList.remove('hidden');
      setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.classList.add('opacity-100');
        document.getElementById('modal-detail-testimoni-content').classList.remove('scale-95');
        document.getElementById('modal-detail-testimoni-content').classList.add('scale-100');
      }, 10);
    };

    window.closeDetailTestimoni = function() {
      const modal = document.getElementById('modal-detail-testimoni');
      modal.classList.remove('opacity-100');
      modal.classList.add('opacity-0');
      document.getElementById('modal-detail-testimoni-content').classList.remove('scale-100');
      document.getElementById('modal-detail-testimoni-content').classList.add('scale-95');
      setTimeout(() => {
        modal.classList.add('hidden');
      }, 300);
    };

    window.slideTestimoni = function(direction) {
      const items = testSlider.querySelectorAll('.snap-center');
      if (!items.length) return;
      let itemWidth = items[0].offsetWidth + 24;
      testSlider.scrollBy({ left: direction * itemWidth, behavior: 'smooth' });
    };

    // Mouse Drag to Scroll (Swipe for Desktop)
    let isDown = false;
    let startX;
    let scrollLeft;

    testSlider.addEventListener('mousedown', (e) => {
      isDown = true;
      testSlider.classList.add('cursor-grabbing');
      testSlider.classList.remove('scroll-smooth', 'snap-x', 'snap-mandatory'); // Disable snap while dragging
      startX = e.pageX - testSlider.offsetLeft;
      scrollLeft = testSlider.scrollLeft;
    });

    testSlider.addEventListener('mouseleave', () => {
      isDown = false;
      testSlider.classList.remove('cursor-grabbing');
      testSlider.classList.add('scroll-smooth', 'snap-x', 'snap-mandatory');
    });

    testSlider.addEventListener('mouseup', () => {
      isDown = false;
      testSlider.classList.remove('cursor-grabbing');
      testSlider.classList.add('scroll-smooth', 'snap-x', 'snap-mandatory');
    });

    testSlider.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - testSlider.offsetLeft;
      const walk = (x - startX) * 2; // Scroll-fast multiplier
      testSlider.scrollLeft = scrollLeft - walk;
    });
  }

  // ============================================
  // Testimoni Form Submission + Photo Preview
  // ============================================
  const pubPhotoInput = document.getElementById('publik-testi-photo');
  const pubPhotoPreview = document.getElementById('publik-testi-photo-preview');
  const pubPhotoPlaceholder = document.getElementById('publik-testi-photo-placeholder');
  if (pubPhotoInput && pubPhotoPreview && pubPhotoPlaceholder) {
    pubPhotoInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(ev) {
          pubPhotoPreview.src = ev.target.result;
          pubPhotoPreview.classList.remove('hidden');
          pubPhotoPlaceholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
      } else {
        pubPhotoPreview.src = '';
        pubPhotoPreview.classList.add('hidden');
        pubPhotoPlaceholder.classList.remove('hidden');
      }
    });
  }

  const formTestimoni = document.getElementById('form-testimoni-publik');
  if (formTestimoni) {
    formTestimoni.addEventListener('submit', function(e) {
      e.preventDefault();
      const btn = document.getElementById('btn-submit-testimoni');
      const feedback = document.getElementById('testimoni-feedback');
      const formData = new FormData(this);
      
      const originalBtnHTML = btn.innerHTML;
      btn.innerHTML = '<span class="animate-spin inline-block w-4 h-4 border-2 border-white/30 border-t-white rounded-full"></span> Mengirim...';
      btn.disabled = true;
      feedback.classList.add('hidden');
      
      fetch('api_public.php?action=submit_testimonial', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        feedback.classList.remove('hidden', 'bg-red-50', 'text-red-600', 'bg-green-50', 'text-green-600');
        if (data.success) {
          feedback.classList.add('bg-green-50', 'text-green-600');
          feedback.textContent = data.message;
          btn.innerHTML = 'Berhasil Dikirim! ✓';
          formTestimoni.reset();
          if (pubPhotoPreview && pubPhotoPlaceholder) {
            pubPhotoPreview.src = '';
            pubPhotoPreview.classList.add('hidden');
            pubPhotoPlaceholder.classList.remove('hidden');
          }
          setTimeout(() => {
            document.getElementById('modal-tambah-testimoni').classList.add('hidden');
            btn.innerHTML = originalBtnHTML;
            btn.disabled = false;
            feedback.classList.add('hidden');
          }, 3000);
        } else {
          feedback.classList.add('bg-red-50', 'text-red-600');
          feedback.textContent = data.message;
          btn.innerHTML = 'Gagal, Coba Lagi';
          btn.disabled = false;
          setTimeout(() => { btn.innerHTML = originalBtnHTML; }, 2000);
        }
      })
      .catch(err => {
        feedback.classList.remove('hidden', 'bg-green-50', 'text-green-600');
        feedback.classList.add('bg-red-50', 'text-red-600');
        feedback.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
        btn.innerHTML = 'Gagal, Coba Lagi';
        btn.disabled = false;
        setTimeout(() => { btn.innerHTML = originalBtnHTML; }, 2000);
      });
    });
  }

})();
