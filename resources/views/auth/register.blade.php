@extends('layouts.app')

@section('title', 'Register')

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

    <!-- Card register -->
    <div id="register-card" class="w-full max-w-3xl relative my-10">
        <div class="absolute -inset-[1px] bg-gradient-to-br from-gray-300/40 via-gray-300/10 to-transparent rounded-[1.7rem] blur-md opacity-70"></div>
        <div class="relative bg-white/40 backdrop-blur-2xl border border-gray-300/40 rounded-[1.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)] p-8 md:p-10 space-y-7 transform-gpu transition-all duration-500 will-change-transform hover:shadow-[0_30px_80px_rgba(0,0,0,0.25)]"
            data-aos="zoom-in" data-aos-duration="900">

           <!-- Header -->
<div class="text-center select-none">
    <img 
        src="{{ $setting && $setting->logo ? asset('storage/' . $setting->logo) : asset('storage/images/dummy.png') }}"
        alt="Logo" class="h-16 mx-auto mb-4 drop-shadow-md">
    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">
        Daftar <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Akun Baru</span>
    </h2>
    <p class="text-gray-700 text-sm mt-2">Buat akun untuk masuk ke Gallery Sekolah</p>
</div>


            <!-- Form Register -->
            <form method="POST" action="{{ route('register.post') }}" class="space-y-6">
                @csrf

                <!-- Grid 2 kolom -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-medium text-gray-800">Nama Lengkap</label>
                        <input type="text" name="name" required
                            class="w-full pl-4 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 placeholder-gray-400 text-gray-800 outline-none focus:ring-2 focus:ring-[#2C5364] transition"
                            placeholder="Nama lengkap">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-800">Email</label>
                        <input type="email" name="email" required
                            class="w-full pl-4 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 placeholder-gray-400 text-gray-800 outline-none focus:ring-2 focus:ring-[#2C5364] transition"
                            placeholder="contoh@gmail.com">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-800">Password</label>
                        <input type="password" name="password" required
                            class="w-full pl-4 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 placeholder-gray-400 text-gray-800 outline-none focus:ring-2 focus:ring-[#2C5364] transition"
                            placeholder="••••••••">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-800">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full pl-4 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 placeholder-gray-400 text-gray-800 outline-none focus:ring-2 focus:ring-[#2C5364] transition"
                            placeholder="••••••••">
                    </div>

                    <!-- Kelas -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-800">Kelas</label>
                        <input type="text" name="kelas"
                            class="w-full pl-4 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 placeholder-gray-400 text-gray-800 outline-none focus:ring-2 focus:ring-[#2C5364] transition"
                            placeholder="XII PPLG 2">
                    </div>
                </div>

                <!-- Tombol -->
                <button type="submit"
                    class="w-full relative py-3 rounded-xl font-semibold text-white bg-gradient-to-r from-[#2C5364] to-[#0F2027] shadow-lg hover:shadow-black/30 transition active:scale-[.99]">
                    Daftar
                </button>
            </form>

            <!-- Login -->
            <p class="text-center text-sm text-gray-700">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-[#2C5364] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>

<style>
@keyframes float-slow {0%,100%{transform:translateY(0) translateX(0);}50%{transform:translateY(-20px) translateX(15px);}}
@keyframes float-slower {0%,100%{transform:translateY(0) translateX(0);}50%{transform:translateY(20px) translateX(-15px);}}
.pointer-events-none>div { box-shadow: 0 0 80px rgba(255,255,255,0.1);}
</style>
@endsection
