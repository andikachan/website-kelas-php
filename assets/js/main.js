document.addEventListener('DOMContentLoaded', function () {
  /* Navbar shadow saat scroll */
  var navbar = document.getElementById('mainNavbar');
  if (navbar) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 10) {
        navbar.classList.add('shadow');
      } else {
        navbar.classList.remove('shadow-sm');
      }
    });
  }

  /* Lazy load gambar via IntersectionObserver */
  var lazyImages = document.querySelectorAll('img.lazy');
  if ('IntersectionObserver' in window) {
    var imgObserver = new IntersectionObserver(function (entries, observer) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var img = entry.target;
          img.src = img.dataset.src;
          img.onload = function () { img.classList.add('loaded'); };
          observer.unobserve(img);
        }
      });
    }, { rootMargin: '100px' });
    lazyImages.forEach(function (img) { imgObserver.observe(img); });
  } else {
    lazyImages.forEach(function (img) { img.src = img.dataset.src; img.classList.add('loaded'); });
  }

  /* Reveal animation saat scroll */
  var revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var revealObserver = new IntersectionObserver(function (entries, observer) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('reveal-active');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    revealEls.forEach(function (el) { revealObserver.observe(el); });
  }

  /* ---------- Lightbox Album ---------- */
  var galleryLinks = document.querySelectorAll('[data-lightbox]');
  if (galleryLinks.length) {
    var overlay = document.createElement('div');
    overlay.className = 'lightbox-overlay';
    overlay.innerHTML =
      '<button class="lightbox-close" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>' +
      '<button class="lightbox-nav prev" aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>' +
      '<img src="" alt="">' +
      '<button class="lightbox-nav next" aria-label="Selanjutnya"><i class="fa-solid fa-chevron-right"></i></button>';
    document.body.appendChild(overlay);

    var imgs = Array.prototype.map.call(galleryLinks, function (a) { return a.getAttribute('href'); });
    var currentIndex = 0;
    var overlayImg = overlay.querySelector('img');

    function showImage(i) {
      currentIndex = (i + imgs.length) % imgs.length;
      overlayImg.src = imgs[currentIndex];
    }

    galleryLinks.forEach(function (link, i) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        showImage(i);
        overlay.classList.add('active');
      });
    });

    overlay.querySelector('.lightbox-close').addEventListener('click', function () {
      overlay.classList.remove('active');
    });
    overlay.querySelector('.prev').addEventListener('click', function () { showImage(currentIndex - 1); });
    overlay.querySelector('.next').addEventListener('click', function () { showImage(currentIndex + 1); });
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) overlay.classList.remove('active');
    });
    document.addEventListener('keydown', function (e) {
      if (!overlay.classList.contains('active')) return;
      if (e.key === 'Escape') overlay.classList.remove('active');
      if (e.key === 'ArrowLeft') showImage(currentIndex - 1);
      if (e.key === 'ArrowRight') showImage(currentIndex + 1);
    });
  }
});
