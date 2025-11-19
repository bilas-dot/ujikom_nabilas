@extends('layouts.app')

@section('title', 'Berita')

@section('content')
    <div class="relative max-w-7xl mx-auto py-16 px-4">

        <!-- Background particle (opsional) -->
        <div id="particles-container" class="absolute inset-0 -z-10"></div>

        <h1 class="text-4xl md:text-5xl font-extrabold text-center mb-12 text-[#2C5364] tracking-wide" data-aos="fade-down">
            Berita Terbaru
        </h1>

        <div class="grid md:grid-cols-3 gap-8">
            @forelse($news as $item)
                        <div class="relative group perspective" data-aos="fade-up">
                            <div
                                class="relative h-96 rounded-2xl shadow-2xl overflow-hidden transform transition-transform duration-700 group-hover:rotate-y-6 group-hover:-translate-y-2">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                                        class="h-full w-full object-cover object-center scale-100 group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="h-full w-full bg-gray-200 flex items-center justify-center text-gray-500">
                                        Tidak ada gambar
                                    </div>
                                @endif

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-100 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
                                    <h2 class="text-white text-2xl font-bold mb-2">{{ $item->title }}</h2>
                                    <p class="text-gray-300 line-clamp-3 mb-4">{{ Str::limit(strip_tags($item->content), 120, '...') }}
                                    </p>
                                    <a href="{{ route('news.show', $item) }}" class="inline-block font-semibold text-gradient bg-gradient-to-r from-[#4FD1C5] to-[#81E6D9] bg-clip-text text-transparent
                 transition-all duration-300">
                                        Baca Selengkapnya &rarr;
                                    </a>

                                </div>
                            </div>
                        </div>
            @empty
                <p class="col-span-3 text-center text-gray-400 text-lg mt-20">Belum ada berita tersedia.</p>
            @endforelse
        </div>

        <div class="mt-12 flex justify-center space-x-2">
            {{ $news->links() }}
        </div>

    </div>
@endsection