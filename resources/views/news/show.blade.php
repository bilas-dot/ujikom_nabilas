@extends('layouts.app')

@section('title', $news->title)

@section('content')
<div class="relative max-w-7xl mx-auto py-12 px-4 grid grid-cols-1 md:grid-cols-3 gap-8">

    {{-- Background Particle --}}
    <div id="particles-container" class="absolute inset-0 -z-10"></div>

    {{-- ====================== Kiri: Berita Utama ====================== --}}
    <div class="md:col-span-2 space-y-6">

        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-[#2C5364] break-words leading-tight" data-aos="fade-down">
            {{ $news->title }}
        </h1>
        <p class="text-gray-500 text-sm sm:text-base" data-aos="fade-down" data-aos-delay="100">
            Dipublikasikan pada @php
                $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $day = $news->created_at->format('d');
                $month = (int)$news->created_at->format('n');
                $year = $news->created_at->format('Y');
            @endphp
            {{ $day }} {{ $months[$month] }} {{ $year }}
        </p>

        {{-- Image --}}
        @if($news->image)
            <div class="overflow-hidden rounded-2xl shadow-2xl" data-aos="zoom-in">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}"
                     class="w-full max-h-[60vh] object-contain sm:object-cover object-center transition-transform duration-700 hover:scale-105">
            </div>
        @endif

        {{-- Views & Share --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-gray-500" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zm0 13c-3.04 0-5.5-2.46-5.5-5.5S8.96 6.5 12 6.5 17.5 8.96 17.5 12 15.04 17.5 12 17.5zm0-9a3.5 3.5 0 100 7 3.5 3.5 0 000-7z"/>
                </svg>
                <span id="news-views">{{ $news->views }}</span> Views
            </div>

           <div class="flex space-x-4">
                    {{-- WhatsApp --}}
                    <a href="https://wa.me/?text={{ urlencode($news->title . ' ' . request()->fullUrl()) }}" target="_blank"
                        class="group relative flex items-center justify-center p-2 rounded-full bg-gradient-to-br from-green-400 to-green-600 hover:scale-110 hover:shadow-lg hover:shadow-green-500/50 transition-all duration-300">
                        <svg class="w-5 h-5 text-white transition-transform duration-300 group-hover:rotate-6"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M20.52 3.48A11.91 11.91 0 0012 0C5.37 0 0 5.37 0 12c0 2.11.55 4.16 1.59 5.97L0 24l6.2-1.63A11.94 11.94 0 0012 24c6.63 0 12-5.37 12-12 0-3.19-1.24-6.2-3.48-8.52zM12 21.5a9.48 9.48 0 01-4.82-1.3l-.34-.2-3.68.97.99-3.59-.22-.37A9.5 9.5 0 1121.5 12c0 5.24-4.26 9.5-9.5 9.5zm5.43-6.7c-.3-.15-1.77-.88-2.04-.98-.27-.1-.47-.15-.67.15s-.77.98-.94 1.18c-.17.2-.35.22-.65.07s-1.27-.47-2.42-1.49c-.9-.8-1.5-1.79-1.68-2.09-.18-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.48-.5-.67-.51-.17-.01-.37-.01-.57-.01s-.52.08-.8.38c-.28.3-1.07 1.04-1.07 2.53s1.1 2.94 1.25 3.14c.15.2 2.17 3.32 5.26 4.65.74.32 1.31.51 1.76.65.74.23 1.42.2 1.96.12.59-.09 1.77-.73 2.01-1.43.25-.7.25-1.29.18-1.42-.07-.13-.27-.22-.57-.37z" />
                        </svg>
                    </a>

                    {{-- Facebook --}}
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                        target="_blank"
                        class="group relative flex items-center justify-center p-2 rounded-full bg-gradient-to-br from-blue-400 to-blue-700 hover:scale-110 hover:shadow-lg hover:shadow-blue-500/50 transition-all duration-300">
                        <svg class="w-5 h-5 text-white transition-transform duration-300 group-hover:-rotate-6"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.99 3.66 9.12 8.44 9.88v-6.99H7.9v-2.89h2.54V9.41c0-2.51 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.87h2.78l-.44 2.89h-2.34v6.99C18.34 21.12 22 16.99 22 12z" />
                        </svg>
                    </a>

                    {{-- Instagram --}}
                    <a href="https://www.instagram.com/?url={{ urlencode(request()->fullUrl()) }}" target="_blank"
                        class="group relative flex items-center justify-center p-2 rounded-full bg-gradient-to-br from-pink-400 via-purple-500 to-yellow-400 hover:scale-110 hover:shadow-lg hover:shadow-pink-400/50 transition-all duration-300">
                        <svg class="w-5 h-5 text-white transition-transform duration-300 group-hover:rotate-12"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm5.5-2a1.5 1.5 0 11-3 .001 1.5 1.5 0 013-.001z" />
                        </svg>
                    </a>

                    {{-- Twitter/X --}}
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($news->title) }}"
                        target="_blank"
                        class="group relative flex items-center justify-center p-2 rounded-full bg-gradient-to-br from-blue-300 to-blue-500 hover:scale-110 hover:shadow-lg hover:shadow-blue-400/50 transition-all duration-300">
                        <svg class="w-5 h-5 text-white transition-transform duration-300 group-hover:-rotate-12"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23 3a10.9 10.9 0 01-3.14 1.53A4.48 4.48 0 0022.4.36a9.06 9.06 0 01-2.88 1.1A4.52 4.52 0 0012 5.5c0 .35.04.69.11 1.02A12.84 12.84 0 013 4.1a4.52 4.52 0 001.4 6.04A4.42 4.42 0 012 9.7v.06a4.52 4.52 0 003.63 4.44c-.44.12-.9.18-1.38.18-.33 0-.66-.03-.97-.09a4.52 4.52 0 004.22 3.14A9.05 9.05 0 012 19.54 12.8 12.8 0 008.29 21c7.55 0 11.68-6.26 11.68-11.68 0-.18-.01-.36-.02-.54A8.36 8.36 0 0023 3z" />
                        </svg>
                    </a>

                    {{-- Telegram --}}
                    <a href="https://t.me/share/url?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($news->title) }}"
                        target="_blank"
                        class="group relative flex items-center justify-center p-2 rounded-full bg-gradient-to-br from-sky-400 to-sky-600 hover:scale-110 hover:shadow-lg hover:shadow-sky-400/50 transition-all duration-300">
                        <svg class="w-5 h-5 text-white transition-transform duration-300 group-hover:rotate-3"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M9.964 15.569l-.395 4.08c.566 0 .81-.242 1.104-.533l2.652-2.486 5.5 4.034c1.009.556 1.727.264 1.986-.933l3.595-16.84c.325-1.515-.548-2.106-1.527-1.741L1.514 9.642c-1.467.572-1.445 1.393-.25 1.766l5.88 1.837L18.7 6.28c.588-.372 1.12-.167.68.205" />
                        </svg>
                    </a>
                </div>
        </div>

        {{-- Content --}}
        <div class="prose prose-sm sm:prose lg:prose-lg max-w-none text-gray-700 mt-6" data-aos="fade-up" data-aos-delay="300">
            {!! nl2br(e($news->content)) !!}
        </div>

        {{-- Previous & Next --}}
        <div class="flex justify-between mt-12 text-sm sm:text-base">
            @if($previous)
                <a href="{{ route('news.show', $previous) }}"
                   class="inline-block font-semibold bg-gradient-to-r from-[#0F2027] to-[#2C5364] bg-clip-text text-transparent transition-all duration-300">
                    &larr; Sebelumnya
                </a>
            @endif

            @if($next)
                <a href="{{ route('news.show', $next) }}"
                   class="inline-block font-semibold bg-gradient-to-r from-[#0F2027] to-[#2C5364] bg-clip-text text-transparent transition-all duration-300">
                    Berikutnya &rarr;
                </a>
            @endif
        </div>
    </div>

    {{-- ====================== Kanan: Berita Lainnya ====================== --}}
    <div class="md:col-span-1 space-y-6">
        <h3 class="text-xl sm:text-2xl font-bold text-[#2C5364]" data-aos="fade-down">Berita Lainnya</h3>

        @foreach($otherNews as $item)
            <a href="{{ route('news.show', $item) }}"
               class="block rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition hover:translate-x-1 hover:translate-y-1 group"
               data-aos="fade-up" data-aos-delay="50">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                         class="w-full h-40 sm:h-36 object-cover object-center group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-36 bg-gray-200 flex items-center justify-center text-gray-500">
                        Tidak ada gambar
                    </div>
                @endif
                <div class="p-4">
                    <h4 class="font-semibold text-gray-800 group-hover:text-[#2C5364] transition">{{ $item->title }}</h4>
                    <p class="text-gray-500 text-xs sm:text-sm line-clamp-2">{{ Str::limit(strip_tags($item->content), 80, '...') }}</p>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection


@section('scripts')
    <script>
        const newsId = document.getElementById('news-views').dataset.id;

        // Update views real-time
        setInterval(() => {
            fetch(`/news/${newsId}/views`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('news-views').textContent = data.views;
                });
        }, 5000);
    </script>
@endsection