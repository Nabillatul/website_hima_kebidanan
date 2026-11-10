import './bootstrap';
import Alpine from 'alpinejs';
import AOS from 'aos';
import 'aos/dist/aos.css';
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

// ===== ALPINE.JS =====
window.Alpine = Alpine;
Alpine.start();

// ===== AOS (Animate on Scroll) =====
document.addEventListener('DOMContentLoaded', () => {
    AOS.init({
        duration: 600,
        easing: 'ease-out-cubic',
        once: true,
        offset: 80,
    });

    // ===== NAVBAR SCROLL EFFECT =====
    initNavbar();

    // ===== HERO TAGLINE ANIMATION =====
    initHeroAnimation();

    // ===== COUNTER ANIMATION =====
    initCounters();

    // ===== SWIPER SLIDERS =====
    initSwipers();

    // ===== LIGHTBOX =====
    initLightbox();
});

/**
 * Navbar transparan → putih saat scroll
 */
function initNavbar() {
    const navbar = document.getElementById('navbar');
    if (!navbar) return;

    const onScroll = () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // Cek posisi awal
}

/**
 * Animasi tagline hero kata per kata
 */
function initHeroAnimation() {
    const taglineEl = document.getElementById('hero-tagline');
    if (!taglineEl) return;

    const words = taglineEl.querySelectorAll('.hero-word');
    words.forEach((word, index) => {
        word.style.animationDelay = `${index * 0.2}s`;
    });
}

/**
 * Counter animasi angka statistik
 */
function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.dataset.counted) {
                entry.target.dataset.counted = true;
                animateCounter(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
}

function animateCounter(el) {
    const target = parseInt(el.dataset.counter);
    const duration = 1500;
    const start = performance.now();

    const step = (timestamp) => {
        const progress = Math.min((timestamp - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3); // Ease-out cubic
        el.textContent = Math.round(eased * target).toLocaleString('id-ID');

        if (progress < 1) {
            requestAnimationFrame(step);
        }
    };

    requestAnimationFrame(step);
}

/**
 * Inisialisasi semua Swiper
 */
function initSwipers() {
    // Swiper berita
    const swiperBerita = document.querySelector('.swiper-berita');
    if (swiperBerita) {
        new Swiper(swiperBerita, {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
        });
    }

    // Swiper galeri
    const swiperGaleri = document.querySelector('.swiper-galeri');
    if (swiperGaleri) {
        new Swiper(swiperGaleri, {
            slidesPerView: 2,
            spaceBetween: 12,
            loop: true,
            autoplay: { delay: 3000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination-galeri', clickable: true },
            breakpoints: {
                640: { slidesPerView: 3 },
                1024: { slidesPerView: 4 },
            },
        });
    }
}

/**
 * Lightbox sederhana untuk galeri
 */
function initLightbox() {
    const lightboxTriggers = document.querySelectorAll('[data-lightbox]');
    if (!lightboxTriggers.length) return;

    let currentIndex = 0;
    const images = Array.from(lightboxTriggers).map(el => ({
        src: el.dataset.lightbox,
        caption: el.dataset.caption || '',
    }));

    const overlay = document.createElement('div');
    overlay.className = 'lightbox-overlay hidden';
    overlay.innerHTML = `
        <button class="absolute top-4 right-4 text-white text-4xl hover:text-gray-300" id="lb-close">&times;</button>
        <button class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-4xl hover:text-gray-300" id="lb-prev">&#8249;</button>
        <button class="absolute right-12 top-1/2 -translate-y-1/2 text-white text-4xl hover:text-gray-300" id="lb-next">&#8250;</button>
        <div class="flex flex-col items-center max-w-4xl mx-auto px-4">
            <img id="lb-img" src="" alt="" class="max-h-[80vh] max-w-full rounded-lg shadow-2xl">
            <p id="lb-caption" class="text-white mt-4 text-center"></p>
        </div>
    `;
    document.body.appendChild(overlay);

    function showLightbox(index) {
        currentIndex = index;
        const img = overlay.querySelector('#lb-img');
        const caption = overlay.querySelector('#lb-caption');
        img.src = images[index].src;
        caption.textContent = images[index].caption;
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
    }

    lightboxTriggers.forEach((el, i) => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            showLightbox(i);
        });
    });

    overlay.querySelector('#lb-close').addEventListener('click', closeLightbox);
    overlay.querySelector('#lb-prev').addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        showLightbox(currentIndex);
    });
    overlay.querySelector('#lb-next').addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % images.length;
        showLightbox(currentIndex);
    });

    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) closeLightbox();
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (overlay.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            showLightbox(currentIndex);
        }
        if (e.key === 'ArrowRight') {
            currentIndex = (currentIndex + 1) % images.length;
            showLightbox(currentIndex);
        }
    });
}
