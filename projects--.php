<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$hero_title = "our project";
$hero_subtitle = " has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets.";
$hero_image = "assets/images/bgbanner/project_img.jpeg";
?>

<section
class="relative bg-cream pt-32 lg:pt-48 pb-10 w-full flex justify-center overflow-hidden font-sans min-h-[450px]">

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
        <li aria-current="page">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"></path>
                </svg>
                <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">project</span>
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
class="absolute inset-0 w-full h-full object-cover transition-all" alt="Careers Background">

<!-- Floating Support Box -->
<!-- <div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
data-aos="zoom-in" data-aos-delay="800">
<div class="flex items-center gap-3 mb-2">
<div class="w-1.5 h-1.5 bg-primary rounded-full animate-pulse"></div>
<p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none">Hiring Status</p>
</div>
<p class="text-gray-500 text-[11px] leading-relaxed font-medium">Currently looking for Digital Marketing & IT Interns.</p>
</div> -->

<!-- Inverted Corner Cutout for Bottom Right -->
<div
class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
<div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

<h4 class="font-display font-black   text-3xl sm:text-4xl leading-none">04+</h4>
<span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
    Active projects
</span>
</div>

</div>

<!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
<div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
style="box-shadow: inset 0 0 0 1px #f0f2f5;">

<!-- Rotating Text -->
<svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
    <path id="careerCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
    fill="transparent" />
    <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
        <textPath href="#careerCircleText">
            • Join The Mission • Grow With Us • Make An Impact •
        </textPath>
    </text>
</svg>

<!-- Center Compass/Career Icon -->
<div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full transition-transform hover:scale-110">
    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
    </svg>
</div>

</div>

</div>

</section>

<main class="bg-[#FCF9F1] pb-6 sm:pb-12">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
      <div class="simple_search">
    <input type="text" id="searchInput" placeholder="Search here...">
    <button type="button" id="searchBtn">Search</button>
</div>

    <div class="projext_grid_wrapper">
        <div class="pgw_inside">

            <div class="pd_cpm_box">
                <div class="pd_project_card">
                    <div class="pd_project_img">
                        <div class="pdp_img_grid">
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business1.jpeg" alt="Education"/>
                            </div>
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business2.jpeg" alt="Education"/>
                            </div>
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business3.jpeg" alt="Education"/>
                            </div>
                        </div>
                    </div>
                    <div class="pd_project_content">
                        <div class="mb-3 flex gap-2">
                            <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">21-11-2026</span>
                            <span class="bg-primary text-white inline-block px-4 py-1.5  border border-primary/20  leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">2026</span>
                        </div>
                        <h3 class="text-xl mb-2"> Financial Literacy Awareness Workshop</h3>
                        <p class="text-gray-600 leading-relaxed text-sm mb-3">
                            Empowering women self-help groups in Gwalior with skills in entrepreneurship, digital marketing, financial literacy, and e-commerce for sustainable livelihood growth.
                        </p>
                        <a href="program_new1.php" class="project_link text-[14px]">Read Full Story &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="pd_cpm_box">
                <div class="pd_project_card">
                    <div class="pd_project_img">
                        <div class="pdp_img_grid">
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business1.jpeg" alt="Education"/>
                            </div>
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business2.jpeg" alt="Education"/>
                            </div>
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business3.jpeg" alt="Education"/>
                            </div>
                        </div>
                    </div>
                    <div class="pd_project_content">
                        <div class="mb-3 flex gap-2">
                            <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">21-11-2026</span>
                            <span class="bg-primary text-white inline-block px-4 py-1.5  border border-primary/20  leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">2026</span>
                        </div>
                        <h3 class="text-xl mb-2"> Financial Literacy Awareness Workshop</h3>
                        <p class="text-gray-600 leading-relaxed text-sm mb-3">
                            Empowering women self-help groups in Gwalior with skills in entrepreneurship, digital marketing, financial literacy, and e-commerce for sustainable livelihood growth.
                        </p>
                        <a href="program_new1.php" class="project_link text-[14px]">Read Full Story &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="pd_cpm_box">
                <div class="pd_project_card">
                    <div class="pd_project_img">
                        <div class="pdp_img_grid">
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business1.jpeg" alt="Education"/>
                            </div>
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business2.jpeg" alt="Education"/>
                            </div>
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business3.jpeg" alt="Education"/>
                            </div>
                        </div>
                    </div>
                    <div class="pd_project_content">
                        <div class="mb-3 flex gap-2">
                            <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">21-11-2026</span>
                            <span class="bg-primary text-white inline-block px-4 py-1.5  border border-primary/20  leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">2026</span>
                        </div>
                        <h3 class="text-xl mb-2"> Financial Literacy Awareness Workshop</h3>
                        <p class="text-gray-600 leading-relaxed text-sm mb-3">
                            Empowering women self-help groups in Gwalior with skills in entrepreneurship, digital marketing, financial literacy, and e-commerce for sustainable livelihood growth.
                        </p>
                        <a href="program_new1.php" class="project_link text-[14px]">Read Full Story &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="pd_cpm_box">
                <div class="pd_project_card">
                    <div class="pd_project_img">
                        <div class="pdp_img_grid">
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business1.jpeg" alt="Education"/>
                            </div>
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business2.jpeg" alt="Education"/>
                            </div>
                            <div class="pdp_img_box">
                                <img src="assets/images/projects/business_devel/business3.jpeg" alt="Education"/>
                            </div>
                        </div>
                    </div>
                    <div class="pd_project_content">
                        <div class="mb-3 flex gap-2">
                            <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">21-11-2026</span>
                            <span class="bg-primary text-white inline-block px-4 py-1.5  border border-primary/20  leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">2026</span>
                        </div>
                        <h3 class="text-xl mb-2"> Financial Literacy Awareness Workshop</h3>
                        <p class="text-gray-600 leading-relaxed text-sm mb-3">
                            Empowering women self-help groups in Gwalior with skills in entrepreneurship, digital marketing, financial literacy, and e-commerce for sustainable livelihood growth.
                        </p>
                        <a href="program_new1.php" class="project_link text-[14px]">Read Full Story &rarr;</a>
                    </div>
                </div>
            </div>
                        <!-- <div class="pd_cpm_box">
                        <div class="pd_project_card">
                        <div class="pd_project_img">
                        <div class="pdp_img_grid">
                        <div class="pdp_img_box">
                        <img src="assets/images/projects/blood_donation/blood_camp1.webp" alt="blood camp">
                        </div>
                        <div class="pdp_img_box">
                        <img src="assets/images/projects/blood_donation/blood_camp2.webp" alt="blood camp">
                        </div>
                        <div class="pdp_img_box">
                        <img src="assets/images/projects/blood_donation/blood_camp3.webp" alt="blood camp">
                        </div>
                        </div>
                        </div>
                        <div class="pd_project_content">
                        <span
                        class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em]"
                        >HEALTHCARE</span
                        >
                        <h3 class="pd_project_heading"> Blood Donation Camp </h3>
                        <p class="pd_project_description text-gray-600 leading-relaxed font-medium mb-3">
                        A community-driven blood donation initiative organized to support hospitals and emergency patients, encouraging voluntary blood donation to save lives.
                        </p>
                        <a href="project_blood_donation.php" class="project_link">Read Full Story &rarr;</a>
                        </div>
                        </div>
                        </div>

                        <div class="pd_cpm_box">
                        <div class="pd_project_card">
                        <div class="pd_project_img">
                        <div class="pdp_img_grid">
                        <div class="pdp_img_box">
                        <img src="assets/images/projects/dental_camp/dental_camp1.webp" alt="dental"/>
                        </div>
                        <div class="pdp_img_box">
                        <img src="assets/images/projects/dental_camp/dental_camp2.webp" alt="dental"/>
                        </div>
                        <div class="pdp_img_box">
                        <img src="assets/images/projects/dental_camp/dental_camp3.webp" alt="dental"/>
                        </div>
                        </div>
                        </div>
                        <div class="pd_project_content">
                        <span
                        class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em]"
                        >healthcare</span
                        >
                        <h3 class="pd_project_heading">  Dental and Oral Healthcare Camp </h3>
                        <p class="pd_project_description text-gray-600 leading-relaxed font-medium mb-3">
                        A free dental checkup and awareness camp organized to provide oral healthcare services and promote dental hygiene among underserved communities.
                        </p>
                        <a href="project_dental_camp.php" class="project_link">Read Full Story &rarr;</a>
                        </div>
                        </div>
                        </div>


                        <div class="pd_cpm_box">
                        <div class="pd_project_card">
                        <div class="pd_project_img">
                        <div class="pdp_img_grid">
                        <div class="pdp_img_box">
                        <img src="assets/images/projects/yoga_day/yoga1.webp" alt="Education"/>
                        </div>
                        <div class="pdp_img_box">
                        <img src="assets/images/projects/yoga_day/yoga2.webp" alt="Education"/>
                        </div>
                        <div class="pdp_img_box">
                        <img src="assets/images/projects/yoga_day/yoga3.webp" alt="Education"/>
                        </div>
                        </div>
                        </div>
                        <div class="pd_project_content">
                        <span
                        class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em]"
                        >HEALTHCARE / WELLNESSE</span
                        >
                        <h3 class="pd_project_heading">International Yoga Day</h3>
                        <p class="pd_project_description text-gray-600 leading-relaxed font-medium mb-3">
                        A community wellness initiative promoting physical and mental well-being through yoga, encouraging a healthier lifestyle among people of all ages.
                        </p>
                        <a href="project_yoga_day.php" class="project_link">Read Full Story &rarr;</a>
                        </div>
                        </div>
                        </div>        -->

    </div>
    </div>

</div>
</main>


<?php include 'includes/footer.php'; ?>