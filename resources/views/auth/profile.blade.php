@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 relative overflow-hidden">
        <!-- Background premium (sama persis) -->
        <div class="pointer-events-none absolute -z-10">
            <div class="bg-gradient-to-br from-[#2C5364] via-[#0F2027] to-[#00F5A0] 
                                blur-3xl rounded-full w-[40rem] h-[40rem] absolute -top-40 -left-20 
                                animate-float-slow opacity-40"></div>

            <div class="bg-gradient-to-br from-purple-500 via-pink-400 to-rose-500
                                blur-3xl rounded-full w-[30rem] h-[30rem] absolute bottom-[-6rem] right-[-4rem] 
                                animate-float-slower opacity-30"></div>

            <div class="bg-gradient-to-br from-yellow-300 via-amber-400 to-orange-300 
                                blur-2xl rounded-full w-[12rem] h-[12rem] absolute top-[10%] right-[15%] 
                                animate-pulse opacity-40"></div>

            <div class="bg-gradient-to-br from-cyan-400 via-blue-400 to-indigo-400 
                                blur-2xl rounded-full w-[14rem] h-[14rem] absolute bottom-[10%] left-[15%] 
                                animate-float-slow opacity-35"></div>
        </div>

        <!-- Card profile -->
        <div id="profile-card" class="w-full max-w-lg relative">
            <div
                class="absolute -inset-[1px] bg-gradient-to-br from-gray-300/40 via-gray-300/10 to-transparent rounded-[1.7rem] blur-md opacity-70">
            </div>
            <div class="relative bg-white/40 backdrop-blur-2xl border border-gray-300/40 rounded-[1.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)] p-8 md:p-10 space-y-7 transform-gpu transition-all duration-500 will-change-transform hover:shadow-[0_30px_80px_rgba(0,0,0,0.25)]"
                data-aos="zoom-in" data-aos-duration="900">

                <!-- Header -->
                <div class="text-center select-none">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 tracking-tight">
                        Profil <span
                            class="bg-clip-text text-transparent bg-gradient-to-r from-[#2C5364] to-[#0F2027]">Pengguna</span>
                    </h2>
                    <p class="text-gray-700 text-sm mt-2">Lihat dan perbarui informasi akun Anda</p>
                </div>

                <!-- Form profil -->
                <form id="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Avatar -->
                    <div class="flex flex-col items-center space-y-3">
                        <label for="avatarInput" class="relative cursor-pointer group">
                        <img id="avatarPreview"
    src="{{ auth()->user()->avatar && Storage::disk('public')->exists(auth()->user()->avatar) 
        ? asset('storage/' . auth()->user()->avatar) 
        : asset('storage/images/dummy.png') }}"
    class="w-24 h-24 rounded-full object-cover shadow-md border border-gray-300 transition transform group-active:scale-95 group-hover:scale-105 group-hover:shadow-lg"
    alt="Avatar">


                            <!-- Efek overlay saat hover -->
                            <div
                                class="absolute inset-0 rounded-full bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828L18 9.828V7h-2.828z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 13V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14l4-4h8a2 2 0 002-2z" />
                                </svg>
                            </div>
                        </label>

                        <!-- Input file disembunyikan -->
                        <input id="avatarInput" type="file" name="avatar" class="hidden" accept="image/*"
                            onchange="previewAvatar(event)">
                    </div>


                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-medium text-gray-800">Nama</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" required
                            class="w-full pl-4 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 placeholder-gray-400 text-gray-800 outline-none focus:(ring-2 ring-[#2C5364] border-transparent) transition">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-800">Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required
                            class="w-full pl-4 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 text-gray-800 outline-none focus:(ring-2 ring-[#2C5364] border-transparent) transition">
                    </div>

                    <!-- Kelas (hanya kalau role = siswa) -->
                    @if(auth()->user()->role === 'siswa')
                        <div>
                            <label class="block text-sm font-medium text-gray-800">Kelas</label>
                            <input type="text" name="kelas" value="{{ auth()->user()->kelas }}"
                                class="w-full pl-4 pr-4 py-3 rounded-xl bg-white/60 border border-gray-300 text-gray-800 outline-none focus:(ring-2 ring-[#2C5364] border-transparent) transition">
                        </div>
                    @endif

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full py-3 rounded-xl font-semibold text-white bg-gradient-to-r from-[#2C5364] to-[#0F2027] shadow-lg shadow-black/20 hover:shadow-black/30 transition active:scale-[.99]">
                        Perbarui Profil
                    </button>
                </form>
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

        /* Sedikit efek glow */
        .pointer-events-none>div {
            box-shadow: 0 0 80px rgba(255, 255, 255, 0.1);
        }
    </style>
@endsection

@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "{{ session('error') }}",
            confirmButtonColor: '#2C5364'
        });
    </script>
@endif

<script>
    function previewAvatar(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const avatar = document.getElementById('avatarPreview');
                avatar.src = e.target.result;
                avatar.classList.add('ring-2', 'ring-[#2C5364]', 'ring-offset-2'); // kasih efek saat ganti
                setTimeout(() => avatar.classList.remove('ring-offset-2'), 2000); // hilangkan setelah 2 detik
            }
            reader.readAsDataURL(file);
        }
    }
</script>

