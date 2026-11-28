<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Page Specific Content
$hero_title = "Financial & Digital Literacy";
$hero_subtitle = "Bridging the digital divide and fostering financial independence through essential education and practical awareness.";
$hero_image = "assets/images/area/Literacy.webp";
$sub_image = "assets/images/area/literacy banner.webp";
?>

<!-- Description & Sub-Image Section -->
<main class="relative py-24 px-4 md:px-8 overflow-hidden">

    <div class="max-w-[1600px]  mx-auto relative z-10 mt-4 sm:mt-6 md:mt-10 lg:mt-20 xl:mt-28">

        <div class="flex flex-col items-center gap-4 lg:gap-12 w-full">
            <h1 class="text-4xl md:text-6xl   font-display font-black uppercase tracking-tighter text-center drop-shadow-sm leading-[1.1]"
                data-aos="zoom-in">
                Financial & <br class="md:hidden"> <span
                    class="bg-primary px-4 py-1 rounded-sm text-white inline-block mt-2 md:mt-0">Digital Literacy</span>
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
                <p>
                    <span class="text-primary text-5xl font-bold">W</span>e have a financial literacy training program
                    because financial literacy is a requirement in contemporary world but many people are ignorant of
                    its importance. Our financial literacy program aims to teach people the fundamentals of financial
                    management.
                </p>
                <p>We believe that financial literacy is critical because it enables individuals to successfully manage
                    their finances. Savings, borrowing, taxes, mortgage repayment, home buying, child education, and
                    retirement plans are all made simpler from it. It aids people in achieving financial stability and
                    independence.
                </p>
                <p>
                    Our financial literacy programme also spreads awareness about basic requirements to be met in order
                    to be eligible for small loans as per the government norms. We educate the people regarding
                    importance of filing ITR, where and how to file ITR, how and where to apply for a PAN card. We also
                    spread awareness regarding government schemes which are launched to help attain financial
                    independence and how to take benefit of the banking services.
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