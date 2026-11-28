<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Localized Hero Section 
$hero_title = "My Events";
$hero_subtitle = "Join us in creating meaningful change through community-driven events, awareness campaigns, educational programs, and social initiatives. Together, we can empower lives and build a stronger future for all.";
$hero_image = "assets/images/bgbanner/event.jpg";
?>

<section
class="relative bg-cream pt-32 lg:pt-48 pb-4 w-full flex justify-center overflow-hidden font-sans min-h-[400px]">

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
                   <!--  <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-gray-400 md:ml-3 uppercase tracking-wider">Resources</span>
                        </div>
                    </li> -->
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">events</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <h1 class="font-display font-black leading-[1.1] md:leading-[1.05] tracking-tight mb-4 sm:mb-6 uppercase"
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
    class="absolute inset-0 w-full h-full object-cover transition-all duration-1000 " alt="Blogs Hero">

    <!-- Floating Perspective Box -->
    <div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
    data-aos="zoom-in" data-aos-delay="800">
    <div class="flex items-center gap-3 mb-2">
        <div class="w-1.5 h-1.5 bg-primary rounded-full animate-ping"></div>
        <p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none">Journal Status</p>
    </div>
    <p class="text-gray-500 text-[11px] leading-relaxed font-medium">Over 15+ editorial insights into rural India's evolution.</p>
</div>

<!-- Inverted Corner Cutout for Bottom Right -->
<div
class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
<div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

<h4 id="eventCount" class="font-display font-black text-3xl sm:text-4xl leading-none">0</h4>
<span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
    Events 
</span>
</div>

</div>

<!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
<div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
style="box-shadow: inset 0 0 0 1px #f0f2f5;">

<!-- Rotating Text -->
<svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
    <path id="blogCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
    fill="transparent" />
    <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
        <textPath href="#blogCircleText">
            • Perspectives • Stories • Impact Reports • Research •
        </textPath>
    </text>
</svg>

<!-- Center Blog Icon -->
<div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full transition-transform hover:scale-110">
    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
    </svg>
</div>

</div>

</div>

</section>

<main class="bg-cream py-6 md:py-12 relative overflow-hidden">
    <!-- Subtle Background Blobs -->
    <div class="absolute top-40 left-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -translate-x-1/2"></div>
    <div class="absolute bottom-40 right-0 w-96 h-96 bg-orange-600/5 rounded-full blur-3xl translate-x-1/2"></div>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">

        <?php include 'includes/blog-data.php'; ?>

        <!-- Grid Section Header -->
        <div class="sm:mb-12 mb-6 " data-aos="fade-up">
            <h2 class="font-signature text-primary mb-2 text-center">Upcoming Event</h2>
            <div class="w-24 h-1 bg-primary mx-auto rounded-full mb-6 relative overflow-hidden">
                <div class="absolute inset-0 bg-white/50 animate-[shimmer_2s_infinite]"></div>
            </div>
        </div>

      
        <!-- Modern Editorial Blog Grid -->
        <div class="event_grider">
            <div class="event_grid_inner" id="eventList">
                <p>Loading events...</p>
            </div>
            <div id="eventPager" class="flex gap-2 justify-center mt-6"></div>
        </div>

    </div>
</main>



<script>
const API_BASE = 'http://localhost:8000/api';
const EVENT_FILTER = '';   // '' = all, 'upcoming' = only future events, 'past' = only past events
const listEl  = document.getElementById('eventList');
const pagerEl = document.getElementById('eventPager');

function esc(str) {
  const d = document.createElement('div');
  d.textContent = str ?? '';
  return d.innerHTML;
}

function cardHtml(e) {
  return `
  <div class="event_box">
    <div class="event_img">
      <img src="${esc(e.cover || 'assets/images/upcoming_event/digital_literacy.jpg')}" alt="${esc(e.title)}" />
      <div class="event-date">
        <span>${esc(e.day)}</span>
        <small>${esc(e.month)}</small>
      </div>
    </div>
    <div class="event-content">
      <span class="event-tag">${e.is_past ? 'Past Event' : 'Upcoming'}</span>
      <h4>${esc(e.title)}</h4>
      <ul>
        <li><img src="assets/images/icons/location_pin.png" alt="location">${esc(e.location)}</li>
        <li><img src="assets/images/icons/clock1.png" alt="time">${esc(e.time)}</li>
      </ul>
      <div class="btn_box">
        <a href="event-education-support.php?id=${encodeURIComponent(e.id)}" class="px-4 sm:px-8 py-4 bg-primary text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-orange-500/20">Read More</a>
      </div>
    </div>
  </div>`;
}

async function loadEvents(page = 1) {
  listEl.innerHTML = '<p>Loading events...</p>';
  const params = new URLSearchParams({ page, when: EVENT_FILTER });

  try {
    const res = await fetch(`${API_BASE}/events?${params}`, { headers: { 'Accept': 'application/json' } });
    if (!res.ok) throw new Error('Server error');
    const json = await res.json();

    document.getElementById('eventCount').textContent = json.total + '+';

    listEl.innerHTML = json.data.length ? json.data.map(cardHtml).join('') : '<p>No events found.</p>';

    pagerEl.innerHTML = '';
    for (let i = 1; i <= json.last_page; i++) {
      const b = document.createElement('button');
      b.textContent = i;
      b.className = 'px-3 py-1 rounded ' + (i === json.current_page ? 'bg-primary text-white' : 'bg-gray-200');
      b.onclick = () => loadEvents(i);
      pagerEl.appendChild(b);
    }
  } catch (err) {
    listEl.innerHTML = '<p>Could not load events. Please try again later.</p>';
  }
}

loadEvents();
</script>

<?php include 'includes/footer.php'; ?>