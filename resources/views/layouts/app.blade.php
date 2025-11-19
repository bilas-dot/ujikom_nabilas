<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Gallery Sekolah</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            lucide.createIcons();
        });
    </script>


    {{-- Font --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap"
        rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'Poppins', sans-serif;
        }

        ::-webkit-scrollbar {
            display: none;
        }

        body {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

  /* helpers */
  .aspect-square { position: relative; width: 100%; padding-bottom: 100%; }
  .aspect-square > * { position: absolute; inset:0; width:100%; height:100%; object-fit:cover; }
  .heart-visible { opacity: 1 !important; transform: scale(1) !important; }
  .drawer-open { transform: translateY(0) !important; }
  @media(min-width:768px){
    #modal-card { width: calc(100% - 160px); max-width: 1000px; border-radius: 14px; }
    #modal-media-area { min-height: 60vh; }
  }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-gray-50 overflow-x-hidden">
     {{-- Navbar --}}
     @include('partials.navbar')

    {{-- ================= Main Content ================= --}}
    <main class="pt-20">
        <div class="max-w-7xl mx-auto px-4">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- ================= Toast Auth Notification ================= --}}
    {{-- Login Success --}}
    @if(session('success_login'))
        <script>
            Swal.fire({
                title: 'Memproses...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading(),
            });

            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil!',
                    text: "{{ session('success_login') }}",
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true,
                    didClose: () => {
                        window.location.href = "{{ route('welcome') }}";
                    }
                });
            }, 1500);
        </script>
    @endif

    {{-- Register Success --}}
    @if(session('success_register'))
        <script>
            Swal.fire({
                title: 'Membuat akun...',
                text: 'Kami sedang menyiapkan akunmu',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading(),
            });

            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Registrasi Berhasil!',
                    text: "{{ session('success_register') }}",
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    didClose: () => {
                        window.location.href = "{{ route('welcome') }}";
                    }
                });
            }, 1500);
        </script>
    @endif

    {{-- Error Notification --}}
    @if(session('error'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true,
            });

            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        </script>
    @endif

    {{-- ================= Logout Confirmation ================= --}}
    <script>
        document.addEventListener('click', function(e) {
    if(e.target.closest('.logout-btn')) {
        e.preventDefault();
        const logoutForm = e.target.closest('form');

        Swal.fire({
            title: 'Yakin ingin logout?',
            text: "Anda akan keluar dari akun ini.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2C5364',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if(result.isConfirmed) {
                Swal.fire({
                    title: 'Logout...',
                    text: 'Sampai jumpa!',
                    icon: 'success',
                    timer: 800,
                    showConfirmButton: false,
                    willClose: () => {
                        logoutForm.submit();
                    }
                });
            }
        });
    }
});

    </script>

    {{-- ================= Toast Profile Notification ================= --}}
    @if(session('success'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                background: '#fef2f2', // biar beda sama success
            });

            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        </script>
    @endif

    <script>
      function showLoginAlert() {
  Swal.fire({
    icon: 'warning',
    title: 'Oops!',
    text: 'Silakan login terlebih dahulu.',
    confirmButtonText: 'Login',
    confirmButtonColor: '#0ea5e9', // biru sesuai tema
    showCloseButton: true,
    backdrop: true,
    toast: false,
    position: 'center',
    allowOutsideClick: true
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = '/login'; // arahkan ke halaman login
    }
  });
}

    </script>

    <script>
document.addEventListener('DOMContentLoaded', () => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

  // INITIAL DATA
  const openBtns = document.querySelectorAll('.open-media');
  const mediaGrid = document.getElementById('media-grid');
  const albumId = mediaGrid.dataset.albumId;
  const gridLoader = document.getElementById('grid-loader');

  // Modal elements
  const modal = document.getElementById('post-modal');
  const modalImage = document.getElementById('modal-image');
  const modalVideo = document.getElementById('modal-video');
  const modalVideoSrc = document.getElementById('modal-video-src');
  const heartAnim = document.getElementById('heart-anim');
  const prevBtn = document.getElementById('prev-btn');
  const nextBtn = document.getElementById('next-btn');

  const modalAvatarImg = document.getElementById('modal-avatar-img');
  const modalAvatarFallback = document.getElementById('modal-avatar-fallback');
  const modalUsername = document.getElementById('modal-username');
  const modalCaption = document.getElementById('modal-caption');
  const modalCommentsList = document.getElementById('modal-comments-list');
  const modalLikeBtn = document.getElementById('modal-like-btn');
  const modalLikeIcon = document.getElementById('modal-like-icon');
  const modalLikedBy = document.getElementById('modal-liked-by');
  const modalLikedCount = document.getElementById('modal-liked-count');
  const modalLikedUser = document.getElementById('modal-liked-user');
  const modalUploadTime = document.getElementById('modal-upload-time');
  const modalTime = document.getElementById('modal-time');

  const modalShareBtn = document.getElementById('modal-share-btn');
  const shareModal = document.getElementById('share-modal');
  const shareCancel = document.getElementById('share-cancel');

  // mobile drawer
  const mobileDrawer = document.getElementById('mobile-comment-drawer');
  const mobileCommentsList = document.getElementById('mobile-comments-list');
  const mobileCommentForm = document.getElementById('mobile-comment-form');
  const mobileCommentInput = document.getElementById('mobile-comment-input');
  const closeMobileComments = document.getElementById('close-mobile-comments');

  // build media list from DOM
  let mediaEls = Array.from(openBtns).map(btn => ({
    id: btn.dataset.mediaId,
    type: btn.dataset.type,
    src: btn.dataset.src,
    title: btn.dataset.title,
    userName: btn.dataset.userName,
    userAvatar: btn.dataset.userAvatar,
    caption: btn.dataset.caption,
    likes: parseInt(btn.dataset.likes||0),
    comments: parseInt(btn.dataset.comments||0),
    liked: btn.dataset.liked === '1',
    uploaded_at: btn.dataset.uploadedAt
  }));

  let currentIndex = -1;
  let currentMedia = null;

  /* ------------------ OPEN / NAVIGATION ------------------ */
function openAtIndex(index, opts={showHeart:false}) {
  if (index < 0 || index >= mediaEls.length) return;
  currentIndex = index;
  currentMedia = mediaEls[index];

  // show media (gambar / video)
  if (currentMedia.type === 'video') {
    modalImage.style.display = 'none';
    modalVideo.style.display = 'block';
    modalVideoSrc.src = currentMedia.src;
    modalVideo.load();
  } else {
    modalVideo.style.display = 'none';
    modalImage.style.display = 'block';
    modalImage.src = currentMedia.src;
  }

  // avatar pemilik posting
  if (currentMedia.userAvatar) {
    modalAvatarImg.src = currentMedia.userAvatar;
    modalAvatarImg.classList.remove('hidden');
    modalAvatarFallback.classList.add('hidden');
  } else {
    modalAvatarImg.classList.add('hidden');
    modalAvatarFallback.classList.remove('hidden');
    modalAvatarFallback.textContent = (currentMedia.userName || 'U').slice(0,2).toUpperCase();
  }

  // meta statis
  modalUsername.textContent = currentMedia.userName || '';
  modalCaption.textContent = currentMedia.caption || '';
  modalUploadTime.textContent = formatTime(currentMedia.uploaded_at);

  // like state awal (langsung tampil dari data lokal)
  setLikeState(currentMedia.liked);
  modalLikedCount.textContent = currentMedia.likes || 0;
  modalLikedBy.textContent = `Disukai oleh ${currentMedia.likes||0} lainnya`;

  // tampilkan modal SEGERA tanpa tunggu fetch
  modal.classList.remove('hidden');
  document.body.style.overflow = 'hidden';
  if (opts.showHeart) showHeart();

  // load comments (tetap async tapi nggak ganggu modal muncul)
  loadComments(currentMedia.id);

  // 🔥 fetch likes preview di background, update UI begitu selesai
  fetch(`/media/${currentMedia.id}/likes-preview`, {
    headers: { 'Accept': 'application/json' }
  })
    .then(res => res.ok ? res.json() : null)
    .then(data => {
      if (data) {
        updateLikePreview(data);
        setLikeState(data.liked);
      }
    })
    .catch(err => console.error('Gagal ambil likes preview', err));
}

function updateLikePreview(data) {
  modalLikedCount.textContent = data.count;

  if (data.liked_users && data.liked_users.length > 0) {
    modalLikedUser.textContent = data.liked_users[0].name;
  } else {
    modalLikedUser.textContent = 'user';
  }

  modalLikedBy.innerHTML = `Disukai oleh <strong id="modal-liked-user">${modalLikedUser.textContent}</strong> dan <strong id="modal-liked-count">${data.count}</strong> lainnya`;

  // avatar
  const a1 = document.getElementById('liked-avatar-1');
  const a2 = document.getElementById('liked-avatar-2');
  a1.innerHTML = '';
  a2.innerHTML = '';

  if (data.liked_users[0]) {
    a1.innerHTML = data.liked_users[0].avatar
      ? `<img src="${data.liked_users[0].avatar}" class="w-full h-full object-cover">`
      : `<span>${data.liked_users[0].name[0].toUpperCase()}</span>`;
  }
  if (data.liked_users[1]) {
    a2.innerHTML = data.liked_users[1].avatar
      ? `<img src="${data.liked_users[1].avatar}" class="w-full h-full object-cover">`
      : `<span>${data.liked_users[1].name[0].toUpperCase()}</span>`;
  }
}


  openBtns.forEach((btn, idx) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      openAtIndex(idx);
    });

    

    // double-tap on thumbnail for mobile like and open
    attachDoubleTap(btn, () => {
      // if not open, open then like
      openAtIndex(idx, { showHeart:true });
      // trigger like after open
      setTimeout(() => triggerLike(), 250);
    });
  });

  prevBtn.addEventListener('click', () => openAtIndex((currentIndex - 1 + mediaEls.length) % mediaEls.length));
  nextBtn.addEventListener('click', () => openAtIndex((currentIndex + 1) % mediaEls.length));

  document.addEventListener('keydown', (e) => {
    if (modal.classList.contains('hidden')) return;
    if (e.key === 'ArrowLeft') prevBtn.click();
    if (e.key === 'ArrowRight') nextBtn.click();
    if (e.key === 'Escape') closeModal();
  });

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  document.getElementById('close-modal').addEventListener('click', closeModal);

  function closeModal() {
    modal.classList.add('hidden');
    modalVideo.pause();
    modalVideoSrc.src = '';
    document.body.style.overflow = '';
    modalCommentsList.innerHTML = '';
    currentIndex = -1;
    currentMedia = null;
  }

  /* ------------------ DOUBLE-CLICK / DOUBLE-TAP & HEART ------------------ */
// desktop dblclick on media area
const mediaArea = document.getElementById('modal-media-area');
mediaArea.addEventListener('dblclick', () => {
  triggerLike();
  showHeart();
});

function attachDoubleTap(el, cb) {
  let lastTap = 0;
  el.addEventListener('touchend', (e) => {
    const currentTime = new Date().getTime();
    const tapLength = currentTime - lastTap;
    if (tapLength < 300 && tapLength > 0) {
      cb();
    }
    lastTap = currentTime;
  });
}

function showHeart() {
  heartAnim.style.transition = 'none';
  heartAnim.style.opacity = '0';
  heartAnim.style.transform = 'scale(0.75)';
  requestAnimationFrame(() => {
    heartAnim.style.transition = '';
    heartAnim.style.opacity = '1';
    heartAnim.style.transform = 'scale(1)';
  });
  setTimeout(() => {
    heartAnim.style.opacity = '0';
    heartAnim.style.transform = 'scale(0.75)';
  }, 700);
}

/* ------------------ LIKE (AJAX) + REALTIME UI UPDATE ------------------ */
async function triggerLike() {
  if (!currentMedia) return;

  // ---- STEP 1: Optimistic update (langsung update UI tanpa tunggu server) ----
  const wasLiked = currentMedia.liked;
  currentMedia.liked = !currentMedia.liked;
  currentMedia.likes += currentMedia.liked ? 1 : -1;

  // update modal UI instan
  setLikeState(currentMedia.liked);
  modalLikedCount.textContent = currentMedia.likes;

  modalLikedBy.innerHTML = `Disukai oleh <strong id="modal-liked-user">${currentMedia.liked ? 'Anda' : 'user'}</strong> dan <strong id="modal-liked-count">${currentMedia.likes}</strong> lainnya`;

  // update grid thumbnail like count instan
  document.querySelectorAll(`[data-media-id="${currentMedia.id}"]`).forEach(el => {
    const parent = el.closest('.group');
    if (parent) {
      const lc = parent.querySelector('.like-count');
      if (lc) lc.textContent = currentMedia.likes;
    }
  });

  // ---- STEP 2: Kirim request ke server di background ----
  try {
    const res = await fetch(`/media/${currentMedia.id}/like`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      }
    });
    if (res.status === 401) { 
  showLoginAlert(); 
  return; 
}


    const data = await res.json();
    // sinkronisasi UI dengan data server
    currentMedia.liked = data.liked;
    currentMedia.likes = data.count;

    setLikeState(data.liked);
    modalLikedCount.textContent = data.count;

    if (data.liked_users && data.liked_users.length > 0) {
      modalLikedUser.textContent = data.liked_users[0].name;
    } else {
      modalLikedUser.textContent = 'user';
    }
    modalLikedBy.innerHTML = `Disukai oleh <strong id="modal-liked-user">${modalLikedUser.textContent}</strong> dan <strong id="modal-liked-count">${data.count}</strong> lainnya`;

    // update avatar containers
    const a1 = document.getElementById('liked-avatar-1');
    const a2 = document.getElementById('liked-avatar-2');
    a1.innerHTML = '';
    a2.innerHTML = '';

    if (data.liked_users[0]) {
      a1.innerHTML = data.liked_users[0].avatar
        ? `<img src="${data.liked_users[0].avatar}" class="w-full h-full object-cover">`
        : `<span>${data.liked_users[0].name[0].toUpperCase()}</span>`;
    }
    if (data.liked_users[1]) {
      a2.innerHTML = data.liked_users[1].avatar
        ? `<img src="${data.liked_users[1].avatar}" class="w-full h-full object-cover">`
        : `<span>${data.liked_users[1].name[0].toUpperCase()}</span>`;
    }

    // update grid thumbnail like count final
    document.querySelectorAll(`[data-media-id="${currentMedia.id}"]`).forEach(el => {
      const parent = el.closest('.group');
      if (parent) {
        const lc = parent.querySelector('.like-count');
        if (lc) lc.textContent = data.count;
      }
    });

  } catch (err) {
    console.error(err);

    // rollback kalau server gagal
    currentMedia.liked = wasLiked;
    currentMedia.likes += wasLiked ? 1 : -1;
    setLikeState(currentMedia.liked);
    modalLikedCount.textContent = currentMedia.likes;
  }
}

/* ------------------ SET LIKE STATE ------------------ */
function setLikeState(isLiked) {
  if (isLiked) {
    modalLikeIcon.style.color = '#ef4444'; // merah (like)
  } else {
    modalLikeIcon.style.color = ''; // default
  }
}

/* ------------------ EVENT LISTENER UNTUK LIKE BUTTON ------------------ */
if (modalLikeBtn) {
  modalLikeBtn.addEventListener('click', () => {
    triggerLike();
  });
}

  /* ------------------ COMMENTS (AJAX) ------------------ */
  async function loadComments(mediaId) {
    modalCommentsList.innerHTML = '<div class="text-center text-gray-400">Memuat komentar...</div>';
    try {
      const res = await fetch(`/media/${mediaId}/comments`);
      if (!res.ok) { modalCommentsList.innerHTML = '<div class="text-red-500">Gagal memuat komentar</div>'; return; }
      const comments = await res.json();
      renderComments(comments, modalCommentsList);
    } catch (err) {
      modalCommentsList.innerHTML = '<div class="text-red-500">Gagal memuat komentar</div>';
    }
  }

  function renderComments(comments, container) {
    if (!comments || comments.length === 0) {
        container.innerHTML = '<div class="text-gray-500 text-sm">Belum ada komentar</div>';
        return;
    }

    container.innerHTML = ''; // reset container

    comments.forEach(c => {
        const canDelete = (window.authUserId === c.user_id) || (window.authRole === 'admin');

        const commentEl = document.createElement('div');
        commentEl.className = 'flex items-start justify-between bg-gray-100 p-2 rounded mb-2';

        commentEl.innerHTML = `
            <div>
                <div class="text-sm"><strong>${escapeHtml(c.user.name)}</strong> 
                    <span class="text-gray-700">${escapeHtml(c.content)}</span>
                </div>
                <div class="text-xs text-gray-400">${new Date(c.created_at).toLocaleString()}</div>
            </div>
            ${canDelete ? '<button class="delete-comment-btn text-red-500 ml-2 font-semibold">Hapus</button>' : ''}
        `;

        if (canDelete) {
            const btn = commentEl.querySelector('.delete-comment-btn');
            btn.addEventListener('click', () => deleteComment(c.id, commentEl));
        }

        container.appendChild(commentEl);
    });
}

async function deleteComment(commentId, commentEl) {
    const result = await Swal.fire({
        title: 'Hapus komentar?',
        text: "Komentar ini akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    });

    if (result.isConfirmed) {
        try {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch(`/comments/${commentId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                }
            });

            const data = await res.json();

            if (res.ok) {
                commentEl.remove(); // hapus dari UI
                Swal.fire('Terhapus!', data.message, 'success');
            } else {
                Swal.fire('Gagal!', data.message || 'Terjadi kesalahan', 'error');
            }
        } catch (err) {
            Swal.fire('Error!', 'Tidak dapat terhubung ke server', 'error');
        }
    }
}


  

  // add comment (modal)
  const modalCommentForm = document.getElementById('modal-comment-form');
  const modalCommentInput = document.getElementById('modal-comment-input');
modalCommentForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!currentMedia) return;
    const content = modalCommentInput.value.trim();
    if (!content) return;

    try {
        const res = await fetch(`/media/${currentMedia.id}/comments`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ content })
        });

        if (res.status === 401) {
            showLoginAlert();
            return;
        }

        if (!res.ok) {
            alert('Gagal mengirim komentar');
            return;
        }

        const data = await res.json(); // <-- ambil response di sini

        // buat elemen komentar baru dengan tombol hapus
        const commentEl = document.createElement('div');
        commentEl.className = 'flex items-start justify-between bg-gray-100 p-2 rounded mb-2';
        commentEl.innerHTML = `
            <div>
                <div class="text-sm"><strong>${escapeHtml(data.user.name)}</strong> 
                    <span class="text-gray-700">${escapeHtml(data.content)}</span>
                </div>
                <div class="text-xs text-gray-400">${new Date(data.created_at).toLocaleString()}</div>
            </div>
            ${(window.authUserId === data.user_id || window.authRole === 'admin') 
                ? '<button class="delete-comment-btn text-red-500 ml-2 font-semibold">Hapus</button>' 
                : ''}
        `;

        // bind tombol hapus langsung
        if (window.authUserId === data.user_id || window.authRole === 'admin') {
            const btn = commentEl.querySelector('.delete-comment-btn');
            btn.addEventListener('click', () => deleteComment(data.id, commentEl));
        }

        // append ke list komentar
        modalCommentsList.appendChild(commentEl);
        modalCommentInput.value = '';
    } catch (err) {
        console.error(err);
    }
});


  /* ------------------ MOBILE COMMENTS DRAWER with SWIPE-TO-CLOSE ------------------ */
  document.getElementById('modal-comment-btn').addEventListener('click', () => {
    if (window.innerWidth < 768 && currentMedia) {
      openMobileDrawer(currentMedia.id);
    } else {
      modalCommentInput.focus();
    }
  });

  function openMobileDrawer(mediaId) {
    mobileDrawer.classList.add('drawer-open');
    mobileDrawer.style.transform = 'translateY(0)';
    document.body.style.overflow = 'hidden';
    loadMobileComments(mediaId);
  }

  function closeMobileDrawer() {
    mobileDrawer.classList.remove('drawer-open');
    mobileDrawer.style.transform = '';
    document.body.style.overflow = '';
  }

  closeMobileComments.addEventListener('click', closeMobileDrawer);

  // touch drag to close
  let startY = 0, currentY = 0, dragging = false;
  mobileDrawer.addEventListener('touchstart', (e) => {
    startY = e.touches[0].clientY;
    dragging = true;
  });
  mobileDrawer.addEventListener('touchmove', (e) => {
    if (!dragging) return;
    currentY = e.touches[0].clientY;
    const delta = currentY - startY;
    if (delta > 0) mobileDrawer.style.transform = `translateY(${delta}px)`;
  });
  mobileDrawer.addEventListener('touchend', (e) => {
    dragging = false;
    const delta = currentY - startY;
    const threshold = window.innerHeight * 0.4;
    if (delta > threshold) closeMobileDrawer();
    else mobileDrawer.style.transform = 'translateY(0)';
    startY = currentY = 0;
  });

  // load mobile comments
  async function loadMobileComments(mediaId) {
    mobileCommentsList.innerHTML = '<div class="text-gray-400 text-center py-6">Memuat komentar...</div>';
    try {
      const res = await fetch(`/media/${mediaId}/comments`);
      if (!res.ok) { mobileCommentsList.innerHTML = '<div class="text-red-500">Gagal memuat komentar</div>'; return; }
      const comments = await res.json();
      renderComments(comments, mobileCommentsList);
    } catch (err) { mobileCommentsList.innerHTML = '<div class="text-red-500">Gagal memuat komentar</div>'; }
  }

  // mobile comment submit
  mobileCommentForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!currentMedia) return;
    const content = mobileCommentInput.value.trim();
    if (!content) return;
    try {
      const res = await fetch(`/media/${currentMedia.id}/comments`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ content })
      });
      if (res.status === 401) { 
  showLoginAlert(); 
  return; 
}

      if (!res.ok) { alert('Gagal mengirim komentar'); return; }
      const comment = await res.json();
      mobileCommentsList.insertAdjacentHTML('afterbegin', `
        <div>
          <div class="text-sm"><strong>${escapeHtml(comment.user.name)}</strong> <span class="text-gray-700">${escapeHtml(comment.content)}</span></div>
          <div class="text-xs text-gray-400">${new Date(comment.created_at).toLocaleString()}</div>
        </div>
      `);
      mobileCommentInput.value = '';
    } catch (err) { console.error(err); }
  });

  /* ------------------ SHARE modal handling ------------------ */
  modalShareBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    shareModal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  });
  shareCancel.addEventListener('click', () => {
    shareModal.classList.add('hidden');
    document.body.style.overflow = '';
  });

  document.querySelectorAll('.share-option').forEach(btn => {
    btn.addEventListener('click', () => {
      if (!currentMedia) return;
      const provider = btn.dataset.provider;
      const url = `${location.origin}/media/${currentMedia.id}`;
      const text = encodeURIComponent(currentMedia.caption || currentMedia.title || '');
      handleShare(provider, url, text);
      shareModal.classList.add('hidden');
      document.body.style.overflow = '';
    });
  });

  function handleShare(provider, url, text) {
    const isMobile = /Mobi|Android/i.test(navigator.userAgent);
    let appUrl = '', webUrl = '';
    switch(provider) {
      case 'whatsapp':
        appUrl = `whatsapp://send?text=${encodeURIComponent(url + (text ? '\n' + decodeURIComponent(text) : ''))}`;
        webUrl = `https://web.whatsapp.com/send?text=${encodeURIComponent(url + (text ? '\n' + decodeURIComponent(text) : ''))}`;
        break;
      case 'telegram':
        appUrl = `tg://msg?text=${encodeURIComponent(url + (text ? '\n' + decodeURIComponent(text) : ''))}`;
        webUrl = `https://t.me/share/url?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`;
        break;
      case 'facebook':
        webUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
        appUrl = `fb://facewebmodal/f?href=${encodeURIComponent(webUrl)}`;
        break;
      case 'x':
        appUrl = `twitter://post?message=${encodeURIComponent(url + ' ' + (text ? decodeURIComponent(text) : ''))}`;
        webUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`;
        break;
    }
    if (!isMobile) { window.open(webUrl, '_blank'); return; }
    tryOpenAppWithFallback(appUrl || webUrl, webUrl);
  }

  function tryOpenAppWithFallback(appUrl, webUrl) {
    window.location = appUrl;
    setTimeout(() => { window.open(webUrl, '_blank'); }, 1500);
  }

 /* ------------------ CLEAN INFINITE SCROLL (GRID) ------------------ */
let page = 1, loading = false, lastPage = null;

async function loadNextPage() {
  if (loading) return;
  if (lastPage !== null && page >= lastPage) return;

  loading = true;
  try {
    page++;
    const res = await fetch(`/gallery/${albumId}/media?page=${page}`);
    if (!res.ok) { loading = false; return; }

    const data = await res.json();
    lastPage = data.last_page || null;
    const items = data.data || [];

    // append items to grid
    items.forEach(m => {
      const div = document.createElement('div');
      div.className = 'relative group';
      div.innerHTML = `
        <button class="open-media w-full aspect-square p-0 m-0 block focus:outline-none cursor-pointer"
          data-media-id="${m.id}" data-type="${m.type}" data-src="${m.file_path}" data-title="${escapeHtml(m.title)}"
          data-user-name="${escapeHtml(m.user.name)}" data-user-avatar="${m.user.avatar ? m.user.avatar : ''}"
          data-caption="${escapeHtml(m.caption || '')}" data-likes="${m.likes_count}" data-comments="${m.comments_count}"
          data-liked="${m.liked_by_auth ? '1' : '0'}" data-uploaded-at="${m.uploaded_at}">
          <div class="w-full h-full relative overflow-hidden">
            ${m.type === 'video' ? `<video class="w-full h-full object-cover" muted playsinline><source src="${m.file_path}" type="video/mp4"></video>` : `<img src="${m.file_path}" alt="${escapeHtml(m.title)}" class="w-full h-full object-cover">`}
            <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
              <div class="text-white text-center space-y-1">
                <div class="flex items-center justify-center gap-4">
                  <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                  <span class="font-semibold like-count">${m.likes_count}</span>
                  <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2z"/></svg>
                  <span class="font-semibold comment-count">${m.comments_count}</span>
                </div>
              </div>
            </div>
          </div>
        </button>
      `;
      mediaGrid.appendChild(div);
    });

    // rebind open-media events for newly added items
    rebindOpenMedia();

  } catch (err) {
    console.error(err);
  } finally {
    loading = false;
  }
}

// detect near-bottom
window.addEventListener('scroll', () => {
  if ((window.innerHeight + window.scrollY) >= (document.body.offsetHeight - 800)) {
    loadNextPage();
  }
});

function rebindOpenMedia() {
  const newBtns = document.querySelectorAll('.open-media');
  mediaEls = Array.from(newBtns).map(btn => ({
    id: btn.dataset.mediaId,
    type: btn.dataset.type,
    src: btn.dataset.src,
    title: btn.dataset.title,
    userName: btn.dataset.userName,
    userAvatar: btn.dataset.userAvatar,
    caption: btn.dataset.caption,
    likes: parseInt(btn.dataset.likes||0),
    comments: parseInt(btn.dataset.comments||0),
    liked: btn.dataset.liked === '1',
    uploaded_at: btn.dataset.uploadedAt
  }));

  newBtns.forEach((btn, idx) => {
    btn.onclick = (e) => { e.preventDefault(); openAtIndex(idx); };
    attachDoubleTap(btn, () => { openAtIndex(idx, { showHeart:true }); setTimeout(()=>triggerLike(),250); });
  });
}


  /* ------------------ UTIL ------------------ */
  function escapeHtml(unsafe) {
    if (!unsafe) return '';
    return unsafe.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;').replaceAll("'", '&#039;');
  }
  function formatTime(datetime) {
    if (!datetime) return '';
    try {
      const d = new Date(datetime);
      return d.toLocaleString();
    } catch (e) { return datetime; }
  }
});
</script>

</body>

</html>