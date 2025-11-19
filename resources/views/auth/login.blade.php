@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-16 relative overflow-hidden">
        <!-- Background premium -->
        <div class="pointer-events-none absolute -z-10">
            <!-- Blob besar biru-hijau -->
            <div class="bg-gradient-to-br from-[#2C5364] via-[#0F2027] to-[#00F5A0] 
                        blur-3xl rounded-full w-[40rem] h-[40rem] absolute -top-40 -left-20 
                        animate-float-slow opacity-40"></div>

            <!-- Blob ungu-pink -->
            <div class="bg-gradient-to-br from-purple-500 via-pink-400 to-rose-500
                        blur-3xl rounded-full w-[30rem] h-[30rem] absolute bottom-[-6rem] right-[-4rem] 
                        animate-float-slower opacity-30"></div>

            <!-- Blob kecil gold (luxury accent) -->
            <div class="bg-gradient-to-br from-yellow-300 via-amber-400 to-orange-300 
                        blur-2xl rounded-full w-[12rem] h-[12rem] absolute top-[10%] right-[15%] 
                        animate-pulse opacity-40"></div>

            <!-- Blob cyan kecil -->
            <div class="bg-gradient-to-br from-cyan-400 via-blue-400 to-indigo-400 
                        blur-2xl rounded-full w-[14rem] h-[14rem] absolute bottom-[10%] left-[15%] 
                        animate-float-slow opacity-35"></div>
        </div>

        <!-- Card login -->
        <div id="login-card" class="w-full max-w-lg relative my-10">
            <div
                class="absolute -inset-[1px] bg-gradient-to-br from-gray-300/40 via-gray-300/10 to-transparent rounded-[1.7rem] blur-md opacity-70">
            </div>

            <div class="relative bg-white/40 backdrop-blur-2xl border border-gray-300/40 rounded-[1.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)] p-8 md:p-10 space-y-7 transform-gpu transition-all duration-500 will-change-transform hover:shadow-[0_30px_80px_rgba(0,0,0,0.25)]"
                data-aos="zoom-in" data-aos-duration="900">

                <!-- Header -->
                <!-- Header -->
                <div class="text-center select-none">
                    <img src="{{ $setting && $setting->logo ? asset('storage/' . $setting->logo) : asset('storage/images/dummy.png') }}"
                        alt="Logo" class="h-16 mx-auto mb-4 drop-shadow-md">
                    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                        Masuk ke <span
                            class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Gallery
                            Sekolah</span>
                    </h2>
                    <p class="text-gray-700 text-sm mt-2">Silakan masukkan email dan password Anda</p>
                </div>


                <!-- Form -->
                <form id="login-form" method="POST" action="{{ route('login.post') }}" class="space-y-6" autocomplete="on">
                    @csrf
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-800">Email</label>
                        <div class="relative mt-1 group">
                            <input type="email" name="email" required autofocus inputmode="email" autocomplete="email"
                                class="peer w-full pl-12 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 placeholder-gray-400 text-gray-800 outline-none focus:(ring-2 ring-[#2C5364] border-transparent) transition"
                                placeholder="contoh@gmail.com">
                            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 peer-focus:text-[#2C5364] transition"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M2.94 6.34A2 2 0 014.83 5h10.34a2 2 0 011.89 1.34l-6.06 3.79a2 2 0 01-2.12 0L2.94 6.34z" />
                                <path d="M18 8.88l-5.67 3.54a4 4 0 01-4.66 0L2 8.88V14a2 2 0 002 2h12a2 2 0 002-2V8.88z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-800">Password</label>
                        <div class="relative mt-1">
                            <input type="password" id="password" name="password" required autocomplete="current-password"
                                class="peer w-full pl-12 pr-12 py-3 rounded-xl bg-white/60 border border-gray-300 placeholder-gray-400 text-gray-800 outline-none focus:(ring-2 ring-[#2C5364] border-transparent) transition"
                                placeholder="••••••••">
                            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 peer-focus:text-[#2C5364] transition"
                                fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 17a2 2 0 100-4 2 2 0 000 4z" />
                                <path fill-rule="evenodd"
                                    d="M6 8a6 6 0 1112 0v2h1a1 1 0 011 1v9a1 1 0 01-1 1H5a1 1 0 01-1-1v-9a1 1 0 011-1h1V8zm2 0v2h8V8a4 4 0 10-8 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            <!-- Toggle mata -->
                            <button type="button" id="togglePassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#2C5364] transition">
                                <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.953 9.953 0 012.041-3.362M9.88 9.88a3 3 0 104.24 4.24" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center text-sm text-gray-700">
                            <input type="checkbox" name="remember"
                                class="rounded border-gray-300 bg-white/60 text-[#2C5364] focus:ring-[#2C5364]">
                            <span class="ml-2">Ingat saya</span>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full relative py-3 rounded-xl font-semibold text-white bg-gradient-to-r from-[#2C5364] to-[#0F2027] shadow-lg shadow-black/20 hover:shadow-black/30 transition active:scale-[.99]">
                        Masuk
                    </button>
                </form>

                <!-- Register -->
                <p class="text-center text-sm text-gray-700">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-[#2C5364] hover:underline">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>

    <style>
        @keyframes float-slow {

            0%,
            100% {
                transform: translateY(0) translateX(0);
            }

            50% {
                transform: translateY(-20px) translateX(15px);
            }
        }

        @keyframes float-slower {

            0%,
            100% {
                transform: translateY(0) translateX(0);
            }

            50% {
                transform: translateY(20px) translateX(-15px);
            }
        }

        .pointer-events-none>div {
            box-shadow: 0 0 80px rgba(255, 255, 255, 0.1);
        }
    </style>
@endsection