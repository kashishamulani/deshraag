<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$hero_title = "Our Testimonials";
$hero_subtitle = "Listen to the voices of change. We take pride in the feedback of our partners and beneficiaries, which guides our mission towards transparency and excellence.";
$hero_image = "assets/images/bgbanner/testimonialbanner.png";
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
                            <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">Testimonials</span>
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
                class="absolute inset-0 w-full h-full object-cover transition-all duration-1000" alt="Testimonials Background">

            <!-- Floating Feedback Box -->
            <div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
                data-aos="zoom-in" data-aos-delay="800">
                <div class="flex items-center gap-3 mb-2">
                    <span class="text-primary">★★★★★</span>
                </div>
                <p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none mb-2">The People's Voice</p>
                <div class="h-1 w-12 bg-primary rounded-full"></div>
            </div>

            <!-- Inverted Corner Cutout for Bottom Right -->
            <div
                class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
                <div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

                <h4 class="font-display font-black   text-3xl sm:text-4xl leading-none">100+</h4>
                <span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
                    Positive Reviews
                </span>
            </div>

        </div>

        <!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
        <div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
            style="box-shadow: inset 0 0 0 1px #f0f2f5;">

            <!-- Rotating Text -->
            <svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
                <path id="testimonialCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
                    fill="transparent" />
                <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
                    <textPath href="#testimonialCircleText">
                        • Verified Reviews • Global Trust • Impact Voices •
                    </textPath>
                </text>
            </svg>

            <!-- Center Quote Icon -->
            <div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full">
                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                </svg>
            </div>

        </div>

    </div>

</section>

<main class="bg-cream py-6 md:py-12">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">

        <!-- Testimonial Section -->
        <section class="py-12 md:py-20 relative overflow-hidden bg-cover bg-center bg-no-repeat rounded-[2.5rem] md:rounded-[5%]"
            style="background-image: url('assets/images/bgbanner/testbanner.png');">
            <!-- Subtle Overlay for Readability -->
            <div class="absolute inset-0 bg-white/20 backdrop-blur-[2px]"></div>

            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                    <h2 class="font-display font-bold   tracking-tighter uppercase mb-6">
                        Reviews About <span class="text-primary">Deshraag</span>
                    </h2>
                    <!-- Decorative Separator -->
                    <div class="flex items-center justify-center gap-2 mb-8">
                        <div class="w-12 h-1 bg-primary rounded-full"></div>
                        <div class="w-2 h-1 bg-secondary rounded-full"></div>
                        <div class="w-12 h-1 bg-primary rounded-full"></div>
                    </div>

                    <p class="text-gray-600 font-medium leading-relaxed ">
                        Feedback is crucial for growth and improvement, as it shapes our journey<br class="hidden sm:block">
                        and helps us continually refine our services to better serve our partners.
                    </p>
                </div>

                <!-- Testimonial Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-[1600px] mx-auto">

                    <?php
                    $testimonials = [
                        [
                            'name' => 'Dr. Gurusharan Madan',
                            'role' => 'Principal',
                            'org' => 'Madaan Public School',
                            'img' => 'https://i.pravatar.cc/150?u=1',
                            'text' => 'Deshraag with a mission to bring considerable changes in the lives of people have been selflessly dedicating its expertise in bringing Ray of Joy and Hope.'
                        ],
                        [
                            'name' => 'Mr. Brijesh Pathak',
                            'role' => 'Director',
                            'org' => 'Brij Buidcon',
                            'img' => 'https://i.pravatar.cc/150?u=2',
                            'text' => 'Deshraag is serving humanity to the truest possible by offering selfless service even during pandemic. It is hearttouching to witness their commitment.'
                        ],
                        [
                            'name' => 'Mrs. Anjali Sharma',
                            'role' => 'Social Worker',
                            'org' => 'Niharika Foundation',
                            'img' => 'https://i.pravatar.cc/150?u=3',
                            'text' => 'The dedication shown by the Deshraag team in rural development is remarkable. Their digital literacy programs are bridging the gap for students.'
                        ],
                        [
                            'name' => 'Prof. Rahul Verma',
                            'role' => 'Educationist',
                            'org' => 'City University',
                            'img' => 'https://i.pravatar.cc/150?u=4',
                            'text' => 'Working with Deshraag has been a journey of growth. Their transparent approach and measurable impact is a model for others to follow.'
                        ],
                        [
                            'name' => 'Rajesh Khanna',
                            'role' => 'Community Member',
                            'org' => 'Local Resident',
                            'img' => 'https://i.pravatar.cc/150?u=5',
                            'text' => 'The road safety awareness programs conducted by Deshraag have significantly improved safety in our locality. Great initiative for the community.'
                        ],
                        [
                            'name' => 'Suman Devi',
                            'role' => 'Beneficiary',
                            'org' => 'Women Empowerment Program',
                            'img' => 'https://i.pravatar.cc/150?u=6',
                            'text' => 'Thanks to Deshraag, I learned digital skills that helped me start my own small business from home. They truly empower women in rural areas.'
                        ]
                    ];

                    foreach ($testimonials as $index => $t):
                    ?>
                        <!-- Elevated 3D Modernist Card -->
                        <div class="group relative h-full" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                            <!-- Background Decor Blob -->
                            <div
                                class="absolute -bottom-10 -right-10 w-40 h-40 bg-primary/5 rounded-full blur-3xl transition-all duration-700 group-hover:bg-primary/10">
                            </div>

                            <!-- Main Card -->
                            <div
                                class="relative bg-white rounded-[2.5rem] p-10 lg:p-14 shadow-[0_35px_60px_-15px_rgba(236,125,45,0.08)] border border-gray-50 flex flex-col h-full transition-all duration-500 hover:shadow-[0_45px_70px_-20px_rgba(236,125,45,0.15)] ring-1 ring-black/5">

                                <!-- Floating Quote Badge -->
                                <div
                                    class="absolute -top-6 left-12 w-14 h-14 bg-primary text-white rounded-2xl flex items-center justify-center shadow-2xl shadow-orange-500/40 transform transition-transform duration-500 group-hover:scale-110">
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                    </svg>
                                </div>

                                <div class="flex-1">
                                    <p class="text-gray-600 font-medium leading-relaxed sm:mb-12 mb-6 ">
                                        "<?= $t['text'] ?>"
                                    </p>
                                </div>

                                <!-- Profile Section Bottom -->
                                <div class="flex items-center gap-5 mt-auto">
                                    <div class="relative">
                                        <div
                                            class="absolute inset-0 bg-primary rotate-6 rounded-full opacity-10 group-hover:rotate-12 transition-transform duration-500">
                                        </div>
                                        <img src="<?= $t['img'] ?>" alt="<?= $t['name'] ?>"
                                            class="relative w-16 h-16 rounded-full object-cover border-4 border-white shadow-xl">
                                    </div>
                                    <div>
                                        <h4 class="font-display font-black   text-lg leading-tight tracking-tight">
                                            <?= $t['name'] ?></h4>
                                        <p class="text-[10px] text-primary font-black uppercase tracking-[0.15em] mt-1 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                                            <?= $t['role'] ?>, <?= $t['org'] ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>

    </div>
</main>

<?php include 'includes/footer.php'; ?>