@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 relative overflow-hidden">
    <!-- Animated background elements -->
    <div class="absolute inset-0 -z-10">
        <div class="bg-gradient-to-r from-[#66fcf1]/5 to-[#45a29e]/5 blur-3xl rounded-full w-96 h-96 absolute -top-48 -left-48 animate-float-slow"></div>
        <div class="bg-gradient-to-r from-[#45a29e]/5 to-[#2C5364]/5 blur-3xl rounded-full w-80 h-80 absolute top-1/2 -right-40 animate-float-slower"></div>
        <div class="bg-gradient-to-r from-gray-200/30 to-gray-300/30 blur-3xl rounded-full w-64 h-64 absolute bottom-20 left-1/3 animate-pulse"></div>
    </div>

    <div class="max-w-7xl mx-auto py-16 px-4 relative">
        <!-- Header Section -->
        <div class="text-center mb-16" data-aos="fade-up">
           <h1 class="text-4xl md:text-5xl font-extrabold mb-6">
                <span class="text-gray-900">Gallery</span>
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-purple-600 to-blue-600 ml-2">
                    {{ $setting && $setting->school_name ? $setting->school_name : 'Nama Sekolah' }}
                </span>
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Jelajahi koleksi memukau dari momen-momen terbaik sekolah kami
            </p>
        </div>

        <!-- Albums Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" data-aos="fade-up" data-aos-delay="200">
    @foreach($albums as $index => $album)
        <div class="group relative" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
            <!-- Card Container -->
            <div class="relative h-full">
                <!-- Glassmorphism Background -->
                <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-800/10 to-blue-900/10 rounded-2xl blur opacity-75 group-hover:opacity-100 transition duration-500"></div>
                
                <!-- Main Card -->
                <div class="relative bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl overflow-hidden h-full transform transition-all duration-500 group-hover:scale-105 group-hover:shadow-2xl group-hover:shadow-blue-900/20">
                    <a href="{{ route('gallery.show', $album->id) }}" class="block h-full">
                        <!-- Image Container -->
                        <div class="relative h-64 overflow-hidden">
                            @if($album->media->first())
                                <img src="{{ asset('storage/' . $album->media->first()->file_path) }}" 
                                     alt="{{ $album->title }}" 
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                
                                <!-- Overlay Gradient -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
                                
                                <!-- Media Count Badge -->
                                <div class="absolute top-4 right-4 bg-black/50 backdrop-blur-sm text-white px-3 py-1 rounded-full text-sm font-medium opacity-0 group-hover:opacity-100 transition duration-500">
                                    {{ $album->media->count() }} media
                                </div>
                                
                                <!-- Play Icon for Videos -->
                                @if(pathinfo($album->media->first()->file_path, PATHINFO_EXTENSION) === 'mp4')
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300">
                                            <svg class="w-8 h-8 text-white ml-1" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z"/>
                                            </svg>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-800/50 to-gray-900/50 flex items-center justify-center">
                                    <div class="text-center text-white/60">
                                        <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-sm">Tidak ada media</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <h2 class="font-bold text-xl text-gray-800 mb-2 group-hover:text-blue-800 transition duration-300 line-clamp-1">
                                {{ $album->title }}
                            </h2>
                            
                            <!-- Category Badge -->
                            <div class="inline-block bg-blue-900/20 text-blue-900 px-3 py-1 rounded-full text-sm font-medium mb-3">
                                {{ $album->category->name }}
                            </div>
                            
                            <p class="text-gray-600 text-sm leading-relaxed line-clamp-2 mb-4">
                                {{ $album->description }}
                            </p>
                            
                            <!-- View More Arrow -->
                            <div class="flex items-center text-blue-900 text-sm font-medium group-hover:translate-x-2 transition duration-300">
                                <span>Lihat Album</span>
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>


        <!-- Empty State -->
        @if($albums->isEmpty())
            <div class="text-center py-20" data-aos="fade-up">
                <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-r from-[#66fcf1]/10 to-[#45a29e]/10 backdrop-blur-xl rounded-full flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Belum Ada Album</h3>
                <p class="text-gray-600 max-w-md mx-auto">Gallery akan segera diisi dengan koleksi foto dan video terbaik dari sekolah kami.</p>
            </div>
        @endif
    </div>
</div>

<style>
    @keyframes float-slow { 
        0%, 100% { transform: translateY(0) translateX(0); } 
        50% { transform: translateY(-20px) translateX(10px); } 
    }
    @keyframes float-slower { 
        0%, 100% { transform: translateY(0) translateX(0); } 
        50% { transform: translateY(14px) translateX(-10px); } 
    }
    .animate-float-slow { animation: float-slow 10s ease-in-out infinite; }
    .animate-float-slower { animation: float-slower 14s ease-in-out infinite; }
    .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>
@endsection
