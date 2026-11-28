<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$hero_title = "Our Volunteers";
$hero_subtitle = "Our global network of passionate change-makers is the backbone of every project we undertake. Meet the dedicated individuals driving impact on the ground.";
$hero_image = "assets/images/bgbanner/volunteerbanner.png";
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
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-gray-400 md:ml-3 uppercase tracking-wider">Who We Are</span>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">Volunteers</span>
                        </div>
                    </li>
                </ol>
            </nav>


            <h1 class="font-display font-black   leading-[1.1] md:leading-[1.05] tracking-tight mb-4 sm:mb-6   uppercase"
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
                class="absolute inset-0 w-full h-full object-cover transition-all" alt="Volunteers Background">

            <!-- Floating Support Box -->
            <div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
                data-aos="zoom-in" data-aos-delay="800">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-1.5 h-1.5 bg-primary rounded-full animate-pulse"></div>
                    <p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none">Joined Force</p>
                </div>
                <p class="text-gray-500 text-[11px] leading-relaxed font-medium">Over 150+ hearts beating for a single mission of selfless service.</p>
            </div>

            <!-- Inverted Corner Cutout for Bottom Right -->
            <div
                class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
                <div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

                <h4 class="font-display font-black   text-3xl sm:text-4xl leading-none">150+</h4>
                <span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
                    Active Volunteers
                </span>
            </div>

        </div>

        <!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
        <div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
            style="box-shadow: inset 0 0 0 1px #f0f2f5;">

            <!-- Rotating Text -->
            <svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
                <path id="volunteerCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
                    fill="transparent" />
                <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
                    <textPath href="#volunteerCircleText">
                        • Selfless Service • Impact Driven • Community First •
                    </textPath>
                </text>
            </svg>

            <!-- Center Heart Icon -->
            <div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full">
                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                </svg>
            </div>

        </div>

    </div>

</section>

<main class="bg-cream py-6 md:py-12">
    <div class="max-w-[1600px]  mx-auto px-4 sm:px-6">


        <!-- NEW: Volunteers Card Grid (Based on provided image design) -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-10">
            <?php
            $volunteers = [
                'Alok-01.webp',
                'Chanchal -01.webp',
                'Girraj-01.webp',
                'Hina-01.webp',
                'Pooja-01.webp',
                'Ram-01.webp',
                'Vikas-01.webp',
                'Vivek-01.webp',
                'abhijeet-01.webp',
                'anitesh.webp',
                'atul.webp',
                'bhusan.webp',
                'kabir.webp',
                'manjari.webp',
                'prateek.webp',
                'rishabh-01.webp',
                'Alok-01.webp',
                'Chanchal -01.webp',
                'Girraj-01.webp',
                'Hina-01.webp'
            ];

            foreach ($volunteers as $index => $vImg):
                $namePart = pathinfo($vImg, PATHINFO_FILENAME);
                $namePart = str_replace(['-01', ' -01'], '', $namePart);
                $cleanName = strtoupper($namePart);
            ?>
                <!-- Volunteer Card Component -->
                <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-black/5 overflow-hidden group relative flex flex-col border border-gray-100 transition-all duration-500 hover:-translate-y-4 hover:shadow-primary/20"
                    data-aos="fade-up"
                    data-aos-delay="<?= ($index % 4) * 10 ?>"
                    data-aos-duration="600">

                    <!-- Top Curved Dark Header -->
                    <div class="h-24 sm:h-36 bg-gray-900 relative overflow-hidden">
                        <!-- Background Pattern -->
                        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:20px_20px]"></div>

                        <div
                            class="absolute bottom-0 left-0 right-0 h-16 bg-white rounded-t-[100%] transform scale-x-[1.5] translate-y-8">
                        </div>

                        <!-- Header Info Bar -->
                        <div class="absolute top-4 sm:top-6 left-4 sm:left-6 right-4 sm:right-6 flex items-center justify-between z-20">
                            <!-- Logo/Text -->
                            <div class="flex items-center gap-1 sm:gap-2">
                                <div class="w-1 h-1 sm:w-1.5 sm:h-1.5 bg-primary rounded-full animate-ping"></div>
                                <span class="text-white font-black text-[6px] sm:text-[8px] tracking-[0.15em] sm:tracking-[0.2em] uppercase whitespace-nowrap">Deshraag</span>
                            </div>

                            <!-- Small ID Badge -->
                            <div>
                                <span
                                    class="px-2 sm:px-3 py-0.5 sm:py-1 bg-white/10 backdrop-blur-md rounded-full text-[6px] sm:text-[7px] font-black text-white uppercase tracking-[0.1em] sm:tracking-[0.2em] border border-white/20 whitespace-nowrap">Verified</span>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Image Center Circle -->
                    <div class="relative -mt-12 sm:-mt-20 flex justify-center z-10 transition-transform duration-700 group-hover:scale-110">
                        <div class="relative w-24 h-24 sm:w-36 h-24 sm:h-36 rounded-full p-1.5 sm:p-2 bg-white shadow-2xl">
                            <!-- Animated Ring Around Image -->
                            <div
                                class="absolute inset-0 rounded-full border-2 border-dashed border-primary/40 group-hover:rotate-180 transition-transform duration-[2000ms] pointer-events-none">
                            </div>

                            <!-- Circular Image -->
                            <div class="w-full h-full rounded-full overflow-hidden border-2 sm:border-4 border-white shadow-inner">
                                <img src="assets/images/volunteerphoto/<?= $vImg ?>" alt="<?= $cleanName ?>"
                                    class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                            </div>
                        </div>
                    </div>

                    <!-- Card Body Content -->
                    <div class="px-2 sm:px-8 pt-4 sm:pt-8 pb-4 sm:pb-12 text-center flex-1">
                        <!-- Name -->
                        <h4 class="font-display font-black   text-sm sm:text-2xl tracking-tighter mb-1 sm:mb-2 uppercase group-hover:text-primary transition-colors truncate px-2">
                            <?= $cleanName ?>
                        </h4>

                        <!-- Role Badge -->
                        <div class="inline-flex px-3 py-1 bg-primary/5 rounded-full mb-2 sm:mb-6">
                            <p class="text-primary font-black text-[9px] tracking-widest uppercase">
                                Ground Member
                            </p>
                        </div>

                        <!-- Description -->
                        <div class="w-12 h-0.5 bg-gray-100 mx-auto mb-3 sm:mb-6"></div>
                        <p class="text-gray-400 text-[8px] sm:text-[9px] font-bold leading-relaxed max-w-[200px] mx-auto uppercase tracking-widest">
                            Committed since 2023 • driving rural transformation
                        </p>
                    </div>

                    <!-- Bottom Security Strip -->
                    <div class="h-1.5 bg-gradient-to-r from-primary via-orange-400 to-primary w-full opacity-30 group-hover:opacity-100 transition-opacity"></div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</main>

<style>
    /* Custom Curve Enhancement if needed */
    .bg-dark-curve {
        clip-path: ellipse(80% 60% at 50% 0%);
    }
</style>

<?php include 'includes/footer.php'; ?>