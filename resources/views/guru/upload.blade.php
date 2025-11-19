@extends('layouts.app')

@section('title', 'Upload Media')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-start px-4 pt-28 pb-20 relative">
    <!-- Background premium full -->
    <div class="pointer-events-none absolute inset-0 -z-10">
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

    <!-- Card upload -->
    <div class="w-full max-w-4xl relative mt-10 space-y-8">
        <div class="absolute -inset-[1px] bg-gradient-to-br from-gray-300/40 via-gray-300/10 to-transparent rounded-[1.7rem] blur-md opacity-70"></div>
        <div class="relative bg-white/40 backdrop-blur-2xl border border-gray-300/40 rounded-[1.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)] p-8 md:p-10 space-y-6"
             data-aos="zoom-in" data-aos-duration="900">

            <!-- Header -->
            <div class="text-center select-none mb-4">
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 tracking-tight">
                    Upload Media ke <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Gallery Sekolah</span>
                </h2>
                <p class="text-gray-700 text-sm mt-2">Hanya guru yang dapat mengunggah media. Status akan pending hingga disetujui admin</p>
            </div>

            <!-- Success alert -->
            @if(session('success'))
            <div class="p-4 mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 shadow-sm flex items-center space-x-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            <!-- Form upload -->
            <form action="{{ route('guru.upload.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1">Judul</label>
                    <input type="text" name="title" placeholder="Masukkan judul media" class="w-full rounded-xl p-3 border border-gray-300 bg-white/60 placeholder-gray-400 focus:(ring-2 ring-[#2C5364] border-transparent) outline-none transition" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1">Album</label>
                    <select name="album_id" class="w-full rounded-xl p-3 border border-gray-300 bg-white/60 focus:(ring-2 ring-[#2C5364] border-transparent) outline-none transition appearance-none cursor-pointer shadow-sm hover:shadow-md">
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}">{{ $album->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1">File Foto/Video</label>
                    <div class="relative w-full">
                        <input type="file" name="file" id="mediaFile" class="w-full rounded-xl p-3 border border-gray-300 bg-white/60 focus:(ring-2 ring-[#2C5364] border-transparent) outline-none transition" required>
                        <div id="previewContainer" class="mt-4 hidden w-full rounded-xl border border-gray-300 bg-white/40 backdrop-blur-lg overflow-hidden relative">
                            <div id="loader" class="absolute inset-0 bg-gray-200/40 animate-pulse flex items-center justify-center">
                                <span class="text-gray-500 font-medium">Loading preview...</span>
                            </div>
                            <img id="previewImage" class="w-full h-auto object-contain hidden" alt="Preview Media">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1">Caption</label>
                    <textarea name="caption" rows="3" placeholder="Masukkan caption..." class="w-full rounded-xl p-3 border border-gray-300 bg-white/60 focus:(ring-2 ring-[#2C5364] border-transparent) outline-none transition"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1">Tags (pisahkan dengan koma)</label>
                    <input type="text" name="tags" placeholder="misal: liburan, sekolah, acara" class="w-full rounded-xl p-3 border border-gray-300 bg-white/60 focus:(ring-2 ring-[#2C5364] border-transparent) outline-none transition">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl font-semibold text-white bg-gradient-to-r from-[#2C5364] to-[#0F2027] shadow-lg shadow-black/20 hover:shadow-black/30 transition active:scale-[.99]">Upload Media</button>
            </form>

        </div>

        <!-- Media List with Album Filter -->
        <div class="relative bg-white/40 backdrop-blur-2xl border border-gray-300/40 rounded-[1.5rem] shadow-[0_10px_40px_rgba(0,0,0,0.12)] p-6 md:p-8 space-y-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-800">Media Saya</h3>
                <form method="GET" action="{{ route('guru.upload.form') }}">
                    <select name="filter_album" onchange="this.form.submit()" class="rounded-xl p-2 border border-gray-300 bg-white/60 focus:(ring-2 ring-[#2C5364] border-transparent) cursor-pointer">
                        <option value="">Semua Album</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}" {{ request('filter_album') == $album->id ? 'selected' : '' }}>{{ $album->title }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-200/50">
                            <th class="px-4 py-2 font-medium text-gray-700">Preview</th>
                            <th class="px-4 py-2 font-medium text-gray-700">Judul</th>
                            <th class="px-4 py-2 font-medium text-gray-700">Album</th>
                            <th class="px-4 py-2 font-medium text-gray-700">Caption</th>
                            <th class="px-4 py-2 font-medium text-gray-700">Status</th>
                            <th class="px-4 py-2 font-medium text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($medias as $media)
                        <tr class="border-b border-gray-300/40">
                            <td class="px-4 py-2">
                                @if(Str::endsWith($media->file_path, ['mp4']))
                                    <video class="w-32 h-20 object-cover rounded" src="{{ asset('storage/' . $media->file_path) }}" controls></video>
                                @else
                                    <img class="w-32 h-20 object-cover rounded" src="{{ asset('storage/' . $media->file_path) }}" alt="{{ $media->title }}">
                                @endif
                            </td>
                            <td class="px-4 py-2">{{ $media->title }}</td>
                            <td class="px-4 py-2">{{ $media->album->title ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $media->caption }}</td>
                            <td class="px-4 py-2 capitalize">{{ $media->status }}</td>
                            <td class="px-4 py-2">
                                <form action="{{ route('guru.media.delete', $media->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus media ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination (opsional, jika banyak media) -->
            <div class="mt-4">
                {{ $medias->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

<script>
const mediaInput = document.getElementById('mediaFile');
const previewContainer = document.getElementById('previewContainer');
const previewImage = document.getElementById('previewImage');
const loader = document.getElementById('loader');

mediaInput.addEventListener('change', function(e){
    const file = e.target.files[0];
    if(!file) return;

    previewContainer.classList.remove('hidden');
    loader.classList.remove('hidden');
    previewImage.classList.add('hidden');

    const reader = new FileReader();
    reader.onload = function(event){
        previewImage.src = event.target.result;
        previewImage.onload = function(){
            loader.classList.add('hidden');
            previewImage.classList.remove('hidden');
        }
    }
    reader.readAsDataURL(file);
});
</script>

<style>
@keyframes float-slow { 0%,100%{transform:translateY(0) translateX(0);} 50%{transform:translateY(-20px) translateX(15px);} }
@keyframes float-slower { 0%,100%{transform:translateY(0) translateX(0);} 50%{transform:translateY(20px) translateX(-15px);} }
.pointer-events-none>div{box-shadow:0 0 80px rgba(255,255,255,0.1);}
</style>
@endsection
