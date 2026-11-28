<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Localized Hero Section 
$hero_title = "Our Constitution";
$hero_subtitle = "Deshraag is a legally registered society dedicated to bringing transparency and impact through structured governance and accountability.";
$hero_image = "assets/images/bgbanner/legal_advice.jpeg";
?>

<section
    class="relative bg-cream pt-32 lg:pt-48 pb-4 w-full flex justify-center overflow-hidden font-sans min-h-[400px]">

    <!-- Main Container -->
    <div class="relative w-full max-w-[1600px] px-4 md:px-8 mx-auto flex flex-col lg:flex-row gap-6 lg:gap-0">

        <!-- LEFT CARD (White) -->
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
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-gray-400 md:ml-3">Who We Are</span>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">Constitution</span>
                        </div>
                    </li>
                </ol>
            </nav>


            <h1 class="font-display font-black   leading-[1.1] md:leading-[1.05] tracking-tight mb-4 sm:mb-6  uppercase"
                data-aos="fade-up" data-aos-delay="50">
                <?= $hero_title ?>
            </h1>

            <p class="text-gray-500 mb-4 max-w-xl" data-aos="fade-up" data-aos-delay="100">
                <?= $hero_subtitle ?>
            </p>

            <div class="w-24 h-1.5 bg-primary rounded-full  mb-4 sm:mb-8 shadow-sm" data-aos="fade-up" data-aos-delay="150"></div>

        </div>

        <!-- RIGHT CARD (Primary Color) -->
        <div class="bg-primary flex-1 rounded-[3rem] lg:rounded-bl-none lg:rounded-br-none relative overflow-hidden flex items-center justify-center w-full lg:w-1/2 min-h-[350px] lg:ml-1 mt-0 p-2 sm:p-4"
            data-aos="fade-left" data-aos-delay="150">

            <!-- Hero Image -->
            <img src="<?= htmlspecialchars($hero_image) ?>"
                class="absolute inset-0 w-full h-full object-cover" alt="Constitution Hero">z



            <!-- Inverted Corner Cutout for Bottom Right -->
            <div
                class="absolute bottom-0 right-0 w-32 sm:w-48 h-20 sm:h-24 bg-cream rounded-tl-[2.5rem] z-10 flex items-end justify-end p-4 sm:p-6 pb-4 pr-6">
                <div class="absolute inset-0 bg-cream rounded-tl-[2.5rem] z-[-1]"></div>

                <span class="text-[8px] sm:text-[12px] text-gray-500 uppercase leading-tight font-black tracking-widest text-right"
                    data-aos="fade-left" data-aos-delay="100">
                    Registered & Verified<br>M.P. Society
                </span>
            </div>

        </div>

        <!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
        <div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
            style="box-shadow: inset 0 0 0 1px #f0f2f5;">

            <!-- Rotating Text -->
            <svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
                <path id="constiCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
                    fill="transparent" />
                <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
                    <textPath href="#constiCircleText">
                        • Verified • Certified • 12A • 80G • NGO Darpan •
                    </textPath>
                </text>
            </svg>

            <!-- Center Icon -->
            <div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full transition-transform hover:scale-110">
                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
            </div>

        </div>

    </div>

</section>

<main class="bg-cream py-6 md:py-12 relative overflow-hidden">
    <!-- Subtle Background Elements -->
    <div class="absolute top-0 left-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl translate-x-1/3 translate-y-1/3"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10 flex flex-col items-center">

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
                Registered under <span class=" ">M.P. Society Registration Act, 1973</span>
            </p>
        </div>

        <!-- Even Smaller, Centered Data Table -->
        <div class="group w-full relative rounded-[3rem] border-4 border-white shadow-2xl shadow-black/10 overflow-hidden"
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
                            ['PAN No.', 'AADAD7330E'],
                            ['NGO DARPAN PORTAL', 'MP/2018/0187360'],
                            ['e-ANUDAAN REGISTRATION', 'MP/00028953'],
                            ['12A-REGISTRATION', 'AADAD7330EE20221'],
                            ['80G-REGISTRATION', 'AADAD7330EF20221'],
                        ];

                        foreach ($registration_data as $row):
                        ?>
                            <tr class="group/row hover:bg-primary/5 transition-all duration-500">
                                <!-- Label Column -->
                                <td class="py-6 md:py-8 px-10 text-left w-1/2 relative overflow-hidden">
                                    <!-- Hover accent indicator -->
                                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary transform -translate-x-full group-hover/row:translate-x-0 transition-transform duration-300"></div>

                                    <span class="text-[10px] md:text-xs font-black text-gray-400 uppercase tracking-widest leading-tight group-hover/row:text-primary transition-colors">
                                        <?= $row[0] ?>
                                    </span>
                                </td>

                                <!-- Value Column -->
                                <td class="py-6 md:py-8 px-10 text-right w-1/2 border-l border-gray-100/50">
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
</main>

<?php include 'includes/footer.php'; ?>