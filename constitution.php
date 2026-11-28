

<?php $title = 'Constitution of Deshraag Foundation | NGO Governance & Values ' ?>

<?php $description = ' Read the Constitution of Deshraag Foundation outlining our mission, vision, objectives, governance, values, and commitment to transparent community development in India.
' ?>

<?php $keywords = ' Deshraag Foundation Constitution, NGO Constitution, NGO Governance, Deshraag Foundation, NGO in India, NGO Mission, NGO Vision, Community Development NGO, Non Government Organization India, NGO Values, NGO Objectives, Transparent NGO
' ?>



<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Localized Hero Section 
$hero_title = "Our Constitution";
$hero_subtitle = "Deshraag Foundation is a registered non-governmental organization committed to serving communities through transparent governance, ethical practices, and responsible implementation of development initiatives. Our constitutional framework guides the organization’s objectives, responsibilities, and long-term commitment to public welfare.";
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
    </div>

    <!-- 1 -->

    <section class="legal_reg">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6">
            <div class="legal_reg_insdie">
                <div class="text-center max-w-6xl mx-auto" data-aos="fade-up">
                    <span
                    class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"
                    >
                    OUR CONSTITUTION
                </span>
                <h2 class="font-display font-bold tracking-tighter uppercase mb-6 text-white">
                    Legally Registered. Publicly <span class="text-primary"> Accountable. </span>
                </h2>

                <div class="flex items-center justify-center gap-2 mb-4">
                    <div class="w-12 h-1 bg-primary rounded-full"></div>
                    <div class="w-2 h-1 bg-secondary rounded-full"></div>
                    <div class="w-12 h-1 bg-primary rounded-full"></div>
                </div>

                <p class="text-white font-medium leading-relaxed">
                    Deshraag Foundation is a registered non-governmental organization committed to serving communities through transparent governance, ethical practices, and responsible implementation of development initiatives. Our constitutional framework guides the organization’s objectives, responsibilities, and long-term commitment to public welfare.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 2 -->

<section class="newConst_legal_sec custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">
        <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
            <span
            class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"
            >
            LEGAL STATUS
        </span>
        <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
            Registered Under Applicable <span class="text-primary"> Laws </span>
        </h2>

        <div class="flex items-center justify-center gap-2 mb-4">
            <div class="w-12 h-1 bg-primary rounded-full"></div>
            <div class="w-2 h-1 bg-secondary rounded-full"></div>
            <div class="w-12 h-1 bg-primary rounded-full"></div>
        </div>

        <p class="text-gray-600 font-medium leading-relaxed">
            Deshraag Foundation is a legally registered society operating in accordance with the provisions of the
            M.P. Society Registration Act, 1973. The organization functions through a structured governance
            framework designed to ensure accountability, transparency, and responsible management of its programs
            and activities.
        </p>
    </div>

    <div class="newConst_legal_blueprint">
        <div class="newConst_legal_center">
            <span
            class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em]"
            >ORGANIZATION</span
            >

            <h4>Deshraag Foundation</h4>
        </div>

        <div class="newConst_legal_connector"></div>

        <div class="newConst_legal_nodes">
            <div class="newConst_legal_card">
                <span
                class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-3"
                >TYPE</span
                >
                <h4>Registered Society</h4>
            </div>

            <div class="newConst_legal_card">
                <span
                class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-3"
                >AUTHORITY</span
                >
                <h4>Registrar Of Societies</h4>
            </div>

            <div class="newConst_legal_card">
                <span
                class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-3"
                >GOVERNING LAW</span
                >
                <h4>M.P. Society Registration Act, 1973</h4>
            </div>

            <div class="newConst_legal_card">
                <span
                class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-3"
                >AREA</span
                >
                <h4>India</h4>
            </div>
        </div>
    </div>

    <div class="newConst_reg_notice">
        <strong> Registration Number : </strong>

        <span> Add Actual Registration Number Here </span>
    </div>
</div>
</section>

<!-- 3 -->

<section class="newConst_principles_sec custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">

       <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
        <span
        class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5"
        >
        OUR GOVERNING PRINCIPLES
    </span>
    <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
        Guided By Responsibility And  <span class="text-primary"> Integrity </span>
    </h2>

    <div class="flex items-center justify-center gap-2 mb-4">
        <div class="w-12 h-1 bg-primary rounded-full"></div>
        <div class="w-2 h-1 bg-secondary rounded-full"></div>
        <div class="w-12 h-1 bg-primary rounded-full"></div>
    </div>

    <p class="text-gray-600 font-medium leading-relaxed">
     Every decision, initiative, and partnership at Deshraag Foundation is guided by a commitment to ethical conduct, transparency, and community welfare. We believe that sustainable development can only be achieved when organizations operate with accountability and place public interest at the center of their work.
 </p>
</div>

<div class="newConst_principles_wrap">

    <div class="newConst_principle_card newConst_principle_one">
        <div class="newConst_principle_number">01</div>
        <h4>Transparency</h4>
        <p class="text-gray-600 font-medium leading-relaxed">
          Maintaining openness in governance, operations, and community engagement.
      </p>
  </div>

  <div class="newConst_principle_card newConst_principle_two">
    <div class="newConst_principle_number">02</div>
    <h4>Accountability</h4>
    <p class="text-gray-600 font-medium leading-relaxed">
      Ensuring responsible use of resources and commitment to organizational objectives.
  </p>
</div>

<div class="newConst_principle_card newConst_principle_three">
    <div class="newConst_principle_number">03</div>
    <h4>Community Focus</h4>
    <p class="text-gray-600 font-medium leading-relaxed">
      Working in the best interests of the individuals and communities we serve.
  </p>
</div>
</div>

</div>
</section>

<!-- 4 -->

<section class="newConst_objectives_sec custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">
        <div class="newConst_objectives_head">

           <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5">
                ORGANIZATIONAL OBJECTIVES
            </span>
            <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
                Working Toward Inclusive <span class="text-primary"> Community </span>Development
            </h2>

            <div class="flex items-center justify-center gap-2 mb-4">
                <div class="w-12 h-1 bg-primary rounded-full"></div>
                <div class="w-2 h-1 bg-secondary rounded-full"></div>
                <div class="w-12 h-1 bg-primary rounded-full"></div>
            </div>

            <p class="text-gray-600 font-medium leading-relaxed">
                The foundation was established to support initiatives that contribute to social development, community empowerment, education, livelihood enhancement, environmental responsibility, awareness generation, and other activities that improve the quality of life of individuals and communities.
            </p>
        </div>

    </div>

    <div class="newConst_objectives_wrap">

        <div class="impact_sec">
            <div class="impact_wrap">
                <div class="impact_item impact_top">
                    <h3>Education</h3>
                </div>
                <div class="impact_item impact_left">
                    <h3>Livelihood</h3>
                </div>
                <div class="impact_item impact_right">
                    <h3>Environment</h3>
                </div>
                <div class="impact_item impact_bottom_left">
                    <h3>Awareness</h3>
                </div>
                <div class="impact_item impact_bottom_right">
                    <h3>Health & Welfare</h3>
                </div>
                <div class="impact_item impact_bottom_bottom">
                    <h3> Digital Literacy Programs </h3>
                </div>

                <div class="impact_core">
                    <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-2">DESHRAAG FOUNDATION</span>
                    <h2>IMPACT CORE</h2>
                    <p class="text-white-600 font-medium leading-relaxed">Community Development</p>
                </div>
            </div>


            <div class="newConst_object_img">
                <img src="assets/images/bgbanner/working_toword.png">
            </div>
        </div>
    </div>

</div>
</section>

<!-- 5 -->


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








<section class="newConst_compliance_sec custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">

        <div class="newConst_compliance_head">

         <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5">
                COMPLIANCE & GOVERNANCE
            </span>
            <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
                Strengthening Trust Through <span class="text-primary"> Responsible </span> Governance
            </h2>

            <div class="flex items-center justify-center gap-2 mb-4">
                <div class="w-12 h-1 bg-primary rounded-full"></div>
                <div class="w-2 h-1 bg-secondary rounded-full"></div>
                <div class="w-12 h-1 bg-primary rounded-full"></div>
            </div>

            <p class="text-gray-600 font-medium leading-relaxed">Deshraag Foundation follows established governance practices to ensure that its programs, partnerships, and operations are conducted with integrity and accountability. The organization remains committed to complying with applicable regulations and maintaining high standards of transparency in its work.
            </p>
        </div>
    </div>





    <div class="newConst_compliance_flow">
        <div class="newConst_flow_line"></div>

        <div class="newConst_flow_step">
            <div class="newConst_flow_box">
                <span>01</span>
                <h3>Governance Framework</h3>
                <p class="text-gray-600 font-medium leading-relaxed">Structured policies guide all organizational decisions and activities.</p>
            </div>
        </div>

        <div class="newConst_flow_step">
            <div class="newConst_flow_box">
                <span>02</span>
                <h3>Operational Compliance</h3>
                <p class="text-gray-600 font-medium leading-relaxed">All programs are executed in accordance with applicable laws and regulations.</p>
            </div>
        </div>

        <div class="newConst_flow_step">
            <div class="newConst_flow_box">
                <span>03</span>
                <h3>Financial Transparency</h3>
                <p class="text-gray-600 font-medium leading-relaxed">Proper documentation and responsible use of funds is maintained.</p>
            </div>
        </div>

        <div class="newConst_flow_step">
            <div class="newConst_flow_box">
                <span>04</span>
                <h3>Accountability Review</h3>
                <p class="text-gray-600 font-medium leading-relaxed">Regular internal evaluation ensures ethical and responsible governance.</p>
            </div>
        </div>

        <div class="newConst_flow_step">
            <div class="newConst_flow_box final">
                <span>05</span>
                <h3>Public Trust Assurance</h3>
                <p class="text-gray-600 font-medium leading-relaxed">Continuous compliance builds trust with communities and stakeholders.</p>
            </div>
        </div>
    </div>
</div>
</section>


<!-- 6 -->

<section class="newConst_vault_sec custom_space_50">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6">
        <div class="newConst_vault_head">

            <div class="text-center max-w-6xl mx-auto mb-4 sm:mb-8" data-aos="fade-up">
                <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary rounded-full font-bold text-[10px] uppercase tracking-[0.2em] mb-4 sm:mb-5">
                   CONSTITUTION DOCUMENT
               </span>
               <h2 class="font-display font-bold tracking-tighter uppercase mb-6">
                   Access Official Governance <span class="text-primary"> Document </span> 
               </h2>

               <div class="flex items-center justify-center gap-2 mb-4">
                <div class="w-12 h-1 bg-primary rounded-full"></div>
                <div class="w-2 h-1 bg-secondary rounded-full"></div>
                <div class="w-12 h-1 bg-primary rounded-full"></div>
            </div>

            <p class="text-gray-600 font-medium leading-relaxed">
                For detailed information regarding the organization's constitution, governance structure, objectives, and registration details, please refer to the official constitutional document.
            </p>
        </div>

    </div>

    <div class="newConst_vault_box">
        <div class="newConst_vault_left">
            <div class="newConst_doc_icon">📄</div>

            <h3>Deshraag Foundation</h3>
            <p class="text-gray-600 font-medium leading-relaxed">Official Constitution Document</p>

            <ul>
                <li>✔ Legal Registration Details</li>
                <li>✔ Governance Structure</li>
                <li>✔ Organizational Objectives</li>
                <li>✔ Compliance Framework</li>
            </ul>
        </div>

        <div class="newConst_vault_right">
            <div class="newConst_vault_card">
                <h3> Our Commitment</h3>
                <p class="font-medium leading-relaxed">
                Deshraag Foundation is a registered non-profit organization functioning under a well-defined governance structure, with clearly outlined objectives focused on community welfare, education, healthcare, and livelihood development. Every initiative we undertake is guided by our founding principles of transparency, accountability, and genuine social impact.
            </p>

              
            </div>
        </div>
    </div>
</div>
</section>

<!-- 7 -->



</main>

<?php include 'includes/footer.php'; ?>