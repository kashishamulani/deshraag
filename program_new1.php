<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="bg-[#FCF9F1]">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 pt-28 sm:pt-32 md:pt-32 lg:pt-48 pb-6 sm:pb-10 md:pb-12 lg:pb-16">
        <div class="back_btn">
            <a href="projects.php"><i class="fa-solid fa-arrow-left-long"></i> Back</a>
        </div>
        <!-- <div class="event-hero program_hero">
            <h1>Projects Lorem Ipsum</h1>
            <p>
                simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard
                dummy text ever since 1966, when designers a
            </p>
        </div>            -->


        <div class="event-hero program_hero">
            <h1 id="pdTitle">Loading...</h1>
            <p id="pdIntro"></p>
        </div>

    <div class="about-event custom_space_50">        

        <div class="event_inner_content">
            <div class="event-box_content">
             <h2 class="font-display font-bold leading-tight tracking-tight mb-3">
                    About This <span class="text-primary"> project </span>
                </h2>
                <div id="pdDescription"></div>
                <!--  -->

    <!-- <div class="pd_suces_slider custom_pb_space_50">
        <h5>gallery</h5>
        <div class="pro_detail_gallery">
            <a href="assets/images/projects/business_devel/business1.jpeg" data-fancybox="gallery">
                <img src="assets/images/projects/business_devel/business1.jpeg" alt="">
            </a>
            <a href="assets/images/projects/business_devel/business5.jpeg" data-fancybox="gallery">
                <img src="assets/images/projects/business_devel/business5.jpeg" alt="">
            </a>
            <a href="assets/images/projects/business_devel/business3.jpeg" data-fancybox="gallery">
                <img src="assets/images/projects/business_devel/business3.jpeg" alt="">
            </a>
            <a href="assets/images/projects/business_devel/business4.jpeg" data-fancybox="gallery">
                <img src="assets/images/projects/business_devel/business4.jpeg" alt="">
            </a>
        </div>
    </div> -->



        <div class="pd_suces_slider custom_pb_space_50" id="pdGalleryWrap" hidden>
            <h5>gallery</h5>
            <div class="pro_detail_gallery" id="pdGallery"></div>
        </div>


            </div>

            <div class="event-highlights bg-dark rounded-[1.5rem]">
                <h2>Project Highlights</h2>
                <div class="highlight-grid">
                    <div class="highlight-card">
                        <h4 class="text-primary">1000+</h4>
                        <p>Beneficiaries</p>
                    </div>

                    <div class="highlight-card">
                        <h4 class="text-primary">10+</h4>
                        <p>Community Partners</p>
                    </div>

                    <div class="highlight-card">
                        <h4 class="text-primary">5</h4>
                        <p>Awareness Programs</p>
                    </div>

                    <div class="highlight-card">
                        <h4 class="text-primary">1</h4>
                        <p>Volunteer Hours</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="eventPage_gallery custom_pb_space_50" id="pdEventSection">
        <div class="eventPage_gallery_head">
            <h3 class="font-display font-bold leading-tight tracking-tight">
                Event <span class="text-primary">Gallery</span>
            </h3>
            <p>Glimpses from our sessions and activities.</p>
        </div>
        <div class="gallery" id="pdEventGallery"></div>
    </section>

    <!-- POPUP -->

    <div class="popup">
        <span class="close">&times;</span>
        <button class="prev">&#10094;</button>
        <img class="popup-img" />
        <video class="popup-video" controls>
            <source src="" type="video/mp4" />
        </video>
        <button class="next">&#10095;</button>
    </div>

    <!--  -->

    <div class="event-organizer">
        <div class="organizer-box">
            <span
                class="inline-block mb-2 px-3 py-1 bg-white/10 text-white border border-white/10 rounded-full text-[9px] font-bold uppercase tracking-[0.3em]"
            >
                Organized By
            </span>
            <h3>Deshraag Foundation</h3>
            <p>
                Deshraag Foundation is dedicated to empowering communities through education, digital literacy, skill
                development, and social welfare initiatives that create lasting, real-world impact.
            </p>

            <div class="abs_cta-buttons">
                <a
                    href="contact.php"
                    class="bg-gray-900 px-4 sm:px-8 py-4 bg-primary text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-white hover:text-primary transition-all shadow-xl shadow-orange-500/20"
                >
                    get in touch
                </a>

                <a
                    href="support_us.php"
                    class="bg-gray-900 px-4 sm:px-8 py-4 bg-primary text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-white hover:text-primary transition-all shadow-xl shadow-orange-500/20"
                >
                    Support Our Work
                </a>
            </div>
        </div>
    </div>

    <!--  -->

      

   

 </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/dompurify@3.1.6/dist/purify.min.js"></script>
<script>
const API_BASE = 'http://localhost:8000/api';
const id = new URLSearchParams(location.search).get('id');

function esc(str) {
  const d = document.createElement('div');
  d.textContent = str ?? '';
  return d.innerHTML;
}

async function loadProject() {
  const titleEl = document.getElementById('pdTitle');

  if (!id) { titleEl.textContent = 'Project not found'; return; }

  try {
    const res = await fetch(`${API_BASE}/projects/${encodeURIComponent(id)}`, {
      headers: { 'Accept': 'application/json' }
    });
    if (res.status === 404) { titleEl.textContent = 'Project not found'; return; }
    if (!res.ok) throw new Error('Server error');
    const p = await res.json();

    // Title + page title
    titleEl.textContent = p.name;
    document.title = p.name + ' | Deshraag Foundation';

    // Short intro under the title (plain text, first 200 chars)
    const plain = (p.description || '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
    document.getElementById('pdIntro').textContent =
      plain.length > 200 ? plain.substring(0, 200) + '...' : plain;

    // Description: if it has no HTML tags, turn line breaks into paragraphs
    let html = p.description || '';
    if (!/<[a-z][\s\S]*>/i.test(html)) {
      html = html.split(/\n+/).filter(Boolean).map(t => `<p>${esc(t)}</p>`).join('');
    }
    document.getElementById('pdDescription').innerHTML = DOMPurify.sanitize(html);

    // Galleries
    const photos = [p.cover, ...(p.photos || [])].filter(Boolean);
    if (photos.length) {
      document.getElementById('pdGallery').innerHTML = photos.map(src =>
        `<a href="${esc(src)}" data-fancybox="gallery"><img src="${esc(src)}" alt="${esc(p.name)}"></a>`
      ).join('');
      document.getElementById('pdGalleryWrap').hidden = false;

      document.getElementById('pdEventGallery').innerHTML = photos.map(src =>
        `<div class="gallery-item"><a href="${esc(src)}" data-fancybox="gallery2"><img src="${esc(src)}" alt="${esc(p.name)}"></a></div>`
      ).join('');
    } else {
      const sec = document.getElementById('pdEventSection');
if (sec) sec.hidden = true;
    }

    // Fancybox: re-bind for images added after page load
    if (window.Fancybox && Fancybox.bind) Fancybox.bind('[data-fancybox]');

  } catch (err) {
    titleEl.textContent = 'Could not load project. Please try again later.';
  }
}

loadProject();
</script>




<?php include 'includes/footer.php'; ?>
