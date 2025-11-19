// resources/js/carousel.js
function initCarousel(wrapperId, prevId, nextId, interval = 4000) {
    const wrapper = document.getElementById(wrapperId);
    if (!wrapper) return;

    let index = 0;
    const total = wrapper.children.length;

    function showSlide(i) {
        wrapper.style.transform = `translateX(-${i * 100}%)`;
    }

    document.getElementById(prevId).addEventListener("click", () => {
        index = (index - 1 + total) % total;
        showSlide(index);
    });

    document.getElementById(nextId).addEventListener("click", () => {
        index = (index + 1) % total;
        showSlide(index);
    });

    setInterval(() => {
        index = (index + 1) % total;
        showSlide(index);
    }, interval);
}

document.addEventListener("DOMContentLoaded", () => {
    // Hero carousel sudah di-handle di welcome.blade.php
    // Testimonial carousel sudah di-handle di app.js dengan efek slide
    // initCarousel("carousel", "prev", "next", 5000);
    // initCarousel("testimonial-carousel", "testimonial-prev", "testimonial-next", 6000);
});
