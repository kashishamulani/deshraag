<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Page Specific Content
$hero_title = "Livelihood Creation";
$hero_subtitle = "Empowering individuals with sustainable skills and resources to create a future of economic independence and self-reliance.";
$hero_image = "assets/images/area/livelihood.webp"; // Recommended: Replace with high-quality landscape image
$sub_image = "assets/images/area/livelihood banner.webp"; // Recommended: Replace with high-quality portrait image
?>



<!-- Description & Sub-Image Section -->
<main class="relative py-24 px-4 md:px-8 overflow-hidden">


    <div class="max-w-[1600px]  mx-auto relative z-10 mt-4 sm:mt-12 md:mt-10 lg:mt-20 xl:mt-28">
        <div class="flex flex-col items-center gap-4 lg:gap-12">
            <h1 class="  font-display font-black  uppercase tracking-tighter text-center drop-shadow-sm"
                data-aos="zoom-in">
                Livelihood <span class="bg-primary/90 px-4 py-1 rounded-sm  text-white ">Creation</span>
            </h1>
            <div class="" data-aos="fade-right">
                <!-- Main Image -->
                <div
                    class="relative z-10 rounded-[4rem] overflow-hidden shadow-[0_32px_64px_-16px_rgba(0,0,0,0.2)] border-8 border-white">
                    <img src="<?= $sub_image ?>" class="w-full object-cover" alt="Community Empowerment">
                    <!-- Centered Heading with Overlay -->


                </div>

                <!-- Decorative Blob -->
                <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-primary/10 rounded-full blur-[80px] -z-10"></div>
            </div>

            <div class="w-full  space-y-10" data-aos="fade-up">
                <!-- Background Image with Overlay -->
                <p>
                    <span class="text-primary text-5xl font-bold">D</span>eshraag collaborates closely with the public
                    and private sectors to promote inclusive and
                    sustainable livelihoods for individuals, families, and communities across India. The long-term
                    goal is balancing the informal and formal sectors to ensure that all citizens have equal
                    opportunities.We are convinced that significant changes in livelihoods require a long-term
                    systemic engagement that tackles several aspects of the livelihood ecosystem holistically.
                    Transformation, on the other hand, frequently starts with a single step. As a result, we provide
                    our services at various levels.
                </p>
                <p>
                    Various interventions, including policy, programs, community, and community institutions, are
                    required to address the livelihood challenges of marginalized people in tribal regions and bring
                    about positive change in their lives. <span class="text-primary font-bold">DESHRAAG</span> supports
                    livelihood improvement in marginalized
                    communities by promoting a Sustainable Integrated Farming System,Nutrition Sensitive Farming
                    Systems, Horticulture Development, Micro Finance, and policy advocacy to achieve people's right
                    to livelihood.
                </p>
                <p>
                    The organization constantly brings new innovative techniques and appropriate scientific
                    technologies, and indigenous knowledge to improve agriculture productivity. Furthermore,
                    <span class="text-primary font-bold">DESHRAAG</span> analyses and plans the community's local
                    resources for optimal utilization to conserve
                    natural resources and sustain traditional tribal practices to provide a sustainable livelihood
                    to the community.
                </p>
                <p>
                    If we talk in another area, then Unemployment is a significant problem in India; although there
                    can be multiple reasons behind Unemployment, the required skillset is a major one. Data shows
                    that we believe training the youth and providing them with the necessary skills will reduce the
                    unemployment rate. The Skills Training program addresses this systemic imbalance by providing
                    unemployed young people with comprehensive skills equipping them with the knowledge and skills
                    needed to secure employment and succeed on the job. Thus, skill training meets the country's
                    growing demands, diversifying local industries and empowering India's youth population to become
                    powerful economic engines.

                </p>
                <p>
                    Skill Training begins with a labor market scan in each region, working closely with employers to
                    develop the market-aligned training curricula that form the heart of the program's skills
                    training. Next, our program provides the relevant domain and soft skills training to
                    individuals, such as IT literacy and short-term training courses. The training combines
                    foundational workforce readiness skills with industry-specific skills, ranging from retail and
                    healthcare to hospitality, creating multi-sector job opportunities for marginalized young
                    people. Upon completing the training, qualified candidates are placed into entry-level jobs,
                    creating a path to financial independence.

                </p>
                <p>
                    The skill training courses depend on the market demands and the geographical location of the
                    individual. This program is specifically designed for the youth to gain the required skills and
                    find employment in India and abroad. The candidates are also encouraged to become self-employed
                    and generate jobs for others too. We also act as facilitators to benefit from government schemes
                    such as mudra loans and start as entrepreneurs by educating them about the available schemes.
                </p>
            </div>
        </div>
    </div>

    <!-- Final Call to Action Section -->
    <section class="max-w-[1600px]  mx-auto px-4 pb-24 pt-12" data-aos="fade-up">
        <div class="relative rounded-[3rem] overflow-hidden group h-[450px] shadow-2xl">
            <!-- Hero Image as Background -->
            <img src="<?= $hero_image ?>"
                class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105"
                alt="Our Mission">

            <!-- Dark Overlay with Centered Content -->
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center text-center p-8">
                <div class="max-w-3xl">
                    <span
                        class="inline-block px-4 py-1.5 bg-primary/90 text-white rounded-full text-[10px] font-black uppercase tracking-[0.3em] mb-6 shadow-lg">
                        Our Vision
                    </span>
                    <h2
                        class="text-white font-display font-black text-3xl md:text-5xl uppercase tracking-tighter mb-6 leading-tight">
                        Transforming Lives Through <span class="text-primary ">Sustainable</span> Support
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