<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Page Specific Content
$hero_title = "Road Safety";
$hero_subtitle = "Driving awareness and promoting responsible road behavior to save lives and build safer communities.";
$hero_image = "assets/images/area/Road safety.webp";
$sub_image = "assets/images/area/road safety banner.webp";
?>

<!-- Description & Sub-Image Section -->
<main class="relative py-24 px-4 md:px-8 overflow-hidden">

    <div class="max-w-[1600px]  mx-auto relative z-10 mt-4 sm:mt-6 md:mt-10 lg:mt-20 xl:mt-28">

        <div class="flex flex-col items-center gap-4 lg:gap-12 w-full">
            <h1 class="text-4xl md:text-6xl font-display font-black uppercase tracking-tighter text-center drop-shadow-sm leading-[1.1]"
                data-aos="zoom-in">
                Road Safety <br class="md:hidden"> <span
                    class="bg-primary px-4 py-1 rounded-sm text-white inline-block mt-2 md:mt-0">Awareness
                    Program</span>
            </h1>
            <div class="relative w-full" data-aos="fade-right">
                <!-- Main Image -->
                <div
                    class="relative z-10 rounded-[4rem] overflow-hidden shadow-[0_32px_64px_-16px_rgba(0,0,0,0.2)] border-8 border-white w-full">
                    <img src="<?= $sub_image ?>" class="w-full h-[250px] md:h-[400px] lg:h-[450px] object-cover"
                        alt="Road Safety Awareness">
                </div>

                <!-- Decorative Blob -->
                <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-primary/10 rounded-full blur-[80px] -z-10"></div>
            </div>

            <div class="w-full space-y-10" data-aos="fade-up">
                <p class="text-lg leading-relaxed text-gray-700">
                    <span class="text-primary text-6xl font-bold float-left mr-3 mt-1 leading-[0.8]">R</span>oad safety
                    is an important issue that affects everyone because we must walk or travel by road every day for one
                    reason or another. Therefore, the concern for road safety has become vital today. Deshraag is
                    working diligently to create road awareness among the masses. We have organized numerous awareness
                    programs and campaigns to educate people about traffic and road safety rules and regulations, the
                    impact of traffic violation rules on society, and other road safety information.
                </p>
                <p class="text-lg leading-relaxed text-gray-700">
                    We believe that road safety awareness campaigns are becoming increasingly important in light of the
                    increasing number of accidents and mishaps. It is the moral responsibility of all citizens of the
                    country to follow traffic and road safety rules and to avoid fast and furious driving on the road,
                    which has taken many lives prematurely. Ignorance of traffic rules is not an intelligent act, as
                    many unfortunate lives have been and continue to be victims of it.
                </p>
                <p class="text-lg leading-relaxed text-gray-700">
                    We at Deshraag proactively provide training for road safety education and awareness. We are
                    spreading the message of road safety and traffic awareness amidst the significant population
                    fragment. We realize the need for sensitizing youngsters and older ones on road safety guidelines.
                    Our team members have also emphasized the importance of traffic lights and how obeying traffic
                    lights can become a medium of protection and safety through which accidents would get prohibited or
                    at least cases would get reduced. We also actively engage with various communities to identify and
                    propose effective and efficient solutions to their road safety challenges.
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
                        Building Safer Roads Through <span class="text-primary">Awareness</span>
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