
<?php
$title = 'Careers at Deshraag Foundation | Join Our NGO Team in India';

$description = 'Explore career opportunities at Deshraag Foundation and join our mission to empower communities through education, women empowerment, rural development, and social impact.';

$keywords = 'Deshraag Foundation Careers, NGO Jobs India, Careers at Deshraag Foundation, NGO Careers, Social Work Jobs India, Community Development Jobs, NGO Recruitment India, Join NGO India, Rural Development Careers, Education NGO Jobs, Women Empowerment NGO, Non Government Organization Careers';
?>



<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$hero_title = "Join Our Team";
$hero_subtitle = "We are on the lookout for young, dynamic, and proactive individuals who wish to strengthen society and are ready to give their 100% efforts.";
$hero_image = "assets/images/bgbanner/carrer_ban.webp";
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
                <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">Careers</span>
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
<div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
data-aos="zoom-in" data-aos-delay="800">
<div class="flex items-center gap-3 mb-2">
    <div class="w-1.5 h-1.5 bg-primary rounded-full animate-pulse"></div>
    <p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none">Hiring Status</p>
</div>
<p class="text-gray-500 text-[11px] leading-relaxed font-medium">Currently looking for Digital Marketing & IT Interns.</p>
</div>

<!-- Inverted Corner Cutout for Bottom Right -->
<div
class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
<div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

<h4 class="font-display font-black   text-3xl sm:text-4xl leading-none">4+</h4>
<span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
    Open Positions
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

<main class="bg-[#FCF9F1]  pb-6 sm:pb-12">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
    </div>



    <!-- New Carrer Page Css Start -->


    <section class="newCarr_intro_sec custom_space_50">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6">
            <div class="newCarr_intro_box">
                <div class="newCarr_intro_media" data-aos="fade-up">
                    <div class="newCarr_intro_image">
                        <img src="assets/images/volunteer_bg.png" alt="Career Intro" />
                    </div>
                    <div class="newCarr_intro_note">
                        <span> •  Meaningful Work • Real Impact • Real Growth •  Meaningful Work • Real Impact • Real Growth •  Meaningful Work • Real Impact • Real Growth </span>

                    </div>
                </div>
                <div class="newCarr_intro_content" data-aos="fade-up">
                    <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"> JOIN OUR TEAM </span>
                    <h2 class="font-display font-bold tracking-tighter uppercase mb-4">Build A Career With <span class="text-primary">Purpose.</span></h2>
                    <p class="text-gray-600 leading-relaxed font-medium mb-4">
                        At Deshraag Foundation, every role contributes to creating meaningful change in the lives of
                        individuals and communities. We are looking for passionate, committed, and purpose driven
                        individuals who want to use their skills to create a positive social impact.
                    </p>

                    <div class="newCarr_intro_actions">
                        <a href="#vacancies" class="custom_btn btn_1"> Explore Opportunities </a>
                        <a href="#future" class="custom_btn btn_2"> Send Resume </a>
                    </div>
                </div>                
            </div>
        </div>
    </section>


    <!-- ========== -->

    <!-- 2 -->

    <section class="carr_change_sec custom_space_50">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6">
            <div class="carr_change_wrap">
                <div class="carr_change_content" data-aos="fade-up">
                    <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"> BE THE CHANGE </span>
                    <h2 class="font-display font-bold tracking-tighter uppercase mb-4">Do You Want To Make A <span class="text-primary">Meaningful </span> Difference?</h2>
                    <p class="text-gray-600 leading-relaxed font-medium">
                        Working at Deshraag Foundation is more than a job—it is an opportunity to contribute to initiatives
                        that empower communities, support sustainable development, and create lasting change. We welcome
                        individuals who are motivated by purpose, collaboration, and a genuine desire to serve society.
                    </p>
                </div>

                <div class="carr_change_cards">
                    <div class="carr_change_card carr_change_card1" data-aos="fade-up" data-aos-delay="100">
                        <div class="carr_change_number">01</div>
                        <h3>Meaningful Impact</h3>
                        <p class="leading-relaxed font-medium"> Contribute to initiatives that improve lives and strengthen communities.</p>
                    </div>

                    <div class="carr_change_card carr_change_card2" data-aos="fade-up" data-aos-delay="200">
                        <div class="carr_change_number">02</div>
                        <h3>Learning & Growth</h3>
                        <p class="leading-relaxed font-medium"> Gain valuable experience while working across diverse social development programs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 -->

    <section class="carr_why_sec custom_space_50">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6" data-aos="fade-up">

            <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
                <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"
                > WHY WORK WITH DESHRAAG
            </span>
            <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
                A Workplace Driven By Purpose And <span class="text-primary"> Responsibility </span>
            </h2>

            <div class="flex items-center justify-center gap-2 mb-4">
                <div class="w-12 h-1 bg-primary rounded-full"></div>
                <div class="w-2 h-1 bg-secondary rounded-full"></div>
                <div class="w-12 h-1 bg-primary rounded-full"></div>
            </div>

            <p class="text-gray-600 font-medium leading-relaxed">
               At Deshraag Foundation, we believe that meaningful work happens when people come together with a shared
               commitment to creating positive change. We foster an environment built on collaboration, respect,
               continuous learning, and community engagement.
           </p>

       </div>

       <div class="carr_why_layout">

        <div class="carr_why_center" data-aos="fade-up" data-aos-delay="200">
            <div class="carr_why_circle">
                <div class="carr_why_inner">
                    <span>DESHRAAG</span>
                    <h4>WORK WITH PURPOSE</h4>
                </div>
            </div>
        </div>

        <div class="carr_why_card carr_why_card1" data-aos="fade-up" data-aos-delay="100">
            <div class="carr_why_icon">01</div>
            <h3>Purpose Driven Work</h3>
            <p class="text-gray-600 font-medium leading-relaxed">
                Every contribution supports initiatives that create real impact on the ground.
            </p>
        </div>

        <div class="carr_why_card carr_why_card2" data-aos="fade-up" data-aos-delay="200">
            <div class="carr_why_icon">02</div>
            <h3>Collaborative Culture</h3>
            <p class="text-gray-600 font-medium leading-relaxed">
                Work alongside dedicated professionals, volunteers, and community leaders.
            </p>
        </div>

        <div class="carr_why_card carr_why_card3" data-aos="fade-up" data-aos-delay="300">
            <div class="carr_why_icon">03</div>
            <h3>Professional Growth</h3>
            <p class="text-gray-600 font-medium leading-relaxed">
                Develop new skills, gain practical experience, and grow through meaningful work.
            </p>
        </div>
    </div>
</div>
</section>

<!-- 4 -->

<section class="carr_jobs_sec custom_space_50" id="vacancies">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">

        <div class="carr_jobs_header" data-aos="fade-up" data-aos-delay="100">
            <div class="carr_jobs_wrapper">
               <div class="carr_jobs_left">
                   <span class="pink_tag inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-3">CURRENT OPPORTUNITIES </span>
                   <h2 class="font-display font-bold tracking-tighter uppercase mb-4">
                    Explore Open <span class="text-primary">Positions </span></h2>
                    <p class="text-gray-600 leading-relaxed font-medium">
                      Discover opportunities where your skills, ideas, and dedication can contribute to building stronger
                      communities and brighter futures.
                  </p>
              </div>

              <div class="carr_jobs_stats">

                <div class="carr_jobs_stat" data-aos="fade-up" data-aos-delay="100">
                    <h3>Digital Marketing Intern</h3>
                    <!-- <p>Driven Roles</p> -->
                </div>

                <div class="carr_jobs_stat" data-aos="fade-up" data-aos-delay="200">
                    <h3>IT Support Specialist</h3>
                    <!-- <p>Focused Culture</p> -->
                </div>

                <div class="carr_jobs_stat" data-aos="fade-up" data-aos-delay="300">
                    <h3>Interns</h3>
                    <!-- <p>Led Projects</p> -->
                </div>

                <div class="carr_jobs_stat" data-aos="fade-up" data-aos-delay="400">
                    <h3>Content Writer</h3>
                    <!-- <p>Led Projects</p> -->
                </div>

            </div>
        </div>


        <div class="carr_jobs_right">
            <div class="carr_jobs_badge">
                <span>Work With Purpose</span>
            </div>
        </div>
    </div>


</div>
</section>

<!-- 5 -->

<section class="carr_future_sec custom_space_50" id="future">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">
        <div class="carr_future_box">
            <div class="carr_future_shape carr_future_shape1"></div>
            <div class="carr_future_shape carr_future_shape2"></div>

            <div class="carr_future_content" data-aos="fade-up" data-aos-delay="100">
                <span class="pink_tag inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4"> FUTURE OPPORTUNITIES </span>

                <h2 class="font-display font-bold tracking-tighter uppercase mb-4">Don't See A Suitable <span class="text-primary">Opening?</span></h2>

                <p class="text-gray-600 leading-relaxed font-medium">
                    We are always interested in connecting with passionate individuals who share our commitment to
                    community development and social impact. If there is no current role that matches your profile, you
                    are welcome to send your resume for future consideration.
                </p>
            </div>

            <div class="carr_future_email" data-aos="fade-up" data-aos-delay="100">
                <div class="carr_future_card">
                    <small class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em]" data-aos="fade-up" data-aos-delay="200">Send Your Resume To</small>

                    <h3 data-aos="fade-up" data-aos-delay="300">reachus@deshraag.in</h3>

                    <a href="mailto:reachus@deshraag.in" class="custom_btn btn_2" data-aos="fade-up"> Submit Resume </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6 -->

<section class="newCarr_roadmap_sec custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">
        <div class="newCarr_roadmap_head">

         <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
            <span
            class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"
            > HOW IT WORKS
        </span>
        <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
           Your Journey With  <span class="text-primary">Deshraag </span>
       </h2>

       <div class="flex items-center justify-center gap-2 mb-4">
        <div class="w-12 h-1 bg-primary rounded-full"></div>
        <div class="w-2 h-1 bg-secondary rounded-full"></div>
        <div class="w-12 h-1 bg-primary rounded-full"></div>
    </div>

    <p class="text-gray-600 font-medium leading-relaxed">
      Every application follows a transparent and structured process designed to help us connect with
      passionate individuals who want to create meaningful impact.
  </p>


</div>

<div class="newCarr_roadmap_wrap">
    <div class="newCarr_roadmap_step" data-aos="fade-up" data-aos-delay="100">
        <div class="newCarr_roadmap_number">01</div>

        <div class="newCarr_roadmap_card">
            <h3>Application Review</h3>
            <p class="text-gray-600 font-medium leading-relaxed">
             Our team carefully reviews your profile, experience, and interests.
         </p>
     </div>
 </div>

 <div class="newCarr_roadmap_step" data-aos="fade-up" data-aos-delay="200">
    <div class="newCarr_roadmap_number">02</div>

    <div class="newCarr_roadmap_card">
        <h3>Initial Discussion</h3>

        <p class="text-gray-600 font-medium leading-relaxed">
         We connect with shortlisted candidates to learn more about their goals.
     </p>
 </div>
</div>
<div class="newCarr_roadmap_step" data-aos="fade-up" data-aos-delay="300">
    <div class="newCarr_roadmap_number">03</div>

    <div class="newCarr_roadmap_card">
        <h3>Assessment / Interview</h3>

        <p class="text-gray-600 font-medium leading-relaxed">
         Candidates participate in interviews and role based assessments.
     </p>
 </div>
</div>
<div class="newCarr_roadmap_step" data-aos="fade-up" data-aos-delay="400">
    <div class="newCarr_roadmap_number">04</div>

    <div class="newCarr_roadmap_card">
        <h3>Final Selection</h3>

        <p class="text-gray-600 font-medium leading-relaxed">
         Successful applicants receive confirmation and onboarding details.
     </p>
 </div>
</div>
<div class="newCarr_roadmap_step" data-aos="fade-up" data-aos-delay="500">
    <div class="newCarr_roadmap_number">05</div>

    <div class="newCarr_roadmap_card newCarr_roadmap_final">
        <h3>Welcome To Deshraag</h3>

        <p class="text-gray-600 font-medium leading-relaxed">
         Begin your journey of creating meaningful impact with our team.
     </p>
 </div>
</div>
</div>
</div>
</section>

<!-- 7 -->

<section class="carr_quote_sec custom_space_50" data-aos="fade-up" >
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">
        <div class="carr_quote_box">
            <span class="carr_quote_icon">"</span>
            <p>
                The most meaningful careers are built not only on professional success, but on the positive difference
                we create in the lives of others.
            </p>
        </div>
    </div>
</section>

<!-- ======================================  ======================================= -->

<!-- <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="flex flex-col lg:flex-row items-center gap-4" data-aos="fade-up" data-aos-delay="200">
        
        <div class="w-full">
            <div class="flex items-center gap-4 mb-6">
                <h3 class="font-display font-bold uppercase tracking-tighter">Current Vacancy</h3>
                <div class="flex-1 h-2 bg-primary/10 rounded-full overflow-hidden">
                    <div class="w-24 h-full bg-primary rounded-full"></div>
                </div>
            </div>

            <div class="overflow-x-auto rounded-[2rem] border-4 border-white shadow-2xl shadow-gray-200">
                <table class="w-full text-left bg-white min-w-[600px]">
                    <thead>
                        <tr class="bg-gray-50 border-b-2 border-gray-100">
                            <th class="px-6 py-3 font-display font-bold text-gray-400 uppercase tracking-wider text-sm">
                                Sr.No
                            </th>
                            <th class="px-6 py-3 font-display font-bold uppercase tracking-wider text-sm">
                                Vacancy Name
                            </th>
                            <th class="px-6 py-3 font-display font-bold text-gray-400 uppercase tracking-wider text-sm">
                                Location
                            </th>
                            <th class="px-4 py-3 font-display font-bold text-gray-400 uppercase tracking-wider text-sm">
                                Last Date
                            </th>
                            <th
                                class="px-6 py-3 font-display font-bold text-gray-400 uppercase tracking-wider text-sm text-center"
                            >
                                Apply Now
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 align-middle">
                        
                        <tr class="hover:bg-orange-50/30 transition-colors group">
                            <td class="px-6 py-3 font-bold text-gray-400 text-sm">1</td>
                            <td
                                class="px-6 py-3 font-display font-bold text-lg group-hover:text-primary transition-colors"
                            >
                                Digital Marketing Intern
                            </td>
                            <td class="px-6 py-3 text-gray-600 font-medium text-sm">Gwalior(MP)</td>
                            <td class="px-4 py-3 text-gray-500 font-bold tabular-nums text-sm">31-03-2024</td>
                            <td class="px-6 py-3 text-center">
                                <a
                                    href="#"
                                    class="inline-flex items-center px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-orange-500/20 hover:bg-black transition-all transform hover:-translate-y-0.5 active:scale-95 text-xs"
                                    >Apply</a
                                >
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-orange-50/30 transition-colors group">
                            <td class="px-6 py-3 font-bold text-gray-400 text-sm">2</td>
                            <td
                                class="px-6 py-3 font-display font-bold text-lg group-hover:text-primary transition-colors"
                            >
                                IT Support Specialist
                            </td>
                            <td class="px-6 py-3 text-gray-600 font-medium text-sm">Gwalior, M.P</td>
                            <td class="px-4 py-3 text-gray-500 font-bold tabular-nums text-sm">30-04-2024</td>
                            <td class="px-6 py-3 text-center">
                                <a
                                    href="#"
                                    class="inline-flex items-center px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-orange-500/20 hover:bg-black transition-all transform hover:-translate-y-0.5 active:scale-95 text-xs"
                                    >Apply</a
                                >
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-orange-50/30 transition-colors group">
                            <td class="px-6 py-3 font-bold text-gray-400 text-sm">3</td>
                            <td
                                class="px-6 py-3 font-display font-bold text-lg group-hover:text-primary transition-colors"
                            >
                                Interns
                            </td>
                            <td class="px-6 py-3 text-gray-600 font-medium text-sm">Gwalior, M.P</td>
                            <td class="px-4 py-3 text-gray-500 font-bold tabular-nums text-sm">31-05-2024</td>
                            <td class="px-6 py-3 text-center">
                                <a
                                    href="#"
                                    class="inline-flex items-center px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-orange-500/20 hover:bg-black transition-all transform hover:-translate-y-0.5 active:scale-95 text-xs"
                                    >Apply</a
                                >
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-orange-50/30 transition-colors group">
                            <td class="px-6 py-3 font-bold text-gray-400 text-sm">4</td>
                            <td
                                class="px-6 py-3 font-display font-bold text-lg group-hover:text-primary transition-colors"
                            >
                                Proposal Writer
                            </td>
                            <td class="px-6 py-3 text-gray-600 font-medium text-sm">Gwalior, M.P</td>
                            <td class="px-4 py-3 text-gray-500 font-bold tabular-nums text-sm">30-04-2024</td>
                            <td class="px-6 py-3 text-center">
                                <a
                                    href="#"
                                    class="inline-flex items-center px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-orange-500/20 hover:bg-black transition-all transform hover:-translate-y-0.5 active:scale-95 text-xs"
                                    >Apply</a
                                >
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div> -->


</main>

<?php include 'includes/footer.php'; ?>