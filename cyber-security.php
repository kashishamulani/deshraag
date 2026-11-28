<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Page Specific Content
$hero_title = "Cyber Security";
$hero_subtitle = "Safeguarding the digital landscape through education and awareness to combat evolving cyber hazards.";
$hero_image = "assets/images/area/cyber.webp";
$sub_image = "assets/images/area/cyber crime banner.webp";
?>

<!-- Description & Sub-Image Section -->
<main class="relative py-24 px-4 md:px-8 overflow-hidden">

    <div class="max-w-[1600px]  mx-auto relative z-10 mt-4 sm:mt-6 md:mt-10 lg:mt-20 xl:mt-28">

        <div class="flex flex-col items-center gap-4 lg:gap-12 w-full">
            <h1 class="text-4xl md:text-6xl   font-display font-black uppercase tracking-tighter text-center drop-shadow-sm leading-[1.1]"
                data-aos="zoom-in">
                Combating Cyber and Financial Frauds through <br class="md:hidden"> <span
                    class="bg-primary px-4 py-1 rounded-sm text-white inline-block mt-2 md:mt-0">Education</span>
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
                    <span class="text-primary text-6xl font-bold float-left mr-3 mt-1 leading-[0.8]">C</span>yber fraud
                    is the most prevalent type, so people and businesses must be on the lookout for scammers and
                    safeguard their information. Financial fraud occurs when someone uses dishonest, dishonest, or other
                    illegal methods to deprive you of your money or to hurt your financial situation. This can be
                    accomplished through various techniques, including investment fraud or identity theft.
                </p>
                <p class="text-lg leading-relaxed text-gray-700">
                    Through education, Deshraag seeks to build a safe online community where each citizen is protected
                    from online crimes. We think that security and welfare must exist online and offline in the modern
                    world. The foundation's goal is to use information technology to advance social welfare. We want all
                    of our citizens to become cyber warriors through it,
                </p>
                <p class="text-lg leading-relaxed text-gray-700">
                    We understand that the current pattern of education is not completely evolved yet to counter the
                    increasing cybercrimes, so people become easy victims irrespective of their qualifications.
                    Therefore, we aim to empower people through interactions and workshops in schools, colleges, and
                    organizations, collaborations with police departments and NGOs, and sensitization drives. In
                    addition, we work through a network of trained volunteers with knowledge and techniques to use
                    technology for the greater good.
                </p>

                <p class="text-lg leading-relaxed text-gray-700 font-bold italic text-primary">
                    We hope our approach to the cyber world will help us in our prime mission - keeping you safe.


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
                        Securing Your Digital <span class="text-primary">Future</span>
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