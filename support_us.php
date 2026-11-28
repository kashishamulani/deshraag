<?php
$title = 'Support Deshraag Foundation | Donate & Make a Difference';

$description = 'Support Deshraag Foundation by donating or volunteering to empower communities through education, women empowerment, rural development, healthcare, and sustainable social initiatives across India.';

$keywords = 'Support Deshraag Foundation, Donate to NGO India, NGO Donation, Volunteer NGO India, Charity Donation India, Education NGO, Women Empowerment NGO, Rural Development NGO, Community Development, Social Impact, Deshraag Foundation, NGO in India';
?>


<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?> <?php $hero_title = "TOGETHER WE THRIVE"; 
$hero_subtitle = "Every lasting transformation begins with people who care. By supporting Deshraag Foundation, you become part of a collective effort to create opportunities, strengthen communities, and build a future where progress reaches those who need it most.";
$hero_image ="assets/images/bgbanner/support_img.jpg"; ?>

<section
class="relative bg-cream pt-32 lg:pt-48 pb-10 w-full flex justify-center overflow-hidden font-sans min-h-[450px]"
>
<!-- Main Container -->
<div class="relative w-full max-w-[1600px] px-4 md:px-8 mx-auto flex flex-col lg:flex-row gap-6 lg:gap-0">
    <!-- LEFT CARD -->
    <div
    class="bg-[#f0f2f5] flex-1 rounded-[3rem] lg:rounded-br-none relative p-6 md:p-8 lg:p-10 flex flex-col justify-center shadow-sm w-full lg:w-1/2"
    >
    <!-- Breadcrumb Navigation -->
    <nav class="flex mb-6" aria-label="Breadcrumb" data-aos="fade-up">
        <ol class="inline-flex items-center space-x-1 md:space-x-4">
            <li class="inline-flex items-center">
                <a
                href="index.php"
                class="inline-flex items-center text-xs font-bold text-gray-400 hover:text-primary transition-all duration-300"
                >
                Home
            </a>
        </li>
        <li aria-current="page">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                    <path
                    fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"
                    ></path>
                </svg>
                <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider"
                >Support Us</span
                >
            </div>
        </li>
    </ol>
</nav>

<h1
class="font-display font-black leading-[1.1] md:leading-[1.05] tracking-tight mb-4 sm:mb-6 uppercase"
data-aos="fade-up"
data-aos-delay="50"
>
<?= $hero_title ?>
</h1>

<p class="text-gray-500 mb-4 max-w-xl" data-aos="fade-up" data-aos-delay="100"><?= $hero_subtitle ?></p>

<div
class="w-24 h-1.5 bg-primary rounded-full mb-4 sm:mb-8 shadow-sm"
data-aos="fade-up"
data-aos-delay="150"
></div>
</div>

<!-- RIGHT CARD -->
<div
class="bg-primary flex-1 rounded-[3rem] lg:rounded-bl-none lg:rounded-br-none relative overflow-hidden flex items-center justify-center w-full lg:w-1/2 min-h-[400px] lg:ml-1 mt-0 p-2 sm:p-4"
data-aos="fade-left"
data-aos-delay="150"
>
<!-- Hero Image -->
<img
src="<?= htmlspecialchars($hero_image) ?>"
class="absolute inset-0 w-full h-full object-cover brightness-90 transition-all duration-1000"
alt="Support Background"
/>

<!-- Floating Perspective Box -->
<div
class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
data-aos="zoom-in"
data-aos-delay="800"
>
<div class="flex items-center gap-3 mb-2">
    <div class="w-1.5 h-1.5 bg-primary rounded-full animate-ping"></div>
    <p class="font-display font-black uppercase text-[10px] tracking-widest leading-none">
        Impact Engine
    </p>
</div>
<p class="text-gray-500 text-[14px] leading-relaxed font-medium">
    Together, we can turn hope into opportunity and challenges into lasting change.
</p>
</div>

<!-- Inverted Corner Cutout for Bottom Right -->
<div
class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4"
>
<div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

<h4 class="font-display font-black text-1xl sm:text-2xl leading-none text-center">Real Change.</h4>
<span
class="text-[8px] sm:text-[12px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center"
>
Real Communities
</span>
</div>
</div>

<!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
<div
class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
style="box-shadow: inset 0 0 0 1px #f0f2f5"
>
<!-- Rotating Text -->
<svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
    <path
    id="supportCircleText"
    d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
    fill="transparent"
    />
    <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
        <textPath href="#supportCircleText">
            • Fueling Change • Building Futures • Social Impact • Give Back •
        </textPath>
    </text>
</svg>

<!-- Center Support/Hand Icon -->
<div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full transition-transform hover:scale-110">
    <!-- <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
        />
    </svg> -->
    <img src="assets/images/icons/loog_icon.png" alt="logo icons" class="center_logo">
</div>
</div>
</div>
</section>

<main class="py-4 bg-[#FCF9F1] md:py-8 relative overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-primary/10 rounded-full blur-[120px]"></div>
        <div class="absolute top-1/2 -right-24 w-80 h-80 bg-orange-600/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 left-1/4 w-64 h-64 bg-primary/5 rounded-full blur-[80px]"></div>
    </div>

    <div class="mx-auto relative z-10">

        <div class="marquee_anim">
            <div class="marquee_track">
                <div class="support_quate">
                    <svg class="absolute text-primary/10" fill="currentColor" viewBox="0 0 24 24">
                        <path
                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"
                        />
                    </svg>
                    <h6>
                        Every partnership, contribution, and effort helps create measurable impact where it is needed the most
                    </h6>
                </div>
                <div class="support_quate">
                    <svg class="absolute text-primary/10" fill="currentColor" viewBox="0 0 24 24">
                        <path
                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"
                        />
                    </svg>
                    <h6>
                      Together, small actions can create meaningful change and brighter futures for countless lives.
                  </h6>
              </div>
              <div class="support_quate">
                <svg class="absolute text-primary/10" fill="currentColor" viewBox="0 0 24 24">
                    <path
                    d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"
                    />
                </svg>
                <h6>
                 When people come together with purpose, communities grow stronger and possibilities become reality.
             </h6>
         </div>
         <div class="support_quate">
            <svg class="absolute text-primary/10" fill="currentColor" viewBox="0 0 24 24">
                <path
                d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"
                />
            </svg>
            <h6>
             Creating stronger communities starts with people who believe that every life deserves an opportunity to thrive.
         </h6>
     </div>
 </div>
</div>

<!-- Support Options Grid -->
<div class="main_wrappper_main">


 <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
    <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5">
       support us
   </span>
   <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
       Choose How You Want To Make A  <span class="text-primary"> Difference </span>
   </h2>
   <div class="flex items-center justify-center gap-2 mb-4">
    <div class="w-12 h-1 bg-primary rounded-full"></div>
    <div class="w-2 h-1 bg-secondary rounded-full"></div>
    <div class="w-12 h-1 bg-primary rounded-full"></div>
</div>         
<p class="text-gray-600 font-medium leading-relaxed"> 
  There are many ways to contribute to meaningful community development. Whether you collaborate as a partner, volunteer your time, share your expertise, or help spread awareness, your involvement becomes part of a larger journey toward positive change.
</p>
</div>


<div class="relative w-full  px-4 md:px-8 mx-auto">
    <!-- 1 -->
    <div class="suport_box_inside">
        <!-- Become A Partner -->
        <div class="sup-main_wrappper">
            <div class="sup_become_vol_box">
                <!-- Background Watermark Icon -->
                <div class="frontbacker_wrap">
                    <div class="port_front">
                        <div class="background_sup_icon_box">
                            <svg class="w-48 h-48 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                ></path>
                            </svg>
                        </div>

                        <div class="sup_become_icons">
                            <div class="sbi_icon">
                                <svg
                                class="w-8 h-8 text-primary group-hover:text-white transition-colors duration-500"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                >
                                <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                ></path>
                            </svg>
                        </div>
                        <div class="sup_become_text">
                            <h4>Become A</h4>
                            <h3>Partner</h3>
                        </div>
                    </div>

                    <h6>COLLABORATE FOR IMPACT</h6>
                    <p>
                        Join hands with Deshraag Foundation to create sustainable, community-led transformation.
                    </p>

                    <div class="card_quate_bbox">
                        <svg
                        class="absolute top-2 left-2 w-10 h-10 text-primary/10"
                        fill="currentColor"
                        viewBox="0 0 24 24"
                        >
                        <path
                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"
                        />
                    </svg>
                    Partnerships create possibilities that communities can feel for generations.
                </div>
            </div>

            <div class="port_back">
                <div class="sup_part_link">
                    <p>
                        Whether you are a CSR partner, institution, government body, or organization —
                        together we can design meaningful interventions that create lasting social impact.
                    </p>

                    <a href="#">
                        Partner With Us
                        <span class="transition-all duration-300">
                            <svg
                            class="w-4 h-4 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            >
                            <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"
                            ></path>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</div>
</div>

<!-- 2 -->

<!-- Become A Volunteer -->
<div class="sup-main_wrappper">
    <div class="sup_become_vol_box">
        <!-- Background Watermark Icon -->
        <div class="frontbacker_wrap">
            <div class="port_front">
                <div class="background_sup_icon_box">
                    <svg class="w-48 h-48 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                        ></path>
                    </svg>
                </div>

                <div class="sup_become_icons">
                    <div class="sbi_icon">
                        <svg
                        class="w-8 h-8 text-primary group-hover:text-white transition-colors duration-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        >
                        <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                        ></path>
                    </svg>
                </div>
                <div class="sup_become_text">
                    <h4>Become A</h4>
                    <h3>Volunteer</h3>
                </div>
            </div>

            <h6>SERVE WITH PURPOSE</h6>

            <p>Your time, compassion, and skills can help create real change.</p>



            <div class="card_quate_bbox">
                <svg
                class="absolute top-2 left-2 w-10 h-10 text-primary/10"
                fill="currentColor"
                viewBox="0 0 24 24"
                >
                <path
                d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"
                />
            </svg>
            Sometimes, even a few hours of service can change someone’s future.
        </div>
    </div>

    <div class="port_back">
        <div class="sup_part_link">
            <p>
                Volunteer with us in education, awareness campaigns, women empowerment, digital
                literacy, environmental initiatives, and community development programs.
            </p>
            <a href="#">
                Join As Volunteer
                <span class="transition-all duration-300">
                    <svg
                    class="w-4 h-4 text-white"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    >
                    <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M17 8l4 4m0 0l-4 4m4-4H3"
                    ></path>
                </svg>
            </span>
        </a>
    </div>
</div>
</div>
</div>
</div>

<!-- 3 -->

<!-- Become A Mentor -->
<div class="sup-main_wrappper">
    <div class="sup_become_vol_box">
        <!-- Background Watermark Icon -->
        <div class="frontbacker_wrap">
            <div class="port_front">
                <div class="background_sup_icon_box">
                    <svg class="w-48 h-48 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"
                        ></path>
                    </svg>
                </div>

                <div class="sup_become_icons">
                    <div class="sbi_icon">
                        <svg
                        class="w-8 h-8 text-primary group-hover:text-white transition-colors duration-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        >
                        <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"
                        ></path>
                    </svg>
                </div>
                <div class="sup_become_text">
                    <h4>Become A</h4>
                    <h3>Mentor</h3>
                </div>
            </div>

            <h6>SHARE KNOWLEDGE. CREATE IMPACT</h6>

            <p>Guide, inspire, and empower individuals through your experience and expertise.</p>



            <div class="card_quate_bbox">
                <svg
                class="absolute top-2 left-2 w-10 h-10 text-primary/10"
                fill="currentColor"
                viewBox="0 0 24 24"
                >
                <path
                d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"
                />
            </svg>
            Knowledge shared with purpose becomes a powerful force for transformation.
        </div>
    </div>

    <div class="port_back">
        <div class="sup_part_link">
          <p>
            Support youth, women entrepreneurs, students, Self Help Groups, and emerging
            changemakers by mentoring them toward confidence, employability, and growth.
        </p>
        <a href="#">
            Become A Mentor
            <span class="transition-all duration-300">
                <svg
                class="w-4 h-4 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                >
                <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M17 8l4 4m0 0l-4 4m4-4H3"
                ></path>
            </svg>
        </span>
    </a>
</div>
</div>
</div>
</div>
</div>

<!-- 4 -->

<!-- Join As An Influencer -->
<div class="sup-main_wrappper">
    <div class="sup_become_vol_box">
        <!-- Background Watermark Icon -->
        <div class="frontbacker_wrap">
            <div class="port_front">
                <div class="background_sup_icon_box">
                    <svg class="w-48 h-48 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                        d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"
                        ></path>
                    </svg>
                </div>

                <div class="sup_become_icons">
                    <div class="sbi_icon">
                        <svg
                        class="w-8 h-8 text-primary group-hover:text-white transition-colors duration-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        >
                        <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"
                        ></path>
                    </svg>
                </div>
                <div class="sup_become_text">
                    <h4>Become A</h4>
                    <h3>AMBASSADOR</h3>
                </div>
            </div>

            <h6>AMPLIFY THE CAUSE</h6>

            <p>Help us spread awareness and inspire more people to contribute toward social good.</p>


            <div class="card_quate_bbox">
                <svg
                class="absolute top-2 left-2 w-10 h-10 text-primary/10"
                fill="currentColor"
                viewBox="0 0 24 24"
                >
                <path
                d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"
                />
            </svg>
            Awareness creates action — and action creates change.
        </div>
    </div>

    <div class="port_back">
        <div class="sup_part_link">

            <p>
                Use your network, voice, and influence to advocate for education, rural development, women
                empowerment, sustainability, and community wellbeing.
            </p>
            <a href="#">
                Support The Mission
                <span class="transition-all duration-300">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17 8l4 4m0 0l-4 4m4-4H3"
                        ></path>
                    </svg>
                </span>
            </a>
        </div>
    </div>
</div>
</div>
</div>



</div>
</div>

</div>
<!--  -->

<section class="ai_involvement_section custom_space_100">
    <div class="relative w-full max-w-[1600px] px-4 md:px-8 mx-auto flex flex-col lg:flex-row gap-6 lg:gap-0">
        <div class="ai_involvement_inner">

            <div class="text-center mx-auto ">
                <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"> WHY YOUR INVOLVEMENT MATTERS </span>
            </div>

            <div class="ai_involvement_grid">
                <div class="ai_involvement_text">
                    <p class="text-gray-600 font-medium leading-relaxed">
                        Lasting development is never achieved by a single organization alone. It grows through collaboration
                        between individuals, volunteers, professionals, institutions, and communities who believe in
                        creating a better future together.
                    </p>
                </div>

                <div class="font-display font-bold tracking-tighter uppercase ai_involvement_center">
                    <h2>Change Grows Through Collective Action</h2>
                </div>

                <div class="ai_involvement_text">
                    <p class="text-gray-600 font-medium leading-relaxed">
                        Every contribution—whether time, expertise, resources, or advocacy—helps strengthen efforts that
                        create meaningful and sustainable impact.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Suport us CTA Section -->


<section class="about-cta custom_space_50" data-aos="fade-up">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6  ">
        <div class="abs_about-cta-box">

            <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5">GET Ready</span>
            <h2>Ready To Contribute?</h2>

            <p>
             Join a growing network of individuals, professionals, organizations, and changemakers who are working together to build stronger communities and create opportunities for those who need them most.
         </p>

         <div class="abs_cta-buttons">

            <a href="contact.php" class="px-4 sm:px-8 py-4 bg-primary text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-orange-500/20">
               Get Involved Today
           </a>

           <!-- <a href="support_us.php" class="px-4 sm:px-8 py-4 bg-primary text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-orange-500/20">
               Become Part Of The Change
           </a> -->

       </div>

   </div>
</div>
</section>























</div>
</main>

<?php include 'includes/footer.php'; ?>
