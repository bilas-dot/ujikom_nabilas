@if (!Request::is(['login', 'register', 'profile']))

@php
    function normalize_url($url) {
        if (!$url) return null;
        return preg_match("~^(http|https)://~", $url) ? $url : "https://$url";
    }
@endphp

<footer class="relative bg-gradient-to-r from-[#2C5364] to-[#0F2027] text-white mt-20 overflow-hidden">
    {{-- Decorative Blurs --}}
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-purple-600/30 rounded-full blur-3xl animate-pulse-slow"></div>
    <div class="absolute -bottom-40 -right-40 w-[700px] h-[700px] bg-pink-500/30 rounded-full blur-3xl animate-pulse-slow"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-12 gap-12 z-10">

        {{-- 1. Logo + Nama Sekolah --}}
        <div class="md:col-span-4 space-y-6">
            <div class="flex items-center space-x-3 mb-4">
                <img 
                    src="{{ $setting && $setting->logo ? asset('storage/' . $setting->logo) : asset('storage/images/dummy.png') }}"
                    alt="Logo"
                    class="h-16">
                <span class="font-bold text-2xl">
                    {{ $setting && $setting->school_name ? $setting->school_name : 'Nama Sekolah' }}
                </span>
            </div>
             <p class="text-gray-300 leading-relaxed">
                Mencetak generasi unggul yang berprestasi, berkarakter, dan siap menghadapi dunia kerja modern.
            </p>

            {{-- Social Media --}}
            <div class="flex space-x-4">
                @if ($setting && $setting->facebook_url)
                    <a href="{{ normalize_url($setting->facebook_url) }}" target="_blank"
                        class="group flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-700 hover:scale-110 hover:shadow-lg hover:shadow-blue-500/50 transition-all duration-300">
                        <i data-lucide="facebook" class="w-5 h-5 text-white"></i>
                    </a>
                @endif
                @if ($setting && $setting->instagram_url)
                    <a href="{{ normalize_url($setting->instagram_url) }}" target="_blank"
                        class="group flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 via-purple-500 to-yellow-400 hover:scale-110 hover:shadow-lg hover:shadow-pink-400/50 transition-all duration-300">
                        <i data-lucide="instagram" class="w-5 h-5 text-white"></i>
                    </a>
                @endif
                @if ($setting && $setting->youtube_url)
                    <a href="{{ normalize_url($setting->youtube_url) }}" target="_blank"
                        class="group flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-red-700 hover:scale-110 hover:shadow-lg hover:shadow-red-500/50 transition-all duration-300">
                        <i data-lucide="youtube" class="w-5 h-5 text-white"></i>
                    </a>
                @endif
            </div>
        </div>

        {{-- 2. Quick Links --}}
        <div class="md:col-span-2 space-y-6">
            <h3 class="font-bold text-lg mb-4">Navigasi</h3>
            <ul class="space-y-3 text-gray-300">
                <li><a href="/" class="hover:text-white transition-all duration-300">Beranda</a></li>
                <li><a href="/about" class="hover:text-white transition-all duration-300">Tentang</a></li>
                <li><a href="/gallery" class="hover:text-white transition-all duration-300">Gallery</a></li>
                <li><a href="/contact" class="hover:text-white transition-all duration-300">Kontak</a></li>
            </ul>
        </div>

        {{-- 3. Hubungi Kami --}}
       <div class="md:col-span-3 space-y-6">
            <h3 class="font-bold text-lg mb-4">Hubungi Kami</h3>
            <p class="text-gray-300"><strong>Alamat:</strong> {{ $setting && $setting->address ? $setting->address : 'Alamat belum diisi.' }}</p>
            <p class="text-gray-300"><strong>Telp:</strong> {{ $setting && $setting->phone ? $setting->phone : '-' }}</p>
            <p class="text-gray-300"><strong>Email:</strong> {{ $setting && $setting->email ? $setting->email : '-' }}</p>
            <p class="text-gray-300"><strong>Jam Buka:</strong> {{ $setting && $setting->working_hours ? $setting->working_hours : 'Jam kerja belum diisi.' }}</p>
        </div>

        {{-- 4. Lokasi Kami --}}
        <div class="md:col-span-3 space-y-6">
            <h3 class="font-bold text-lg mb-4">Lokasi Kami</h3>
            <div class="w-full h-40 md:h-52 rounded-xl overflow-hidden shadow-lg border border-white/10">
                {!! $setting && $setting->maps_embed_code 
                    ? $setting->maps_embed_code 
                    : '<iframe src="https://maps.google.com" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>' !!}
            </div>
        </div>

    </div>

    {{-- Bottom Bar --}}
    <div class="border-t border-white/20 mt-12">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-center text-gray-400 text-sm">
            <p>© {{ now()->year }} {{ $setting && $setting->school_name ? $setting->school_name : 'Nama Sekolah' }}. All rights reserved.</p>
        </div>
    </div>
</footer>

{{-- Lucide Icons --}}
<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>

{{-- Optional animation for background --}}
<style>
    @keyframes pulse-slow {
        0%, 100% { transform: scale(1); opacity: 0.3; }
        50% { transform: scale(1.1); opacity: 0.5; }
    }
    .animate-pulse-slow {
        animation: pulse-slow 12s ease-in-out infinite;
    }
</style>
@endif
