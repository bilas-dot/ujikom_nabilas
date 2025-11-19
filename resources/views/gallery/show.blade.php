@extends('layouts.app')

@section('title', $album->title)
@section('head')
  <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
   <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')


  {{-- inject user info for JS --}}
  <script>
    window.authUserId = @json(auth()->check() ? auth()->id() : null);
    window.authRole = @json(auth()->check() ? auth()->user()->role : null);
  </script>

  <div class="min-h-screen bg-white">
    <div class="max-w-6xl mx-auto py-8 px-4">
      <!-- Header -->
      <div class="mb-6">
        <div class="inline-block px-3 py-1 rounded-full text-white font-medium"
          style="background: linear-gradient(90deg,#02203a,#0ea5e9);">
          {{ $album->category->name }}
        </div>
        <h1 class="text-3xl font-extrabold mt-4">{{ $album->title }}</h1>
        @if($album->description)
          <p class="text-gray-600 mt-2">{{ $album->description }}</p>
        @endif
      </div>

      <!-- GRID 3 COLUMN -->
      <div id="media-grid" class="grid grid-cols-3 gap-1" data-album-id="{{ $album->id }}">
        @forelse($album->media as $media)
          <div class="relative group">
            <button class="open-media w-full aspect-square p-0 m-0 block focus:outline-none cursor-pointer"
              data-media-id="{{ $media->id }}"
              data-type="{{ pathinfo($media->file_path, PATHINFO_EXTENSION) === 'mp4' ? 'video' : 'image' }}"
              data-src="{{ asset('storage/' . $media->file_path) }}" data-title="{{ e($media->title) }}"
              data-user-name="{{ e($media->user->name) }}"
              data-user-avatar="{{ $media->user->avatar ? asset('storage/' . $media->user->avatar) : '' }}"
              data-caption="{{ e($media->caption) }}" data-likes="{{ $media->likes->count() }}"
              data-comments="{{ $media->comments->count() }}" data-liked="{{ $media->liked_by_auth ? '1' : '0' }}"
              data-uploaded-at="{{ $media->created_at }}">
              <div class="w-full h-full relative overflow-hidden">
                @if(pathinfo($media->file_path, PATHINFO_EXTENSION) === 'mp4')
                  <video class="w-full h-full object-cover" muted playsinline preload="metadata">
                    <source src="{{ asset('storage/' . $media->file_path) }}" type="video/mp4">
                  </video>
                @else
                  <img src="{{ asset('storage/' . $media->file_path) }}" alt="{{ $media->title }}"
                    class="w-full h-full object-cover">
                @endif

                {{-- Hover overlay --}}
                <div
                  class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
                  <div class="text-white text-center space-y-1">
                    <div class="flex items-center justify-center gap-4">
                      {{-- premium heart icon --}}
                      <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path
                          d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                      </svg>
                      <span class="font-semibold like-count">{{ $media->likes->count() }}</span>

                      {{-- comment --}}
                      <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2z" />
                      </svg>
                      <span class="font-semibold comment-count">{{ $media->comments->count() }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </button>
          </div>
        @empty
          <div class="col-span-3 flex flex-col items-center justify-center py-20">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
              <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M4 16l4-4a2 2 0 012.828 0L16 16m-2-2l2-2a2 2 0 012.828 0L20 14M4 6h16" />
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-700">Belum ada media</h3>
            <p class="text-gray-500 text-sm">Album ini belum memiliki foto atau video.</p>
          </div>
        @endforelse
      </div>

      {{-- Loader for infinite scroll --}}
      <div id="grid-loader" class="text-center py-6 hidden">
        <div class="inline-flex items-center gap-2">
          <svg class="animate-spin w-5 h-5 text-gray-600" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" stroke-linecap="round" fill="none" />
          </svg>
        </div>
      </div>
    </div>
  </div>

  {{-- POST MODAL (centered premium) --}}
  <div id="post-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/70">
    <div id="modal-card"
      class="bg-white w-auto max-w-5xl max-h-[88vh] rounded-xl overflow-hidden shadow-2xl flex flex-col md:flex-row mx-4 my-6">
      {{-- LEFT MEDIA --}}
      <div id="modal-media-area" class="md:w-2/3 bg-black flex items-center justify-center relative overflow-hidden">
        <img id="modal-image" class="max-w-full max-h-full object-contain hidden select-none" alt="">
        <video id="modal-video" class="max-w-full max-h-full hidden" controls playsinline>
          <source id="modal-video-src" src="" type="video/mp4">
        </video>

        <!-- tombol navigasi -->
  <button id="prev-btn" class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/40 text-white px-2 py-1 rounded-full">‹</button>
  <button id="next-btn" class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/40 text-white px-2 py-1 rounded-full">›</button>


        {{-- heart animation --}}
        <div id="heart-anim"
          class="pointer-events-none absolute inset-0 flex items-center justify-center opacity-0 transform scale-75 transition-all duration-400">
          {{-- premium heart SVG --}}
          <svg class="w-28 h-28 text-white drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor">
            <path
              d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
          </svg>
        </div>

        {{-- prev/next (desktop) --}}
        <button id="prev-btn"
          class="absolute left-3 top-1/2 -translate-y-1/2 bg-black/40 text-white p-3 rounded-full hover:bg-black/60 hidden md:block">
          {{-- premium left arrow --}}
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </button>
        <button id="next-btn"
          class="absolute right-3 top-1/2 -translate-y-1/2 bg-black/40 text-white p-3 rounded-full hover:bg-black/60 hidden md:block">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>

      {{-- RIGHT DETAILS --}}
      <div class="md:w-1/3 bg-white flex flex-col">
        {{-- header --}}
        <div class="p-4 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div id="modal-avatar"
              class="w-10 h-10 bg-gray-200 rounded-full overflow-hidden flex items-center justify-center">
              {{-- avatar img injected by JS --}}
              <img id="modal-avatar-img" src="" alt="" class="w-full h-full object-cover hidden">
              <div id="modal-avatar-fallback" class="text-gray-500 font-semibold"></div>
            </div>
            <div>
              <div id="modal-username" class="font-semibold"></div>
              <div id="modal-time" class="text-xs text-gray-500"></div>
            </div>
          </div>
          <button id="close-modal" class="text-gray-600 p-2 rounded-full hover:bg-gray-100">✕</button>
        </div>

        {{-- caption --}}
        <div class="px-4 pb-2">
          <div id="modal-caption" class="text-sm text-gray-800"></div>
          <div id="modal-upload-time" class="text-xs text-gray-500 mt-2"></div>
        </div>

        {{-- comments scroller --}}
        <div id="modal-comments-list" class="px-4 pb-2 overflow-y-auto flex-1 space-y-3">
          <div class="text-center text-gray-400">Memuat komentar...</div>
        </div>

        <div class="flex items-center justify-between px-4 pb-2">
          {{-- Left: Like, Comment, Share --}}
          <div class="flex items-center gap-3">
            {{-- Like --}}
            <button id="modal-like-btn"
              class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gradient-to-br from-pink-400 to-red-500 transition-all duration-300 shadow-lg"
              aria-label="like">
              <svg id="modal-like-icon" class="w-6 h-6 text-white drop-shadow-md" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
              </svg>
            </button>

            {{-- Comment (Instagram-style) --}}
            <button id="modal-comment-btn"
              class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 transition-all duration-300 shadow-md"
              aria-label="comment">
              <svg class="w-6 h-6 text-gray-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2z" />
                <path d="M17 8H7v2h10V8z" />
              </svg>
            </button>

            {{-- Share --}}
            <button id="modal-share-btn"
              class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 transition-all duration-300 shadow-md"
              aria-label="share">
              <svg class="w-6 h-6 text-gray-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <line x1="22" y1="2" x2="11" y2="13"></line>
                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
              </svg>
            </button>

            {{-- Download --}}
            <button id="modal-download-btn" type="button"
              class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 transition-all duration-300 shadow-md"
              aria-label="download">
              <svg class="w-6 h-6 text-gray-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3v12" />
                <path d="M8 11l4 4 4-4" />
                <path d="M4 20h16" />
              </svg>
            </button>
          </div>
        </div>

        {{-- likes preview & timestamp --}}
        <div class="px-4 pb-2">
          <div class="flex items-center gap-2 mb-2">
            <div class="flex -space-x-2">
              {{-- Avatar 1 --}}
              <div id="liked-avatar-1"
                class="w-8 h-8 bg-gray-200 rounded-full border-2 border-white overflow-hidden flex items-center justify-center text-sm font-semibold text-gray-600">
                {{-- JS akan inject <img> atau fallback text --}}
              </div>
              {{-- Avatar 2 --}}
              <div id="liked-avatar-2"
                class="w-8 h-8 bg-gray-200 rounded-full border-2 border-white overflow-hidden flex items-center justify-center text-sm font-semibold text-gray-600">
                {{-- JS akan inject <img> atau fallback text --}}
              </div>
            </div>
            <div class="text-sm text-gray-700" id="modal-liked-by">
              Disukai oleh <strong id="modal-liked-user">username</strong> dan <strong id="modal-liked-count">0</strong>
              lainnya
            </div>
          </div>
        </div>

        {{-- add comment: premium UI --}}
        <div class="px-4 py-3 border-t">
          <form id="modal-comment-form" class="flex items-center gap-3">
            <div id="current-user-avatar-small" class="w-8 h-8 rounded-full bg-gray-200 overflow-hidden"></div>
            <input id="modal-comment-input" type="text" placeholder="Tambahkan komentar..."
              class="flex-1 border rounded-full px-4 py-2 text-sm focus:outline-none" />
            <button type="submit" class="text-blue-600 font-semibold">Kirim</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- SHARE CENTERED POPUP --}}
  <div id="share-modal"
    class="fixed inset-0 z-60 hidden flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl p-6 w-full max-w-md border border-gray-100 mx-4 my-6">
      <h3 class="font-bold text-lg text-gray-800 mb-5 text-center"> Bagikan ke </h3>

      <div class="grid grid-cols-4 gap-5">
        {{-- WhatsApp --}}
        <button class="share-option group flex flex-col items-center gap-2 transition-transform hover:scale-110"
          data-provider="whatsapp">
          <div
            class="w-12 h-12 rounded-full flex items-center justify-center bg-green-50 group-hover:bg-green-500 transition-colors shadow-md">
            <svg class="w-7 h-7 text-green-500 group-hover:text-white transition-colors" viewBox="0 0 32 32"
              fill="currentColor">
              <path
                d="M16 .5C7.6.5.5 7.6.5 16c0 2.8.7 5.5 2 7.9L.5 31.5l7.8-2c2.3 1.3 5 2 7.7 2 8.4 0 15.5-7.1 15.5-15.5S24.4.5 16 .5z" />
              <path
                d="M24.1 19.7c-.4-.2-2.4-1.2-2.7-1.3-.4-.2-.6-.2-.9.2-.3.4-1 1.3-1.2 1.6-.2.3-.4.3-.8.1s-1.6-.6-3-1.9c-1.1-1-1.9-2.2-2.1-2.6-.2-.4 0-.6.1-.8.1-.1.3-.3.4-.5.1-.2.2-.3.3-.5.1-.2.1-.4 0-.6-.1-.2-.9-2.1-1.2-2.8-.3-.7-.6-.6-.9-.6h-.7c-.2 0-.6.1-.9.4-.3.4-1.2 1.2-1.2 3s1.2 3.4 1.3 3.6c.2.3 2.4 3.7 5.8 5.2.8.4 1.5.7 2 .9.8.3 1.5.2 2.1.1.6-.1 2.4-1 2.7-2s.3-1.8.2-2c-.1-.2-.4-.3-.8-.5z" />
            </svg>
          </div>
          <span class="text-xs font-medium text-gray-700 group-hover:text-green-600">WhatsApp</span>
        </button>

        {{-- Telegram --}}
        <button class="share-option group flex flex-col items-center gap-2 transition-transform hover:scale-110"
          data-provider="telegram">
          <div
            class="w-12 h-12 rounded-full flex items-center justify-center bg-blue-50 group-hover:bg-blue-500 transition-colors shadow-md">
            <svg class="w-7 h-7 text-blue-500 group-hover:text-white transition-colors" viewBox="0 0 24 24"
              fill="currentColor">
              <path
                d="M9.999 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2z" />
            </svg>
          </div>
          <span class="text-xs font-medium text-gray-700 group-hover:text-blue-600">Telegram</span>
        </button>

        {{-- Facebook --}}
        <button class="share-option group flex flex-col items-center gap-2 transition-transform hover:scale-110"
          data-provider="facebook">
          <div
            class="w-12 h-12 rounded-full flex items-center justify-center bg-blue-100 group-hover:bg-blue-600 transition-colors shadow-md">
            <svg class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors" viewBox="0 0 24 24"
              fill="currentColor">
              <path
                d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 5 3.66 9.12 8.44 9.88v-6.99H7.9v-2.89h2.54V9.83c0-2.5 1.49-3.89 3.77-3.89 1.1 0 2.25.2 2.25.2v2.48h-1.27c-1.25 0-1.64.78-1.64 1.58v1.9h2.79l-.45 2.89h-2.34v6.99C18.34 21.12 22 17 22 12" />
            </svg>
          </div>
          <span class="text-xs font-medium text-gray-700 group-hover:text-blue-600">Facebook</span>
        </button>

        {{-- X (Twitter) --}}
        <button class="share-option group flex flex-col items-center gap-2 transition-transform hover:scale-110"
          data-provider="x">
          <div
            class="w-12 h-12 rounded-full flex items-center justify-center bg-gray-100 group-hover:bg-black transition-colors shadow-md">
            <svg class="w-7 h-7 text-black group-hover:text-white transition-colors" viewBox="0 0 24 24"
              fill="currentColor">
              <path d="M17.21 3H20l-7.19 8.25L21 21h-6.56l-5.2-6.23L3.5 21H1l7.69-8.82L2 3h6.56l4.72 5.56L17.21 3z" />
            </svg>
          </div>
          <span class="text-xs font-medium text-gray-700 group-hover:text-black">X</span>
        </button>
      </div>

      <div class="mt-6 text-center">
        <button id="share-cancel"
          class="px-5 py-2 rounded-full text-sm font-semibold text-gray-600 hover:bg-gray-100 transition">Batal</button>
      </div>
    </div>
  </div>

  {{-- MOBILE COMMENTS DRAWER --}}
  <!-- Drawer Mobile Komentar -->
  <div id="mobile-comment-drawer"
    class="fixed bottom-0 left-0 right-0 h-[70vh] bg-white rounded-t-2xl shadow-lg transform translate-y-full transition-transform duration-300 z-50 flex flex-col">
    <!-- Header -->
    <div class="px-4 py-3 flex items-center justify-between border-b">
      <div class="text-lg font-semibold">Komentar</div>
      <button id="close-mobile-comments" class="text-gray-600">✕</button>
    </div>

    <!-- Daftar komentar (scrollable) -->
    <div id="mobile-comments-list" class="px-4 py-3 overflow-y-auto flex-1 space-y-3">
      <!-- komentar akan dimuat via JS -->
    </div>

    <!-- Form input -->
    <div class="px-4 py-3 border-t bg-white">
      <form id="mobile-comment-form" class="flex gap-3">
        <input id="mobile-comment-input"
          class="flex-1 border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
          placeholder="Tambahkan komentar..." />
        <button type="submit"
          class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded transition">
          Kirim
        </button>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const downloadBtn = document.getElementById('modal-download-btn');
      if (!downloadBtn) return;

      let currentMediaUrl = '';

      async function triggerDownload(url, suggestedName) {
        // Derive filename
        let filename = suggestedName || 'media';
        try {
          const u = new URL(url, window.location.origin);
          const path = u.pathname || '';
          const last = path.substring(path.lastIndexOf('/') + 1);
          if (last) filename = last;
        } catch (e) {}

        try {
          const res = await fetch(url, { credentials: 'same-origin' });
          if (!res.ok) return;
          const blob = await res.blob();
          const blobUrl = URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = blobUrl;
          a.download = filename;
          document.body.appendChild(a);
          a.click();
          URL.revokeObjectURL(blobUrl);
          a.remove();
        } catch (e) {
          // silently fail
        }
      }

      // Keep currentMediaUrl in sync when modal content changes
      const imgEl = document.getElementById('modal-image');
      const videoSrcEl = document.getElementById('modal-video-src');

      function updateCurrentUrlFromDom() {
        if (imgEl && !imgEl.classList.contains('hidden') && imgEl.getAttribute('src')) {
          currentMediaUrl = imgEl.getAttribute('src');
        } else if (videoSrcEl && videoSrcEl.getAttribute('src')) {
          currentMediaUrl = videoSrcEl.getAttribute('src');
        }
      }

      // Observe src changes on image/video
      if (imgEl) {
        new MutationObserver(updateCurrentUrlFromDom).observe(imgEl, { attributes: true, attributeFilter: ['src', 'class'] });
      }
      if (videoSrcEl) {
        new MutationObserver(updateCurrentUrlFromDom).observe(videoSrcEl, { attributes: true, attributeFilter: ['src'] });
      }

      // Also catch clicks on thumbnails that open the modal to capture data-src
      document.addEventListener('click', function (ev) {
        const btn = ev.target.closest && ev.target.closest('.open-media');
        if (btn && btn.dataset && btn.dataset.src) {
          currentMediaUrl = btn.dataset.src;
        }
      }, true);

      downloadBtn.addEventListener('click', function (e) {
        e.preventDefault();
        updateCurrentUrlFromDom();
        if (!currentMediaUrl) return;
        triggerDownload(currentMediaUrl);
      });
    });
  </script>

  <style>
    /* untuk mobile dan desktop bisa dibedakan */
    #modal-comments {
      max-height: 300px;
      /* bisa pakai vh kalau mau fleksibel */
      overflow-y: auto;
    }

    #mobile-comment-drawer {
      max-height: 90vh;
      /* biar tidak mendorong ke bawah */
      display: flex;
      flex-direction: column;
    }

    #mobile-comments-list {
      flex: 1;
      /* bagian komentar jadi area scroll */
      overflow-y: auto;
    }
  </style>

@endsection