import React from 'react';
import { createRoot } from 'react-dom/client';
import GallerySection from './components/GallerySection.jsx';
import AOS from 'aos';
import 'aos/dist/aos.css';
import './bootstrap';


document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.getElementById("navbar");
    const title = document.getElementById("navbar-title");
    const logo = document.getElementById("navbar-logo");
    const burger = document.getElementById("menu-btn");
    const burgerLines = document.querySelectorAll(".burger-line");
    const links = document.querySelectorAll(".nav-link");
    const mobileMenu = document.getElementById("mobile-menu");

    function updateNavbar() {
        if (!navbar || !title) return;
        if (window.scrollY > 50) {
            navbar.classList.remove("bg-transparent");
            navbar.classList.add("bg-gradient-to-r", "from-[#2C5364]/90", "to-[#0F2027]/90", "backdrop-blur-lg", "shadow-xl");

            // teks putih
            title.classList.replace("text-black", "text-white");



            links.forEach(link => {
                link.classList.remove("text-black", "hover:text-gray-600");
                link.classList.add("text-white", "hover:text-gray-200");
            });
            burgerLines.forEach(line => {
                line.classList.remove("bg-black");
                line.classList.add("bg-white");
            });

        } else {
            navbar.classList.remove("bg-gradient-to-r", "from-[#2C5364]/90", "to-[#0F2027]/90", "backdrop-blur-lg", "shadow-xl");
            navbar.classList.add("bg-transparent");

            // teks hitam
            title.classList.replace("text-white", "text-black");

            links.forEach(link => {
                link.classList.add("text-black", "hover:text-gray-600");
                link.classList.remove("text-white", "hover:text-gray-200");
            });
            burgerLines.forEach(line => {
                line.classList.remove("bg-white");
                line.classList.add("bg-black");
            });
        }
    }


    if (navbar) {
        updateNavbar();
        // Throttle scroll event untuk performa lebih baik
        let ticking = false;
        window.addEventListener("scroll", () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    updateNavbar();
                    ticking = false;
                });
                ticking = true;
            }
        });
    }

    if (burger && mobileMenu) {
        // Burger Menu Toggle
        burger.addEventListener("click", () => {
            burger.classList.toggle("active");

            if (mobileMenu.classList.contains("max-h-0")) {
                mobileMenu.classList.remove("max-h-0");
                mobileMenu.classList.add("max-h-[500px]");
            } else {
                mobileMenu.classList.add("max-h-0");
                mobileMenu.classList.remove("max-h-[500px]");
            }
        });
    }
});

// Hero carousel sudah di-handle di welcome.blade.php untuk menghindari duplikasi

// Testimonial Carousel dengan efek slide
document.addEventListener("DOMContentLoaded", () => {
    // Cek apakah sudah diinisialisasi untuk menghindari duplikasi
    if (window.__testimonialCarouselInit) return;

    const testimonialCarousel = document.getElementById("testimonial-carousel");
    const prevBtn = document.getElementById("testimonial-prev");
    const nextBtn = document.getElementById("testimonial-next");

    if (!testimonialCarousel || !prevBtn || !nextBtn) {
        console.warn('Testimonial carousel elements not found');
        return;
    }

    const slides = Array.from(testimonialCarousel.children);
    const totalSlides = slides.length;

    if (!totalSlides) {
        console.warn('No testimonial slides found');
        return;
    }

    window.__testimonialCarouselInit = true;
    let currentIndex = 0;
    let autoTimer = null;

    function updateCarousel() {
        // Update transform untuk slide effect
        testimonialCarousel.style.transform = `translateX(-${currentIndex * 100}%)`;

        // Update slide states dengan class untuk efek fade/scale
        slides.forEach((slide, i) => {
            if (i === currentIndex) {
                slide.classList.add('testimonial-slide-active');
                slide.classList.remove('testimonial-slide-inactive');
            } else {
                slide.classList.add('testimonial-slide-inactive');
                slide.classList.remove('testimonial-slide-active');
            }
        });
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % totalSlides;
        updateCarousel();
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        updateCarousel();
    }

    function startAutoSlide() {
        if (autoTimer) clearInterval(autoTimer);
        autoTimer = setInterval(nextSlide, 5000);
    }

    function stopAutoSlide() {
        if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
        }
    }

    // Event listeners
    nextBtn.addEventListener("click", () => {
        nextSlide();
        stopAutoSlide();
        startAutoSlide();
    });

    prevBtn.addEventListener("click", () => {
        prevSlide();
        stopAutoSlide();
        startAutoSlide();
    });

    // Pause auto-slide saat hover
    const carouselContainer = testimonialCarousel.closest('.relative');
    if (carouselContainer) {
        carouselContainer.addEventListener('mouseenter', stopAutoSlide);
        carouselContainer.addEventListener('mouseleave', startAutoSlide);
    }

    // Initialize
    updateCarousel();
    startAutoSlide();

    console.log(`Testimonial carousel initialized with ${totalSlides} slides`);
});




// aos - Optimasi untuk performa lebih baik
document.addEventListener("DOMContentLoaded", () => {
    AOS.init({
        duration: 800,         // durasi animasi lebih cepat untuk smooth
        once: true,            // animasi hanya sekali (lebih ringan)
        easing: 'ease-out',    // smooth effect
        offset: 120,           // trigger animasi saat 120px dari viewport
        delay: 0,              // delay default
        mirror: false,         // tidak perlu animasi saat scroll ke atas (lebih ringan)
        disable: false,        // enable AOS
        startEvent: 'DOMContentLoaded', // start saat DOM ready
    });
});

function mountReactGallery() {
    const rootEl = document.getElementById('react-gallery-root');
    const dataEl = document.getElementById('react-gallery-data');
    if (!rootEl) return false;
    let items = [];
    try {
        const raw = (dataEl && dataEl.textContent) ? dataEl.textContent.trim() : '[]';
        items = JSON.parse(raw || '[]');
    } catch (e) {
        console.warn('[Gallery] JSON parse failed, using fallback. Error:', e?.message);
    }
    if (!Array.isArray(items) || items.length === 0) {
        items = [
            { src: '/storage/images/dummy.png', title: 'Gallery', author: 'Uploader' },
            { src: '/storage/images/dummy.png', title: 'Gallery', author: 'Uploader' },
            { src: '/storage/images/dummy.png', title: 'Gallery', author: 'Uploader' },
            { src: '/storage/images/dummy.png', title: 'Gallery', author: 'Uploader' },
            { src: '/storage/images/dummy.png', title: 'Gallery', author: 'Uploader' },
        ];
    }
    rootEl.textContent = '';
    const root = createRoot(rootEl);
    root.render(<GallerySection items={items} />);
    const fb = document.getElementById('gallery-fallback');
    if (fb) fb.style.display = 'none';
    document.body.classList.add('react-gallery-mounted');
    console.info('[Gallery] React mounted with items:', items.length);
    return true;
}

if (document.readyState !== 'loading') {
    mountReactGallery();
} else {
    document.addEventListener('DOMContentLoaded', mountReactGallery);
}
window.addEventListener('load', () => { mountReactGallery(); });
// expose for Blade fallback caller
window.mountReactGallery = mountReactGallery;

// togle mata di password
(() => {
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    if (!togglePassword || !password || !eyeOpen || !eyeClosed) return;
    togglePassword.addEventListener('click', () => {
        const type = password.type === 'password' ? 'text' : 'password';
        password.type = type;
        eyeOpen.classList.toggle('scale-0');
        eyeOpen.classList.toggle('scale-100');
        eyeClosed.classList.toggle('scale-0');
        eyeClosed.classList.toggle('scale-100');
        togglePassword.classList.add('transition-transform', 'duration-300');
        togglePassword.classList.toggle('rotate-12');
        setTimeout(() => togglePassword.classList.remove('rotate-12'), 300);
    });
})();




