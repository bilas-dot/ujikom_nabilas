@extends('layouts.app')

@section('title', 'Home')
@section('content')

{{-- ================= Hero / Carousel ================= --}}
<section class="relative" data-aos="fade-up" data-aos-duration="900">
    {{-- Background cinematic semi-transparent --}}
    <div class="absolute inset-0 -z-10 overflow-hidden bg-white">
        <div class="absolute w-[900px] h-[900px] bg-gradient-to-tr from-purple-400 via-blue-300 to-cyan-200 rounded-full blur-[200px] opacity-40 top-[-250px] left-[-250px] animate-pulse"></div>
        <div class="absolute w-[1000px] h-[1000px] bg-gradient-to-tr from-pink-300 via-purple-200 to-indigo-300 rounded-full blur-[220px] opacity-40 bottom-[-300px] right-[-300px] animate-pulse"></div>
    </div>

    <div class="relative z-10">
        <div class="relative w-full h-[100vh] overflow-hidden rounded-xl shadow-2xl">
            <div class="flex hero-carousel-track" id="carousel">
                @php
                    $heroImages = \App\Models\HeroImage::all();
                @endphp

                @forelse($heroImages as $hero)
                    <div class="hero-slide w-full flex-shrink-0 h-[100vh] bg-cover bg-center relative"
                         style="background-image: url('{{ file_exists(public_path("storage/{$hero->image}")) ? asset("storage/{$hero->image}") : asset("storage/images/dummy.png") }}');">
                    </div>
                @empty
                    <div class="w-full flex-shrink-0 h-[100vh] bg-gray-300 flex items-center justify-center">
                        <span class="text-3xl font-light text-gray-700">Belum ada gambar hero</span>
                    </div>
                @endforelse
            </div>

            <!-- Controls -->
            <button id="prev"
                class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/50 text-white p-3 rounded-full shadow-lg backdrop-blur-md transition transform hover:scale-110">
                ‹
            </button>
            <button id="next"
                class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/50 text-white p-3 rounded-full shadow-lg backdrop-blur-md transition transform hover:scale-110">
                ›
            </button>

            <!-- Indicators -->
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-3" id="carousel-indicators">
                @foreach($heroImages as $i => $hero)
                    <button data-index="{{ $i }}" class="w-3 h-3 rounded-full bg-white/40 hover:bg-white/80 transition"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.__heroCarouselInit) return;
        const track = document.getElementById('carousel');
        const prevBtn = document.getElementById('prev');
        const nextBtn = document.getElementById('next');
        const dots = document.querySelectorAll('#carousel-indicators button');
        if (!track || !prevBtn || !nextBtn) return;

        window.__heroCarouselInit = true;

        const slides = Array.from(track.children);
        const total = slides.length;
        if (!total) return;

        let index = 0;

        const applyState = () => {
            // Gunakan CSS class untuk transisi yang lebih smooth
            track.style.transform = `translateX(-${index * 100}%)`;
            
            slides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.add('hero-slide-active');
                    slide.classList.remove('hero-slide-inactive');
                } else {
                    slide.classList.add('hero-slide-inactive');
                    slide.classList.remove('hero-slide-active');
                }
            });

            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-white', i === index);
                dot.classList.toggle('bg-white/40', i !== index);
            });
        };

        const goTo = (newIndex) => {
            index = (newIndex + total) % total;
            applyState();
        };

        const nextSlide = () => goTo(index + 1);
        const prevSlide = () => goTo(index - 1);

        let autoTimer = setInterval(nextSlide, 4000);
        const restartTimer = () => {
            clearInterval(autoTimer);
            autoTimer = setInterval(nextSlide, 4000);
        };

        nextBtn.addEventListener('click', () => {
            nextSlide();
            restartTimer();
        });

        prevBtn.addEventListener('click', () => {
            prevSlide();
            restartTimer();
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const targetIndex = parseInt(dot.dataset.index ?? '0', 10) || 0;
                goTo(targetIndex);
                restartTimer();
            });
        });

        track.addEventListener('mouseenter', () => clearInterval(autoTimer));
        track.addEventListener('mouseleave', restartTimer);

        applyState();
    });
</script>

{{-- ================= Sambutan ================= --}}
<section class="py-24 text-center relative z-10 overflow-hidden" data-aos="zoom-in" data-aos-duration="1000" data-aos-easing="ease-out">
    <!-- Mesh gradient subvisual (subtle) -->
    <div class="mesh-hero pointer-events-none absolute inset-0 -z-10"></div>
    
    <h2 class="text-6xl font-extrabold text-center mb-16 text-gray-800 drop-shadow-lg" data-aos="fade-up">
       Selamat Datang Di Gallery Sekolah
    </h2>
    
    <div class="w-24 h-1 bg-gradient-to-r from-[#2C5364] to-[#0F2027] mx-auto mb-8" data-aos="zoom-in"></div>
    <p class="text-gray-700 max-w-3xl mx-auto mb-8 text-lg md:text-xl leading-relaxed" data-aos="fade-up">
        Temukan berbagai dokumentasi kegiatan, prestasi, dan momen terbaik yang menjadikan sekolah kami penuh warna dan makna.
    </p>
</section>

{{-- ================= Visi & Misi ================= --}}
<section data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
    <div class="grid md:grid-cols-2 gap-12 items-start"> {{-- grid items-start agar kolom align top --}}
        
        {{-- Visi --}}
        <div class="bg-white/80 backdrop-blur-lg p-8 rounded-2xl shadow-2xl transition hover:-translate-y-2 hover:shadow-2xl flex flex-col h-full" data-aos="slide-right" data-aos-duration="1000" data-aos-easing="ease-out">
            <h3 class="text-2xl font-bold text-[#0F2027] mb-4 flex items-center gap-3">
                <i data-lucide="eye" class="w-6 h-6 text-[#2C5364]"></i> Visi
            </h3>
            <p class="text-gray-700 leading-relaxed">
                {!! $profile->vision ?? 'Belum ada visi.' !!}
            </p>
        </div>

        {{-- Misi --}}
        <div class="bg-white/80 backdrop-blur-lg p-8 rounded-2xl shadow-2xl transition hover:-translate-y-2 hover:shadow-2xl flex flex-col h-full" data-aos="slide-left" data-aos-duration="1000" data-aos-easing="ease-out" data-aos-delay="200">
            <h3 class="text-2xl font-bold text-[#0F2027] mb-4 flex items-center gap-3">
                <i data-lucide="target" class="w-6 h-6 text-[#2C5364]"></i> Misi
            </h3>
            <div class="text-gray-700 leading-relaxed prose prose-sm">
                {!! $profile->mission ?? 'Belum ada misi.' !!}
            </div>
        </div>

    </div>

    {{-- Tombol --}}
    <div class="text-center mt-12" data-aos="fade-up">
        <a href="{{ route('about-us.index') }}" 
           class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-[#2C5364] to-[#0F2027] text-white rounded-lg font-semibold shadow-2xl hover:scale-105 transition">
            Lihat Detail →
        </a>
    </div>
</section>

<section class="py-20 relative z-10" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
    <h2 class="text-4xl font-extrabold text-center mb-16 text-gray-800 drop-shadow-lg" data-aos="fade-down" data-aos-duration="800">
        Testimoni Sekolah
    </h2>

    <div class="relative max-w-5xl mx-auto overflow-hidden">
        <div class="flex testimonial-carousel-track" id="testimonial-carousel">
            @foreach ($testimonials as $t)
            <div class="testimonial-slide w-full flex-shrink-0 px-4">
                <div class="relative rounded-[32px] p-8 flex gap-6 items-start"
                     data-aos="fade-up"
                     style="
                        background: linear-gradient(145deg, #ffffff, #f0f0f0);
                        box-shadow: 0 12px 30px rgba(0,0,0,0.3), 0 24px 60px rgba(0,0,0,0.15),
                                    inset 0 2px 8px rgba(255,255,255,0.6);
                        overflow: hidden;
                        perspective: 1000px;
                     ">

                    <!-- Gelombang abstrak full-width -->
                    <svg class="absolute inset-0 w-[120%] -left-10 h-full opacity-20 z-0" viewBox="0 0 1200 320" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0,160 C200,220 400,100 600,160 C800,220 1000,100 1200,160 L1200,320 L0,320 Z" fill="#b0b0b0"/>
                        <path d="M0,200 C250,260 450,140 700,200 C900,250 1150,150 1200,200 L1200,320 L0,320 Z" fill="#d0d0d0"/>
                    </svg>

                    <!-- Highlight kilap lembut -->
                    <div class="absolute top-0 left-0 w-full h-20 bg-gradient-to-b from-white/40 to-transparent rounded-t-[32px] z-10 pointer-events-none"></div>

                    <!-- Foto Pemberi Testimoni -->
                    <div class="flex-shrink-0 relative z-20 flex items-start">
                        <img src="{{ $t->photo && file_exists(public_path('storage/'.$t->photo)) ? asset('storage/'.$t->photo) : asset('storage/images/dummy.png') }}" 
                             class="h-28 w-28 rounded-full object-cover border-4 border-white shadow-xl -mt-4" alt="{{ $t->name }}">
                    </div>

                    <div class="flex-1 flex flex-col gap-3 relative z-20">
                        <div>
                            <!-- Nama & Universitas -->
                            <h4 class="text-xl font-semibold italic text-gray-900">{{ $t->name }}</h4>

                            @if($t->university_name)
                                <div class="flex items-center gap-2 mt-1">
                                    @if($t->university_logo && file_exists(public_path('storage/'.$t->university_logo)))
                                        <img src="{{ asset('storage/'.$t->university_logo) }}" class="h-6 w-6 object-contain shadow-sm" alt="{{ $t->university_name }}">
                                    @endif
                                    <span class="text-sm font-medium text-gray-700">{{ $t->university_name }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Isi Testimoni -->
                        <p class="mt-2 text-gray-700 text-sm leading-relaxed">
                            {!! $t->content !!}
                        </p>
                    </div>

                    <!-- Logo Sekolah di pojok kanan atas -->
                    @if($setting && $setting->logo)
                        <img src="{{ asset('storage/' . $setting->logo) }}" 
                             class="h-10 w-10 absolute top-4 right-4 object-contain shadow-sm z-20" alt="Logo Sekolah">
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Controls -->
        <button id="testimonial-prev" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/50 hover:bg-white/80 text-gray-800 p-3 rounded-full shadow-md transition z-30 cursor-pointer pointer-events-auto">‹</button>
        <button id="testimonial-next" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/50 hover:bg-white/80 text-gray-800 p-3 rounded-full shadow-md transition z-30 cursor-pointer pointer-events-auto">›</button>
    </div>
</section>

<!-- Script Testimonial Carousel langsung di sini untuk memastikan berjalan -->
<script>
    (function() {
        // Tunggu sampai DOM ready
        function initTestimonialCarousel() {
            const testimonialCarousel = document.getElementById("testimonial-carousel");
            const prevBtn = document.getElementById("testimonial-prev");
            const nextBtn = document.getElementById("testimonial-next");
            
            if (!testimonialCarousel || !prevBtn || !nextBtn) {
                console.warn('Testimonial carousel elements not found');
                return false;
            }
            
            const slides = Array.from(testimonialCarousel.children);
            const totalSlides = slides.length;
            
            if (!totalSlides) {
                console.warn('No testimonial slides found');
                return false;
            }

            let currentIndex = 0;
            let autoTimer = null;

            function updateCarousel() {
                testimonialCarousel.style.transform = `translateX(-${currentIndex * 100}%)`;
                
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

            // Event listeners dengan preventDefault untuk memastikan tidak ada konflik
            nextBtn.addEventListener("click", function(e) {
                e.preventDefault();
                e.stopPropagation();
                nextSlide();
                stopAutoSlide();
                startAutoSlide();
            }, false);
            
            prevBtn.addEventListener("click", function(e) {
                e.preventDefault();
                e.stopPropagation();
                prevSlide();
                stopAutoSlide();
                startAutoSlide();
            }, false);

            // Pause auto-slide saat hover
            const carouselContainer = testimonialCarousel.closest('.relative');
            if (carouselContainer) {
                carouselContainer.addEventListener('mouseenter', stopAutoSlide);
                carouselContainer.addEventListener('mouseleave', startAutoSlide);
            }

            // Initialize
            updateCarousel();
            startAutoSlide();
            
            console.log(`✅ Testimonial carousel initialized with ${totalSlides} slides`);
            return true;
        }

        // Coba init saat DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initTestimonialCarousel);
        } else {
            initTestimonialCarousel();
        }

        // Juga coba setelah window load (fallback)
        window.addEventListener('load', function() {
            if (!window.__testimonialCarouselReady) {
                initTestimonialCarousel();
                window.__testimonialCarouselReady = true;
            }
        });
    })();
</script>

<!-- Wave separator before Gallery (hidden) -->
<div class="relative -mt-4 hidden" aria-hidden="true">
  <svg class="block w-full h-14 text-[#f9fbff]" preserveAspectRatio="none" viewBox="0 0 1440 80" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
    <path d="M0,40 C240,90 480,-10 720,40 C960,90 1200,-10 1440,40 L1440,80 L0,80 Z"></path>
  </svg>
  <div class="h-4 -mt-1 bg-gradient-to-b from-white to-[#f9fbff]"></div>
  <div class="h-2 bg-[#f9fbff]"></div>
  <div class="h-2 bg-[#eef2ff]"></div>
  <div class="h-2 bg-white"></div>
  <div class="h-2 bg-[#f9fbff]"></div>
  <div class="h-2 bg-[#eef2ff]"></div>
</div>

<section class="relative z-10 py-24 bg-gradient-to-br from-gray-100 via-gray-50 to-gray-200" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
    <div class="max-w-7xl mx-auto px-4">
        @php
            $galleryItems = ($albums ?? collect())->take(5)->map(function($album){
                $src = $album->media->first()
                    ? asset('storage/'.$album->media->first()->file_path)
                    : asset('storage/images/dummy.png');
                return [
                    'id' => $album->id,
                    'src' => $src,
                    'title' => $album->title ?? 'Untitled',
                    'author' => optional($album->category)->name ?? 'Uploader',
                    'category' => optional($album->category)->name ?? 'Kategori',
                    'description' => Str::limit(strip_tags($album->description ?? ''), 100, '...'),
                    'url'  => route('gallery.show', $album->id),
                ];
            })->values()->all();
            
            if (count($galleryItems) === 0) {
                $galleryItems = [
                    ['id'=>null,'src' => asset('storage/images/dummy.png'), 'title' => 'Gallery', 'author' => 'Uploader', 'category' => 'Kategori', 'description' => 'Dokumentasi kegiatan sekolah', 'url'=> route('gallery.index')],
                ];
            }
            
            // Ensure 5 items
            $items = [];
            for ($i=0; $i<5; $i++) { 
                $items[] = $galleryItems[$i % count($galleryItems)]; 
            }
        @endphp

        <div class="gallery-container relative bg-white/60 backdrop-blur-sm rounded-3xl p-8 md:p-12 shadow-2xl border border-white/80 overflow-visible" data-aos="fade-up" data-aos-duration="1000">
            <div class="text-center mb-4 -mb-2">
                <h2 class="text-4xl font-extrabold text-gray-800 drop-shadow-lg" data-aos="fade-down" data-aos-duration="800">
                    Gallery
                </h2>
            </div>
            <!-- Gallery Cards Container -->
            <div class="relative h-[450px] sm:h-[500px] md:h-[550px] lg:h-[600px] flex items-center justify-center overflow-visible" id="gallery-stage" data-aos="fade-up" data-aos-delay="150">
                @foreach($items as $i => $it)
                    <div class="gallery-card absolute transition-all duration-500 ease-in-out cursor-pointer" 
                         data-index="{{ $i }}"
                         data-title="{{ $it['title'] }}"
                         data-author="{{ $it['author'] }}"
                         data-category="{{ $it['category'] }}"
                         data-description="{{ $it['description'] }}"
                         data-url="{{ $it['url'] }}"
                         data-aos="fade-up"
                         data-aos-delay="{{ 150 + ($i * 80) }}">
                        <div class="gallery-card-inner relative">
                            <!-- Image Wrapper -->
                            <div class="gallery-image-wrapper rounded-2xl overflow-hidden shadow-xl relative">
                                <img src="{{ $it['src'] }}" 
                                     alt="{{ $it['title'] }}" 
                                     class="w-[180px] h-[280px] sm:w-[220px] sm:h-[340px] md:w-[240px] md:h-[360px] lg:w-[260px] lg:h-[400px] object-cover rounded-xl">
                                
                                <!-- Gradient overlay halus - appears on press -->
                                <div class="gallery-press-overlay absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/70 opacity-0 transition-all duration-300 pointer-events-none rounded-xl z-10"></div>
                                
                                <!-- Info Content Inside Card - appears on press -->
                                <div class="gallery-info-content absolute inset-0 flex flex-col justify-end p-4 opacity-0 transform translate-y-4 transition-all duration-300 pointer-events-none z-20">
                                    <!-- Category Badge -->
                                    <div class="mb-2">
                                        <span class="inline-block bg-gradient-to-r from-[#d97706]/90 to-[#b86205]/90 backdrop-blur-sm text-white px-3 py-1.5 rounded-full text-xs font-semibold shadow-lg">
                                            <span class="gallery-category-text">{{ $it['category'] }}</span>
                                        </span>
                                    </div>
                                    <!-- Title -->
                                    <h4 class="gallery-info-title text-base md:text-lg font-bold mb-2 text-white drop-shadow-lg line-clamp-1">
                                        {{ $it['title'] }}
                                    </h4>
                                    <!-- Description/Caption -->
                                    <p class="gallery-info-description text-xs md:text-sm text-white/95 drop-shadow-md line-clamp-2 leading-relaxed">
                                        {{ $it['description'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Navigation Buttons -->
            <div class="flex items-center justify-center gap-3 mt-8">
                <button id="gallery-prev" class="gallery-nav-btn gallery-nav-btn-left rounded-xl w-12 h-12 flex items-center justify-center bg-gray-300 hover:bg-gray-400 transition-colors shadow-lg">
                    <svg class="w-6 h-6 text-[#d97706]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button id="gallery-next" class="gallery-nav-btn gallery-nav-btn-right rounded-xl w-12 h-12 flex items-center justify-center bg-[#d97706] hover:bg-[#b86205] transition-colors shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <style>
        /* Hero Carousel Optimasi */
        .hero-carousel-track {
            transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform;
        }

        .hero-slide {
            will-change: transform, opacity;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            transform: translateZ(0);
        }

        .hero-slide-active {
            opacity: 1;
            transform: scale(1);
            transition: opacity 1s ease, transform 1s ease;
        }

        .hero-slide-inactive {
            opacity: 0.45;
            transform: scale(0.95);
            transition: opacity 1s ease, transform 1s ease;
        }

        /* Testimonial Carousel Optimasi dengan Efek Slide */
        .testimonial-carousel-track {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform;
            display: flex;
        }

        .testimonial-slide {
            will-change: transform, opacity;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            transform: translateZ(0);
            min-width: 100%;
            flex-shrink: 0;
        }

        .testimonial-slide-active {
            opacity: 1 !important;
            transform: scale(1) translateY(0) !important;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .testimonial-slide-inactive {
            opacity: 0.6 !important;
            transform: scale(0.98) translateY(10px) !important;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        /* Pastikan button bisa diklik */
        #testimonial-prev,
        #testimonial-next {
            pointer-events: auto !important;
            cursor: pointer !important;
            z-index: 30 !important;
        }

        .gallery-container {
            perspective: 1200px;
            overflow: visible !important;
        }

        .gallery-stage {
            transform-style: preserve-3d;
            overflow: visible !important;
            width: 100%;
        }

        .gallery-card {
            transform-origin: center center;
            transition: all 0.6s ease-in-out;
        }

        .gallery-card-inner {
            position: relative;
        }

        .gallery-image-wrapper {
            transition: all 0.5s ease;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        /* Remove all borders */
        .gallery-image-wrapper {
            border: none !important;
            padding: 0 !important;
            background: transparent !important;
        }

        .gallery-card:hover .gallery-image-wrapper,
        .gallery-card.is-pressed .gallery-image-wrapper {
            transform: scale(1.05);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        /* Gradient overlay halus - appears on press */
        .gallery-press-overlay {
            transition: all 0.3s ease;
        }

        .gallery-card.is-pressed .gallery-press-overlay {
            opacity: 1 !important;
        }

        /* Info Content Inside Card - appears on press */
        .gallery-info-content {
            transition: all 0.3s ease;
        }

        .gallery-card.is-pressed .gallery-info-content {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }

        /* Show info content for center card on hover */
        .gallery-card.is-center:hover .gallery-press-overlay,
        .gallery-card.is-center:hover .gallery-info-content {
            opacity: 1;
            transform: translateY(0);
        }

        /* Remove white separator and any dividers */
        .gallery-card::after,
        .gallery-card::before {
            display: none !important;
        }

        /* Remove any borders or outlines that might create separator effect */
        .gallery-card,
        .gallery-card-inner,
        .gallery-image-wrapper {
            border: none !important;
            outline: none !important;
            margin: 0 !important;
            padding: 0 !important;
            background: transparent !important;
        }

        .gallery-image-wrapper img {
            border: none !important;
            outline: none !important;
            display: block;
        }

        /* Gallery stage dengan overflow untuk slide geser */
        #gallery-stage {
            overflow: visible;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .gallery-image-wrapper img {
                width: 160px !important;
                height: 250px !important;
            }
        }

        @media (min-width: 641px) and (max-width: 768px) {
            .gallery-image-wrapper img {
                width: 200px !important;
                height: 310px !important;
            }
        }

    </style>

    <script>
        (function() {
            const stage = document.getElementById('gallery-stage');
            const cards = Array.from(stage.querySelectorAll('.gallery-card'));
            const prevBtn = document.getElementById('gallery-prev');
            const nextBtn = document.getElementById('gallery-next');
            
            if (cards.length === 0) return;

            let currentIndex = 2; // Start with center card

            function updatePositions() {
                cards.forEach((card, i) => {
                    const relativePos = (i - currentIndex + cards.length) % cards.length;
                    const data = card.dataset;
                    const categoryText = card.querySelector('.gallery-category-text');
                    const titleText = card.querySelector('.gallery-info-title');
                    const descriptionText = card.querySelector('.gallery-info-description');
                    
                    // Update info box content for all cards
                    if (categoryText) {
                        categoryText.textContent = data.category || 'Kategori';
                    }
                    if (titleText) {
                        titleText.textContent = data.title || 'Gallery';
                    }
                    if (descriptionText) {
                        descriptionText.textContent = data.description || '';
                    }

                    // Position calculations - 5 card horizontal dengan slide geser
                    let left, transform, zIndex, opacity, scale;
                    
                    // Tampilkan 5 card sekaligus (2 kiri, center, 2 kanan) - semua terlihat penuh
                    if (relativePos === 0) {
                        // Center card - paling besar
                        left = '50%';
                        transform = 'translateX(-50%) translateY(0)';
                        zIndex = 5;
                        opacity = 1;
                        scale = 1.05;
                        card.style.pointerEvents = 'auto';
                    } else if (relativePos === 1 || relativePos === cards.length - 1) {
                        // Card di samping center (kiri/kanan)
                        const isLeft = relativePos === cards.length - 1;
                        left = isLeft ? '32%' : '68%';
                        transform = 'translateX(-50%) translateY(0)';
                        zIndex = 3;
                        opacity = 0.85;
                        scale = 0.9;
                        card.style.pointerEvents = 'auto';
                    } else if (relativePos === 2 || relativePos === cards.length - 2) {
                        // Card paling luar (kiri/kanan) - disesuaikan agar terlihat penuh
                        const isLeft = relativePos === cards.length - 2;
                        left = isLeft ? '18%' : '82%';
                        transform = 'translateX(-50%) translateY(0)';
                        zIndex = 2;
                        opacity = 0.7;
                        scale = 0.8;
                        card.style.pointerEvents = 'auto';
                    } else {
                        // Card yang tidak terlihat (di belakang) - sama seperti card paling luar tapi hidden
                        const isLeft = relativePos === cards.length - 3 || relativePos === 3;
                        left = isLeft ? '18%' : '82%';
                        transform = 'translateX(-50%) translateY(0)';
                        zIndex = 1;
                        opacity = 0;
                        scale = 0.8;
                        card.style.pointerEvents = 'none';
                    }

                    card.style.left = left;
                    card.style.transform = `${transform} scale(${scale})`;
                    card.style.zIndex = zIndex;
                    card.style.opacity = opacity;
                });
            }

            function rotate(direction) {
                currentIndex = (currentIndex + direction + cards.length) % cards.length;
                updatePositions();
            }

            // Press effect for cards
            cards.forEach(card => {
                card.addEventListener('pointerdown', function() {
                    card.classList.add('is-pressed');
                });
                
                ['pointerup', 'pointerleave', 'pointercancel'].forEach(ev => {
                    card.addEventListener(ev, function() {
                        card.classList.remove('is-pressed');
                    });
                });

                // Click to navigate
                card.addEventListener('click', function() {
                    const url = card.dataset.url;
                    if (url && card.classList.contains('is-center')) {
                        window.location.href = url;
                    }
                });
            });

            // Update center card class
            function updateCenterCard() {
                cards.forEach((card, i) => {
                    const relativePos = (i - currentIndex + cards.length) % cards.length;
                    if (relativePos === 0) {
                        card.classList.add('is-center');
                    } else {
                        card.classList.remove('is-center');
                    }
                });
            }

            // Auto-slide functionality
            let autoSlideInterval;
            
            function startAutoSlide() {
                autoSlideInterval = setInterval(() => {
                    rotate(1);
                    updateCenterCard();
                }, 6000); // 6 detik
            }
            
            function stopAutoSlide() {
                if (autoSlideInterval) {
                    clearInterval(autoSlideInterval);
                }
            }
            
            function resetAutoSlide() {
                stopAutoSlide();
                startAutoSlide();
            }

            prevBtn.addEventListener('click', () => {
                rotate(-1);
                updateCenterCard();
                resetAutoSlide();
            });
            nextBtn.addEventListener('click', () => {
                rotate(1);
                updateCenterCard();
                resetAutoSlide();
            });

            // Pause auto-slide on hover
            const galleryContainer = document.querySelector('.gallery-container');
            if (galleryContainer) {
                galleryContainer.addEventListener('mouseenter', stopAutoSlide);
                galleryContainer.addEventListener('mouseleave', startAutoSlide);
            }

            // Initialize
            updatePositions();
            updateCenterCard();
            startAutoSlide();
        })();
    </script>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.news-card').forEach(function(card){
      card.addEventListener('pointerdown', function(){ card.classList.add('is-press'); });
      const clear = function(){ card.classList.remove('is-press'); };
      card.addEventListener('pointerup', clear);
      card.addEventListener('pointerleave', clear);
      card.addEventListener('pointercancel', clear);
    });
  });
</script>
</section>

 

{{-- ================= Berita & Acara ================= --}}
<section class="py-24 relative z-10" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
    <h2 class="text-4xl font-extrabold text-center mb-16 text-gray-800 drop-shadow-lg" data-aos="fade-down" data-aos-duration="800">
        Berita & Acara
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
        @php
            $bigCard = $news->first();
            $smallCards = $news->skip(1)->take(2);
        @endphp

        <!-- Big Card 3D -->
        @if($bigCard)
        <div class="relative md:col-span-2 perspective" data-aos="zoom-in">
            <div class="news-card relative h-80 sm:h-96 md:h-[28rem] rounded-3xl shadow-2xl overflow-hidden transform transition-transform duration-700 hover:scale-[1.02] hover:shadow-[0_20px_60px_rgba(0,0,0,0.3)]">
                
                @if($bigCard->image)
                    <img src="{{ asset('storage/' . $bigCard->image) }}" alt="{{ $bigCard->title }}" 
                         class="h-full w-full object-cover object-center transition-transform duration-700 hover:scale-105 brightness-90">
                @else
                    <div class="h-full w-full bg-gray-300 flex items-center justify-center text-gray-500">
                        Tidak ada gambar
                    </div>
                @endif

                <!-- Overlay gelap agar teks terlihat -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-black/10 flex flex-col justify-end p-6 news-overlay">
                    <h3 class="text-2xl sm:text-3xl font-bold mb-3 text-white break-words line-clamp-2 drop-shadow-lg">
                        {{ Str::limit($bigCard->title, 150, '...') }}
                    </h3>
                    <p class="text-gray-200 line-clamp-3 drop-shadow">
                        {{ Str::limit(strip_tags($bigCard->content), 150, '...') }}
                    </p>

                    <!-- Tombol teks gradient premium -->
                    <a href="{{ route('news.show', $bigCard) }}" 
                       class="inline-block mt-4 font-semibold text-transparent bg-clip-text bg-gradient-to-r from-[#2C5364] to-[#0F2027] transition-all duration-300 transform hover:scale-105 hover:underline flex items-center gap-2">
                        Baca Selengkapnya
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Small Cards 3D -->
        <div class="space-y-6 md:space-y-8">
            @forelse($smallCards as $index => $item)
            <div class="relative perspective" data-aos="fade-left" @if($index === 1) data-aos-delay="200" @endif>
                <div class="news-card bg-white/70 backdrop-blur-3xl rounded-2xl shadow-xl p-4 sm:p-5 transform transition-transform duration-700 hover:scale-[1.02] hover:shadow-[0_15px_45px_rgba(0,0,0,0.25)] relative">
                    <h3 class="font-bold text-base sm:text-lg mb-2 text-gray-900 break-words line-clamp-2">
                        {{ $item->title }}
                    </h3>
                    <p class="text-gray-700 line-clamp-3">
                        {{ Str::limit(strip_tags($item->content), 120, '...') }}
                    </p>

                    <!-- Tombol teks gradient premium -->
                    <a href="{{ route('news.show', $item) }}" 
                       class="inline-block mt-2 font-semibold text-transparent bg-clip-text bg-gradient-to-r from-[#2C5364] to-[#0F2027] transition-all duration-300 transform hover:scale-105 hover:underline flex items-center gap-2">
                        Baca Selengkapnya
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
            @empty
                <p class="text-gray-400 text-center text-lg mt-4">Belum ada berita tersedia.</p>
            @endforelse
        </div>
    </div>
</section>


 



{{-- ================= Partner & Sponsor ================= --}}
<section class="py-24 bg-white/60 backdrop-blur-3xl rounded-3xl shadow-inner relative z-10 overflow-hidden" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
    <h2 class="text-4xl font-extrabold text-center mb-16 text-gray-800 drop-shadow-lg" data-aos="fade-down" data-aos-duration="800">
        Partner & Sponsor
    </h2>

    <div class="relative overflow-hidden h-60">
        <div class="flex partner-slider gap-8">
            {{-- Looping asli --}}
            @foreach($partners as $partner)
            <div class="flex-shrink-0 w-44 bg-white/50 backdrop-blur-xl p-5 rounded-3xl shadow-2xl flex flex-col items-center justify-center">
                <img src="{{ $partner->logo && file_exists(public_path('storage/' . $partner->logo)) ? asset('storage/' . $partner->logo) : asset('storage/images/dummy.png') }}"
                     alt="{{ $partner->name }}"
                     class="h-16 mx-auto transition duration-500">
                <span class="mt-3 text-center text-sm font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#4F6C7D] via-[#2C5364] to-[#0F2027] animate-gradient-x">
                    {{ $partner->name }}
                </span>
            </div>
            @endforeach

            {{-- Duplikasi untuk seamless scroll --}}
            @foreach($partners as $partner)
            <div class="flex-shrink-0 w-44 bg-white/50 backdrop-blur-xl p-5 rounded-3xl shadow-2xl flex flex-col items-center justify-center">
                <img src="{{ $partner->logo && file_exists(public_path('storage/' . $partner->logo)) ? asset('storage/' . $partner->logo) : asset('storage/images/dummy.png') }}"
                     alt="{{ $partner->name }}"
                     class="h-16 mx-auto transition duration-500">
                <span class="mt-3 text-center text-sm font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#4F6C7D] via-[#2C5364] to-[#0F2027] animate-gradient-x">
                    {{ $partner->name }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
/* Infinite continuous scroll to right without reset */
.partner-slider {
    display: flex;
    width: max-content;
    animation: scroll-right-continuous 15s linear infinite; /* durasi bisa diubah lebih cepat */
}

.partner-slider:hover {
    animation-play-state: paused; /* pause saat hover */
}

@keyframes scroll-right-continuous {
    0% { transform: translateX(-50%); } /* mulai dari setengah konten (duplikasi) */
    100% { transform: translateX(0); }  /* bergerak ke kanan secara kontinu */
}

/* Gradient animasi untuk nama partner */
@keyframes gradient-x {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.animate-gradient-x {
    background-size: 200% 200%;
    animation: gradient-x 5s ease infinite;
}

/* Hapus zoom hover, tetap flat card */
.partner-slider > div:hover {
    transform: none;
}
</style>

<style>
  /* News card standout + press gradient */
  .news-card { border: 1px solid rgba(15,23,42,0.06); }
  .news-card::before { content:""; position:absolute; inset:-1px; border-radius:inherit; pointer-events:none;
    background: linear-gradient(90deg, rgba(99,102,241,0.28), rgba(59,130,246,0.28), rgba(16,185,129,0.28));
    opacity: 0; transition: opacity .25s ease; mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
    -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
    padding: 1px; -webkit-mask-composite: xor; mask-composite: exclude; }
  .news-card:hover::before { opacity: .6; }
  .news-card.is-press { transform: scale(0.995); }
  .news-card.is-press::before { opacity: .95; }
  /* Press-darken for big card overlay */
  .news-overlay { transition: background .22s ease; }
  .news-card.is-press .news-overlay { background: linear-gradient(to top, rgba(0,0,0,0.72), rgba(0,0,0,0.22)); }
</style>
<style>
/* Shine sweep used in homepage gallery cards */
.shine-mask {
    background: linear-gradient(110deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0) 35%, rgba(255,255,255,0.28) 45%, rgba(255,255,255,0.06) 55%, rgba(255,255,255,0) 70%);
    background-size: 200% 100%;
    animation: shine-sweep 2.2s cubic-bezier(0.4, 0.0, 0.2, 1) infinite;
}

@keyframes shine-sweep {
    0% { background-position: -100% 0; }
    100% { background-position: 200% 0; }
}
</style>
</style>

<style>
/* Animated gradient bar used under the gallery grid */
.animate-line-glow {
  animation: line-glow 4s linear infinite;
  background-size: 200% 100%;
}

@keyframes line-glow {
  0% { transform: translateX(-33%); opacity: 0.9; }
  50% { opacity: 1; }
  100% { transform: translateX(100%); opacity: 0.9; }
}
</style>

<style>
/* Homepage gallery slider visuals */
#home-gallery-track { will-change: transform; }
#home-gallery-track.is-sliding .home-gallery-item { transition: opacity 0.7s ease, filter 0.7s ease; }
.home-gallery-item { opacity: 0.85; filter: saturate(0.95); }
.home-gallery-item.is-active { opacity: 1; filter: saturate(1); }
.home-gallery-item.is-dim { opacity: 0.6; filter: saturate(0.85); }

/* Pulse glow arrow buttons */
.pulse-glow-btn { position: absolute; overflow: visible; }
.pulse-glow-btn::before {
  content: '';
  position: absolute; inset: -6px;
  border-radius: 9999px;
  background: radial-gradient(40% 40% at 50% 50%, rgba(99,102,241,0.35), rgba(34,211,238,0.15), transparent 70%);
  filter: blur(6px);
  opacity: 0.7;
  animation: pulse-glow 1.8s ease-in-out infinite;
}

@keyframes pulse-glow {
  0%, 100% { transform: scale(1); opacity: 0.6; }
  50% { transform: scale(1.08); opacity: 0.9; }
}

/* Title sheen animation */
.animate-title-sheen {
  background-size: 200% auto;
  animation: title-sheen 5s ease-in-out infinite;
}
@keyframes title-sheen {
  0% { background-position: 0% 50%; filter: drop-shadow(0 6px 18px rgba(79,70,229,0.15)); }
  50% { background-position: 100% 50%; filter: drop-shadow(0 8px 24px rgba(34,211,238,0.22)); }
  100% { background-position: 0% 50%; filter: drop-shadow(0 6px 18px rgba(16,185,129,0.18)); }
}
</style>





@endsection
{{-- Script Lucide --}}
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>

{{-- Refresh AOS setelah semua konten dimuat (tidak re-init, hanya refresh) --}}
<script>
    // Refresh AOS setelah window load untuk memastikan semua elemen terdeteksi
    window.addEventListener('load', function() {
        if (typeof AOS !== 'undefined') {
            AOS.refresh();
        }
    });
</script>