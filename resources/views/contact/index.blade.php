@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    {{-- Background full cinematic --}}
    <div class="fixed inset-0 -z-10 overflow-hidden bg-white">
        <div
            class="absolute w-[900px] h-[900px] bg-gradient-to-tr from-purple-400 via-blue-300 to-cyan-200 rounded-full blur-[200px] opacity-40 top-[-250px] left-[-250px] animate-pulse">
        </div>
        <div
            class="absolute w-[1000px] h-[1000px] bg-gradient-to-tr from-pink-300 via-purple-200 to-indigo-300 rounded-full blur-[220px] opacity-40 bottom-[-300px] right-[-300px] animate-pulse">
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-20 relative z-10">
        {{-- Judul --}}
        <div class="text-center mb-16" data-aos="fade-up">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">
                Hubungi <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">SMKN 4
                    Bogor</span>
            </h1>
            <p class="mt-4 text-base md:text-lg text-gray-600 max-w-2xl mx-auto">
                Kami siap membantu Anda. Silakan hubungi kami melalui informasi berikut atau kirimkan pesan langsung.
            </p>
        </div>

        {{-- Grid 2 card --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            {{-- Card Info Sekolah --}}
            <div class="group relative bg-white/70 backdrop-blur-2xl rounded-3xl border border-gray-200/50 shadow-[0_10px_40px_rgba(0,0,0,0.15)] transition transform-gpu hover:-translate-y-2 hover:shadow-[0_20px_60px_rgba(0,0,0,0.25)] hover:scale-[1.03] duration-500"
                data-aos="fade-right">
                <div
                    class="absolute inset-0 rounded-3xl bg-gradient-to-tr from-white/40 to-transparent opacity-50 group-hover:opacity-70 transition">
                </div>
                <div class="relative p-8 z-10">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
                        <i data-lucide="school" class="w-6 h-6 text-purple-600"></i> Informasi Sekolah
                    </h2>

                    <ul class="space-y-5 mb-6">
                        {{-- Alamat --}}
                        <li class="flex items-start space-x-4">
                            <div class="p-3 bg-gradient-to-br from-purple-500 to-blue-500 text-white rounded-xl shadow-md">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <span class="text-gray-700">
                                {{ $setting && $setting->address ? $setting->address : 'Alamat sekolah belum diisi.' }}
                            </span>
                        </li>

                        {{-- Telepon --}}
                        <li class="flex items-start space-x-4">
                            <div class="p-3 bg-gradient-to-br from-blue-500 to-cyan-400 text-white rounded-xl shadow-md">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                            </div>
                            <span class="text-gray-700">
                                {{ $setting && $setting->phone ? $setting->phone : '-' }}
                            </span>
                        </li>

                        {{-- Email --}}
                        <li class="flex items-start space-x-4">
                            <div class="p-3 bg-gradient-to-br from-pink-500 to-red-400 text-white rounded-xl shadow-md">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <span class="text-gray-700">
                                {{ $setting && $setting->email ? $setting->email : '-' }}
                            </span>
                        </li>

                        {{-- Jam Kerja --}}
                        <li class="flex items-start space-x-4">
                            <div
                                class="p-3 bg-gradient-to-br from-green-500 to-emerald-400 text-white rounded-xl shadow-md">
                                <i data-lucide="clock" class="w-5 h-5"></i>
                            </div>
                            <span class="text-gray-700">
                                {{ $setting && $setting->working_hours ? $setting->working_hours : 'Jam kerja belum diisi.' }}
                            </span>
                        </li>
                    </ul>

                    {{-- Embed Maps --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-200 shadow-lg mt-6">
                        {!! $setting && $setting->maps_embed_code
        ? $setting->maps_embed_code
        : '<iframe src="https://maps.google.com" width="100%" height="250" style="border:0;" allowfullscreen loading="lazy"></iframe>' !!}
                    </div>
                </div>
            </div>


            {{-- Card Form Kontak --}}
            <div class="group relative bg-white/70 backdrop-blur-2xl rounded-3xl border border-gray-200/50 shadow-[0_10px_40px_rgba(0,0,0,0.15)] transition transform-gpu hover:-translate-y-2 hover:shadow-[0_20px_60px_rgba(0,0,0,0.25)] hover:scale-[1.03] duration-500"
                data-aos="fade-left">
                <div
                    class="absolute inset-0 rounded-3xl bg-gradient-to-tr from-white/40 to-transparent opacity-50 group-hover:opacity-70 transition">
                </div>
                <div class="relative p-8 z-10">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
                        <i data-lucide="send" class="w-6 h-6 text-blue-600"></i> Kirim Pesan
                    </h2>
                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Nama</label>
                            <input type="text" name="name"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-400 focus:outline-none"
                                placeholder="Masukkan nama Anda">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Email</label>
                            <input type="email" name="email"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                                placeholder="Masukkan email Anda">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Pesan</label>
                            <textarea name="message" rows="5"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-400 focus:outline-none"
                                placeholder="Tulis pesan Anda..."></textarea>
                        </div>
                        <button type="submit"
                            class="w-full py-3 rounded-xl bg-gradient-to-r from-purple-600 to-blue-600 text-white font-semibold shadow-md hover:shadow-lg hover:scale-[1.02] transition">
                            <i data-lucide="send" class="inline w-5 h-5 mr-2"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>

    {{-- AOS Animasi Scroll (optional, kalau mau cinematic banget) --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
        });
    </script>
@endsection