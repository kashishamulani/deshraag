<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<style>
    
   .gallery_tab {
        color: #555;
        background: transparent;
        transition: all 0.3s ease;
    }

    .gallery_tab.active_tab {
        background: var(--color-primary, #ec7d2d);
        color: #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .gallery_tab:hover:not(.active_tab) {
        color: var(--color-primary, #ec7d2d);
    }

    .gallery_media video {
        display: block;
        width: 100%;
        aspect-ratio: 3 / 2;
        object-fit: cover;
        background: #000;
        border-radius: 8px;
    }

    #lightbox {
        visibility: hidden;
        pointer-events: none;
    }

    #lightbox.active {
        visibility: visible;
        pointer-events: auto;
    }

    #lightbox-content {
        transition: all 0.3s ease;
    }

    #lightbox-img {
        transition: opacity 0.2s ease;
    }

    .video_thumbnail {
        position: relative;
    }

    .video_thumbnail::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.20);
        transition: background 0.3s ease;
        pointer-events: none;
    }

    .video_thumbnail:hover::after {
        background: rgba(0, 0, 0, 0.40);
    }

    .video_play_icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.95);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
    }

    .video_thumbnail:hover .video_play_icon {
        transform: translate(-50%, -50%) scale(1.12);
    }

</style>


<!-- Page Heading -->
<section class="relative bg-[#FCF9F1] overflow-hidden pt-32 sm:pt-32 md:pt-32 lg:pt-48">

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="flex flex-col items-center text-center">

            <!-- Breadcrumb -->
            <nav class="flex mb-6 sm:mb-10" aria-label="Breadcrumb" data-aos="fade-up">

                <ol class="inline-flex items-center space-x-1 md:space-x-4 flex-wrap">

                    <li class="inline-flex items-center">

                        <a href="index.php"
                            class="inline-flex items-center text-xs font-bold text-gray-400 hover:text-primary transition-all duration-300">

                            <svg class="w-3 h-3 mr-2.5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                            </svg>

                            Home

                        </a>

                    </li>

                    <li class="inline-flex items-center">

                        <a href="gallery.php"
                            class="inline-flex items-center text-xs font-bold text-gray-400 hover:text-primary transition-all duration-300">
                               <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                              Gallery
                        </a>

                    </li>


                    <!-- <li>

                        <div class="flex items-center">

                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>

                            <span class="ml-1 text-xs font-bold text-gray-400 md:ml-3">
                               gallery
                            </span>

                        </div>

                    </li> -->

                    <li aria-current="page">

                        <div class="flex items-center">

                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>

                          <span id="gdCrumb" class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">
                                Album
                            </span>

                        </div>

                    </li>

                </ol>

            </nav>


            <!-- Heading -->
            <div class="max-w-6xl" data-aos="fade-up" data-aos-delay="200">

                <h1 id="gdTitle" class="font-display font-bold leading-[0.95] tracking-tighter uppercase mb-2">
                    Loading...
                </h1>

                <div class="w-24 h-1.5 bg-primary mx-auto rounded-full mb-1 shadow-sm"></div>

            </div>

        </div>

    </div>

</section>


<!-- Gallery Section -->
<main class="bg-[#FCF9F1] py-8 sm:py-16 md:py-16 lg:py-16">

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">


        <!-- Image / Video Tabs -->
        <div class="flex justify-center mb-8 sm:mb-10" data-aos="fade-up">

            <div class="inline-flex items-center gap-2 p-2 bg-white rounded-full shadow-md border border-gray-100">

                <button type="button"
                    id="imageTab"
                    onclick="switchGalleryTab('images')"
                    class="gallery_tab active_tab px-5 sm:px-10 py-3 rounded-full font-bold text-xs md:text-sm uppercase tracking-wider">

                    Images (<span id="imgCount">0</span>)

                </button>

                <button type="button"
                    id="videoTab"
                    onclick="switchGalleryTab('videos')"
                    class="gallery_tab px-5 sm:px-10 py-3 rounded-full font-bold text-xs md:text-sm uppercase tracking-wider">

                    Videos (<span id="vidCount">0</span>)

                </button>

            </div>

        </div>



        <div id="imagesGallery"
    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
</div>

   

        <div id="videosGallery"
            class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        </div>


        <!-- Back Button -->
        <div class="mt-6 sm:mt-10 md:mt-12 text-center">

            <a href="gallery.php"
                class="inline-flex items-center gap-3 px-8 py-4 bg-primary text-white font-black uppercase tracking-widest rounded-full hover:bg-black transition-all transform hover:-translate-y-1">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="3"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>

                Back to Gallery

            </a>

        </div>

    </div>

</main>


<!-- Common Image / Video Lightbox -->
<div id="lightbox"
    class="fixed inset-0 z-[100] hidden bg-black/95 backdrop-blur-sm p-4 md:p-12 items-center justify-center opacity-0 transition-all duration-300">

    <!-- Background Overlay -->
    <div class="absolute inset-0" onclick="closeLightbox()"></div>


    <!-- Close Button -->
    <button type="button"
        onclick="closeLightbox()"
        class="absolute top-5 right-5 md:top-8 md:right-8 z-[110] p-3 text-white hover:text-primary transition-colors">

        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">

            <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12">
            </path>

        </svg>

    </button>


    <!-- Previous Image -->
    <button type="button"
        id="prevBtn"
        onclick="prevImage(event)"
        class="absolute left-2 md:left-8 z-[110] p-3 text-white hover:text-primary bg-white/10 hover:bg-white/20 rounded-full transition-all">

        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">

            <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15 19l-7-7 7-7">
            </path>

        </svg>

    </button>


    <!-- Next Image -->
    <button type="button"
        id="nextBtn"
        onclick="nextImage(event)"
        class="absolute right-2 md:right-8 z-[110] p-3 text-white hover:text-primary bg-white/10 hover:bg-white/20 rounded-full transition-all">

        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">

            <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 5l7 7-7 7">
            </path>

        </svg>

    </button>


    <!-- Lightbox Content -->
    <div id="lightbox-content"
        class="relative w-full max-w-6xl z-[105] opacity-0 scale-95 transition-all duration-300">

        <!-- Image -->
        <img id="lightbox-img"
            src=""
            alt="Gallery Image"
            class="hidden mx-auto max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl">

        <!-- Video Container -->
        <div id="lightbox-video-container" class="hidden w-full">

            <div class="relative w-full aspect-video bg-black rounded-xl overflow-hidden">

                <iframe id="lightbox-video"
                    class="absolute inset-0 w-full h-full"
                    src=""
                    title="Gallery Video"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen>
                </iframe>

            </div>

        </div>


        <!-- Image Counter -->
        <div id="imageCounter"
            class="text-center text-white/60 font-bold tracking-widest text-sm uppercase mt-5">

            <span id="currentImgIdx">1</span> /
            <span id="totalImgCount">1</span>

        </div>

    </div>

</div>


<!-- JavaScript -->
<script>

    // Gallery Data

    let galleryImages = [];
    let galleryVideos = [];

    let currentImageIndex = 0;


    // Switch Gallery Tabs
    function switchGalleryTab(tab) {

        const imagesGallery = document.getElementById('imagesGallery');
        const videosGallery = document.getElementById('videosGallery');

        const imageTab = document.getElementById('imageTab');
        const videoTab = document.getElementById('videoTab');

        const showImages = tab === 'images';

        imagesGallery.classList.toggle('hidden', !showImages);
        videosGallery.classList.toggle('hidden', showImages);

        imageTab.classList.toggle('active_tab', showImages);
        videoTab.classList.toggle('active_tab', !showImages);

        if (showImages) {
            stopVideo();
        }

    }


    // Show Lightbox
    function showLightbox() {

        const lightbox = document.getElementById('lightbox');
        const content = document.getElementById('lightbox-content');

        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex', 'active');

        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {

            lightbox.classList.remove('opacity-0');

            content.classList.remove('opacity-0', 'scale-95');
            content.classList.add('opacity-100', 'scale-100');

        });

    }


    // Open Image Lightbox
    function openLightbox(index) {

        if (!galleryImages.length) return;

        currentImageIndex = index;

        stopVideo();

        const image = document.getElementById('lightbox-img');

        image.src = galleryImages[index];
        image.classList.remove('hidden');

        document.getElementById('lightbox-video-container').classList.add('hidden');

        document.getElementById('imageCounter').classList.remove('hidden');

        document.getElementById('currentImgIdx').innerText = index + 1;
        document.getElementById('totalImgCount').innerText = galleryImages.length;

        updateNavButtons();

        showLightbox();

    }



function openVideoLightbox(index) {
    const videoUrl = galleryVideos[index];

    if (!videoUrl) return;

    // First reset the previous video
    stopVideo();

    const image = document.getElementById('lightbox-img');
    const videoContainer = document.getElementById('lightbox-video-container');
    const iframe = document.getElementById('lightbox-video');

    // Hide image and show video container
    image.classList.add('hidden');
    videoContainer.classList.remove('hidden');

    // YouTube URL detection
    const youtubeMatch = videoUrl.match(
        /(?:youtube\.com\/(?:watch\?.*?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/
    );

    if (youtubeMatch) {
        iframe.src =
            'https://www.youtube-nocookie.com/embed/' +
            youtubeMatch[1] +
            '?autoplay=1&rel=0';

        iframe.classList.remove('hidden');

    } else {
        // MP4 video
        videoContainer.innerHTML = `
            <video
                src="${videoUrl}"
                controls
                autoplay
                playsinline
                class="w-full h-full object-contain"
            >
                Your browser does not support video playback.
            </video>
        `;

        const video = videoContainer.querySelector('video');

        video.play().catch(error => {
            console.log('Video playback error:', error);
        });
    }

    showLightbox();
}



    // Escape MP4 URL
    function escapeVideoUrl(url) {

        return String(url)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

    }


    // Stop Video and Reset Container
    function stopVideo() {

        const container = document.getElementById('lightbox-video-container');

        if (!container) return;

        container.querySelectorAll('video').forEach(video => {

            video.pause();
            video.removeAttribute('src');
            video.load();

        });

        container.innerHTML = `
            <div class="relative w-full aspect-video bg-black rounded-xl overflow-hidden">
                <iframe id="lightbox-video"
                    class="absolute inset-0 w-full h-full"
                    src=""
                    title="Gallery Video"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>
        `;

    }


    // Update Navigation Buttons
    function updateNavButtons() {

        document.getElementById('prevBtn').style.display =
            currentImageIndex === 0 ? 'none' : 'block';

        document.getElementById('nextBtn').style.display =
            currentImageIndex === galleryImages.length - 1 ? 'none' : 'block';

    }


    // Next Image
    function nextImage(e) {

        if (e) e.stopPropagation();

        if (currentImageIndex < galleryImages.length - 1) {

            currentImageIndex++;

            updateLightboxContent();

        }

    }


    // Previous Image
    function prevImage(e) {

        if (e) e.stopPropagation();

        if (currentImageIndex > 0) {

            currentImageIndex--;

            updateLightboxContent();

        }

    }


    // Update Lightbox Image
    function updateLightboxContent() {

        const image = document.getElementById('lightbox-img');

        image.style.opacity = '0';

        setTimeout(() => {

            image.src = galleryImages[currentImageIndex];

            document.getElementById('currentImgIdx').innerText =
                currentImageIndex + 1;

            image.style.opacity = '1';

            updateNavButtons();

        }, 150);

    }


    // Close Lightbox
    function closeLightbox() {

        const lightbox = document.getElementById('lightbox');
        const content = document.getElementById('lightbox-content');

        content.classList.remove('opacity-100', 'scale-100');
        content.classList.add('opacity-0', 'scale-95');

        lightbox.classList.remove('active');
        lightbox.classList.add('opacity-0');

        stopVideo();

        setTimeout(() => {

            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');

            document.getElementById('lightbox-img').src = '';

            document.getElementById('lightbox-img').style.opacity = '1';

            document.body.style.overflow = '';

        }, 300);

    }


    // Keyboard Support
    document.addEventListener('keydown', function(e) {

        const lightbox = document.getElementById('lightbox');

        if (lightbox.classList.contains('hidden')) return;

        if (e.key === 'Escape') {
            closeLightbox();
            return;
        }

        const isVideo = !document.getElementById('lightbox-video-container').classList.contains('hidden');

        if (!isVideo) {

            if (e.key === 'ArrowRight') nextImage();

            if (e.key === 'ArrowLeft') prevImage();

        }

    });

</script>

<script>
const API_BASE = 'http://localhost:8000/api';
const albumId = new URLSearchParams(location.search).get('id');

function esc(str) {
  const d = document.createElement('div');
  d.textContent = str ?? '';
  return d.innerHTML;
}

function ytId(url) {
  const m = String(url).match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
  return m ? m[1] : '';
}

async function loadGallery() {
  const titleEl = document.getElementById('gdTitle');
  if (!albumId) { titleEl.textContent = 'Album not found'; return; }

  try {
    const [aRes, vRes] = await Promise.all([
      fetch(`${API_BASE}/albums/${encodeURIComponent(albumId)}`, { headers: { 'Accept': 'application/json' } }),
      fetch(`${API_BASE}/videos?album=${encodeURIComponent(albumId)}`, { headers: { 'Accept': 'application/json' } })
    ]);
    if (aRes.status === 404) { titleEl.textContent = 'Album not found'; return; }
    if (!aRes.ok) throw new Error('Server error');

    const album  = await aRes.json();
    const videos = vRes.ok ? await vRes.json() : [];

    titleEl.textContent = album.title;
    document.getElementById('gdCrumb').textContent = album.title;
    document.title = album.title + ' | Deshraag Foundation';

    // Images
    galleryImages = album.photos || [];
    document.getElementById('imgCount').textContent = galleryImages.length;
    document.getElementById('imagesGallery').innerHTML = galleryImages.length
      ? galleryImages.map((src, i) => `
        <div class="group relative aspect-[3/2] overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white p-2 border border-gray-100 hover:border-primary/30 transition-colors"
             onclick="openLightbox(${i})">
          <img src="${esc(src)}" alt="${esc(album.title)}" loading="lazy"
               class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
          <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
            <svg class="w-10 h-10 text-white transform scale-50 group-hover:scale-100 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
            </svg>
          </div>
        </div>`).join('')
      : '<div class="col-span-full text-center py-16"><p class="text-gray-500 font-semibold">No images available in this album.</p></div>';

    // Videos
    galleryVideos = videos.map(v => v.link);
    document.getElementById('vidCount').textContent = videos.length;
    document.getElementById('videosGallery').innerHTML = videos.length
      ? videos.map((v, i) => {
          const id = ytId(v.link);
          const thumb = id
            ? `<img src="https://img.youtube.com/vi/${esc(id)}/hqdefault.jpg" alt="${esc(v.title)}" loading="lazy" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">`
            : `<div class="w-full h-full rounded-lg bg-black"></div>`;
          return `
          <div class="video_thumbnail group relative aspect-[3/2] overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white p-2 border border-gray-100"
               onclick="openVideoLightbox(${i})" title="${esc(v.title)}">
            ${thumb}
            <div class="video_play_icon">
              <svg class="w-8 h-8 text-primary ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
            </div>
          </div>`;
        }).join('')
      : '<div class="col-span-full text-center py-16"><div class="text-5xl mb-4">🎬</div><h3 class="text-xl font-bold text-gray-800 mb-2">No Videos Available</h3><p class="text-gray-500">Videos will be available here soon.</p></div>';

  } catch (err) {
    titleEl.textContent = 'Could not load album. Please try again later.';
  }
}

loadGallery();
</script>

<?php include 'includes/footer.php'; ?>
