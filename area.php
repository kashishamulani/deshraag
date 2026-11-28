<?php
$title = 'Areas of Intervention | Education, Rural Development & Social Impact';

$description = 'Explore Deshraag Foundation areas of intervention, including education, women empowerment, livelihood creation, rural development, digital literacy, nature conservation, and social welfare initiatives across India.';

$keywords = 'Areas of Intervention, Deshraag Foundation, NGO in India, Education NGO, Women Empowerment NGO, Rural Development NGO, Livelihood Creation, Digital Literacy, Nature Conservation, Agriculture Development, Road Safety Awareness, Cyber Safety Awareness, Community Development NGO';
?>



<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$hero_title = "Areas of Intervention";
$hero_subtitle = "Our multifaceted approach addresses critical social challenges through sustainable, community-driven programs that create lasting impact.";
$hero_image = "assets/images/bgbanner/areabanner.png";
?>





<section
class="relative bg-cream pt-32 lg:pt-48 pb-4 w-full flex justify-center overflow-hidden font-sans min-h-[400px]">

<!-- Main Container -->
<div class="relative w-full max-w-[1600px] px-4 md:px-8 mx-auto flex flex-col lg:flex-row gap-6 lg:gap-0">

    <!-- LEFT CARD -->
    <div
    class="bg-[#f0f2f5] flex-1 rounded-[3rem] lg:rounded-br-none relative p-6 md:p-8 lg:p-10 flex flex-col justify-center shadow-sm w-full lg:w-1/2 ">

    <!-- Breadcrumb Navigation -->
    <nav class="flex mb-4" aria-label="Breadcrumb" data-aos="fade-up">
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
                <span class="ml-1 text-xs font-bold text-gray-400 md:ml-3 uppercase tracking-wider">What We Do</span>
            </div>
        </li>
        <li aria-current="page">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"></path>
                </svg>
                <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">Area of Intervention</span>
            </div>
        </li>
    </ol>
</nav>


<h1 class="font-display font-black   leading-[1.1] md:leading-[1.05] tracking-tight mb-2 sm:mb-4   uppercase"
data-aos="fade-up" data-aos-delay="50">
<?= $hero_title ?>
</h1>

<p class="text-gray-500 mb-2 max-w-xl" data-aos="fade-up" data-aos-delay="100">
    <?= $hero_subtitle ?>
</p>

<div class="w-24 h-1.5 bg-primary rounded-full mb-6 shadow-sm" data-aos="fade-up" data-aos-delay="150"></div>

</div>

<!-- RIGHT CARD -->
<div class="bg-primary flex-1 rounded-[3rem] lg:rounded-bl-none lg:rounded-br-none relative overflow-hidden flex items-center justify-center w-full lg:w-1/2 min-h-[300px] lg:ml-1 mt-0 p-2 sm:p-4"
data-aos="fade-left" data-aos-delay="150">

<!-- Hero Image -->
<img src="<?= htmlspecialchars($hero_image) ?>"
class="absolute inset-0 w-full h-full object-cover brightness-90 contrast-125 transition-all duration-1000" alt="Consultation Background">

<!-- Floating Perspective Box -->
<div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
data-aos="zoom-in" data-aos-delay="800">
<div class="flex items-center gap-3 mb-2">
    <div class="w-1.5 h-1.5 bg-primary rounded-full animate-ping"></div>
    <p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none">Impact Framework</p>
</div>
<p class="text-gray-500 text-[11px] leading-relaxed font-medium">Systemic changes across 7 critical sectors in rural India.</p>
</div>

<!-- Inverted Corner Cutout for Bottom Right -->
<div
class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
<div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

<h4 class="font-display font-black   text-3xl sm:text-4xl leading-none">7</h4>
<span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
    Focused Sectors
</span>
</div>

</div>

<!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
<div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
style="box-shadow: inset 0 0 0 1px #f0f2f5;">

<!-- Rotating Text -->
<svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
    <path id="impactCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
    fill="transparent" />
    <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
        <textPath href="#impactCircleText">
            • Strategy • Execution • Impact • Growth • Change
        </textPath>
    </text>
</svg>

<!-- Center Compass Icon -->
<div class="text-primary z-10">
    <svg class="w-12 h-12 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a2 2 0 01-2 2 2 2 0 01-2-2V4zM4 7a2 2 0 114 0v10a2 2 0 002 2h4a2 2 0 002-2V7a2 2 0 114 0M12 21v-4m-2 0h4" />
    </svg>
</div>

</div>

</div>

</section>

<main class="bg-white relative">

    <!-- Decorative Floating Elements -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden opacity-50">
        <div class="absolute top-[20%] left-[-5%] w-96 h-96 bg-primary/5 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[20%] right-[-5%] w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[150px]"></div>
    </div>

    <?php
    $categories = [
        [
            'title' => 'Livelihood Creation',
            'desc' => ' Sustainable livelihoods create the foundation for stronger families and more resilient communities. Through skill development, entrepreneurship support, vocational training, and livelihood enhancement initiatives, we help individuals build the confidence, knowledge, and practical abilities needed to improve their economic well-being and move toward greater self-reliance.',
            'img' => 'livelihood.jpeg',
            'icon' => 'M21 16.5c0 .38-.21.71-.53.88l-7.97 4.22c-.16.09-.34.14-.5.14s-.34-.05-.5-.14l-7.97-4.22c-.32-.17-.53-.5-.53-.88V7.5c0-.38.21-.71.53-.88l7.97-4.22c.16-.09.34-.14.5-.14s-.34-.05-.5-.14l7.97 4.22c.32.17.53.5.53.88v9z',
            'badge' => 'Self Reliance',
            'color' => 'bg-orange-500',
            'accent' => 'text-orange-600',
            'url' => 'livelihood.php'
        ],
        [
            'title' => 'Women & Child Development',
            'desc' => ' Communities thrive when women are empowered and children are given the support they need to reach their potential. Our initiatives focus on education, awareness, skill development, wellbeing, and opportunities that help women and children build brighter and more secure futures.',
            'img' => 'womenndchild.jpeg',
            'icon' => 'M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z',
            'badge' => 'Empowerment',
            'color' => 'bg-pink-500',
            'accent' => 'text-pink-600',
            'url' => 'women_development.php'
        ],
        [
            'title' => 'Financial & Digital Literacy',
            'desc' => ' Access to information and digital tools has become essential for everyday life. Through awareness programs, training sessions, and community outreach, we help individuals understand financial systems, digital services, online safety, and informed decision-making enabling them to participate more confidently in todays connected world.',
            'img' => 'financialliteracy.png',
            'icon' => 'M2 2h20v14H2V2zm2 12h16V4H4v10zm4 3h8v2H8v-2z',
            'badge' => 'Inclusion',
            'color' => 'bg-blue-500',
            'accent' => 'text-blue-600',
            'url' => 'financial_literacy.php'
        ],
        [
            'title' => 'Nature Conservation',
            'desc' => ' Healthy communities depend on a healthy environment. Through conservation efforts, plantation initiatives, environmental awareness campaigns, and sustainable practices, we encourage collective responsibility toward protecting natural resources and preserving ecological balance for generations to come.',
            'img' => 'naturecon.png',
            'icon' => 'M12 22s8-4.5 8-11.8c0-4.536-3.582-8.2-8-8.2s-8 3.664-8 8.2c0 7.3 8 11.8 8 11.8zM12 13a3 3 0 1 1 0-6 3 3 0 0 1 0 6z',
            'badge' => 'Sustainability',
            'color' => 'bg-emerald-500',
            'accent' => 'text-emerald-600',
            'url' => 'nature.php'
        ],
        [
            'title' => 'Agriculture & Rural Development',
            'desc' => ' Agriculture continues to play a vital role in the lives of millions of families. We work with rural communities to promote awareness, sustainable practices, resource management, and opportunities that support agricultural resilience and contribute to long-term rural development. ',
            'img' => 'agriculture_rural.jpeg',
            'icon' => 'M20 10c0 5.523-4.477 10-10 10S0 15.523 0 10 4.477 0 10 0s10 4.477 10 10zM7 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm6 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2z',
            'badge' => 'Rural Impact',
            'color' => 'bg-amber-600',
            'accent' => 'text-amber-700',
            'url' => 'agriculture.php'
        ],
        [
            'title' => 'Road Safety Awareness',
            'desc' => ' Awareness can save lives. Through educational campaigns and community engagement activities, we encourage responsible road usage, safety practices, and informed decision-making that contribute to safer roads for pedestrians, drivers, and families alike. ',
            'img' => 'roadsafety.png',
            'icon' => 'M12 2L1 21h22L12 2zm0 15h-1v-1h1v1zm.5-3h-1l-.5-5h2l-.5 5z',
            'badge' => 'Saving Lives',
            'color' => 'bg-red-500',
            'accent' => 'text-red-600',
            'url' => 'road-safety-awareness-program.php'
        ],
        [
            'title' => 'Combating Cyber & Financial Frauds',
            'desc' => ' As technology becomes a part of everyday life, awareness about digital safety becomes increasingly important. Our programs focus on educating individuals about cyber risks, financial fraud prevention, responsible digital practices, and the importance of protecting personal and financial information. ',
            'img' => 'cybersecurity.png',
            'icon' => 'M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 15h2v2h-2v-2zm0-8h2v6h-2V8z',
            'badge' => 'Digital Safety',
            'color' => 'bg-indigo-600',
            'accent' => 'text-indigo-700',
            'url' => 'cyber-security.php'
        ]
    ];

    foreach ($categories as $index => $cat):
        $isEven = $index % 2 == 1;
        ?>
        <section class="py-6 md:py-12 relative overflow-hidden group/section">
            <div class="max-w-[1600px]  mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div
                class="flex flex-col <?= $isEven ? 'md:flex-row-reverse' : 'md:flex-row' ?> items-center gap-6 lg:gap-12">

                <!-- Image Area -->
                <div class="w-full md:w-5/12 relative group" data-aos="<?= $isEven ? 'fade-left' : 'fade-right' ?>">
                    <!-- Background Card Decor -->
                    <div class="absolute inset-0 <?= $cat['color'] ?> opacity-10 rounded-[3.5rem] transform <?= $isEven ? 'rotate-3 translate-x-4' : '-rotate-3 -translate-x-4' ?> scale-105 -z-10"></div>

                    <div
                    class="relative h-[350px] md:h-[500px] rounded-[3rem] overflow-hidden shadow-2xl transition-all duration-700">
                    <img src="assets/images/whatwedo/<?= $cat['img'] ?>" alt="<?= $cat['title'] ?>"
                    class="w-full h-full object-cover transition-transform ">

                    <!-- Premium Glass Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>

                    <!-- Floating Badge on Image -->
                    <div class="absolute top-6 left-6 px-4 py-1.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-white text-[10px] font-bold uppercase tracking-[0.2em]">
                        Sector <?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>
                    </div>
                </div>

                <!-- Floating Icon Box - Integrated into Image overlap -->
                <div
                class="absolute -bottom-8 area_icon_float <?= $isEven ? '-left-8' : '-right-8' ?> w-24 h-24 md:w-32 md:h-32 <?= $cat['color'] ?> text-white rounded-[2.5rem] flex items-center justify-center shadow-3xl shadow-black/10 z-20 transform transition-all duration-700">
                <svg class="w-12 h-12 md:w-16 md:h-16" fill="currentColor" viewBox="0 0 24 24">
                    <path d="<?= $cat['icon'] ?>" />
                    </svg>

                    <!-- Orbiting Ring -->
                    <div class="absolute inset-2 border-2 border-white/20 rounded-[2.2rem] animate-[spin_10s_linear_infinite]"></div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="w-full md:w-7/12" data-aos="<?= $isEven ? 'fade-right' : 'fade-left' ?>">
                <div class="flex flex-col items-start ">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-[2px] <?= $cat['color'] ?>"></div>
                        <span class="<?= $cat['accent'] ?> text-[11px] font-black uppercase tracking-[0.4em] leading-none">
                            <?= $cat['badge'] ?>
                        </span>
                    </div>

                    <h2
                    class="font-display font-bold tracking-tight uppercase mb-4 leading-[0.9] transform transition-all duration-500">
                    <?= $cat['title'] ?>
                </h2>

                <h6 class="text-gray-500 font-medium leading-relaxed  mb-6 text-justify md:text-left">
                    <?= $cat['desc'] ?>
                </h6>

                <!-- Modernized Link -->
                <a href="<?= $cat['url'] ?>"
                    class="group/link relative inline-flex items-center gap-6 p-1 pr-6 bg-gray-50 rounded-full transition-all duration-300 hover:bg-gray-900 hover:pr-8 border border-gray-100">
                    <div class="w-12 h-12 <?= $cat['color'] ?> rounded-full flex items-center justify-center text-white transition-transform duration-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="3" d="M13 7l5 5-5 5M6 7l5 5-5 5" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest   group-hover/link:text-white transition-colors duration-300">
                        Strategy & Mission
                    </span>
                </a>
            </div>
        </div>

    </div>
</div>

<!-- Gigantic Side Number Indicator - More refined -->
<div
class="absolute top-1/2 -translate-y-1/2 <?= $isEven ? '-left-10' : '-right-10' ?> opacity-[0.05] select-none pointer-events-none hidden lg:block <?= $cat['accent'] ?>">
<span class="font-display font-black text-[350px] leading-none tracking-tighter"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?></span>
</div>

<!-- Horizontal Divider (Except for last item) -->
<?php if ($index < count($categories) - 1): ?>
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-4/5 h-[1px] bg-gradient-to-r from-transparent via-gray-200 to-transparent"></div>
<?php endif; ?>
</section>
<?php endforeach; ?>

<!-- Final CTA Area -->

<section class="ai_approach_section custom_space_50">
    <div class="ai_approach_inner">

     <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
        <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5">
            OUR APPROACH
        </span>
        <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
          Lasting Change Begins With <span class="text-primary"> Participation. </span>
      </h2>
      <div class="flex items-center justify-center gap-2 mb-4">
        <div class="w-12 h-1 bg-primary rounded-full"></div>
        <div class="w-2 h-1 bg-secondary rounded-full"></div>
        <div class="w-12 h-1 bg-primary rounded-full"></div>
    </div>
</div>

<div class="ai_approach_flow">
    <div class="ai_approach_step">
        <div class="ai_approach_dot"></div>
        <h3>Participation</h3>
    </div>

    <div class="ai_approach_line"></div>

    <div class="ai_approach_step">
        <div class="ai_approach_dot"></div>
        <h3>Local Capacity</h3>
    </div>

    <div class="ai_approach_line"></div>

    <div class="ai_approach_step">
        <div class="ai_approach_dot"></div>
        <h3>Long-Term Impact</h3>
    </div>
</div>

<div class="ai_approach_content">
   <p class="text-gray-600 font-medium leading-relaxed"> 
    At Deshraag Foundation, we believe that sustainable development is most effective when communities are
    actively involved in the process. Our interventions are designed to encourage participation, strengthen
    local capacities, and create opportunities that continue to benefit individuals and communities long
    after a program is completed.
</p>
</div>
</div>
</section>



</main>

<?php include 'includes/footer.php'; ?>