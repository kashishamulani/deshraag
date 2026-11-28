<?php
$title = 'Gallery | Deshraag Foundation Community Impact & Events';

$description = 'Explore the Deshraag Foundation gallery showcasing community development programs, education initiatives, women empowerment, rural development projects, and social impact events across India.';

$keywords = 'Deshraag Foundation Gallery, NGO Gallery India, Community Development Photos, Education Initiatives, Women Empowerment Programs, Rural Development Projects, Social Impact Events, NGO Activities India, Volunteer Activities, Deshraag Foundation, NGO in India, Community Outreach';
?>


<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>


<?php
$hero_title = "GALLERY";
$hero_subtitle = "A visual window into our daily impact. Every snapshot captures a story of hope, resilience, and the community spirit of rural India.";
$hero_image = "assets/images/bgbanner/blogbanner.png";
?>

<section
    class="relative bg-cream pt-32 lg:pt-48 pb-10 w-full flex justify-center overflow-hidden font-sans min-h-[400px]">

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
                  <!--   <li>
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
                            <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">Photographs</span>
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
                class="absolute inset-0 w-full h-full object-cover transition-all duration-1000 " alt="Photographs Background">

            <!-- Floating Perspective Box -->
            <div class="absolute left-6 top-10 bg-white/95 backdrop-blur-md border border-white/40 p-5 rounded-2xl shadow-2xl z-10 w-64 hidden sm:block"
                data-aos="zoom-in" data-aos-delay="800">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-1.5 h-1.5 bg-primary rounded-full animate-ping"></div>
                    <p class="  font-display font-black uppercase text-[10px] tracking-widest leading-none">Photo Archive</p>
                </div>
                <p class="text-gray-500 text-[11px] leading-relaxed font-medium">Over 500+ captured moments of social change.</p>
            </div>

            <!-- Inverted Corner Cutout for Bottom Right -->
            <div
                class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
                <div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

                <h4 id="albumCount" class="font-display font-black text-3xl sm:text-4xl leading-none">0</h4>
                <span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
                    Captured Stories
                </span>
            </div>

        </div>

        <!-- THE CENTER OVERLAPPING CIRCLE CUTOUT -->
        <div class="absolute bottom-[-10px] left-[51.5%] -translate-x-[50%] lg:-translate-x-1/2 w-32 h-32 sm:w-40 sm:h-40 bg-cream rounded-full z-20 hidden lg:flex items-center justify-center"
            style="box-shadow: inset 0 0 0 1px #f0f2f5;">

            <!-- Rotating Text -->
            <svg class="absolute inset-0 w-full h-full animate-[spin_20s_linear_infinite]" viewBox="0 0 100 100">
                <path id="galleryCircleText" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0"
                    fill="transparent" />
                <text class="text-[8px] font-black uppercase tracking-[0.2em] fill-gray-900 font-mono">
                    <textPath href="#galleryCircleText">
                        • Moments • Stories • Impact • Vision • Change •
                    </textPath>
                </text>
            </svg>

            <!-- Center Lens Icon -->
            <div class="text-primary z-10 shadow-xl p-6 bg-white rounded-full">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>

        </div>

    </div>

</section>

<main class="bg-cream py-6 md:py-12 pb-32">
    <div class="max-w-[1600px]  mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12" id="albumList">
    <p>Loading albums...</p>
    </div>
    <div id="albumPager" class="flex gap-2 justify-center mt-10"></div>
    </div>
</main>
<script>
const API_BASE = 'http://localhost:8000/api';
const listEl  = document.getElementById('albumList');
const pagerEl = document.getElementById('albumPager');

function esc(str) {
  const d = document.createElement('div');
  d.textContent = str ?? '';
  return d.innerHTML;
}

function cardHtml(a) {
  return `
  <a href="gallery-detail.php?id=${encodeURIComponent(a.id)}" class="group cursor-pointer">
    <div class="relative aspect-[4/3] rounded-[2.5rem] overflow-hidden shadow-2xl shadow-orange-500/10 border-4 border-white mb-6">
      <img src="${esc(a.cover || 'assets/images/bgbanner/blogbanner.png')}" alt="${esc(a.title)}"
           class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
      <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
      <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-2xl transform translate-y-4 group-hover:translate-y-0 transition-transform">
          <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
        </div>
      </div>
    </div>
    <h5 class="font-display font-semibold uppercase tracking-tighter group-hover:text-primary transition-colors">${esc(a.title)}</h5>
    <div class="w-12 h-1 bg-primary rounded-full mt-2 transition-all duration-300 group-hover:w-full"></div>
  </a>`;
}

async function loadAlbums(page = 1) {
  listEl.innerHTML = '<p>Loading albums...</p>';
  try {
    const res = await fetch(`${API_BASE}/albums?page=${page}`, { headers: { 'Accept': 'application/json' } });
    if (!res.ok) throw new Error('Server error');
    const json = await res.json();

    document.getElementById('albumCount').textContent = json.total + '+';
    listEl.innerHTML = json.data.length ? json.data.map(cardHtml).join('') : '<p>No albums yet.</p>';

    pagerEl.innerHTML = '';
    for (let i = 1; i <= json.last_page; i++) {
      const b = document.createElement('button');
      b.textContent = i;
      b.className = 'px-3 py-1 rounded ' + (i === json.current_page ? 'bg-primary text-white' : 'bg-gray-200');
      b.onclick = () => loadAlbums(i);
      pagerEl.appendChild(b);
    }
  } catch (err) {
    listEl.innerHTML = '<p>Could not load albums. Please try again later.</p>';
  }
}

loadAlbums();
</script>

<?php include 'includes/footer.php'; ?>