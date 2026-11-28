<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$hero_title = "our project";
$hero_subtitle = " has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets.";
$hero_image = "assets/images/bgbanner/project_img.jpeg";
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
                <span class="ml-1 text-xs font-bold text-primary md:ml-3 uppercase tracking-wider">project</span>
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

<div
class="absolute bottom-0 right-0 w-40 sm:w-56 h-24 sm:h-32 bg-cream rounded-tl-[3.5rem] z-10 flex flex-col items-center justify-center p-4">
<div class="absolute inset-0 bg-cream rounded-tl-[3.5rem] z-[-1]"></div>

<h4 id="projectCount" class="font-display font-black text-3xl sm:text-4xl leading-none">0</h4>
<span class="text-[8px] sm:text-[10px] text-gray-500 uppercase leading-tight font-black tracking-widest text-center mt-1">
    Active projects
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

<main class="bg-[#FCF9F1] pb-6 sm:pb-12">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
      <div class="simple_search">
    <input type="text" id="searchInput" placeholder="Search here...">
    <button type="button" id="searchBtn">Search</button>
</div>

<div class="projext_grid_wrapper">
    <div class="pgw_inside" id="projectList">
        <p>Loading projects...</p>
    </div>
    <div id="projectPager" class="flex gap-2 justify-center mt-6"></div>
</div>

</div>
</main>



<script>
const API_BASE = 'http://localhost:8000/api';
const listEl  = document.getElementById('projectList');
const pagerEl = document.getElementById('projectPager');
const searchInput = document.getElementById('searchInput');

function esc(str) {
  const d = document.createElement('div');
  d.textContent = str ?? '';
  return d.innerHTML;
}

function fmtDate(d) {
  if (!d) return '';
  const [y, m, day] = d.substring(0, 10).split('-');
  return `${day}-${m}-${y}`;
}

function cardHtml(p) {
  const imgs = [p.cover, ...p.photos].filter(Boolean).slice(0, 3).map(src =>
    `<div class="pdp_img_box"><img src="${esc(src)}" alt="${esc(p.name)}"></div>`
  ).join('');

  const desc = (p.description || '').replace(/<[^>]*>/g, '');
  const short = desc.length > 180 ? desc.substring(0, 180) + '...' : desc;

  return `
  <div class="pd_cpm_box">
    <div class="pd_project_card">
      <div class="pd_project_img"><div class="pdp_img_grid">${imgs}</div></div>
      <div class="pd_project_content">
        <div class="mb-3 flex gap-2">
          <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 text-primary leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">${fmtDate(p.date)}</span>
          <span class="bg-primary text-white inline-block px-4 py-1.5 border border-primary/20 leading-none rounded-full font-bold text-[11px] uppercase tracking-[0.2em]">${esc(p.year)}</span>
        </div>
        <h3 class="text-xl mb-2">${esc(p.name)}</h3>
        <p class="text-gray-600 leading-relaxed text-sm mb-3">${esc(short)}</p>
        <a href="program_new1.php?id=${encodeURIComponent(p.id)}" class="project_link text-[14px]">Read Full Story &rarr;</a>
      </div>
    </div>
  </div>`;
}

async function loadProjects(page = 1) {
  listEl.innerHTML = '<p>Loading projects...</p>';
  const params = new URLSearchParams({ page, q: searchInput.value.trim() });

  try {
    const res = await fetch(`${API_BASE}/projects?${params}`, {
      headers: { 'Accept': 'application/json' }
    });
    if (!res.ok) throw new Error('Server error');
    const json = await res.json();
    document.getElementById('projectCount').textContent = json.total + '+';

    listEl.innerHTML = json.data.length
      ? json.data.map(cardHtml).join('')
      : '<p>No projects found.</p>';

    pagerEl.innerHTML = '';
    for (let i = 1; i <= json.last_page; i++) {
      const b = document.createElement('button');
      b.textContent = i;
      b.className = 'px-3 py-1 rounded ' + (i === json.current_page ? 'bg-primary text-white' : 'bg-gray-200');
      b.onclick = () => loadProjects(i);
      pagerEl.appendChild(b);
    }
  } catch (err) {
    listEl.innerHTML = '<p>Could not load projects. Please try again later.</p>';
  }
}

document.getElementById('searchBtn').addEventListener('click', () => loadProjects(1));
searchInput.addEventListener('keydown', e => { if (e.key === 'Enter') loadProjects(1); });

loadProjects();
</script>


<?php include 'includes/footer.php'; ?>