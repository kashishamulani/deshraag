<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'includes/blog-data.php'; ?>

<?php
// Get the blog ID from the URL
$blogId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$blog = null;

// Find the blog with the matching ID
foreach ($blogs as $b) {
    if ($b['id'] === $blogId) {
        $blog = $b;
        break;
    }
}

// Redirect to blogs.php if blog not found
if (!$blog) {
    header('Location: blogs.php');
    exit;
}
?>

<main class="bg-[#FCF9F1] pt-28 sm:pt-30 md:pt-40   pb-8 sm:pb-12 md:pb-16">
    <div class="max-w-[1600px]  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb & Back Button -->
        <nav class="flex items-center justify-between sm:mb-12 mb-6 " data-aos="fade-up">
            <ol class="flex items-center space-x-2 text-sm font-bold text-gray-400">
                <li><a href="index.php" class="hover:text-primary transition-colors">Home</a></li>
                <li><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1-1.414 0z">
                        </path>
                    </svg></li>
                <li><a href="blogs.php"
                        class="hover:text-primary transition-colors text-primary uppercase tracking-widest">Blogs</a>
                </li>
            </ol>
            <a href="blogs.php"
                class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest   hover:text-primary transition-colors group">
                <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="3" d="M11 17l-5-5 5-5M18 12H6" />
                </svg>
                Back to Blogs
            </a>
        </nav>

        <!-- Article Container -->
        <article class="bg-white rounded-[3.5rem] shadow-2xl overflow-hidden shadow-orange-500/5 border border-white"
            data-aos="fade-up" data-aos-delay="100">

            <!-- Hero Image Section -->
            <div class="relative aspect-video lg:aspect-[21/9] overflow-hidden">
                <img src="<?= $blog['image'] ?>" alt="<?= $blog['heading'] ?>" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

                <!-- Date Floating -->
                <div
                    class="absolute top-5 left-5 px-6 py-3 bg-white/90 backdrop-blur-md rounded-full text-xs font-black uppercase tracking-[0.2em] text-black shadow-xl">
                    <?= $blog['date'] ?>
                </div>
            </div>

            <!-- Content Section -->
            <div class="p-6 md:p-16 lg:p-24">
                <div class="max-w-5xl mx-auto">
                    <!-- Headings -->
                    <span class="text-primary font-bold text-sm lg:text-base uppercase tracking-[0.3em] mb-4 block"
                        data-aos="fade-up" data-aos-delay="200">
                        <?= $blog['subheading'] ?>
                    </span>
                    <h1 class="font-display font-medium    tracking-tighter leading-[0.9] mb-8 uppercase"
                        data-aos="fade-up" data-aos-delay="300">
                        <?= $blog['heading'] ?>
                    </h1>

                    <!-- Decorative Separator -->
                    <div class="w-24 h-2 bg-primary rounded-full sm:mb-12 mb-6  shadow-sm" data-aos="fade-up"
                        data-aos-delay="400"></div>

                    <!-- Main Text Body -->
                    <div class="prose prose-xl prose-gray max-w-none" data-aos="fade-up" data-aos-delay="500">
                        <?php
                        $paragraphs = explode("\n\n", $blog['content']);
                        foreach ($paragraphs as $i => $para):
                            if ($i === 0):
                        ?>
                                <p
                                    class="text-gray-600 font-medium text-lg md:text-xl leading-relaxed first-letter:text-7xl first-letter:font-black first-letter:text-primary first-letter:mr-3 first-letter:float-left first-line:uppercase first-line:tracking-widest">
                                    <?= nl2br($para) ?>
                                </p>
                            <?php else: ?>
                                <p class=" font-medium leading-relaxed mt-6">
                                    <?= nl2br($para) ?>
                                </p>
                        <?php
                            endif;
                        endforeach;
                        ?>

                        <?php if (!empty($blog['quote'])): ?>
                            <!-- Dynamic Quote Section -->
                            <div class="mt-4 sm:mt-12 p-8 bg-[#FCF9F1] rounded-3xl border border-orange-100 italic text-gray-500 font-medium quote-section relative overflow-hidden"
                                data-aos="fade-up">
                                <svg class="absolute -top-4 -left-4 w-24 h-24 text-primary/10" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                </svg>
                                "<?= $blog['quote'] ?>"
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($blog['gallery'])): ?>
                    <!-- Gallery Section -->
                    <div class="border-t border-gray-100 mt-8">
                        <div class="max-w-6xl mx-auto">
                            <div class="text-center mb-16">
                                <span class="text-primary font-bold text-xs uppercase tracking-widest mb-3 block">Visual
                                    Highlights</span>
                                <h2
                                    class="text-3xl md:text-5xl font-display font-black   tracking-tighter uppercase">
                                    Event Gallery</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                <?php foreach ($blog['gallery'] as $index => $img): ?>
                                    <div class="group relative aspect-square overflow-hidden rounded-3xl cursor-pointer"
                                        data-aos="zoom-in" onclick="openLightbox(<?= $index ?>)">
                                        <img src="<?= $img ?>" alt=""
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                        <div
                                            class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity">
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <div
                                                class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-2xl transform translate-y-4 group-hover:translate-y-0 transition-transform">
                                                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 4v16m8-8H4"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </article>

        <!-- Related / Navigation -->
        <!-- <div class="mt-24 grid grid-cols-1 md:grid-cols-2 gap-8" data-aos="fade-up">
            <?php
            // Simple logic for next/prev
            $prev = null;
            $next = null;
            foreach ($blogs as $key => $b) {
                if ($b['id'] === $blogId) {
                    $prev = isset($blogs[$key - 1]) ? $blogs[$key - 1] : null;
                    $next = isset($blogs[$key + 1]) ? $blogs[$key + 1] : null;
                    break;
                }
            }
            ?>
            
            <?php if ($prev): ?>
                <a href="blog-detail.php?id=<?= $prev['id'] ?>" class="group p-8 bg-white rounded-[2.5rem] flex items-center gap-6 shadow-xl shadow-black/5 hover:-translate-y-2 transition-all">
                    <div class="w-20 h-20 rounded-2xl overflow-hidden shrink-0">
                        <img src="<?= $prev['image'] ?>" alt="" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                    </div>
                    <div>
                        <span class="text-[9px] font-black uppercase tracking-widest text-primary mb-1 block">Previous Article</span>
                        <h4 class="font-display font-black   group-hover:text-primary transition-colors line-clamp-1"><?= $prev['heading'] ?></h4>
                    </div>
                </a>
            <?php endif; ?>

            <?php if ($next): ?>
                <a href="blog-detail.php?id=<?= $next['id'] ?>" class="group p-8 bg-white rounded-[2.5rem] flex items-center gap-6 justify-end text-right shadow-xl shadow-black/5 hover:-translate-y-2 transition-all">
                    <div>
                        <span class="text-[9px] font-black uppercase tracking-widest text-primary mb-1 block">Next Article</span>
                        <h4 class="font-display font-black   group-hover:text-primary transition-colors line-clamp-1"><?= $next['heading'] ?></h4>
                    </div>
                    <div class="w-20 h-20 rounded-2xl overflow-hidden shrink-0">
                        <img src="<?= $next['image'] ?>" alt="" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                    </div>
                </a>
            <?php endif; ?>
        </div> -->
    </div>
</main>


<!-- Lightbox Modal -->
<div id="lightbox"
    class="fixed inset-0 z-[100] hidden bg-black/95 backdrop-blur-sm transition-all duration-300 p-4 md:p-12 items-center justify-center group pointer-events-none opacity-0">
    <div class="absolute inset-0 pointer-events-auto" onclick="closeLightbox()"></div>

    <!-- Close Button -->
    <button onclick="closeLightbox()"
        class="absolute top-8 right-8 z-[110] p-4 text-white hover:text-primary transition-colors pointer-events-auto group">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    <!-- Navigation Buttons -->
    <button onclick="prevImage(event)" id="prevBtn"
        class="absolute left-4 md:left-8 z-[110] p-4 text-white hover:text-primary transition-all pointer-events-auto transform hover:scale-110 bg-white/5 hover:bg-white/10 rounded-full backdrop-blur-md">
        <svg class="w-8 h-8 md:w-12 md:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>

    <button onclick="nextImage(event)" id="nextBtn"
        class="absolute right-4 md:right-8 z-[110] p-4 text-white hover:text-primary transition-all pointer-events-auto transform hover:scale-110 bg-white/5 hover:bg-white/10 rounded-full backdrop-blur-md">
        <svg class="w-8 h-8 md:w-12 md:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>

    <!-- Main Image Display -->
    <div class="relative max-w-[1600px]  max-h-full pointer-events-auto transform scale-90 opacity-0 transition-all duration-500"
        id="lightbox-content">
        <img id="lightbox-img" src="" alt="Full Screen"
            class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl border-4 border-white/10">

        <!-- Image Counter -->
        <div class="absolute -bottom-12 left-1/2 -translate-x-1/2 text-white/50 font-bold tracking-widest text-sm uppercase">
            <span id="currentImgIdx">1</span> / <span id="totalImgCount">1</span>
        </div>
    </div>
</div>

<script>
    const galleryImages = <?= json_encode($blog['gallery'] ?? []) ?>;
    let currentImageIndex = 0;

    function openLightbox(index) {
        currentImageIndex = index;
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const content = document.getElementById('lightbox-content');
        const currentIdxDisplay = document.getElementById('currentImgIdx');
        const totalCountDisplay = document.getElementById('totalImgCount');

        lightboxImg.src = galleryImages[currentImageIndex];
        currentIdxDisplay.innerText = currentImageIndex + 1;
        totalCountDisplay.innerText = galleryImages.length;

        // Update nav buttons visibility
        updateNavButtons();

        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');

        // Animate in
        setTimeout(() => {
            lightbox.classList.remove('pointer-events-none', 'opacity-0');
            content.classList.remove('scale-90', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
            document.body.style.overflow = 'hidden';
        }, 10);
    }

    function updateNavButtons() {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');

        if (galleryImages.length <= 1) {
            prevBtn.style.display = 'none';
            nextBtn.style.display = 'none';
            return;
        }

        prevBtn.style.display = currentImageIndex === 0 ? 'none' : 'block';
        nextBtn.style.display = currentImageIndex === galleryImages.length - 1 ? 'none' : 'block';
    }

    function nextImage(e) {
        if (e) e.stopPropagation();
        if (currentImageIndex < galleryImages.length - 1) {
            currentImageIndex++;
            updateLightboxContent();
        }
    }

    function prevImage(e) {
        if (e) e.stopPropagation();
        if (currentImageIndex > 0) {
            currentImageIndex--;
            updateLightboxContent();
        }
    }

    function updateLightboxContent() {
        const lightboxImg = document.getElementById('lightbox-img');
        const content = document.getElementById('lightbox-content');
        const currentIdxDisplay = document.getElementById('currentImgIdx');

        // Quick fade effect for image transition
        content.classList.add('opacity-0', 'scale-95');

        setTimeout(() => {
            lightboxImg.src = galleryImages[currentImageIndex];
            currentIdxDisplay.innerText = currentImageIndex + 1;
            updateNavButtons();

            content.classList.remove('opacity-0', 'scale-95');
            content.classList.add('opacity-100', 'scale-100');
        }, 150);
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        const content = document.getElementById('lightbox-content');

        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-90', 'opacity-0');
        lightbox.classList.add('opacity-0');

        setTimeout(() => {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            lightbox.classList.add('pointer-events-none');
            document.body.style.overflow = '';
        }, 300);
    }

    // Keyboard support
    document.addEventListener('keydown', (e) => {
        if (document.getElementById('lightbox').classList.contains('hidden')) return;

        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') nextImage();
        if (e.key === 'ArrowLeft') prevImage();
    });
</script>

<?php include 'includes/footer.php'; ?>