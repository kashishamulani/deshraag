<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Page Specific Content
$hero_title = "Women & Child Development";
$hero_subtitle = "Empowering women and nurturing children for a brighter, more equitable future where every individual can thrive.";
$hero_image = "assets/images/area/women.webp";
$sub_image = "assets/images/area/women banner.webp";
?>

<!-- Description & Sub-Image Section -->
<main class="relative py-24 px-4 md:px-8 overflow-hidden">

    <div class="max-w-[1600px] mx-auto relative z-10 mt-4 sm:mt-6 md:mt-10 lg:mt-20 xl:mt-28">

        <div class="flex flex-col items-center gap-4 lg:gap-12 w-full">
            <h1 class="font-display font-black uppercase tracking-tighter text-center drop-shadow-sm"
                data-aos="zoom-in">
                Women & Child <span class="bg-primary/90 px-4 py-1 rounded-sm text-white">Development</span>
            </h1>
            <div class="relative w-full" data-aos="fade-right">
                <!-- Main Image -->
                <div
                    class="relative z-10 rounded-[4rem] overflow-hidden shadow-[0_32px_64px_-16px_rgba(0,0,0,0.2)] border-8 border-white w-full">
                    <img src="<?= $sub_image ?>" class="w-full h-[250px] md:h-[400px] lg:h-[450px] object-cover"
                        alt="Women and Child Development">
                </div>

                <!-- Decorative Blob -->
                <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-primary/10 rounded-full blur-[80px] -z-10"></div>
            </div>

            <div class="w-full space-y-10" data-aos="fade-up">
                <p>
                    <span class="text-primary text-5xl font-bold">W</span>e believe every woman should have an equal
                    opportunity to earn and upgrade their lifestyles. Our program aims at supporting and empowering
                    women to make them independent.
                </p>
                <p>
                    At <span class="text-primary font-bold">DESHRAAG</span>, we create a safe place for women to learn
                    and thrive in all spheres of life. As it is rightly said, "To educate girls is to reduce poverty,"
                    as we are in substantial agreement with this, We emphasize providing girls with required academic
                    support and providing them with digital education to excel academically and professionally. We
                    believe that information technology is the need of today. Still, many women lack the required
                    knowledge of it due to financial reasons; thus, we have created digital labs to learn the necessary
                    digital skills.
                </p>
                <p>
                    We also provide women with professional skills training such as basket-making skills, cake
                    decorating, vocational training, soft skills training, etc. After finishing their training, they can
                    find employment or start a small and upgrade their life quality.
                </p>
                <p>
                    We also believe that children are the future of our country, so we are also working in child
                    education and malnutrition awareness. Education is the key to success, and if you educate a child,
                    you help the child achieve his/her goals and contribute to uplift the entire community.
                    Unfortunately, some children lack sufficient resources. The Child Education program at <span
                        class="text-primary font-bold">DESHRAAG</span> foundation focuses on providing these children
                    with required resources such as tutoring support via
                    evening classes to excel in their academics and digital resources in the form of digital labs and
                    training programs to become comfortable with technology and understand their curriculum better.
                </p>
                <p>
                    The skill training courses depend on the market demands and the geographical location of the
                    individual. This program is specifically designed for the youth to gain the required skills and find
                    employment in India and abroad. The candidates are also encouraged to become self-employed and
                    generate jobs for others too. We also act as facilitators to benefit from government schemes such as
                    mudra loans and start as entrepreneurs by educating them about the available schemes.
                </p>
                <p>
                    The conditions have become worse due to the covid-19 pandemic. Although schools are advised to
                    conduct classes digitally, they lack the resources to do so. It becomes challenging for students to
                    cope with the curriculum in our program. We help these students in achieving their academic
                    goals.Every child deserves to have nutritious meals, but unfortunately, not every child gets them.
                    Although there can be multiple reasons behind these malnourished children, such as socioeconomic
                    status, demographic, religious beliefs, gender differences, or lack of awareness yet, we cannot
                    overlook that malnutrition can lead to multiple problems such as cardiac problems, kidney problems,
                    eye problems, cognitive defects, and even cancer.

                </p>


                <p>Malnutrition leads to many health problems and even infant mortality. Therefore, we believe that it
                    is imperative to deal with malnutrition. To solve the problem of malnutrition, we are providing
                    people with healthcare supplements. We also organize camps to provide people with health packages
                    and educate them about nutrition to have the required awareness to fight malnutrition.</p>
            </div>
        </div>
    </div>

    <!-- Final Call to Action Section -->
    <section class="max-w-[1600px]  mx-auto px-4 pb-24 pt-12" data-aos="fade-up">
        <div class="relative rounded-[3rem] overflow-hidden group h-[450px] shadow-2xl">
            <!-- Hero Image as Background -->
            <img src="<?= $hero_image ?>"
                class="w-full h-full object-contain transition-transform duration-1000 group-hover:scale-105"
                alt="Women Empowerment">

            <!-- Dark Overlay with Centered Content -->
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center text-center p-8">
                <div class="max-w-3xl">

                    <h2
                        class="text-white font-display font-black text-3xl md:text-5xl uppercase tracking-tighter mb-6 leading-tight">
                        Empowering Women, <span class="text-primary">Transforming</span> Generations
                    </h2>

                    <a href="contact.php"
                        class="inline-flex px-10 py-5 bg-primary text-white rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-white hover:text-primary transition-all shadow-xl shadow-orange-500/20 active:scale-95">
                        Support Our Movement
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>