<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Page Specific Content
$hero_title = "Nature Conservation";
$hero_subtitle = "Preserving our planet's vital resources and biodiversity through innovation, education, and collective action.";
$hero_image = "assets/images/area/nature.webp";
$sub_image = "assets/images/area/nature banner.webp";
?>

<!-- Description & Sub-Image Section -->
<main class="relative py-24 px-4 md:px-8 overflow-hidden">

    <div class="max-w-[1600px]  mx-auto relative z-10 mt-4 sm:mt-6 md:mt-10 lg:mt-20 xl:mt-28">

        <div class="flex flex-col items-center gap-4 lg:gap-12 w-full">
            <h1 class="text-4xl md:text-6xl   font-display font-black uppercase tracking-tighter text-center drop-shadow-sm leading-[1.1]"
                data-aos="zoom-in">
                Nature <br class="md:hidden"> <span
                    class="bg-primary px-4 py-1 rounded-sm text-white inline-block mt-2 md:mt-0">Conservation</span>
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
                    <span class="text-primary text-6xl font-bold float-left mr-3 mt-1 leading-[0.8]">N</span>atural
                    resource management has become an urgent necessity to ensure that future generations have enough of
                    them. The most important natural resources bestowed on Earth are land, water, air, and biodiversity.
                    But, unfortunately, we have continued to deplete these resources without even considering restoring
                    them! We face two threats: the climate crisis and the loss of extreme biodiversity, and we cannot
                    survive without clean water and land.
                </p>
                <p class="text-lg leading-relaxed text-gray-700">
                    We acknowledge it is critical to protect nature because we rely on it for survival. As a result, we
                    raise awareness about numerous GOI-run nature conservation schemes such as the Nagar Van Udyan
                    scheme, Swachh Bharat Abhiyan, the National Wetland Conservation Programme, Green Skill Development
                    Programme National River Conservation Programme, Green India Mission, and the National Afforestation
                    Programme. We believe it is vital to perpetuate nature and raise awareness regarding nature.
                    DESHRAAG's primary goal is to create innovative, evidence-backed solutions to the pressing
                    environmental problems. We at DESHRAAG believe that together, we can develop methods and
                    technologies for nature conservation. Furthermore, we can bring solutions within reach of almost
                    every front-line nature conservation organization through consistent effort and correct approach to
                    deal with the concerns.
                </p>
                <p class="text-lg leading-relaxed text-gray-700">
                    Our nature conservation campaign seeks to raise awareness about the importance of protecting the
                    environment. We also host plantation days and inform people about adapting eco-friendly activities
                    and making other minor lifestyle improvements to benefit the climate. DESHRAAG does this work
                    because we revere the Natural World's miracle, beauty, and wholeness. And we believe that reversing
                    the perilous environmental course we are on requires all of us to step up, connect, and take action.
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
                        Preserving Nature for <span class="text-primary">Generations</span>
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