
<!-- SEO -->

<?php $title = 'About Deshraag Foundation | NGO Empowering Communities in India ' ?>

<?php $description = ' Learn about Deshraag Foundation, an NGO in India dedicated to empowering communities through education, women empowerment, livelihood development, healthcare, and rural development.
' ?>

<?php $keywords = ' About Deshraag Foundation, NGO in India, Non Government Organization India, Community Development NGO, Women Empowerment NGO, Education NGO India, Livelihood Development NGO, Rural Development NGO, Healthcare NGO India, Social Impact Organization, NGO Mission India, NGO Vision India
' ?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Localized Hero Section (Exact Replica of Crypto Wallet UI)
$hero_title = "Our Journey";
$hero_subtitle = "From humble beginnings to a global community of change-makers, we've remained dedicated to the mission of selfless service.";
$hero_image = "assets/images/bgbanner/about.png";
?>

<?php
$hero_title = "Our Impact";
$hero_subtitle = "From a localized vision to a nationwide movement of selfless service. We are documenting a legacy of community-driven impact across rural India.";
$hero_image = "assets/images/bgbanner/about_img.webp";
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
                <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">About Us</span>
            </div>
        </li>
    </ol>
</nav>


<h1 class="font-display font-black   leading-[1.1] md:leading-[1.05] tracking-tight mb-4 sm:mb-6   uppercase"
data-aos="fade-up" data-aos-delay="50">
<?= $hero_title ?>
</h1>

<p class="text-gray-500 mb-8 max-w-xl" data-aos="fade-up" data-aos-delay="100">
    <?= $hero_subtitle ?>
</p>

<!-- Refined Stats Horizontal Strip -->
<div class="flex flex-wrap gap-4 mt-2" data-aos="fade-up" data-aos-delay="150">
    <div class="px-6 py-3 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center gap-3">
        <span class="text-primary font-display font-black text-xl">50+</span>
        <span class="text-[9px] font-black uppercase tracking-widest text-gray-400">Volunteers</span>
    </div>
    <div class="px-6 py-3 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center gap-3">
        <span class="text-primary font-display font-black text-xl">2K+</span>
        <span class="text-[9px] font-black uppercase tracking-widest text-gray-400">Education Kits</span>
    </div>
    <div class="px-6 py-3 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center gap-3">
        <span class="text-primary font-display font-black text-xl">5K+</span>
        <span class="text-[9px] font-black uppercase tracking-widest text-gray-400">Tree Plantation</span>
    </div>
</div>

<div class="w-24 h-1.5 bg-primary rounded-full mt-12 shadow-sm" data-aos="fade-up" data-aos-delay="200"></div>

</div>

<!-- RIGHT CARD -->
<div class="bg-primary flex-1 rounded-[3rem] lg:rounded-bl-none lg:rounded-br-none relative overflow-hidden flex items-center justify-center w-full lg:w-1/2 min-h-[400px] lg:ml-1 mt-0 p-2 sm:p-4"
data-aos="fade-left" data-aos-delay="150">

<!-- Hero Image -->
<img src="<?= htmlspecialchars($hero_image) ?>"
class="absolute inset-0 w-full h-full object-cover object-top transition-all duration-1000" alt="About Background">

<!-- Floating Perspective Box -->
            <!-- <div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
                data-aos="zoom-in" data-aos-delay="800">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-1.5 h-1.5 bg-primary rounded-full animate-ping"></div>
                    <p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none">Foundation Life</p>
                </div>
                <p class="text-gray-500 text-[11px] leading-relaxed font-medium">Built on the pillars of transparency, inclusion, and selfless service.</p>
            </div> -->

            <!-- Inverted Corner Cutout for Bottom Right -->
            <div
            class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
            <div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

            <h4 class="font-display font-black   text-3xl sm:text-4xl leading-none">EST. 2003</h4>
            <span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
                A Legacy of Impact
            </span>
        </div>
    </div>

    <!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
    <div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
    style="box-shadow: inset 0 0 0 1px #f0f2f5;">

    <!-- Rotating Text -->
    <svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
        <path id="aboutCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
        fill="transparent" />
        <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
            <textPath href="#aboutCircleText">
                • Learn Our Story • Discover Our Vision • Explore Impact •
            </textPath>
        </text>
    </svg>

    <!-- Center Story Icon -->
    <div class="text-primary z-10 shadow-xl p-4 bg-white rounded-full transition-transform hover:scale-110">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
    </div>

</div>

</div>

</section>

<main class="bg-cream/50 py-8">  

    <!-- ======= ( About Us New Start) ====== -->

    <section class="about-hero ">
      <div class="max-w-[1600px] mx-auto px-4 sm:px-6 ">
          <div class="about_inside_warp">
              <div class="about-hero__left">
                  <span
                  class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"
                  >
                  ABOUT DESHRAAG
              </span>

              <h2 class="font-display font-bold tracking-tighter uppercase">Our Story</h2>
              <h4 class="font-display font-bold uppercase mb-6 text-primary">A Journey Rooted In Purpose</h4>

              <p class="text-gray-600 leading-relaxed font-medium mb-4">
                  We are a Non-Governmental Organization (NGO) that is focused on promoting peace and prosperity
                  within marginalized communities in India. We believe that everyone should have access to basic
                  needs, resources and opportunities to reach their full potential.
              </p>

              <p class="text-gray-600 leading-relaxed font-medium mb-4">
                  Our mission is to bridge the gap between the haves and the have-nots. We are committed to providing
                  education, training, healthcare and employment opportunities for those who live in vulnerable
                  communities. We also advocate for social justice and strive to create an equitable society.
              </p>
              <p class="text-gray-600 leading-relaxed font-medium">
                  At Deshraag, we are dedicated to creating a safe and inclusive environment for all. We strive to
                  create a culture of collaboration & respect. We believe in the power of collective action and work
                  together to create a long lasting change in our communities.
              </p>

              <div class="impact-stats">
                  <div class="impact-box">
                      <strong>20+</strong>
                      <span>Years Of Service</span>
                  </div>
                  <div class="impact-box">
                      <strong>20+</strong>
                      <span>Programs</span>
                  </div>
                  <div class="impact-box">
                      <strong>50K+</strong>
                      <span>Lives Reached</span>
                  </div>
              </div>

              <div class="timeline-strip">2003<span></span>2026</div>
          </div>

          <div class="about-hero__right">
              <img src="assets/images/bgbanner/about_root.webp" alt="Community Development" />
              <div class="year-badge">Since 2003</div>
          </div>
      </div>
  </div>
</section>


<!-- 2 -->

<section class="whoweare_wrap custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 ">
        <div class="who-we-are">
            <div class="who-image">
                <img src="assets/images/bgbanner/working_along.webp" alt="Community Development" />
                <div class="floating-card">
                    <span>People First</span>
                    <h4>Working Alongside Communities, Not Above Them</h4>
                </div>
            </div>

            <div class="who-content">
                <span
                class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"
                >
                WHO WE ARE
            </span>

            <h2 class="font-display font-bold tracking-tighter uppercase mb-4">
                Working <span class="text-primary">Alongside</span> Communities, Not Above Them
            </h2>
            <p class="text-gray-600 leading-relaxed font-medium mb-4">
                Deshraag Foundation is a registered non-governmental organization dedicated to strengthening
                communities through people-centered initiatives.
            </p>
            <p class="text-gray-600 leading-relaxed font-medium mb-4">
                We believe that every individual possesses the potential to grow and contribute when provided with
                the right support and opportunities.
            </p>
            <p class="text-gray-600 leading-relaxed font-medium mb-4">
                Our approach focuses on listening, understanding local needs, and working collaboratively to create
                solutions that are practical, inclusive, and sustainable.
            </p>
        </div>
    </div>
</div>
</section>

<!-- 3 -->

<section class="drives-us custom_space_50">
   <div class="max-w-[1600px] mx-auto px-4 sm:px-6 ">
    <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
        <span
        class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"
        >WHAT DRIVES US
    </span>
    <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
        Empowerment Over<span class="text-primary"> Dependency</span>
    </h2>

    <div class="flex items-center justify-center gap-2 mb-4">
        <div class="w-12 h-1 bg-primary rounded-full"></div>
        <div class="w-2 h-1 bg-secondary rounded-full"></div>
        <div class="w-12 h-1 bg-primary rounded-full"></div>
    </div>

    <p class="text-gray-600 font-medium leading-relaxed">
        We believe that lasting change is not achieved through temporary assistance alone. Real progress happens
        when people gain the skills, awareness, confidence, and resources needed to shape their own future.
    </p>

    <p class="text-gray-600 font-medium leading-relaxed">
        This belief continues to guide every initiative, partnership, and community engagement effort undertaken
        by Deshraag Foundation.
    </p>
</div>

<div class="pillar-wrapper">
    <div class="pillar" data-aos="fade-up" data-aos-delay="100">
        <div class="pillar-icon">01</div>
        <h3>Skills</h3>
    </div>

    <div class="pillar" data-aos="fade-up" data-aos-delay="200">
        <div class="pillar-icon">02</div>
        <h3>Awareness</h3>
    </div>

    <div class="pillar center-circle" data-aos="fade-up" data-aos-delay="300">
        <span> Empowerment </span>
    </div>

    <div class="pillar" data-aos="fade-up" data-aos-delay="400">
        <div class="pillar-icon">03</div>
        <h3>Confidence</h3>
    </div>

    <div class="pillar" data-aos="fade-up" data-aos-delay="500">
        <div class="pillar-icon">04</div>
        <h3>Opportunity</h3>
    </div>
</div>
</div>
</section>

<!-- 4 -->

<section class="our-approach custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 ">
        <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
            <span
            class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"
            >OUR APPROACH
        </span>
        <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
            Creating Impact Through <span class="text-primary"> Participation </span>
        </h2>

        <div class="flex items-center justify-center gap-2 mb-4">
            <div class="w-12 h-1 bg-primary rounded-full"></div>
            <div class="w-2 h-1 bg-secondary rounded-full"></div>
            <div class="w-12 h-1 bg-primary rounded-full"></div>
        </div>

        <p class="text-gray-600 font-medium leading-relaxed">
            The most meaningful solutions emerge when communities become active participants in their own
            development.
        </p>
    </div>

    <div class="approach-timeline">
        <div class="approach-step" data-aos="fade-up" data-aos-delay="100">
            <div class="step-number">01</div>
            <h3>Listen</h3>
            <p>Understanding local realities and community priorities.</p>
        </div>

        <div class="approach-step" data-aos="fade-up" data-aos-delay="200">
            <div class="step-number">02</div>
            <h3>Understand</h3>
            <p>Identifying opportunities and challenges together.</p>
        </div>

        <div class="approach-step" data-aos="fade-up" data-aos-delay="300">
            <div class="step-number">03</div>
            <h3>Collaborate</h3>
            <p>Working alongside people to design practical solutions.</p>
        </div>

        <div class="approach-step" data-aos="fade-up" data-aos-delay="400">
            <div class="step-number">04</div>
            <h3>Implement</h3>
            <p>Delivering programs through active participation.</p>
        </div>

        <div class="approach-step" data-aos="fade-up" data-aos-delay="500">
            <div class="step-number">05</div>
            <h3>Sustain</h3>
            <p>Building long-term ownership and lasting impact.</p>
        </div>
    </div>
</div>
</section>

<!-- 5 -->

<section class="our-values custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 ">
        <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5">
                OUR VALUES
            </span>
            <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
                Principles That Guide Every <span class="text-primary"> Action </span>
            </h2>
            <div class="flex items-center justify-center gap-2 mb-4">
                <div class="w-12 h-1 bg-primary rounded-full"></div>
                <div class="w-2 h-1 bg-secondary rounded-full"></div>
                <div class="w-12 h-1 bg-primary rounded-full"></div>
            </div>
        </div>

        <div class="values-grid">
            <div class="value-card" data-aos="fade-up" data-aos-delay="100">
                <span>01</span>
                <h3>Compassion</h3>
                <p class="text-gray-600 font-medium leading-relaxed"> We approach every community with empathy, respect, and genuine care.</p>
            </div>

            <div class="value-card" data-aos="fade-up" data-aos-delay="200">
                <span>02</span>
                <h3>Integrity</h3>
                <p class="text-gray-600 font-medium leading-relaxed">Transparency, accountability, and trust shape every decision we make.</p>
            </div>

            <div class="value-card" data-aos="fade-up" data-aos-delay="300">
                <span>03</span>
                <h3>Collaboration</h3>
                <p class="text-gray-600 font-medium leading-relaxed">Meaningful change happens when people, institutions, and communities work together.</p>
            </div>

            <div class="value-card" data-aos="fade-up" data-aos-delay="400">
                <span>04</span>
                <h3>Sustainability</h3>
                <p class="text-gray-600 font-medium leading-relaxed">We focus on solutions that continue creating value long into the future.</p>
            </div>
        </div>
    </div>
</section>

<!-- 6 -->

<section class="looking-ahead custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 ">
        <div class="looking-overlay"></div>

        <div class="looking-content">
            <span class="inline-block px-4 py-1.5 bg-white border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"> LOOKING AHEAD </span>

            <h2 class="font-display font-bold tracking-tighter uppercase mb-6">Building The Future Together</h2>

            <p class="text-black font-medium leading-relaxed mb-4">
                As communities evolve, new opportunities and challenges continue to emerge. Deshraag Foundation remains
                committed to learning, adapting, and working alongside people to create positive and lasting change.
            </p>

            <p class="text-black font-medium leading-relaxed">
                Our journey continues with the same purpose that inspired it from the beginning — helping individuals
                realize their potential, strengthening communities, and creating opportunities that lead to a more
                inclusive and hopeful future.
            </p>

            <div class="btn_box mt-5 justify-center">
                <a href="programs.php" class="px-4 sm:px-8 py-4 bg-primary text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-orange-500/20"> explore our programs </a>
            </div>
        </div>

        <div class="journey-text">OUR JOURNEY CONTINUES</div>
    </div>
</section>


<!-- 7 -->

<div class="max-w-[1600px] mx-auto px-4 sm:px-6 custom_space_50">
    <!-- Registration Header Title - Centered -->
    <div class="sm:mb-12 mb-6  text-center" data-aos="fade-up">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-green-50 text-green-700 rounded-full text-[10px] font-black uppercase tracking-widest mb-6 border border-green-100 shadow-sm transition-transform hover:scale-105">
            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            Official Accreditation
        </div>
        <h2 class="font-display font-bold   leading-none tracking-tight uppercase mb-4">
            Accredited <span class="bg-gradient-to-r from-primary to-orange-600 bg-clip-text text-transparent">Legal Status</span>
        </h2>
        <p class="text-gray-500 font-bold uppercase tracking-widest ">
            Registered underM.P. Society Registration Act, 1973
        </p>
    </div>

    <!-- Even Smaller, Centered Data Table -->
    <div class="group w-full max-w-[1200px] mx-auto relative rounded-[3rem] border-4 border-white shadow-2xl shadow-black/10 overflow-hidden text-center"
    data-aos="fade-up">

    <!-- Table Background Image Overlay -->
    <div class="absolute inset-0 z-0 pointer-events-none select-none">
        <img src="assets/images/bgbanner/tbbnr.png"
        class="w-full h-full object-cover transition-transform duration-[5000ms] group-hover:scale-110"
        alt="Background">
        <div class="absolute inset-0 bg-white/95 backdrop-blur-[10px]"></div>
    </div>

    <div class="relative z-10 overflow-x-auto">
        <table class="w-full border-collapse">
            <tbody class="divide-y divide-gray-100">
                <?php
                $registration_data = [
                    ['Date of Registration', '30 June 2003'],
                    ['REGISTRATION No.', '8202'],
                    ['PAN Number', 'AADAD7330E'],
                    ['NGO DARPAN PORTAL', 'MP/2018/0187360'],
                    ['e-ANUDAAN REGISTRATION', 'MP/00028953'],
                    ['12A-REGISTRATION', 'AADAD7330EE20221'],
                    ['80G-REGISTRATION', 'AADAD7330EF20221'],
                    ['CSR REGISTRATION NUMBER', 'CSR00095511'],
                    ['MPCSR', 'Mpjan Abhivyaan Parivhan'],
                    ['TAN Number', 'BPLD09346B'],
                ];

                foreach ($registration_data as $row):
                    ?>
                    <tr class="group/row hover:bg-primary/5 transition-all duration-500">
                        <!-- Label Column -->
                        <td class="py-3 md:py-4 px-4 md:px-10 text-left w-1/2 relative overflow-hidden text-center">
                            <!-- Hover accent indicator -->
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary transform -translate-x-full group-hover/row:translate-x-0 transition-transform duration-300"></div>

                            <span class="text-[10px] md:text-xs font-black text-gray-400 uppercase tracking-widest leading-tight group-hover/row:text-primary transition-colors">
                                <?= $row[0] ?>
                            </span>
                        </td>

                        <!-- Value Column -->
                        <td class="py-3 md:py-4 px-10 text-right w-1/2 border-l border-gray-100/50">
                            <span class="font-display text-sm md:text-2xl font-black   tracking-tight block transform transition-all duration-500 group-hover/row:translate-x-[-10px] group-hover/row:text-primary">
                                <?= $row[1] ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Verification Disclaimer - Centered -->
<div class="mt-8 flex items-center justify-center gap-2 text-gray-400 text-[9px] font-bold uppercase tracking-widest"
data-aos="fade-up" data-aos-delay="200">
<svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
    <path fill-rule="evenodd"
    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
    clip-rule="evenodd"></path>
</svg>
Legally Verified Registration Details
</div>
</div>

<!-- Section 7 Start -->

<section class="about-cta custom_space_50" data-aos="fade-up">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6  ">
        <div class="abs_about-cta-box">

            <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5">GET INVOLVED</span>
            <h2>Become Part Of The Change</h2>

            <p class="text-gray-600 font-medium leading-relaxed">
                Together we can create opportunities, strengthen communities,
                and build a future filled with hope and dignity.
            </p>

            <div class="abs_cta-buttons">

                <a href="contact.php" class="px-4 sm:px-8 py-4 bg-primary text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-orange-500/20">
                    get in touch
                </a>

                <a href="support_us.php" class="px-4 sm:px-8 py-4 bg-primary text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-orange-500/20">
                    Support Our Work
                </a>

            </div>

        </div>
    </div>
</section>

<!-- Section 7 End -->

</main>

<?php include 'includes/footer.php' ?>
<!-- LOADER_SYNC_V1.1 -->