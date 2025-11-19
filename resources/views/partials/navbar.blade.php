<header id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-700 ease-in-out transform bg-white/70 backdrop-blur-xl shadow-2xl">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
        <!-- Logo + Nama Sekolah -->
        <a href="{{ route('welcome') }}" class="flex items-center space-x-3 group">
            <img src="{{ $setting && $setting->logo ? asset('storage/' . $setting->logo) : asset('storage/images/dummy.png') }}"
                alt="Logo" class="h-12 transition-all duration-700 transform group-hover:scale-110 shadow-xl"
                id="navbar-logo">

            <span id="navbar-title" class="font-extrabold text-2xl text-gray-900 transition-all duration-700">
                {{ $setting && $setting->school_name ? $setting->school_name : 'Nama Sekolah' }}
            </span>
        </a>

        <!-- Menu Desktop -->
        <nav class="hidden md:flex space-x-8 font-medium items-center text-gray-900">
            <a href="/" class="nav-link hover:text-purple-400 transition">Beranda</a>
            <a href="/about" class="nav-link hover:text-purple-400 transition">Tentang</a>
            <a href="/news" class="nav-link hover:text-purple-400 transition">Berita</a>
            <a href="/gallery" class="nav-link hover:text-purple-400 transition">Gallery</a>
            <a href="/contact" class="nav-link hover:text-purple-400 transition">Kontak</a>

            @guest
                <a href="{{ route('login') }}"
                    class="px-4 py-2 rounded-lg bg-purple-600 text-white hover:bg-purple-700 transition-shadow shadow-md hover:shadow-lg">Login</a>
                <a href="{{ route('register') }}"
                    class="px-4 py-2 rounded-lg border border-purple-600 text-purple-600 hover:bg-purple-600 hover:text-white transition-shadow shadow-md hover:shadow-lg">Register</a>
            @else
                @if(auth()->user()->role === 'guru')
                    <a href="{{ route('guru.upload.form') }}" class="nav-link hover:text-purple-400 transition">
                        Upload
                    </a>
                @endif
                <!-- Avatar Dropdown SPEK DEWA -->
                <div class="relative group">
                    <button class="flex items-center focus:outline-none">
                        <img src="{{ Auth::user()->avatar && file_exists(storage_path('app/public/' . Auth::user()->avatar)) ? asset('storage/' . Auth::user()->avatar) : asset('storage/images/dummy.png') }}"
                            alt="avatar"
                            class="rounded-full w-12 h-12 border-2 border-gradient-to-r from-purple-500 via-blue-500 to-cyan-400 shadow-xl transition-all duration-500 hover:shadow-2xl">
                    </button>
                    <div
                        class="absolute right-0 mt-3 w-52 bg-white/80 backdrop-blur-2xl rounded-3xl shadow-2xl opacity-0 scale-95 group-hover:opacity-100 group-hover:scale-100 transition transform origin-top-right overflow-hidden">
                        <a href="{{ route('profile') }}"
                            class="block px-5 py-3 text-gray-800 font-medium hover:bg-purple-100 hover:text-purple-700 transition">
                            Profile
                        </a>
                        <form id="logout-form" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="button" class="logout-btn w-full text-left px-5 py-3 text-gray-800 font-medium hover:bg-red-100 hover:text-red-600 transition">Logout</button>
                        </form>
                    </div>
                </div>
            @endguest
        </nav>

        <!-- Burger Menu (Mobile) -->
        <button id="menu-btn" class="md:hidden w-10 h-10 relative flex flex-col justify-between items-center">
            <span
                class="block w-10 h-1 bg-black transition-all duration-500 group-[.active]:rotate-45 group-[.active]:translate-y-3"></span>
            <span class="block w-10 h-1 bg-black transition-all duration-500 group-[.active]:opacity-0"></span>
            <span
                class="block w-10 h-1 bg-black transition-all duration-500 group-[.active]:-rotate-45 group-[.active]:-translate-y-3"></span>
        </button>
    </div>

    <!-- Menu Mobile -->
    <div id="mobile-menu"
        class="max-h-0 overflow-hidden bg-white/30 backdrop-blur-2xl transition-all duration-700 ease-in-out md:hidden rounded-b-3xl shadow-xl">
        <nav class="flex flex-col space-y-4 p-6 font-medium text-gray-800">
            <a href="/" class="hover:pl-2 transition-all duration-500">Beranda</a>
            <a href="/about" class="hover:pl-2 transition-all duration-500">Tentang</a>
            <a href="/news" class="hover:pl-2 transition-all duration-500">Berita</a>
            <a href="/gallery" class="hover:pl-2 transition-all duration-500">Gallery</a>
            <a href="/contact" class="hover:pl-2 transition-all duration-500">Kontak</a>

            @guest
                <a href="{{ route('login') }}" class="hover:pl-2 transition-all duration-500">Login</a>
                <a href="{{ route('register') }}" class="hover:pl-2 transition-all duration-500">Register</a>
            @else
                @auth
                    @if(auth()->user()->role === 'guru')
                        <a href="{{ route('guru.upload.form') }}" class="hover:pl-2 transition-all duration-500">
                            Upload Gallery
                        </a>
                    @endif
                @endauth

                <a href="{{ route('profile') }}" class="hover:pl-2 transition-all duration-500">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="button" class="logout-btn text-left hover:pl-2 transition-all duration-500">Logout</button>
                </form>
            @endguest
        </nav>
    </div>
</header>

<script>
    const navbar = document.getElementById('navbar');
    const logo = document.getElementById('navbar-logo');
    const title = document.getElementById('navbar-title');
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 0) {
            navbar.classList.add('bg-white/70', 'backdrop-blur-xl', 'shadow-2xl', '-translate-y-0.5');
            navbar.classList.remove('bg-transparent');
            logo.classList.add('h-10');
            logo.classList.remove('h-12');
            title.classList.add('text-gray-900');
            title.classList.remove('text-white');
        } else {
            navbar.classList.remove('bg-white/70', 'backdrop-blur-xl', 'shadow-2xl', '-translate-y-0.5');
            navbar.classList.add('bg-transparent');
            logo.classList.add('h-12');
            logo.classList.remove('h-10');
            title.classList.add('text-white');
            title.classList.remove('text-gray-900');
        }
    });

    // Mobile menu toggle
    menuBtn.addEventListener('click', () => {
        menuBtn.classList.toggle('active');
        mobileMenu.classList.toggle('max-h-96');
    });
</script>