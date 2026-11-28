
<?php
$title = 'NGO Blog | Social Awareness, Education & Community Development';

$description = 'Read the Deshraag Foundation blog for insights on education, women empowerment, rural development, digital literacy, environmental conservation, and social awareness in India.';

$keywords = 'Deshraag Foundation Blog, NGO Blog India, Social Awareness Blog, Education Blog India, Women Empowerment Blog, Rural Development Blog, Digital Literacy Blog, Nature Conservation Blog, Community Development, NGO in India, Social Impact Articles, Deshraag Foundation';
?>


<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Localized Hero Section 
$hero_title = "Insights & Stories";
$hero_subtitle = "Dive into our collection of perspectives, impact reports, and grassroots stories that define our journey toward rural transformation.";
$hero_image = "assets/images/bgbanner/blogbanner.png";
?>

<section
    class="relative bg-cream pt-32 lg:pt-48 pb-4 w-full flex justify-center overflow-hidden font-sans min-h-[400px]">

    <!-- Main Container -->
    <div class="relative w-full max-w-[1600px] px-4 md:px-8 mx-auto flex flex-col lg:flex-row gap-6 lg:gap-0">

        <!-- LEFT CARD -->
        <div
            class="bg-[#f0f2f5] flex-1 rounded-[3rem] lg:rounded-br-none relative p-6 md:p-8 lg:p-10 flex flex-col justify-center shadow-sm w-full lg:w-1/2 ">

            <!-- Breadcrumb Navigation -->
            <nav class="flex mb-6" aria-label="Breadcrumb" data-aos="fade-up">
                <ol class="inline-flex items-center space-x-1 md:space-x-4">
                    <li class="inline-flex items-center">
                        <a href="index.php"
                            class="inline-flex items-center text-xs font-bold text-gray-400 hover:text-primary transition-all duration-300">
                            Home
                        </a>
                    </li>
                  <!--   <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-gray-400 md:ml-3 uppercase tracking-wider">Resources</span>
                        </div>
                    </li> -->
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">Blogs</span>
                        </div>
                    </li>
                </ol>
            </nav>


            <h1 class="font-display font-black   leading-[1.1] md:leading-[1.05] tracking-tight mb-4 sm:mb-6  uppercase"
                data-aos="fade-up" data-aos-delay="50">
                <?= $hero_title ?>
            </h1>

            <p class="text-gray-500 mb-4 max-w-xl" data-aos="fade-up" data-aos-delay="100">
                <?= $hero_subtitle ?>
            </p>

            <div class="w-24 h-1.5 bg-primary rounded-full  mb-4 sm:mb-8 shadow-sm" data-aos="fade-up" data-aos-delay="150"></div>

        </div>

        <!-- RIGHT CARD -->
        <div class="bg-primary flex-1 rounded-[3rem] lg:rounded-bl-none lg:rounded-br-none relative overflow-hidden flex items-center justify-center w-full lg:w-1/2 min-h-[400px] lg:ml-1 mt-0 p-2 sm:p-4"
            data-aos="fade-left" data-aos-delay="150">

            <!-- Hero Image -->
            <img src="<?= htmlspecialchars($hero_image) ?>"
                class="absolute inset-0 w-full h-full object-cover transition-all duration-1000 " alt="Blogs Hero">

            <!-- Floating Perspective Box -->
            <div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
                data-aos="zoom-in" data-aos-delay="800">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-1.5 h-1.5 bg-primary rounded-full animate-ping"></div>
                    <p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none">Journal Status</p>
                </div>
                <p class="text-gray-500 text-[11px] leading-relaxed font-medium">Over 15+ editorial insights into rural India's evolution.</p>
            </div>

            <!-- Inverted Corner Cutout for Bottom Right -->
            <div
                class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
                <div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

                <h4 class="font-display font-black   text-3xl sm:text-4xl leading-none">15+</h4>
                <span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
                    Editorial Stories
                </span>
            </div>

        </div>

        <!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
        <div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
            style="box-shadow: inset 0 0 0 1px #f0f2f5;">

            <!-- Rotating Text -->
            <svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
                <path id="blogCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
                    fill="transparent" />
                <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
                    <textPath href="#blogCircleText">
                        • Perspectives • Stories • Impact Reports • Research •
                    </textPath>
                </text>
            </svg>

            <!-- Center Blog Icon -->
            <div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full transition-transform hover:scale-110">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
            </div>

        </div>

    </div>

</section>

<main class="bg-cream py-6 md:py-12 relative overflow-hidden">
    <!-- Subtle Background Blobs -->
    <div class="absolute top-40 left-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -translate-x-1/2"></div>
    <div class="absolute bottom-40 right-0 w-96 h-96 bg-orange-600/5 rounded-full blur-3xl translate-x-1/2"></div>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">

        <?php include 'includes/blog-data.php'; ?>

        <!-- Grid Section Header -->
        <div class="sm:mb-12 mb-6 " data-aos="fade-up">
            <h2 class="font-signature text-primary mb-2 text-center">Latest Feed</h2>
            <div class="w-24 h-1 bg-primary mx-auto rounded-full mb-6 relative overflow-hidden">
                <div class="absolute inset-0 bg-white/50 animate-[shimmer_2s_infinite]"></div>
            </div>
        </div>

        <!-- Modern Editorial Blog Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
            <?php foreach ($blogs as $index => $blog): ?>
                <a href="blog-detail.php?id=<?= $blog['id'] ?>" class="group flex flex-col items-start text-left"
                    data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">

                    <!-- Premium Card Image Container -->
                    <div class="relative w-full aspect-[4/5] rounded-[3rem] overflow-hidden mb-8 border-4 border-white shadow-lg transition-all duration-700 group-hover:shadow-primary/20">
                        <img src="<?= $blog['image'] ?>" alt="<?= $blog['heading'] ?>"
                            class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 ">

                        <!-- Premium Overlays -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 group-hover:opacity-40 transition-opacity"></div>

                        <!-- Floating Category/Subheading Badge -->
                        <div class="absolute top-8 left-8 py-2 px-4 bg-black/80 backdrop-blur-md border border-white/20 rounded-full">
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-white">Editorial</span>
                        </div>

                        <!-- Date Badge (Glassmorphism) -->
                        <div class="absolute bottom-8 left-8 right-8 p-6 bg-white/95 backdrop-blur-lg rounded-[2rem] shadow-2xl transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div class="flex items-center justify-between">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-primary mb-1">Impact Date</span>
                                    <span class="text-sm font-bold  "><?= $blog['date'] ?></span>
                                </div>
                                <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white shadow-lg shadow-primary/20">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="px-2 space-y-4">
                        <p class="text-primary font-black text-[10px] uppercase tracking-[0.3em] ml-1">
                            <?= $blog['subheading'] ?>
                        </p>

                        <h3 class="font-display font-black   text-3xl leading-[1] tracking-tighter uppercase transition-colors group-hover:text-primary">
                            <?= $blog['heading'] ?>
                        </h3>

                        <div class="w-12 h-1 bg-gray-200 rounded-full group-hover:w-full group-hover:bg-primary transition-all duration-500"></div>

                        <p class="text-gray-500 font-medium leading-relaxed line-clamp-2 text-sm italic">
                            "<?= $blog['description'] ?>"
                        </p>

                        <!-- Read Full Button -->
                        <div class="pt-4 flex items-center gap-3   group-hover:text-primary transition-colors">
                            <span class="font-display font-black text-xs uppercase tracking-widest">Open Story</span>
                            <div class="w-10 h-10 border border-gray-200 rounded-full flex items-center justify-center group-hover:border-primary group-hover:bg-primary group-hover:text-white transition-all transform group-hover:translate-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</main>



<?php include 'includes/footer.php'; ?>