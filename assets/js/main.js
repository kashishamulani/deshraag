document.addEventListener("DOMContentLoaded", () => {
  // Mobile Menu elements
  const mobileMenuButton = document.getElementById("mobile-menu-button");
  const mobileMenu = document.getElementById("mobile-menu");
  const mobileMenuClose = document.getElementById("mobile-menu-close");
  const mobileMenuCloseBtn = document.getElementById("mobile-menu-close-btn");
  const burgerTop = document.getElementById("burger-top");
  const burgerMid = document.getElementById("burger-mid");
  const burgerBot = document.getElementById("burger-bot");

  const toggleMenu = () => {
    const isOpen = !mobileMenu.classList.contains("translate-x-full");
    if (!isOpen) {
      mobileMenu.classList.remove("translate-x-full");
      document.body.style.overflow = "hidden";
      // Burger animation to X
      burgerTop.style.transform = "translateY(9px) rotate(-45deg)";
      burgerMid.style.transform = "translateX(20px)";
      burgerMid.style.opacity = "0";
      burgerBot.style.transform = "translateY(-9px) rotate(45deg)";
      burgerTop.style.backgroundColor = "#7f212f"; // Dark Red
      burgerBot.style.backgroundColor = "#7f212f";
    } else {
      mobileMenu.classList.add("translate-x-full");
      document.body.style.overflow = "";
      // Burger animation back to lines
      burgerTop.style.transform = "";
      burgerMid.style.transform = "";
      burgerMid.style.opacity = "1";
      burgerBot.style.transform = "";
      burgerTop.style.backgroundColor = "";
      burgerBot.style.backgroundColor = "";
    }
  };

  if (mobileMenuButton) mobileMenuButton.addEventListener("click", toggleMenu);
  if (mobileMenuClose) mobileMenuClose.addEventListener("click", toggleMenu);
  if (mobileMenuCloseBtn)
    mobileMenuCloseBtn.addEventListener("click", toggleMenu);

  // Mobile Dropdown Toggle
  const mobileDropdownBtns = document.querySelectorAll(".mobile-dropdown-btn");
  mobileDropdownBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetId = btn.getAttribute("data-target");
      const content = document.getElementById(targetId);
      const icon = btn.querySelector(".dropdown-icon");

      if (content) {
        const isHidden = content.classList.contains("hidden");

        // Close other dropdowns (optional, but cleaner)
        // document.querySelectorAll('.mobile-dropdown-content').forEach(c => c.classList.add('hidden'));

        if (isHidden) {
          content.classList.remove("hidden");
          content.classList.add("flex");
          if (icon) icon.classList.add("rotate-180");
        } else {
          content.classList.add("hidden");
          content.classList.remove("flex");
          if (icon) icon.classList.remove("rotate-180");
        }
      }
    });
  });

  // Navbar scroll effect
  // const mainNav = document.getElementById("main-nav");
  // const navContainer = document.getElementById("nav-container");

  // window.addEventListener("scroll", () => {
  //   if (window.scrollY > 5) {
  //     mainNav.classList.remove("py-6");
  //     mainNav.classList.add("py-0", "sm:py-2");
  //     navContainer.classList.add(
  //       "bg-white",
  //       "backdrop-blur-xl",
  //       "shadow-xl",
  //       "shadow-black/5",
  //       "border-gray-200/40",
  //       "rounded-none",
  //       "sm:rounded-2xl",
  //       );
  //     navContainer.classList.remove(
  //       "bg-transparent",
  //       "sm:bg-transparent",
  //       "backdrop-blur-0",
  //       "border-white/10",
  //       "border-b",
  //       "sm:border",
  //       );
  //   } else {
  //     mainNav.classList.add("py-6");
  //     mainNav.classList.remove("py-0", "sm:py-2");
  //     navContainer.classList.remove(
  //       "bg-white",
  //       "backdrop-blur-xl",
  //       "shadow-xl",
  //       "shadow-black/5",
  //       "border-gray-200/40",
  //       );
  //     // Re-apply original initial state classes
  //     const isMobile = window.innerWidth < 640;
  //     if (isMobile) {
  //       navContainer.classList.add(
  //         "bg-white/95",
  //         "border-b",
  //         "border-gray-100",
  //         "rounded-none",
  //         );
  //       navContainer.classList.remove("sm:bg-transparent", "sm:rounded-2xl");
  //     } else {
  //       navContainer.classList.add(
  //         "bg-transparent",
  //         "backdrop-blur-0",
  //         "border-white/10",
  //         "sm:rounded-2xl",
  //         );
  //       navContainer.classList.remove("bg-white", "rounded-none");
  //     }
  //   }
  // });

  // Custom Impact Slider (De-swiped)
  class ImpactSlider {
    constructor() {
      this.container = document.querySelector("#impact-slider-container");
      if (!this.container) return;

      this.slides = Array.from(
        this.container.querySelectorAll(".impact-slide"),
        );
      this.dotsContainer = this.container.querySelector("#impact-dots");
      this.prevBtn = this.container.querySelector("#impact-prev");
      this.nextBtn = this.container.querySelector("#impact-next");

      // Set initial state - Education (index 2) is the hero
      this.currentIndex = 2;
      this.isAnimating = false;

      // Touch tracking
      this.touchStartX = 0;
      this.touchEndX = 0;

      this.init();
    }

    init() {
      // Generate dynamic dots
      this.slides.forEach((_, i) => {
        const dot = document.createElement("span");
        dot.className = `w-2 h-2 rounded-full cursor-pointer transition-all duration-500 bg-gray-200 hover:bg-primary/50`;
        dot.onclick = () => this.goTo(i);
        this.dotsContainer.appendChild(dot);
      });

      // Set up button listeners
      this.prevBtn.onclick = () => this.prev();
      this.nextBtn.onclick = () => this.next();

      // Auto-play interval
      this.startAutoplay();

      // Initial render
      this.update();

      // Handle hover to pause
      this.container.onmouseenter = () => this.stopAutoplay();
      this.container.onmouseleave = () => this.startAutoplay();

      // Touch events for mobile
      this.container.addEventListener(
        "touchstart",
        (e) => {
          this.touchStartX = e.changedTouches[0].screenX;
        },
        { passive: true },
        );

      this.container.addEventListener(
        "touchend",
        (e) => {
          this.touchEndX = e.changedTouches[0].screenX;
          this.handleSwipe();
        },
        { passive: true },
        );
    }

    handleSwipe() {
      const threshold = 50;
      if (this.touchEndX < this.touchStartX - threshold) {
        this.next();
      } else if (this.touchEndX > this.touchStartX + threshold) {
        this.prev();
      }
    }

    update() {
      this.slides.forEach((slide, i) => {
        const content = slide.querySelector(".slide-content");
        const image = slide.querySelector(".slide-image-container");

        // Calculate position relative to currentIndex
        let diff = i - this.currentIndex;

        // Handle wrapping for infinite feel
        if (diff < -1) diff += this.slides.length;
        if (diff > 1) diff -= this.slides.length;

        // Handle wrapping jump (instant move for slides wrapping around)
        const prevDiff = parseFloat(
          slide.getAttribute("data-prev-diff") || diff,
          );
        if (Math.abs(diff - prevDiff) > 1.1) {
          slide.style.transition = "none";
          // Force reflow
          slide.offsetHeight;
        } else {
          slide.style.transition = "";
        }
        slide.setAttribute("data-prev-diff", diff);

        // Reset slide defaults
        slide.style.opacity = "0";
        slide.style.visibility = "hidden";
        slide.style.zIndex = "1";
        slide.style.pointerEvents = "none";
        slide.style.transform = `translateX(${diff * 100}%) scale(0.6)`;
        slide.style.filter = "blur(10px)";

        if (diff === 0) {
          // Active Center Slide
          slide.style.opacity = "1";
          slide.style.visibility = "visible";
          slide.style.zIndex = "20";
          slide.style.pointerEvents = "auto";
          slide.style.transform = "translateX(0) scale(1)";
          slide.style.filter = "blur(0)";

          if (content) {
            content.style.opacity = "1";
            content.style.transform = "scale(1)";
            content.style.boxShadow =
            "0 50px 100px -20px rgba(236,125,45,0.15)";
          }
          if (image) image.style.transform = "scale(1.1)";
        } else if (Math.abs(diff) === 1) {
          // Side Slides (Prev/Next)
          const isMobile = window.innerWidth < 768;
          const xOffset = isMobile ? 78 : 85;
          const scale = isMobile ? 0.6 : 0.7;

          slide.style.opacity = isMobile ? "0.2" : "0.8";
          slide.style.visibility = "visible";
          slide.style.zIndex = "10";
          slide.style.transform = `translateX(${diff * xOffset}%) scale(${scale})`;
          slide.style.filter = isMobile ? "blur(4px)" : "blur(2px)";

          if (content) {
            content.style.opacity = isMobile ? "0.3" : "0.75";
            content.style.transform = "scale(0.95)";
            content.style.boxShadow = "none";
          }
          if (image) image.style.transform = "scale(0.85)";
        }
      });

      // Update dots
      const dots = this.dotsContainer.querySelectorAll("span");
      dots.forEach((dot, i) => {
        if (i === this.currentIndex) {
          dot.className =
          "w-8 h-2 rounded-full cursor-pointer bg-primary shadow-lg shadow-orange-500/40 transition-all duration-500";
        } else {
          dot.className =
          "w-2 h-2 rounded-full cursor-pointer bg-gray-200 hover:bg-primary/50 transition-all duration-500";
        }
      });
    }

    next() {
      if (this.isAnimating) return;
      this.currentIndex = (this.currentIndex + 1) % this.slides.length;
      this.update();
      this.triggerCooldown();
    }

    prev() {
      if (this.isAnimating) return;
      this.currentIndex =
      (this.currentIndex - 1 + this.slides.length) % this.slides.length;
      this.update();
      this.triggerCooldown();
    }

    goTo(index) {
      if (this.isAnimating || index === this.currentIndex) return;
      this.currentIndex = index;
      this.update();
      this.triggerCooldown();
    }

    triggerCooldown() {
      this.isAnimating = true;
      setTimeout(() => (this.isAnimating = false), 700);
    }

    startAutoplay() {
      this.stopAutoplay();
      this.autoplayTimer = setInterval(() => this.next(), 5000);
    }

    stopAutoplay() {
      if (this.autoplayTimer) clearInterval(this.autoplayTimer);
    }
  }

  // Testimonial Smooth Slider
  class TestimonialSlider {
    constructor() {
      this.container = document.getElementById("testimonial-slider-container");
      this.grid = document.getElementById("testimonial-grid");
      this.dotsContainer = document.getElementById("testimonial-dots");
      if (!this.grid || !this.container) return;

      this.slides = Array.from(
        this.grid.querySelectorAll(".testimonial-slide"),
        );
      this.currentIndex = 0;
      this.autoplayTimer = null;

      this.init();
    }

    getVisibleCount() {
      return window.innerWidth < 768 ? 1 : 2;
    }

    init() {
      this.createDots();
      this.update();
      this.addEventListeners();
      this.startAutoplay();
    }

    createDots() {
      const visibleCount = this.getVisibleCount();
      const numDots = Math.ceil(this.slides.length / visibleCount);

      this.dotsContainer.innerHTML = "";
      if (numDots <= 1) return;

      for (let i = 0; i < numDots; i++) {
        const dot = document.createElement("span");
        dot.className =
        "w-2.5 h-2.5 rounded-full cursor-pointer transition-all duration-500 bg-gray-300";
        dot.onclick = () => this.goTo(i * visibleCount);
        this.dotsContainer.appendChild(dot);
      }
    }

    addEventListeners() {
      let resizeTimer;
      window.addEventListener("resize", () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
          this.createDots();
          this.update();
        }, 250);
      });

      this.container.onmouseenter = () => this.stopAutoplay();
      this.container.onmouseleave = () => this.startAutoplay();
    }

    update() {
      const visibleCount = this.getVisibleCount();
      const moveX = (this.currentIndex * 100) / visibleCount;

      this.grid.style.transform = `translateX(-${moveX}%)`;

      // Update dots
      const dots = this.dotsContainer.querySelectorAll("span");
      const activeDotIndex = Math.floor(this.currentIndex / visibleCount);

      dots.forEach((dot, i) => {
        if (i === activeDotIndex) {
          dot.className =
          "w-10 h-2.5 rounded-full cursor-pointer bg-primary shadow-lg shadow-orange-500/30 transition-all duration-500";
        } else {
          dot.className =
          "w-2.5 h-2.5 rounded-full cursor-pointer bg-gray-200 hover:bg-primary/40 transition-all duration-300";
        }
      });
    }

    next() {
      const visibleCount = this.getVisibleCount();
      if (this.currentIndex + visibleCount >= this.slides.length) {
        this.currentIndex = 0;
      } else {
        this.currentIndex += visibleCount;
      }
      this.update();
    }

    goTo(index) {
      this.currentIndex = index;
      this.update();
      this.stopAutoplay();
      this.startAutoplay();
    }

    startAutoplay() {
      this.stopAutoplay();
      this.autoplayTimer = setInterval(() => this.next(), 3000);
    }

    stopAutoplay() {
      if (this.autoplayTimer) clearInterval(this.autoplayTimer);
    }
  }

  // Hero Arc Carousel - Masked Slide Transition
  class HeroArcCarousel {
    constructor() {
      this.container = document.getElementById("hero-gallery-container");
      if (!this.container) return;

      this.slots = Array.from(this.container.children).filter(
        (child) => child.tagName === "DIV" && child.querySelector("img"),
        );
      if (this.slots.length === 0) return;

      this.images = this.slots.map((slot) => slot.querySelector("img").src);
      this.sliders = [];

      this.slots.forEach((slot, index) => {
        const img = slot.querySelector("img");
        img.remove();

        slot.classList.add("relative");

        const track = document.createElement("div");

        track.className =
        "absolute top-0 left-0 h-full flex w-[200%] transition-transform duration-1000 ease-[cubic-bezier(0.4,0,0.2,1)]";

        const imgContainer1 = document.createElement("div");
        imgContainer1.className = "w-1/2 h-full";
        const imgEl1 = document.createElement("img");
        imgEl1.src = this.images[index];
        imgEl1.className = "w-full h-full object-cover";
        imgContainer1.appendChild(imgEl1);

        const imgContainer2 = document.createElement("div");
        imgContainer2.className = "w-1/2 h-full";
        const imgEl2 = document.createElement("img");
        imgEl2.src = this.images[index];
        imgEl2.className = "w-full h-full object-cover";
        imgContainer2.appendChild(imgEl2);

        track.appendChild(imgContainer1);
        track.appendChild(imgContainer2);
        slot.appendChild(track);

        this.sliders.push({
          track: track,
          currentImg: imgEl1,
          nextImg: imgEl2,
        });
      });

      this.currentIndex = 0;
      this.startAutoplay();
    }

    next() {
      this.currentIndex = (this.currentIndex + 1) % this.images.length;

      this.sliders.forEach((slider, i) => {
        let nextImageIndex = (i + this.currentIndex) % this.images.length;
        slider.nextImg.src = this.images[nextImageIndex];
      });

      this.container.offsetHeight; // Force reflow

      this.sliders.forEach((slider) => {
        slider.track.style.transition =
        "transform 700ms cubic-bezier(0.4, 0, 0.2, 1)";
        slider.track.style.transform = "translateX(-50%)";
      });

      setTimeout(() => {
        this.sliders.forEach((slider, i) => {
          let nextImageIndex = (i + this.currentIndex) % this.images.length;
          slider.currentImg.src = this.images[nextImageIndex];

          slider.track.style.transition = "none";
          slider.track.style.transform = "translateX(0)";
        });
      }, 700);
    }

    startAutoplay() {
      setInterval(() => this.next(), 1500);
    }
  }

  // Core Initiatives Horizontal Scroll (GSAP)
  const initiativesSection = document.getElementById("initiatives-section");
  const initiativesTrack = document.getElementById("initiative-track");

  if (
    initiativesSection &&
    initiativesTrack &&
    typeof gsap !== "undefined" &&
    typeof ScrollTrigger !== "undefined"
    ) {
    const cards = initiativesTrack.querySelectorAll(".initiative-card-item");
  const bgColors = [
      "#7f212f", // Original Red
      "#2d4c21", // Green for Livelihood/Agri
      "#213a7f", // Blue for Digital
      "#4a217f", // Purple for Women
      "#7f5a21", // Gold/Orange for Finance
      "#217f76", // Teal for Nature
      "#333333", // Dark for Cyber
      ];

      const getScrollAmount = () => {
        let trackWidth = initiativesTrack.scrollWidth;
        return -(trackWidth - window.innerWidth);
      };

      const horizontalTween = gsap.to(initiativesTrack, {
        x: getScrollAmount,
        ease: "none",
        scrollTrigger: {
          trigger: initiativesSection,
          start: "top top",
          end: () => `+=${initiativesTrack.scrollWidth}`,
          pin: true,
          scrub: 1,
          snap: {
            snapTo: 1 / (cards.length - 1),
            duration: { min: 0.2, max: 0.6 },
            delay: 0.1,
            ease: "power1.inOut"
          },
          invalidateOnRefresh: true,
        },
      });

    // Background Color Transition
    const bgTimeline = gsap.timeline({
      scrollTrigger: {
        trigger: initiativesSection,
        start: "top top",
        end: () => `+=${initiativesTrack.scrollWidth}`,
        scrub: 1,
      },
    });

    bgColors.forEach((color, index) => {
      if (index === 0) return; // Skip first as it's the start color
      bgTimeline.to(initiativesSection, {
        backgroundColor: color,
        duration: 1.2,
        ease: "none",
      });
    });

    // Individual card focus/blur animations using a single unified timeline
    cards.forEach((card) => {
      const cardInner = card.querySelector(".bg-\\[\\#EEF1DB\\]");
      if (!cardInner) return;

      // We add a subtle horizontal "tuck" (x-parallax) to create the overlap look
      const isMobile = window.innerWidth < 768;
      const xOffset = isMobile ? 20 : 120;
      const yOffset = isMobile ? 15 : 40;

      const cardTl = gsap.timeline({
        scrollTrigger: {
          trigger: card,
          containerAnimation: horizontalTween,
          start: "left 98%",
          end: "right 2%",
          scrub: 1.2,
        },
      });

      cardTl
        // 1. Entry Phase: Focus, Scale up, and pull in from right overlap
        .fromTo(
          cardInner,
          { scale: 0.8, opacity: 0.5, filter: "blur(10px)", y: yOffset, x: xOffset },
          {
            scale: 1,
            opacity: 1,
            filter: "blur(0px)",
            y: 0,
            x: 0,
            ease: "none",
          },
          )
        // 2. Stay Phase: Keep focused while passing through center
        .to({}, { duration: 0.8 })
        // 3. Exit Phase: Blur, Scale down, and push into left overlap
        .to(cardInner, {
          scale: 0.8,
          opacity: 0.5,
          filter: "blur(10px)",
          y: -yOffset,
          x: -xOffset,
          ease: "none",
        });
      });

    // Header animation on enter
    const sectionHeader = initiativesSection.querySelector(".text-center");
    if (sectionHeader) {
      gsap.from(sectionHeader, {
        y: -50,
        opacity: 0,
        duration: 1,
        scrollTrigger: {
          trigger: initiativesSection,
          start: "top 80%",
        },
      });
    }

    // --- Mouse Drag to Scroll Bridge ---
    // Since this is a vertical scroll-driven horizontal section,
    // we bridge dragging to scroll position for smooth mouse interaction.
    let isDragging = false;
    let startX;
    let startScrollTop;
    const scrollScale =
    initiativesTrack.scrollWidth /
    (initiativesTrack.scrollWidth - window.innerWidth);

    initiativesSection.addEventListener("mousedown", (e) => {
      isDragging = true;
      initiativesSection.style.cursor = "grabbing";
      startX = e.pageX;
      startScrollTop = window.scrollY;
    });

    window.addEventListener("mouseup", () => {
      isDragging = false;
      initiativesSection.style.cursor = "default";
    });

    window.addEventListener("mousemove", (e) => {
      if (!isDragging) return;
      e.preventDefault();

      const x = e.pageX;
      const walk = (x - startX) * scrollScale;
      // We adjust the window scroll based on the horizontal drag
      window.scrollTo(0, startScrollTop - walk);
    });

    // Add visual indicator that it's draggable
    initiativesSection.style.cursor = "grab";
  }

  // Volunteer Orbit rotation and Selection logic
  class VolunteerOrbit {
    constructor() {
      this.track = document.getElementById("orbit-items-track");
      this.items = Array.from(document.querySelectorAll(".orbit-item"));
      if (!this.track || this.items.length === 0) return;

      this.infoCard = document.getElementById("volunteer-info-card");
      this.activeImg = document.getElementById("active-v-img");
      this.activeName = document.getElementById("active-v-name");
      this.activeRole = document.getElementById("active-v-role");

      this.rotation = 0;
      this.activeIndex = -1;
      this.total = this.items.length;

      this.init();
    }

    init() {
      // Rotation speed - higher value = slower
      const duration = 120; // seconds for full rotation

      this.tween = gsap.to(this, {
        rotation: 360,
        duration: duration,
        repeat: -1,
        ease: "none",
        onUpdate: () => this.update(),
      });

      // Allow clicking to select
      this.items.forEach((item, index) => {
        item.addEventListener("click", () => {
          this.updateActiveItem(index);
        });
      });

      // Initial selection
      this.updateActiveItem(0);
    }

    update() {
      // Rotate the track
      gsap.set(this.track, { rotation: this.rotation });

      // Counter-rotate items to keep faces upright
      this.items.forEach((item, i) => {
        const inner = item.querySelector(".volunteer-mini-card");
        if (inner) {
          gsap.set(inner, { rotation: -this.rotation });
        }

        // Logic to find who is at the "top" (270 degrees)
        // Angle = (Initial Angle + Current Rotation) % 360
        const initialAngle = (i / this.total) * 360;
        const currentAngle = (initialAngle + this.rotation) % 360;

        // Check if this item is near the top (270deg)
        // We use a small threshold and check who is closest if we want it to be precise
        // But checking every frame might be overkill, let's find the one closest to 270
      });

      this.findTopItem();
    }

    findTopItem() {
      let closestIndex = -1;
      let minDiff = 360;
      const topAngle = 270;

      this.items.forEach((item, i) => {
        const initialAngle = (i / this.total) * 360;
        const currentAngle = (initialAngle + this.rotation) % 360;

        // Shortest distance to 270 on a circle
        let diff = Math.abs(currentAngle - topAngle);
        if (diff > 180) diff = 360 - diff;

        if (diff < minDiff) {
          minDiff = diff;
          closestIndex = i;
        }
      });

      if (closestIndex !== this.activeIndex && closestIndex !== -1) {
        this.updateActiveItem(closestIndex);
      }
    }

    updateActiveItem(index) {
      if (index === this.activeIndex) return;

      this.activeIndex = index;
      const selectedItem = this.items[index];

      const name = selectedItem.getAttribute("data-name");
      const role = selectedItem.getAttribute("data-role");
      const img = selectedItem.getAttribute("data-img");

      // Visual feedback on orbit
      this.items.forEach((item) => {
        item.querySelector(".volunteer-mini-card").classList.remove("active");
      });
      selectedItem
      .querySelector(".volunteer-mini-card")
      .classList.add("active");

      // Update Card with Animation
      if (this.infoCard) {
        const tl = gsap.timeline();

        // Quick fade out content
        tl.to([this.activeImg, this.activeName, this.activeRole], {
          opacity: 0,
          y: 10,
          duration: 0.3,
          ease: "power2.in",
          onComplete: () => {
            // Update values
            this.activeImg.src = img;
            this.activeName.innerText = name;
            this.activeRole.innerText = role;
          },
        });

        // Fade in new content
        tl.to([this.activeImg, this.activeName, this.activeRole], {
          opacity: 1,
          y: 0,
          duration: 0.5,
          stagger: 0.1,
          ease: "power2.out",
        });

        // Subtle card pulse/glow
        gsap.fromTo(
          this.infoCard,
          { boxShadow: "0 25px 50px -12px rgba(236,125,45,0.1)" },
          {
            boxShadow: "0 25px 60px -12px rgba(236,125,45,0.3)",
            duration: 0.5,
            yoyo: true,
            repeat: 1,
          },
          );
      }
    }
  }

  // Initialize custom sliders
  new HeroArcCarousel();
  new ImpactSlider();
  new VolunteerOrbit();
  new TestimonialSlider();

  // Hero Section Parallax Effect
  const heroText = document.getElementById("hero-text-content");
  const heroCarousel = document.getElementById("hero-carousel-section");
  const heroWrapper = document.getElementById("hero-wrapper");

  if (heroText && heroCarousel) {
    window.addEventListener("scroll", () => {
      const scrollY = window.scrollY;

      // Calculate opacities and translates
      // Text fades out faster and moves up
      if (scrollY < 600) {
        heroText.style.transform = `translateY(${scrollY * 0.35}px)`;

        // Carousel moves up but slightly slower
        heroCarousel.style.transform = `translateY(${scrollY * 0.15}px)`;
      }
    });
  }
  // GSAP Stacked Scrolling Cards for Impact Section
  if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
    gsap.registerPlugin(ScrollTrigger);

    // Global AOS Replacement using GSAP
    const aosElements = document.querySelectorAll("[data-aos]");
    aosElements.forEach((el) => {
      const animation = el.getAttribute("data-aos");
      const delay = parseFloat(el.getAttribute("data-aos-delay")) / 1000 || 0;
      const duration =
      parseFloat(el.getAttribute("data-aos-duration")) / 1000 || 0.8;
      const offset = el.getAttribute("data-aos-offset") || "85%";

      let fromProps = { opacity: 0 };
      let toProps = {
        opacity: 1,
        duration: duration,
        delay: delay,
        ease: "power3.out",
        scrollTrigger: {
          trigger: el,
          start: `top ${offset}`,
          toggleActions: "play none none none",
        },
      };

      if (animation === "fade-up") {
        fromProps.y = 50;
        toProps.y = 0;
      } else if (animation === "fade-down") {
        fromProps.y = -50;
        toProps.y = 0;
      } else if (animation === "fade-left") {
        fromProps.x = 50;
        toProps.x = 0;
      } else if (animation === "fade-right") {
        fromProps.x = -50;
        toProps.x = 0;
      } else if (animation === "zoom-in") {
        fromProps.scale = 0.8;
        toProps.scale = 1;
      } else if (animation === "zoom-out") {
        fromProps.scale = 1.2;
        toProps.scale = 1;
      }

      gsap.fromTo(el, fromProps, toProps);
    });

    // Whole Page entrance animation
    const heroContent = document.querySelector("#hero-text-content");
    if (heroContent) {
      gsap.fromTo(
        heroContent.children,
        { y: 30, opacity: 0 },
        {
          y: 0,
          opacity: 1,
          stagger: 0.15,
          duration: 1.2,
          ease: "power4.out",
          delay: 0.2,
        },
        );
    }

    const impactCards = document.querySelectorAll(".gsap-impact-card");
    const impactContainer = document.getElementById("impact-pin-container");

    if (impactCards.length > 0 && impactContainer) {
      // Force refresh on load to ensure accurate start positions
      window.addEventListener("load", () => ScrollTrigger.refresh());

      impactCards.forEach((card, index) => {
        // Cascade effect: each subsequent card pins slightly lower down the screen
        const isMobile = window.innerWidth < 768;
        let topOffset = isMobile ? (10 + index * 5) : (18 + index * 6);

        // Target the inner visual container for the entry animation
        // This prevents transform conflicts when ScrollTrigger tries to pin the outer container
        const innerCard = card.firstElementChild;

        // Add a slight slide up/fade animation to the inner content
        if (innerCard) {
          gsap.fromTo(
            innerCard,
            { opacity: 0, y: 100 },
            {
              opacity: 1,
              y: 0,
              scrollTrigger: {
                trigger: card,
                start: "top 90%",
                end: "top 60%",
                scrub: 1,
                ease: "power2.out",
              },
            },
            );
        }

        // The locking/pinning trigger strictly on the outer container
        ScrollTrigger.create({
          trigger: card,
          start: `top ${topOffset}%`,
          endTrigger: impactContainer,
          end: "bottom bottom",
          pin: true,
          pinSpacing: false,
        });
      });
    }

    // Refresh ScrollTrigger on all images loaded
    window.addEventListener("load", () => {
      ScrollTrigger.refresh();
    });
  }

  // Atmospheric Wind Gusts for Hero Decorations
  const windElements = document.querySelectorAll(
    ".animate-wind-sway, .animate-float-delayed",
    );
  if (windElements.length > 0 && typeof gsap !== "undefined") {
    windElements.forEach((el, i) => {
      // Subtle organic perturbations to break the CSS loop monotonicity
      gsap.to(el, {
        x: "+=12",
        rotation: "+=1",
        duration: 5 + Math.random() * 5,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut",
        delay: Math.random() * 2,
      });

      // Occasional "stronger" gust
      const gust = () => {
        gsap.to(el, {
          x: "+=20",
          rotation: "+=2",
          duration: 1.5,
          ease: "power2.out",
          onComplete: () => {
            gsap.to(el, {
              x: "-=20",
              rotation: "-=2",
              duration: 2.5,
              ease: "sine.inOut",
            });
          },
        });
        setTimeout(gust, 10000 + Math.random() * 15000);
      };
      setTimeout(gust, 5000 + Math.random() * 10000);
    });
  }

  console.log("Deshraag GSAP Premium Animations Initialized");
});




// Event detail pages js


// document.addEventListener("DOMContentLoaded", () => {

//     const cards = document.querySelectorAll(
//         ".highlight-card, .event-grid article"
//     );

//     cards.forEach(card => {

//         card.addEventListener("mouseenter", () => {
//             card.style.transform = "translateY(-8px)";
//         });

//         card.addEventListener("mouseleave", () => {
//             card.style.transform = "translateY(0)";
//         });

//     });

// });


// 3

//  Event detail gallery popup 
document.addEventListener("DOMContentLoaded", () => {

  const items = document.querySelectorAll(".gallery-item");
  const popup = document.querySelector(".popup");
  const popupImg = document.querySelector(".popup-img");
  const popupVideo = document.querySelector(".popup-video");

  const closeBtn = document.querySelector(".close");
  const nextBtn = document.querySelector(".next");
  const prevBtn = document.querySelector(".prev");

  let current = 0;

  function openItem(index) {

    if (!items.length) return;

    current = index;

    popup.classList.add("active");

    popupImg.style.display = "none";
    popupVideo.style.display = "none";

    const img = items[index].querySelector("img");
    const video = items[index].querySelector("video");

    if (img) {
      popupImg.src = img.src;
      popupImg.style.display = "block";
    }

    if (video) {

      const popupSource = popupVideo.querySelector("source");
      const videoSource = video.querySelector("source");

      if (popupSource && videoSource) {
        popupSource.src = videoSource.src;
        popupVideo.load();
      }

      popupVideo.style.display = "block";
    }
  }

  items.forEach((item, index) => {
    item.addEventListener("click", () => {
      openItem(index);
    });
  });

  if (closeBtn) {
    closeBtn.addEventListener("click", () => {
      popup.classList.remove("active");

      popupVideo.pause();
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {

      current++;

      if (current >= items.length) {
        current = 0;
      }

      openItem(current);

    });
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", () => {

      current--;

      if (current < 0) {
        current = items.length - 1;
      }

      openItem(current);

    });
  }

});


// ============= home page and donation listing current program section strat

$('.cpi_grid').slick({
  dots: false,
  arrows: false,
  infinite: true,
  speed: 300,
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000
});


// Donation listing page  strat

$('.other_programs_grid').slick({
 lazyLoad: 'ondemand',
 dots: false,
 autoplaySpeed: 2000,
 autoplay: true,
 infinite: true,
 arrows: false,
 speed: 500,
 slidesToShow: 4,
 slidesToScroll: 1,
 responsive: [
 {
  breakpoint: 1200,
  settings: {
    slidesToShow: 2,
    slidesToScroll: 1
  }
},
{
  breakpoint: 768,
  settings: {
    slidesToShow: 1,
    slidesToScroll: 1
  }
},
{
  breakpoint: 640,
  settings: {
    slidesToShow: 1,
    slidesToScroll: 1
  }
}
]
});


// Donation listing page  End

// ============= home page and donation listing current program section End

//   donation page progress bar start

// document.addEventListener("DOMContentLoaded", () => {

//   const progressBar = document.getElementById("progress-bar");
//   const percentageCount = document.getElementById("percentage-count");

//     // Change as needed
//     const targetPercentage = 60;

//     // Animate Progress Bar
//     setTimeout(() => {
//       progressBar.style.width = targetPercentage + "%";
//     }, 300);

//     // Animate Percentage Counter
//     let current = 0;

//     const counter = setInterval(() => {

//       if (current >= targetPercentage) {
//         clearInterval(counter);
//         return;
//       }

//       current++;
//       percentageCount.textContent = current;

//     }, 30);

//   });


document.addEventListener("DOMContentLoaded", () => {

  const progressBar = document.getElementById("progress-bar");
  const percentageCount = document.getElementById("percentage-count");

    // Agar page me ye elements nahi hain to code yahin stop ho jayega
    if (!progressBar || !percentageCount) return;

    const targetPercentage = 60;

    setTimeout(() => {
      progressBar.style.width = targetPercentage + "%";
    }, 300);

    let current = 0;

    const counter = setInterval(() => {

      if (current >= targetPercentage) {
        clearInterval(counter);
        return;
      }

      current++;
      percentageCount.textContent = current + "%";

    }, 30);

  });


//   donation page progress bar End


//  Home hero Slider Start

$('.home_slider_wrapper').slick({
  dots: false,
  arrows: false,
  infinite: true,
  speed: 2500,
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 1000,
  adaptiveHeight: true,
  pauseOnHover: true
});

//  Home hero Slider End

$('.events-grid').slick({
  dots: false,
  arrows: false,
  infinite: true,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000,
  responsive: [
  {
    breakpoint: 1200,
    settings: {
      slidesToShow: 2,
      slidesToScroll: 1
    }
  },
  {
    breakpoint: 768,
    settings: {
      slidesToShow: 1,
      slidesToScroll: 1
    }
  },
  {
    breakpoint: 640,
    settings: {
      slidesToShow: 1,
      slidesToScroll: 1
    }
  }
  ]
});

//  Home page complete projects Slider Start

$('.comp_pro_grid').slick({
  dots: false,
  arrows: false,
  infinite: true,
  speed: 300,
  slidesToShow: 2,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 3000,
  responsive: [
  {
    breakpoint: 1200,
    settings: {
      slidesToShow: 2,
      slidesToScroll: 1
    }
  },
  {
    breakpoint: 980,
    settings: {
      slidesToShow: 1,
      slidesToScroll: 1
    }
  },
  {
    breakpoint: 640,
    settings: {
      slidesToShow: 1,
      slidesToScroll: 1
    }
  }
  ]
});

//  Home page complete projects Slider End

$('.pdp_img_grid').slick({
  dots: false,
  arrows: false,
  infinite: true,
  speed: 500,
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 3000
});



// =================== ( donation page counter ) ==================>


const counters = document.querySelectorAll('.d_fund_stat_val');

const animateCounter = (el) => {
  const target = +el.getAttribute('data-target');
  let count = 0;

    const speed = Math.max(20, target / 100); // smooth speed control

    const update = () => {
      count += Math.ceil(target / 100);

      if (count >= target) {
        el.textContent = target.toLocaleString();
      } else {
        el.textContent = count.toLocaleString();
        requestAnimationFrame(update);
      }
    };

    update();
  };

// Scroll trigger
const observer = new IntersectionObserver((entries, observer) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const el = entry.target;
      animateCounter(el);
            observer.unobserve(el); // run only once
          }
        });
}, {
  threshold: 0.5
});

counters.forEach(counter => {
  observer.observe(counter);
});



// ============================>


// Donation listing page  strat

$('.completed_campaigns').slick({
 lazyLoad: 'ondemand',
 dots: false,
 autoplaySpeed: 2000,
 autoplay: true,
 infinite: true,
 arrows: false,
 speed: 500,
 slidesToShow: 3,
 slidesToScroll: 1,
 responsive: [
 {
  breakpoint: 1200,
  settings: {
    slidesToShow: 2,
    slidesToScroll: 1
  }
},
{
  breakpoint: 768,
  settings: {
    slidesToShow: 1,
    slidesToScroll: 1
  }
},
{
  breakpoint: 640,
  settings: {
    slidesToShow: 1,
    slidesToScroll: 1
  }
}
]
});


// ============= Donation detail page tab Start

function switchTab(tabId) {
  document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));

  document.getElementById(tabId).classList.add('active');
  event.target.classList.add('active');
}

// ============= Donation detail page tab End

// ============= Donation detail page main image statrt


$('.mib_inner').slick({
 lazyLoad: 'ondemand',
 dots: false,
 autoplaySpeed: 2000,
 autoplay: true,
 infinite: true,
 arrows: false,
 speed: 500,
 slidesToShow: 1,
 slidesToScroll: 1
});

// ============= Donation detail page main image End


// Project detail page start

// <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox/fancybox.umd.js"></script>

Fancybox.bind("[data-fancybox='gallery']", {
  animated: true,
  dragToClose: true,
  Toolbar: {
    display: [
    "zoom",
    "slideshow",
    "fullscreen",
    "thumbs",
    "close"
    ]
  }
});

// Project detail page End


//   privacy policy start

// const privacyPolicySections =
// document.querySelectorAll('.privacy-policy-section');

// const privacyPolicyLinks =
// document.querySelectorAll('.privacy-policy-nav-link');

// window.addEventListener('scroll', () => {

//   let currentSection = '';

//   privacyPolicySections.forEach(section => {

//     const sectionTop = section.offsetTop - 200;

//     if (window.scrollY >= sectionTop) {
//       currentSection = section.getAttribute('id');
//     }
//   });

//   privacyPolicyLinks.forEach(link => {

//     link.classList.remove('active');

//     if (
//       link.getAttribute('href') ===
//       `#${currentSection}`
//       ) {
//       link.classList.add('active');
//   }
// });
// });


//   privacy policy start


// const sections = document.querySelectorAll(
//   '.privacy-policy-section'
//   );

// const navLinks = document.querySelectorAll(
//   '.privacy-policy-nav-link'
//   );

// function setActiveLink() {

//   let currentSection = sections[0].id;

//   sections.forEach((section) => {

//     const sectionTop =
//     section.offsetTop - 200;

//     if (window.scrollY >= sectionTop) {
//       currentSection = section.id;
//     }
//   });

//   navLinks.forEach((link) => {
//     link.classList.remove('active');

//     if (
//       link.getAttribute('href') ===
//       `#${currentSection}`
//       ) {
//       link.classList.add('active');
//   }
// });
// }

// // Initial active state
// setActiveLink();

// // Scroll event
// window.addEventListener('scroll', setActiveLink);

const sections = document.querySelectorAll(".privacy-policy-section");
const navLinks = document.querySelectorAll(".privacy-policy-nav-link");

if (sections.length && navLinks.length) {

  function setActiveLink() {

    let currentSection = sections[0].id;

    sections.forEach(section => {

      const sectionTop = section.offsetTop - 200;

      if (window.scrollY >= sectionTop) {
        currentSection = section.id;
      }

    });

    navLinks.forEach(link => {

      link.classList.toggle(
        "active",
        link.getAttribute("href") === `#${currentSection}`
        );

    });

  }

  setActiveLink();

  window.addEventListener("scroll", setActiveLink);

}

//   privacy policy End


//   privacy policy content changes js Start


// document.querySelectorAll('.privacy-policy-nav-link').forEach(link => {
//     const targetId = link.getAttribute('href');
//     const section = document.querySelector(targetId);

//     if (section) {
//         const heading = section.querySelector('.privacy-policy-title');

//         if (heading) {
//             heading.textContent = link.textContent.trim();
//         }
//     }
// });


document.querySelectorAll('.privacy-policy-nav-link').forEach(link => {
  const targetId = link.getAttribute('href');
  const section = document.querySelector(targetId);

  if (section) {
    const title = section.querySelector('.privacy-policy-title');

    if (title) {
      link.textContent = title.textContent.trim();
    }
  }
});


//   privacy policy content changes js End

// Home page Event Slider Start

$('.testimonial_slide_grid').slick({
 lazyLoad: 'ondemand',
 dots: false,
 autoplaySpeed: 2000,
 autoplay: true,
 infinite: true,
 arrows: false,
 speed: 500,
 slidesToShow: 2,
 slidesToScroll: 1,
 responsive: [
 {
  breakpoint: 1200,
  settings: {
    slidesToShow: 2,
    slidesToScroll: 1
  }
},
{
  breakpoint: 769,
  settings: {
    slidesToShow: 1,
    slidesToScroll: 1
  }
},
{
  breakpoint: 640,
  settings: {
    slidesToShow: 1,
    slidesToScroll: 1
  }
}
]
});

// Home page Event Slider End


// ===========  Donation Payment  js code start 



const amtButtons = document.querySelectorAll('.amt-btn');
    const customAmountInput = document.getElementById('customAmount');
    const summaryAmount = document.getElementById('summaryAmount');
    const submitBtn = document.getElementById('submitBtn');

    const fullNameInput = document.getElementById('fullName');
    const phoneInput = document.getElementById('phoneNumber');
    const emailInput = document.getElementById('emailAddress');
    const panInput = document.getElementById('panNumber');

    const upiInput = document.getElementById('upiId');
    const cardNumberInput = document.getElementById('cardNumber');
    const cardExpiryInput = document.getElementById('cardExpiry');
    const cardCvvInput = document.getElementById('cardCvv');
    const utrInput = document.getElementById('utrNumber');

    const methodTabs = document.querySelectorAll('.method-tab');
    const methodPanels = document.querySelectorAll('.method-panel');
    const summaryMethod = document.getElementById('summaryMethod');

    const form = document.getElementById('donationForm');
    const confirmationBox = document.getElementById('confirmationBox');

    let selectedMethod = 'upi';
    let selectedMethodLabel = 'UPI / QR';

    function formatINR(num) {
        const safeNum = Number(num) > 0 ? Math.round(Number(num)) : 0;
        return '₹' + safeNum.toLocaleString('en-IN');
    }

    function syncAmountUI(val) {
        const formatted = formatINR(val);
        summaryAmount.textContent = formatted;
        submitBtn.textContent = 'Donate ' + formatted + ' Now';
    }

    // Preset Amount Click
    amtButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            amtButtons.forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            customAmountInput.value = btn.dataset.amount;
            customAmountInput.setCustomValidity('');
            syncAmountUI(btn.dataset.amount);
        });
    });

    // Custom Amount Live Sync
    customAmountInput.addEventListener('input', () => {
        const currentVal = customAmountInput.value;
        amtButtons.forEach((btn) => {
            btn.classList.toggle('is-active', btn.dataset.amount === currentVal);
        });
        customAmountInput.setCustomValidity('');
        syncAmountUI(currentVal);
    });

    // Mobile Number: Sirf digits (0-9), max 10 digits
    phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        this.setCustomValidity('');
    });

    // PAN Number uppercase & valid characters
    panInput.addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 10);
        this.setCustomValidity('');
    });

    // Card Number: Sirf digits + space every 4 digits
    cardNumberInput.addEventListener('input', function () {
        const digits = this.value.replace(/\D/g, '').slice(0, 16);
        this.value = digits.replace(/(.{4})/g, '$1 ').trim();
        this.setCustomValidity('');
    });

    // Expiry: MM/YY auto-format
    cardExpiryInput.addEventListener('input', function () {
        const digits = this.value.replace(/\D/g, '').slice(0, 4);
        this.value = digits.length >= 3 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;
        this.setCustomValidity('');
    });

    // CVV: Sirf 3-4 digits
    cardCvvInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 4);
        this.setCustomValidity('');
    });

    // Clear validity on input
    [fullNameInput, emailInput, upiInput, utrInput].forEach((el) => {
        el.addEventListener('input', () => el.setCustomValidity(''));
    });

    // Payment Method Tab Switch
    methodTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            selectedMethod = tab.dataset.method;
            selectedMethodLabel = tab.textContent.trim();
            summaryMethod.textContent = selectedMethodLabel;

            methodTabs.forEach((t) => t.classList.remove('is-active'));
            tab.classList.add('is-active');

            methodPanels.forEach((panel) => {
                const isMatch = panel.id === 'panel-' + selectedMethod;
                panel.classList.toggle('is-visible', isMatch);
                if (isMatch) {
                    panel.removeAttribute('hidden');
                } else {
                    panel.setAttribute('hidden', '');
                }
            });
        });
    });

    function validatePaymentMethod() {
        if (selectedMethod === 'upi') {
            const upiVal = upiInput.value.trim();
            const upiRegex = /^[a-zA-Z0-9.\-_]{2,}@[a-zA-Z]{2,}$/;
            if (!upiRegex.test(upiVal)) {
                upiInput.setCustomValidity('Please enter a valid UPI ID (e.g. name@okaxis)');
                upiInput.reportValidity();
                return false;
            }
        }

        if (selectedMethod === 'card') {
            const rawCard = cardNumberInput.value.replace(/\s+/g, '');
            if (rawCard.length < 13 || rawCard.length > 16) {
                cardNumberInput.setCustomValidity('Please enter a valid 13 to 16-digit card number');
                cardNumberInput.reportValidity();
                return false;
            }

            const expMatch = cardExpiryInput.value.match(/^(0[1-9]|1[0-2])\/(\d{2})$/);
            if (!expMatch) {
                cardExpiryInput.setCustomValidity('Please enter valid expiry in MM/YY format');
                cardExpiryInput.reportValidity();
                return false;
            }

            const expMonth = parseInt(expMatch[1], 10);
            const expYear = 2000 + parseInt(expMatch[2], 10);
            const now = new Date();
            if (expYear < now.getFullYear() || (expYear === now.getFullYear() && expMonth < now.getMonth() + 1)) {
                cardExpiryInput.setCustomValidity('This card has already expired');
                cardExpiryInput.reportValidity();
                return false;
            }

            if (cardCvvInput.value.length < 3) {
                cardCvvInput.setCustomValidity('Please enter a valid 3 or 4-digit CVV');
                cardCvvInput.reportValidity();
                return false;
            }
        }

        if (selectedMethod === 'bank') {
            if (utrInput.value.trim().length < 6) {
                utrInput.setCustomValidity('Please enter a valid Transaction / UTR Reference Number');
                utrInput.reportValidity();
                return false;
            }
        }

        return true;
    }

    // Form Submit Validation
    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const amountNum = Number(customAmountInput.value);
        if (!amountNum || amountNum < 100) {
            customAmountInput.setCustomValidity('Please enter a donation amount of at least ₹100');
            customAmountInput.reportValidity();
            return;
        }

        if (fullNameInput.value.trim().length < 2) {
            fullNameInput.setCustomValidity('Please enter your full name');
            fullNameInput.reportValidity();
            return;
        }

        if (!/^[6-9]\d{9}$/.test(phoneInput.value)) {
            phoneInput.setCustomValidity('Please enter a valid 10-digit mobile number');
            phoneInput.reportValidity();
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
            emailInput.setCustomValidity('Please enter a valid email address');
            emailInput.reportValidity();
            return;
        }

        const panVal = panInput.value.trim();
        if (panVal && !/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(panVal)) {
            panInput.setCustomValidity('Please enter a valid 10-character PAN (e.g. ABCDE1234F)');
            panInput.reportValidity();
            return;
        }

        if (!validatePaymentMethod()) {
            return;
        }

        const isAnon = document.getElementById('anonymousCheck').checked;
        const donorLabel = isAnon ? 'Anonymous Supporter' : fullNameInput.value.trim();
        const amountText = formatINR(amountNum);

        confirmationBox.removeAttribute('hidden');
        confirmationBox.innerHTML =
            '<strong>Thank you, ' +
            donorLabel +
            '!</strong> Your donation of <strong>' +
            amountText +
            '</strong> via <strong>' +
            selectedMethodLabel +
            '</strong> has passed validation and is ready to proceed.';
    });

    // ===========  Donation Payment  js code End 