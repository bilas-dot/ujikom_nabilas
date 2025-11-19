@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    {{-- Background cinematic --}}
    <div class="fixed inset-0 -z-20 overflow-hidden bg-gradient-to-b from-indigo-50 via-white to-indigo-50">
        <div
            class="absolute w-[900px] h-[900px] bg-gradient-to-tr from-purple-400 via-blue-300 to-cyan-200 rounded-full blur-[300px] opacity-50 -top-64 -left-64 animate-pulse-slow">
        </div>
        <div
            class="absolute w-[1000px] h-[1000px] bg-gradient-to-tr from-pink-300 via-purple-200 to-indigo-300 rounded-full blur-[320px] opacity-50 -bottom-72 -right-72 animate-pulse-slow">
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-24 relative z-10">
        {{-- Hero Section --}}
        <div class="text-center mb-16" data-aos="fade-up" data-aos-delay="100">
    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">
        Tentang 
        <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
            {{ $setting && $setting->school_name ? $setting->school_name : 'Sekolah' }}
        </span>
    </h1>
    <p class="mt-4 text-base md:text-lg text-gray-700 max-w-3xl mx-auto">
        Mengenal lebih dekat profil, sejarah, visi & misi, serta tim profesional di balik
        {{ $setting && $setting->school_name ? $setting->school_name : 'Sekolah' }}.
    </p>
</div>


        {{-- Grid Sejarah & Visi/Misi --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

            {{-- Card Sejarah --}}
            <div class="group relative bg-white/60 backdrop-blur-3xl rounded-3xl border border-gray-200/40 shadow-[0_15px_60px_rgba(0,0,0,0.15)] transition-transform transform-gpu hover:-translate-y-4 hover:rotate-1 hover:scale-105 duration-700"
                data-aos="fade-right">
                <div
                    class="absolute inset-0 rounded-3xl bg-gradient-to-tr from-white/30 to-transparent opacity-50 group-hover:opacity-70 transition-all">
                </div>
                <div class="relative p-8 z-10">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-3">
                        <i data-lucide="book-open" class="w-6 h-6 text-purple-600"></i> Sejarah Sekolah
                    </h2>
                    <p class="text-gray-700 leading-relaxed">
                        {!! $profile->history ?? 'Belum ada sejarah yang diinput.' !!}
                    </p>
                </div>
            </div>

            {{-- Card Visi & Misi --}}

            <div class="group relative bg-white/60 backdrop-blur-3xl rounded-3xl border border-gray-200/40 shadow-[0_15px_60px_rgba(0,0,0,0.15)] transition-transform transform-gpu hover:-translate-y-4 hover:-rotate-1 hover:scale-105 duration-700"
                data-aos="fade-left">
                <div
                    class="absolute inset-0 rounded-3xl bg-gradient-to-tr from-white/30 to-transparent opacity-50 group-hover:opacity-70 transition-all">
                </div>
                <div class="relative p-8 z-10">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-3">
                        <i data-lucide="target" class="w-6 h-6 text-blue-600"></i> Visi & Misi
                    </h2>

                    {{-- Visi --}}
                    <div class="mb-4">
                        <h3 class="font-semibold text-gray-800 mb-2">Visi</h3>
                        <div class="text-gray-700 leading-relaxed">
                            {!! $profile->vision ?? 'Belum ada visi.' !!}
                        </div>
                    </div>

                    {{-- Misi --}}
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Misi</h3>
                        <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                            {!! $profile->mission ?? 'Belum ada misi.' !!}
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Struktur Organisasi Vertikal --}}
        <div class="mt-24" data-aos="fade-up" data-aos-delay="200">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-12 text-center">Struktur Organisasi</h2>

            {{-- Kepala Sekolah & Wakil --}}
            <div class="flex flex-col items-center mb-16">
                @foreach($staffs->whereIn('position', ['Kepala Sekolah', 'Wakil']) as $leader)
                    <div class="flex flex-col items-center mb-6">
                        <img src="{{ $leader->photo ? asset('storage/' . $leader->photo) : asset('storage/images/dummy.png') }}"
                            alt="{{ $leader->name }}" class="w-28 h-28 rounded-full border-2 border-purple-600 shadow-lg mb-3">
                        <h3 class="font-semibold text-gray-800">{{ $leader->position }}</h3>
                        <p class="text-gray-600 text-sm">{{ $leader->name }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Guru --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-16">
                @foreach($staffs->where('position', 'Guru') as $teacher)
                    <div class="flex flex-col items-center">
                        <img src="{{ $teacher->photo ? asset('storage/' . $teacher->photo) : asset('storage/images/dummy.png') }}"
                            alt="{{ $teacher->name }}" class="w-24 h-24 rounded-full border border-purple-500 shadow mb-3">
                        <h3 class="font-medium text-gray-800 text-sm">{{ $teacher->name }}</h3>
                    </div>
                @endforeach
            </div>

            {{-- Staff --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($staffs->where('position', 'Staff') as $staff)
                    <div class="flex flex-col items-center">
                        <img src="{{ $staff->photo ? asset('storage/' . $staff->photo) : asset('storage/images/dummy.png') }}"
                            alt="{{ $staff->name }}" class="w-20 h-20 rounded-full border border-blue-500 shadow mb-3">
                        <h3 class="font-medium text-gray-800 text-sm">{{ $staff->name }}</h3>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>

    {{-- AOS Animasi Scroll --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-in-out',
        });
    </script>

    {{-- Animasi Pulse Slow --}}
    <style>
        @keyframes pulse-slow {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.05);
                opacity: 0.7;
            }
        }

        .animate-pulse-slow {
            animation: pulse-slow 8s ease-in-out infinite;
        }
    </style>
@endsection