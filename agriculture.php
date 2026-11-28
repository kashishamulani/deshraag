<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Page Specific Content
$hero_title = "Agriculture";
$hero_subtitle = "Empowering farmers through education, technology, and market linkages to drive sustainable rural growth.";
$hero_image = "assets/images/area/agriculture.webp";
$sub_image = "assets/images/area/agriculture banner.webp";
?>

<!-- Description & Sub-Image Section -->
<main class="relative py-24 px-4 md:px-8 overflow-hidden">

    <div class="max-w-[1600px]  mx-auto relative z-10 mt-4 lg:gap-12 sm:mt-6 md:mt-10 lg:mt-20 xl:mt-28">

        <div class="flex flex-col items-center gap-4  w-full">
            <h1 class="text-4xl md:text-6xl font-display font-black uppercase tracking-tighter text-center drop-shadow-sm  leading-[1.1]"
                data-aos="zoom-in">
                Agriculture & <br class="md:hidden"> <span
                    class="bg-primary px-4 py-1 rounded-sm text-white inline-block mt-2 md:mt-0">Rural
                    Development</span>
            </h1>
            <div class="relative w-full" data-aos="fade-right">
                <!-- Main Image -->
                <div
                    class="relative z-10 rounded-[4rem] overflow-hidden shadow-[0_32px_64px_-16px_rgba(0,0,0,0.2)] border-8 border-white w-full">
                    <img src="<?= $sub_image ?>" class="w-full h-[250px] md:h-[400px] lg:h-[450px] object-cover"
                        alt="Financial & Digital Literacy">
                </div>

                <!-- Decorative Blob -->
                <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-primary/10 rounded-full blur-[80px] -z-10"></div>
            </div>

            <div class="w-full space-y-10" data-aos="fade-up">
                <p class="text-lg leading-relaxed text-gray-700">
                    <span class="text-primary text-6xl font-bold float-left mr-3 mt-1 leading-[0.8]">A</span>gribusiness
                    is critical to the Indian economy, employing 52 percent of the total workforce. The agriculture
                    sector is the driver of economic growth, yet there is still a lot of slippage because of
                    inefficiencies and the unorganized nature of the Sector. In this Sector in India, procedures must be
                    established and standardized. In addition, farmers face several challenges in the agriculture sector
                    due to anomalies such as a lack of inputs, access to credit, and transportation.
                </p>
                <p class="text-lg leading-relaxed text-gray-700">
                    The agriculture sector is a significant contributor to our economy. Although the agriculture
                    industry has undergone considerable development, a lack of awareness is still the issue. However,
                    unfortunately not all these farmers possess the required education and skillset. Farmers are the
                    backbone of our economy. That is why we have developed programs to educate and spread awareness
                    within farmers about multiple innovative agriculture techniques; we also help them do digital
                    marketing of their produce. We host multiple seminars to educate farmers on the changing trends and
                    the latest technology to upgrade their produce quality. We want to empower farmers by reducing
                    poverty and strengthening processes at the grassroots level. Furthermore, we want to enable farmers
                    to adapt to technological and methodological innovations. Thereby enhance their income realization
                    by setting up a sound access benefit-sharing mechanism, thereby increasing farm/dairy productivity,
                    facilitating credit linkage, and linking them to markets.
                </p>
            </div>
        </div>
    </div>

    <!-- Final Call to Action Section -->
    <section class="max-w-[1600px]  mx-auto px-4 pb-24 pt-12" data-aos="fade-up">
        <div class="relative rounded-[3rem] overflow-hidden group h-[450px] shadow-2xl">
            <!-- Hero Image as Background -->
            <img src="<?= $hero_image ?>"
                class="w-full h-full object-contain transition-transform duration-1000 group-hover:scale-105"
                alt="Financial Empowerment">

            <!-- Dark Overlay with Centered Content -->
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center text-center p-8">
                <div class="max-w-3xl">

                    <h2
                        class="text-white font-display font-black text-3xl md:text-5xl uppercase tracking-tighter mb-6 leading-tight">
                        Securing Futures Through <span class="text-primary">Education</span>
                    </h2>
                    <a href="contact.php"
                        class="inline-flex px-10 py-5 bg-primary text-white rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-white hover:text-primary transition-all shadow-xl shadow-orange-500/20 active:scale-95">
                        Join Our Mission
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>