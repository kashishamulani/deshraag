<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="bg-[#FCF9F1]">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 pt-28 sm:pt-32 md:pt-32 lg:pt-48  pb-6 sm:pb-10 md:pb-12 lg:pb-16">
        <div class="back_btn">
            <a href="events.php"><i class="fa-solid fa-arrow-left-long"></i> Back</a>
        </div>
        <div class="event-hero">
            <!-- <img src="assets/images/whatwedo/womenndchild.jpeg" alt=""> -->
         <span id="evBadge" class="inline-block px-3 py-1 mb-2 bg-white/10 text-white border border-white/10 rounded-full text-[9px] font-bold uppercase tracking-[0.3em]">
    Event
</span>

<h1 id="evTitle">Loading...</h1>
<p id="evIntro"></p>
</div>

<div class="event-info">
    <div class="event_inside">         
        <div class="info-card">
        <h5>Date &amp; Time</h5>
        <p id="evDateTime">-</p>
    </div>

    <div class="info-card">
        <h5>Location</h5>
        <p id="evLocation">-</p>
    </div>

    <div class="info-card">
        <h5>Entry</h5>
        <p>Free Registration</p>
    </div>
  
</div>

<div class="about-event custom_space_50">
    <div class="event-image">
       <img id="evCover" src="" alt="Event" />
    </div>

    <div class="event_inner_content">
        <div class="event-box_content">
            <h2 class="font-display font-bold leading-tight tracking-tight mb-3">
                About This <span class="text-primary"> Event </span>
            </h2>
            <!-- <p>
                For many children from economically weaker families, something as simple as a notebook or a school bag can be a real barrier to consistent education. The Education Support Drive is Deshraag Foundation's effort to remove these small but significant obstacles, ensuring that no child is held back from learning simply due to a lack of resources.
            </p>

            <p>
               The drive includes distribution of essential school supplies — notebooks, stationery, and basic learning kits — to children who need them most. Alongside distribution, volunteers conduct interactive learning sessions designed to make education fun and engaging, using storytelling, activities, and simple teaching aids to spark curiosity in young minds. The event also gives the team an opportunity to interact directly with families and local schools, understanding their specific needs to plan more targeted support in the future.
           </p>

           <p>
               Education is one of the most powerful tools for breaking the cycle of poverty, and this drive reflects Deshraag Foundation's belief that every child deserves a fair starting point, regardless of their family's financial situation.
           </p>

           <h4 class="font-display font-bold leading-tight tracking-tight my-3">Who Should Attend:</h4>
           <p>
              Children from underprivileged families in the local community, along with parents and local school representatives.
          </p> -->


          <div id="evDescription"></div>

          <ul>
            <li>Free notebooks and stationery kits</li>
            <li>Basic learning materials</li>
            <li>Interactive, activity-based learning sessions</li>
            <li>Direct interaction with volunteers and educators</li>
            <li>Assessment of ongoing educational needs</li>
        </ul>
    </div>

    <div class="event-highlights bg-dark rounded-[1.5rem]">
        <h2>Event Highlights</h2>
        <div class="highlight-grid">
            <div class="highlight-card">
                <h4 class="text-primary">400+</h4>
                <p>Expected Participants</p>
            </div>

            <div class="highlight-card">
                <h4 class="text-primary">15+</h4>
                <p>Medical Volunteers</p>
            </div>

            <div class="highlight-card">
                <h4 class="text-primary">3</h4>
                <p>Health Screening Stations</p>
            </div>

            <div class="highlight-card">
                <h4 class="text-primary">1</h4>
                <p>Day camp</p>
            </div>
        </div>
    </div>
</div>
</div>

<!--  -->

<!-- <section class="eventPage_gallery custom_pb_space_50">
    <div class="eventPage_gallery_head">
        <h3 class="font-display font-bold leading-tight tracking-tight">
            Event <span class="text-primary">Gallery</span>
        </h3>
        <p>
            Take a glimpse into our Health Awareness Camp, where free medical checkups, health awareness sessions, and community participation came together to promote healthier lives and accessible healthcare for all.
        </p>
    </div>
    <div class="gallery">
        <div class="gallery-item">
            <img src="assets/images/whatwedo/womenndchild.jpeg" alt="" />
        </div>

        <div class="gallery-item">
            <img src="assets/images/whatwedo/cybersecurity.png" alt="" />
        </div>

        <div class="gallery-item">
            <img src="assets/images/whatwedo/roadsafety.png" alt="" />
        </div>

        <div class="gallery-item">
            <img src="assets/images/whatwedo/womenndchild.jpeg" alt="women" />
        </div>
    </div>
</section> -->
<section class="eventPage_gallery custom_pb_space_50" id="evGallerySection" hidden>
    <div class="eventPage_gallery_head">
        <h3 class="font-display font-bold leading-tight tracking-tight">
            Event <span class="text-primary">Gallery</span>
        </h3>
    </div>
    <div class="gallery" id="evGallery"></div>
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
        >Organized By</span
        >
        <h3>Deshraag Foundation</h3>
        <p>
         Deshraag Foundation is dedicated to empowering communities through education, health, skill development, and social welfare initiatives that create lasting, real-world impact.
     </p>
 </div>
</div>

<!--  -->

<!-- 3 -->

<!-- <div class="related-events custom_space_50">
    <h3 class="font-display font-bold mb-3 leading-tight tracking-tight">
        Related <span class="text-primary">Events</span>
    </h3>
    <div class="event-grid">
        <article>
            <a href="#">
                <div class="eveg_text">
                    <img src="assets/images/whatwedo/womenndchild.jpeg" alt="Digital Literacy" />
                </div>
                <div class="eveg_text">
                    <h3>Women Empowerment Workshop</h3>
                    <span> Read Now</span>
                </div>
            </a>
        </article>

        <article>
            <a href="#">
                <h3>Health Awareness Camp</h3>
                <span> Read Now</span>
            </a>
        </article>

        <article>
            <a href="#">
                <h3>Education Support Drive</h3>
                <span> Read Now</span>
            </a>
        </article>
    </div>
</div> -->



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

async function loadEvent() {
  const titleEl = document.getElementById('evTitle');
  if (!id) { titleEl.textContent = 'Event not found'; return; }

  try {
    const res = await fetch(`${API_BASE}/events/${encodeURIComponent(id)}`, {
      headers: { 'Accept': 'application/json' }
    });
    if (res.status === 404) { titleEl.textContent = 'Event not found'; return; }
    if (!res.ok) throw new Error('Server error');
    const e = await res.json();

    titleEl.textContent = e.title;
    document.title = e.title + ' | Deshraag Foundation';
    document.getElementById('evBadge').textContent = e.is_past ? 'Past Event' : 'Upcoming Event';
    document.getElementById('evDateTime').textContent = e.date + ', ' + e.time;
    document.getElementById('evLocation').textContent = e.location;

    const cover = document.getElementById('evCover');
    if (e.cover) { cover.src = e.cover; cover.alt = e.title; } else { cover.parentElement.hidden = true; }

    const plain = (e.description || '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
    document.getElementById('evIntro').textContent = plain.length > 200 ? plain.substring(0, 200) + '...' : plain;

    let html = e.description || '';
    if (!/<[a-z][\s\S]*>/i.test(html)) {
      html = html.split(/\n+/).filter(Boolean).map(t => `<p>${esc(t)}</p>`).join('');
    }
    document.getElementById('evDescription').innerHTML = DOMPurify.sanitize(html);

    const imgs = e.images || [];
    if (imgs.length) {
      document.getElementById('evGallery').innerHTML = imgs.map(src =>
        `<div class="gallery-item"><a href="${esc(src)}" data-fancybox="gallery"><img src="${esc(src)}" alt="${esc(e.title)}"></a></div>`
      ).join('');
      document.getElementById('evGallerySection').hidden = false;
      if (window.Fancybox && Fancybox.bind) Fancybox.bind('[data-fancybox]');
    }
  } catch (err) {
    titleEl.textContent = 'Could not load event. Please try again later.';
  }
}

loadEvent();
</script>

<?php include 'includes/footer.php'; ?>
