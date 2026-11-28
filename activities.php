<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$hero_title = "Our Impact Journal";
$hero_subtitle = "Documenting our journey across rural landscapes. Every activity is a step towards a more inclusive, resilient, and empowered India.";
$hero_image = "assets/images/bgbanner/activitybanner.png";
?>


ddgdgfdbhfdb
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
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-gray-400 md:ml-3 uppercase tracking-wider">What We
                                Do</span>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">Impact
                                Journal</span>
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

            <div class="w-24 h-1.5 bg-primary rounded-full  mb-4 sm:mb-8 shadow-sm" data-aos="fade-up" data-aos-delay="150">
            </div>

        </div>

        <!-- RIGHT CARD -->
        <div class="bg-primary flex-1 rounded-[3rem] lg:rounded-bl-none lg:rounded-br-none relative overflow-hidden flex items-center justify-center w-full lg:w-1/2 min-h-[400px] lg:ml-1 mt-0 p-2 sm:p-4"
            data-aos="fade-left" data-aos-delay="150">

            <!-- Hero Image -->
            <img src="<?= htmlspecialchars($hero_image) ?>"
                class="absolute inset-0 w-full h-full object-cover  transition-all duration-1000 "
                alt="Impact Journal Background">



            <!-- Inverted Corner Cutout for Bottom Right -->
            <div
                class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
                <div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

                <h4 class="font-display font-black   text-3xl sm:text-4xl leading-none">2023</h4>
                <span
                    class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
                    Continuous Growth
                </span>
            </div>

        </div>

        <!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
        <div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
            style="box-shadow: inset 0 0 0 1px #f0f2f5;">

            <!-- Rotating Text -->
            <svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
                <path id="activityCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
                    fill="transparent" />
                <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
                    <textPath href="#activityCircleText">
                        • Timeline • Activities • Impact • Milestones • Journey •
                    </textPath>
                </text>
            </svg>

            <!-- Center Timeline Icon -->
            <div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full transition-transform hover:scale-110">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

        </div>

    </div>

</section>

<!-- Sleek Modern Tabs Area -->
<div class="bg-white border-b border-gray-100 sticky top-[80px] z-[40]">
    <div class="max-w-[1600px] mx-auto px-4 md:px-8">
        <div class="flex items-center py-4 overflow-x-auto no-scrollbar gap-2 sm:gap-6">
            <button onclick="switchYear('2022')" id="btn-2022"
                class="tab-btn min-w-[100px] py-4 px-8 rounded-full text-xs font-black uppercase tracking-[0.2em] transition-all duration-300 bg-gray-900 text-white shadow-xl shadow-black/10">
                Current Year 2022
            </button>
            <button onclick="switchYear('2021')" id="btn-2021"
                class="tab-btn min-w-[100px] py-4 px-8 rounded-full text-xs font-black uppercase tracking-[0.2em] transition-all duration-300 text-gray-400 hover:bg-gray-50 border border-transparent">
                Archive 2021
            </button>
        </div>
    </div>
</div>

<!-- 2022 CONTENT (SAME AS BEFORE) -->
<div id="year-2022" class="year-content active">
    <!-- No change to 2022 contents -->
    <main class="bg-white py-12 md:py-24 space-y-32">
        <div class="max-w-[1600px]  mx-auto px-4 sm:px-6">
            <div class="flex flex-col lg:flex-row gap-16 sm:mb-12 mb-6 ">
                <div class="lg:w-1/3">
                    <div class="sticky top-32">
                        <div class="h-1 w-20 bg-primary mb-8"></div>
                        <h2
                            class="font-display font-black   text-4xl md:text-5xl uppercase tracking-tighter leading-[0.9] mb-4">
                            World <span class="text-primary">Blood</span> Donor Day</h2>
                        <p class="text-lg font-bold text-gray-400 mb-8 italic">14th June, 2022</p>
                    </div>
                </div>
                <div class="lg:w-2/3">
                    <p
                        class="text-gray-500 font-medium leading-[2] text-lg text-justify first-letter:text-5xl first-letter:font-black first-letter:text-primary first-letter:mr-3 first-letter:float-left first-letter:uppercase">
                        "Donating money is Great., but donating Blood Is even better". Every year on June 14th, World
                        Blood Donor Day is observed. It was first observed in 2005. Blood is nothing less than red gold
                        for a sick patient. During World Blood Donor Day, there are two main goals: to raise awareness
                        about the importance of regular blood donations to maintain a stable supply of blood in the
                        health industry, and to honor the hard work of medical professionals engaged in the development
                        of new technology and uses for donated blood as well as medical teams who use blood regularly.
                        Every year, over 1 million people are diagnosed with cancer for the first time. Several of them
                        will require blood transfusions on a daily basis while undergoing chemotherapy. Every day, more
                        than 38,000 blood donations are required. Donating blood has been an important cornerstone that
                        has aided the world on numerous occasions, from plasma treatments to research and emergency
                        uses. We're doing an event to promote awareness about how important it is to donate blood as it
                        is a noble gesture that can save lives. The goal is to motivate people who have never donated
                        blood to start giving blood and also to motivate regular donors to continue giving blood. We are
                        hosting a small blood donation camp as a first step toward saving lives. We are trying to bring
                        a change in the lives and perception of people.

                    </p>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <?php $bloodImg = ['bloodcampposter.webp', '1.webp', '2.webp', '3.webp', '4.webp', '5.webp', '6.webp', '7.webp'];
                foreach ($bloodImg as $img): ?>
                    <div
                        class="group relative aspect-square overflow-hidden rounded-[1.5rem] md:rounded-[2.5rem] shadow-xl border border-gray-50 hover:-translate-y-2 transition-all duration-500">
                        <img src="assets/images/actvities/<?= $img ?>"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="max-w-[1600px]  mx-auto px-4 sm:px-6">
            <div class="flex flex-col lg:flex-row-reverse gap-16 sm:mb-12 mb-6 ">
                <div class="lg:w-1/3">
                    <div class="sticky top-32">
                        <div class="h-1 w-20 bg-primary mb-8"></div>
                        <h2
                            class="font-display font-black   text-4xl md:text-5xl uppercase tracking-tighter leading-[0.9] mb-4">
                            Ganesh <span class="text-primary">Chaturthi</span></h2>
                        <p class="text-lg font-bold text-gray-400 mb-8 italic">31st August, 2022</p>
                    </div>
                </div>
                <div class="lg:w-2/3">
                    <p
                        class="text-gray-500 font-medium leading-[2] text-lg text-justify first-letter:text-5xl first-letter:font-black first-letter:text-primary first-letter:mr-3 first-letter:float-left first-letter:uppercase">
                        Ganesh Chaturthi, also popularly known as Vinayaka Chaturthi, is one of the most important Hindu
                        festival celebrated as the birthday of the Lord of wisdom and prosperity
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div
                    class="group relative aspect-square overflow-hidden rounded-[2.5rem] shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="assets/images/actvities/ganeshphoto.webp"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                </div>
                <div
                    class="group relative aspect-square overflow-hidden rounded-[2.5rem] shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="assets/images/actvities/ganeshgroup.webp"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                </div>
            </div>
        </div>
    </main>
</div>

<!-- 2021 CONTENT (UPDATED GALLERY PATHS) -->
<div id="year-2021" class="year-content hidden">
    <main class="bg-white py-12 md:py-24 space-y-32">

        <!-- International Yoga Day Section -->
        <div class="max-w-[1600px]  mx-auto px-4 sm:px-6">
            <div class="flex flex-col lg:flex-row gap-16 sm:mb-12 mb-6 ">
                <div class="lg:w-1/3" data-aos="fade-right">
                    <div class="sticky top-32">
                        <div class="h-1 w-20 bg-primary mb-8"></div>
                        <h2
                            class="font-display font-black   text-4xl md:text-5xl uppercase tracking-tighter leading-[0.9] mb-4">
                            International <span class="text-primary">Yoga</span> Day </h2>
                        <p class="text-lg font-bold text-gray-400 mb-8 italic">21st June, 2021</p>
                    </div>
                </div>
                <div class="lg:w-2/3" data-aos="fade-left">
                    <p
                        class="text-gray-500 font-medium leading-[2] text-lg text-justify first-letter:text-5xl first-letter:font-black first-letter:text-primary first-letter:mr-3 first-letter:float-left first-letter:uppercase">
                        Yoga is a gift to the world. International Yoga Day 2021 was celebrated by Deshraag Foundation
                        to promote physical and mental well-being. Our members and volunteers gathered to practice
                        various asanas and understand the true essence of healthy living. Yoga strengthens the body and
                        calms the mind.</p>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <?php
                $yogaData = [
                    ['img' => 'yoga1.webp', 'label' => 'Yoga Heals The Soul'],
                    ['img' => 'yoga2.webp', 'label' => 'Life Is A Balance Of Holding On & Letting Go'],
                    ['img' => 'yoga3.webp', 'label' => 'Yoga Is The Practice Of Quieting The Mind'],
                    ['img' => 'yoga4.webp', 'label' => 'Close Your Eyes & Open Your Mind']
                ];
                foreach ($yogaData as $yoga): ?>
                    <div
                        class="group relative aspect-square overflow-hidden rounded-[1.5rem] md:rounded-[2.5rem] shadow-xl hover:-translate-y-2 transition-all duration-500">
                        <!-- Specific Yoga Label -->
                        <div
                            class="absolute top-0 left-0 right-0 z-20 p-4 bg-white/20 backdrop-blur-md border-b border-white/20">
                            <span
                                class="text-[10px] font-black text-white uppercase tracking-wider leading-tight block"><?= $yoga['label'] ?></span>
                        </div>
                        <img src="assets/images/activites2021/<?= $yoga['img'] ?>"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>

        <!-- Flood Relief Section -->
        <div class="max-w-[1600px]  mx-auto px-4 sm:px-6">
            <div class="flex flex-col lg:flex-row-reverse gap-16 sm:mb-12 mb-6 ">
                <div class="lg:w-1/3" data-aos="fade-left">
                    <div class="sticky top-32">
                        <div class="h-1 w-20 bg-primary mb-8"></div>
                        <h2
                            class="font-display font-black   text-4xl md:text-5xl uppercase tracking-tighter leading-[0.9] mb-4">
                            Flood <span class="text-primary">Relief</span> Camp </h2>
                        <p class="text-lg font-bold text-gray-400 mb-8 italic">04th August, 2021</p>
                    </div>
                </div>
                <div class="lg:w-2/3" data-aos="fade-right">
                    <p
                        class="text-gray-500 font-medium leading-[2] text-lg text-justify first-letter:text-5xl first-letter:font-black first-letter:text-primary first-letter:mr-3 first-letter:float-left first-letter:uppercase">
                        Madhya Pradesh's Shivpuri and Sheopur districts experienced floods due to an "unprecedented"
                        800mm of rainfall over the previous day. As many as 1,171 villages were affected due to the
                        heavy rain. As an NGO, we feel it is our social duty to do everything in our power to help and
                        support those in our community. As part of this responsibility, we also carried out extensive
                        flood aid work in the Gwalior-Shivpuri district to contribute to this noble cause. We take some
                        comfort in knowing that we were able to assist those in the affected areas who were in dire need
                        of support. Deshraag Foundation inspired individuals to donate clothes for flood victims and
                        received generous donations. In addition, we coordinated with our employees and partners to
                        gather and distribute flood relief supplies around Gwalior's flood-affected neighborhoods. We
                        believe our efforts helped ease some of the sufferings and brought hope to those affected.

                    </p>
                </div>
            </div>
            <div class="max-w-3xl mx-auto">
                <div class="relative group" data-aos="zoom-in">
                    <div
                        class="absolute inset-0 bg-primary/10 rounded-[2.5rem] transform rotate-3 -z-10 group-hover:rotate-0 transition-transform">
                    </div>
                    <div
                        class="group relative aspect-square overflow-hidden rounded-[2.5rem] shadow-2xl hover:-translate-y-2 transition-all duration-500">
                        <img src="assets/images/activites2021/foodreliefcamp.webp"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                        <div class="absolute top-10 left-10 p-2 bg-white/20 backdrop-blur-md rounded-xl"><img
                                src="assets/images/logo.png"
                                class="w-10 h-10 object-contain brightness-0 invert opacity-60"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Oral Healthcare Section -->
        <div class="max-w-[1600px]  mx-auto px-4 sm:px-6">
            <div class="flex flex-col lg:flex-row gap-16 sm:mb-12 mb-6 ">
                <div class="lg:w-1/3" data-aos="fade-right">
                    <div class="sticky top-32">
                        <div class="h-1 w-20 bg-primary mb-8"></div>
                        <h2
                            class="font-display font-black   text-4xl md:text-5xl uppercase tracking-tighter leading-[0.9] mb-4">
                            Oral <span class="text-primary">Healthcare</span></h2>
                        <p class="text-lg font-bold text-gray-400 mb-8 italic">22nd November, 2021</p>
                    </div>
                </div>
                <div class="lg:w-2/3" data-aos="fade-left">
                    <p
                        class="text-gray-500 font-medium leading-[2] text-sm text-justify first-letter:text-5xl first-letter:font-black first-letter:text-primary first-letter:mr-3 first-letter:float-left first-letter:uppercase">
                        What is Oral Healthcare? The term "oral health" describes the condition of the teeth, gums, and
                        the complete oral-facial structure that supports our ability to smile, speak, and chew. A
                        crucial component of your overall health and well-being is having good dental and oral health.
                        Maintaining healthy teeth and gums is a lifelong effort. Early adoption of good oral hygiene
                        practises, like brushing, flossing, and reducing sugar intake, will make it simpler for you to
                        prevent expensive dental surgeries and long-term health problems. Why Does It Matter? * Oral
                        Hygiene Is Crucial - Neglecting oral hygiene will not only cause pain and oral diseases but also
                        lower your self-esteem. * Be Cautious - Dental issues should be watched out for even before they
                        manifest. * Reflector of general health - One of the first areas to display signs of many
                        ailments is the mouth. Overall good physical and mental health is indicated by a mouth with
                        healthy gums, robust teeth, neutral breath, and a clean tongue. Facts About Oral Healthcare *
                        Milk teeth dental decay affects more than 530 million kids worldwide. * Globally, 3.5 billion
                        people are affected by oral disorders, with tooth decay accounting for 90% of all illnesses. *
                        Almost all adults have at least one dental cavity. * With an estimated 300,000 to 700,000 new
                        cases each year, oral cancer is one of the ten most frequent cancers. * Up to 50% of the world's
                        population suffers from gum disease, which is frequently the cause of tooth loss. * Two major
                        risk factors for gum disease are tobacco use and diabetes. Oral Health - Care Tips * Using
                        fluoride toothpaste at least twice a day. * Make an annual visit to the dentist. * Flossing at
                        least once per day. * To prevent tooth decay, choose a nutritious diet low in sugar. * Don't use
                        tobacco products. * Avoid smoking, and limit your alcohol consumption. An oral health screening
                        camp was organised by Deshraag Foundation in association with Dr. Aastha Namdhari ( MDS
                        Orthodontics/ Mumbai) at S.Kindergarten, HR. Sec. School.The dental team was headed by Dr.
                        Aastha Namdhari. 50 kids (students) were examined, and patients who required dental treatment
                        were advised to visit a dental clinic for complete treatment. Oral health education was imparted
                        to the kids, their parents and school staff and proper brushing technique was demonstrated. The
                        school staff and parents gave positive feedback and appreciated the check-up and patient care
                        provided by the dental team. The purpose of the oral health check-up was to create awareness
                        among the students and make them understand the importance of oral health.

                    </p>
                </div>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <?php $oralImg = ['oralhealth1.webp', 'oralhealth2.webp', 'oralhealth3.webp', 'oralhealth4.webp'];
                foreach ($oralImg as $img): ?>
                    <div
                        class="group relative aspect-square overflow-hidden rounded-[1.5rem] md:rounded-[2.5rem] shadow-xl hover:-translate-y-2 transition-all duration-500">
                        <img src="assets/images/activites2021/<?= $img ?>"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </main>
</div>

<script>
    function switchYear(year) {
        document.querySelectorAll('.year-content').forEach(el => el.classList.add('hidden'));
        document.getElementById('year-' + year).classList.remove('hidden');

        const b22 = document.getElementById('btn-2022');
        const b21 = document.getElementById('btn-2021');

        const activeClass = 'tab-btn min-w-[100px] py-4 px-8 rounded-full text-xs font-black uppercase tracking-[0.2em] transition-all duration-300 bg-gray-900 text-white shadow-xl shadow-black/10';
        const inactiveClass = 'tab-btn min-w-[100px] py-4 px-8 rounded-full text-xs font-black uppercase tracking-[0.2em] transition-all duration-300 text-gray-400 hover:bg-gray-50 border border-transparent';

        if (year === '2022') {
            b22.className = activeClass;
            b21.className = inactiveClass;
        } else {
            b21.className = activeClass;
            b22.className = inactiveClass;
        }
        AOS.refresh();
    }
</script>

<?php include 'includes/footer.php'; ?>