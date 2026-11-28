<?php
$title = 'Contact Deshraag Foundation | Get in Touch With Our NGO';

$description = 'Contact Deshraag Foundation to support our mission, volunteer, donate, or learn more about our education, rural development, women empowerment, and community initiatives in India.';

$keywords = 'Contact Deshraag Foundation, Contact NGO India, NGO Contact, Volunteer with Deshraag Foundation, Donate to NGO India, Community Development NGO, Education NGO India, Women Empowerment NGO, Rural Development NGO, Social Impact Organization, Deshraag Foundation, NGO in India';
?>



<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$hero_title = "Get In Touch";
$hero_subtitle = "Have a question or want to collaborate? Our team is always ready to listen and work together towards rural empowerment.";
$hero_image = "assets/images/bgbanner/getintouch.png";
?>

<section
    class="relative bg-cream pt-28 sm:pt-32 lg:pt-48 pb-10 w-full flex justify-center overflow-hidden font-sans min-h-[auto] lg:min-h-[450px]">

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
                            <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">Contact Us</span>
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
        <div class="bg-primary flex-1 rounded-[3rem] lg:rounded-bl-none lg:rounded-br-none relative overflow-hidden flex items-center justify-center w-full lg:w-1/2 min-h-[300px] sm:min-h-[400px] lg:ml-1 mt-0 p-2 sm:p-4"
            data-aos="fade-left" data-aos-delay="150">

            <!-- Hero Image -->
            <img src="<?= htmlspecialchars($hero_image) ?>"
                class="absolute inset-0 w-full h-full object-cover transition-all " alt="Contact Background">

            <!-- Floating Perspective Box -->
            <div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
                data-aos="zoom-in" data-aos-delay="800">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-1.5 h-1.5 bg-primary rounded-full animate-ping"></div>
                    <p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none">Response Time</p>
                </div>
                <p class="text-gray-500 text-[11px] leading-relaxed font-medium">We typically respond within 24-48 business hours.</p>
            </div>

            <!-- Inverted Corner Cutout for Bottom Right -->
            <div
                class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
                <div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

                <h4 class="font-display font-black   text-3xl sm:text-4xl leading-none">24/7</h4>
                <span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
                    Support Access
                </span>
            </div>

        </div>

        <!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
        <div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
            style="box-shadow: inset 0 0 0 1px #f0f2f5;">

            <!-- Rotating Text -->
            <svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
                <path id="contactCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
                    fill="transparent" />
                <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
                    <textPath href="#contactCircleText">
                        • Connect • Collaborate • Communicate • Grow •
                    </textPath>
                </text>
            </svg>

            <!-- Center Mail/Contact Icon -->
            <div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full transition-transform hover:scale-110">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>

        </div>

    </div>

</section>

<main class="bg-[#FCF9F1]  pb-6 sm:pb-12">
    <div class="max-w-[1600px]  mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Contact Cards -->


        <div class="flex flex-col lg:flex-row gap-6 lg:gap-4 items-stretch">
            <!-- Form Section -->
            <div class="w-full lg:w-3/5" data-aos="fade-right">
                <div class="bg-white p-6 md:p-10 rounded-[2rem] border-4 border-white shadow-2xl shadow-gray-200">
                    <div class="mb-10">
                        <h2 class="font-display font-black   uppercase tracking-tighter mb-4">Send
                            a message</h2>
                        <p class="text-gray-500 font-medium">Have a question or want to collaborate? Reach out to us
                            directly.</p>
                    </div>

                    <form action="#" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700 uppercase tracking-widest ml-1">Your
                                    Name</label>
                                <input type="text" placeholder="John Doe"
                                    class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl focus:border-primary focus:bg-white focus:outline-none transition-all placeholder:text-gray-400 font-medium">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700 uppercase tracking-widest ml-1">Email
                                    Address</label>
                                <input type="email" placeholder="john@example.com"
                                    class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl focus:border-primary focus:bg-white focus:outline-none transition-all placeholder:text-gray-400 font-medium">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label
                                class="text-sm font-bold text-gray-700 uppercase tracking-widest ml-1">Subject</label>
                            <input type="text" placeholder="How can we help?"
                                class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl focus:border-primary focus:bg-white focus:outline-none transition-all placeholder:text-gray-400 font-medium">
                        </div>
                        <div class="space-y-2">
                            <label
                                class="text-sm font-bold text-gray-700 uppercase tracking-widest ml-1">Message</label>
                            <textarea rows="5" placeholder="Your message here..."
                                class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl focus:border-primary focus:bg-white focus:outline-none transition-all placeholder:text-gray-400 font-medium resize-none"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full py-5 bg-primary text-white font-display font-black uppercase tracking-[0.2em] rounded-2xl shadow-xl shadow-orange-500/20 hover:bg-black hover:shadow-black/20 transition-all transform hover:-translate-y-1 active:scale-95">
                            <p>Send Message Now</p>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Illustration & Info -->
            <div class="w-full lg:w-2/5 flex flex-col gap-8" data-aos="fade-left">
                <div
                    class="relative h-64 sm:h-[450px] overflow-hidden rounded-[2rem] sm:rounded-[3rem] border-4 border-white shadow-2xl shadow-gray-200">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d114541.97010433245!2d78.0933454!3d26.207833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3976c6e174415bb3%3A0xf695627680004e0a!2sGwalior%2C%20Madhya%20Pradesh!5e0!3m2!1sen!2sin!4v1711265000000!5m2!1sen!2sin"
                        class="w-full h-full grayscale-[0.2] hover:grayscale-0 transition-all duration-500"
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="bg-black p-6 sm:p-10 rounded-[2rem] sm:rounded-[3rem] text-white overflow-hidden relative group">
                    <div
                        class="absolute top-0 right-0 w-32 h-32 bg-primary/20 rounded-full blur-3xl -mr-16 -mt-16 group-hover:bg-primary/40 transition-all duration-700">
                    </div>
                    <h5 class="font-display font-bold uppercase tracking-tighter mb-4 relative z-10">Join Our
                        Community</h5>
                    <p class="text-gray-400  mb-8 leading-relaxed relative z-10">Follow us on social media for
                        real-time updates on our impact projects and community events.</p>
                    <div class="flex gap-4 relative z-10">
                        <a href="https://www.facebook.com/deshraagfoundation/" target="_blank" 
                            class="w-12 h-12 rounded-xl bg-white/5 flex items-center justify-center hover:bg-primary transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        <a href="https://x.com/Deshraag1" target="_blank"
                            class="w-12 h-12 rounded-xl bg-white/5 flex items-center justify-center hover:bg-primary transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/deshraag/" target="_blank"
                            class="w-12 h-12 rounded-xl bg-white/5 flex items-center justify-center hover:bg-primary transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.791-4-4s1.791-4 4-4 4 1.791 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>