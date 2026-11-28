

<!-- nav -->

<!-- navbar -->
<header class="header">
    <div class="logo_section">
        <div class="header_container">
            <div class="logo_inside">
                <a href="index.php">
                    <img src="assets/images/logo/Deshraag Logo-01.webp" alt="logo" />
                </a>
            </div>
        </div>
    </div>
    <button class="menu-toggle" id="menuToggle">☰</button>
</header>

<div class="overlay" id="overlay"></div>

<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3> <img src="assets/images/logo/Deshraag Logo-01.webp" alt="logo" class="menu_onner_logo" /></h3>
        <button class="close-btn" id="closeBtn">✕</button>
    </div>

    <ul class="menu">
        <li>
            <a href="index.php">Home</a>
        </li>

        <li>
            <a href="about.php">About Us</a>
        </li>

        <li>
            <a href="area.php"> Areas of Intervention</a>
        </li>

        <li>
            <a href="programs.php"> programs</a>
        </li>

          <li>
            <a href="events.php"> Events</a>
        </li>
        
         <li>
            <a href="projects.php">Projects</a>
        </li> 

        <li>
            <a href="programs.php"> Success Stories</a>
        </li>
        <li>
            <a href="career.php">career</a>
        </li>
        <li>
            <a href="blogs.php">Read Our Blog</a>
        </li>

        <li>
            <a href="gallery.php">Media</a>
        </li>

        <li>
            <a href="contact.php">Get in Touch</a>
        </li>

        <li>
            <a href="support_us.php"> support us</a>
        </li>

         <li>
            <a href="donation-listing.php">donation</a>
        </li> 

        

        <!-- <li>
            <a href="constitution.php">Constitution</a>
        </li>
       

      <li>
            <a href="volunteers.php"> Join as Volunteer</a>
        </li> -->



      <!-- <li class="has-submenu">
            <button class="menu-btn">Resources<span>+</span></button>
            <ul class="submenu">
                <li><a href="gallery.php">Photo Gallery</a></li>
                <li><a href="#">Video Archive</a></li>
                    <li><a href="activities.php">Activities</a></li>
                    <li><a href="contact.php">Get in Touch</a></li>
                </ul>
            </li> -->

     <!--    <li class="has-submenu">
            <button class="menu-btn">About Us <span>+</span></button>
            <ul class="submenu">
                <li>
                    <a href="#">Our Story</a>
                </li>

                <li>
                    <a href="#">Mission</a>
                </li>

                <li class="has-submenu">
                    <button class="menu-btn">
                        Team
                        <span>+</span>
                    </button>

                    <ul class="submenu">
                        <li>
                            <a href="#">Management</a>
                        </li>

                        <li>
                            <a href="#">Faculty</a>
                        </li>

                        <li class="has-submenu">
                            <button class="menu-btn">
                                Departments
                                <span>+</span>
                            </button>

                            <ul class="submenu">
                                <li><a href="#">Yoga</a></li>
                                <li><a href="#">Meditation</a></li>

                                <li class="has-submenu">
                                    <button class="menu-btn">
                                        Advanced
                                        <span>+</span>
                                    </button>

                                    <ul class="submenu">
                                        <li><a href="#">Breathwork</a></li>
                                        <li><a href="#">Pranayama</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>
        </li> -->
    </ul>
</nav>

<style>
    .logo_inside a {
        position: relative;
        z-index: 9;
        padding: 25px 25px 35px 25px;
        display: flex;
        align-items: center;
        justify-content: space-evenly;
        border-radius: 0 0 95px 95px;
        overflow: hidden;
        border: 5px solid #ec7d2d14;
        border-top: 0;
    }
    .logo_inside a::before {
        content: "";
        position: absolute;
        background: #fff;
        width: 100%;
        height: 100%;
        bottom: 0;
        z-index: -1;
    }
    .logo_section {
        padding: 0 0 0 0;
    }

    .logo_inside img {
        max-width: 120px;
    }

    .logo_inside {
        justify-content: center;
        display: flex;
        align-items: center;
        width: 100%;
    }

    /*Nav*/

    .header {
        padding: 0 16px;
        display: flex;
        justify-content: center;
        align-items: center;
        /*background-color: #f3f1eb;*/
        position: fixed;
        z-index: 99;
        top: 0;
        width: 100%;
    }


    .menu-toggle {
        width: 60px;
        height: 60px;
        border: none;
        cursor: pointer;
        border-radius: 8px;
        font-size: 36px;
        background: #ec7d2d;
        color: #fff;
        position: absolute;
        top: 20px;
        right: 20px;  
    }

    .menu-toggle:hover{
        background: #ea580c;
        border-radius: 45px;
    }


    .overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        visibility: hidden;
        transition: 0.3s;
        z-index: 999;
    }

    .overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .sidebar {
        position: fixed;
        top: 0;
        right: -380px;
        width: 380px;
        max-width: 90%;
        height: 100vh;
        background: #fff;
        overflow-y: auto;
        transition: 0.35s ease;
        z-index: 1000;
        box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
    }

    .sidebar.active {
        right: 0;
    }

    .sidebar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        border-bottom: 1px solid #eee;
    }

    .close-btn {
      width: 40px;
      height: 40px;
      border: none;
      cursor: pointer;
      border-radius: 50%;
      font-size: 28px;
      font-weight: 700;
  }

  .close-btn:hover{
    transform:rotate(180deg);
    color: #ec7d2d;
}

.menu a:hover, .menu-btn:hover{
    color: #ec7d2d;
}
.menu,
.submenu {
    list-style: none;
}

.menu li {
    border-bottom: 1px solid #f1f1f1;
}

.menu a, .menu-btn {
    width: 100%;
    padding: 16px 20px;
    border: none;
    background: none;
    cursor: pointer;
    text-decoration: none;
    color: #222;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 16px;
    font-weight: 700;
    text-transform: capitalize;
}

.submenu {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.35s ease;
    background: #fafafa;
}

/* Level 1 */
.submenu > li > a,
.submenu > li > .menu-btn {
    padding-left: 40px;
}

/* Level 2 */
/*.submenu .submenu > li > a,
.submenu .submenu > li > .menu-btn {
    padding-left: 60px;
    }*/

    /* Level 3 */
/*.submenu .submenu .submenu > li > a,
.submenu .submenu .submenu > li > .menu-btn {
    padding-left: 80px;
    }*/

    /* Level 4 */
/*.submenu .submenu .submenu .submenu > li > a,
.submenu .submenu .submenu .submenu > li > .menu-btn {
    padding-left: 100px;
    }*/

    /*EXTRA*/


    .sidebar-header .menu_onner_logo {
        width: 100px;
    }

    .header.sticky{
        background-color: #f3f1eb;
        padding-bottom: 5px;
        box-shadow: 0 2px 12px 1px #4444443d;
    }

    .header.sticky .logo_inside a{
        padding: 15px 15px 25px 15px;
    }

    .header.sticky .logo_inside img{
        max-width: 70px;
    }

    .header.sticky .menu-toggle{
        width: 50px;
        height: 50px;
        font-size: 30px;
        border-radius: 45px;
        top: 30px;
    }


    @media only screen and (max-width: 1024px){
        .logo_inside a{padding: 15px 15px 25px 15px;}
        .logo_inside img {max-width: 80px;}
        .menu-toggle{width: 50px;height: 50px;font-size: 30px;top: 30px;}    
    }


    @media only screen and (max-width: 576px){
        .header{justify-content: flex-start;background-color: #f3f1eb;}
        .logo_inside a{overflow: inherit;border: none;padding: 10px 0;}

        .logo_inside a::before{background-color: transparent;}
        .menu-toggle{top: 50%;transform: translateY(-50%);width: 42px;height: 42px;font-size: 25px;}


        .header.sticky .menu-toggle{top: 50%;transform: translateY(-50%);width: 40px;height: 40px;font-size: 20px;}
        .header.sticky .logo_inside a{padding: 10px 0;}    

        .menu a, .menu-btn{font-size: 14px;padding: 10px 20px;font-weight: 600;}

        .close-btn{font-size: 20px;}
        .sidebar-header .menu_onner_logo {width: 70px;}

    }



</style>

<script>
  const menuToggle = document.getElementById("menuToggle");
  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("overlay");
  const closeBtn = document.getElementById("closeBtn");

  /* Sidebar Open */
  menuToggle.addEventListener("click", () => {
    sidebar.classList.add("active");
    overlay.classList.add("active");
});

  /* Sidebar Close */
  function closeSidebar() {
    sidebar.classList.remove("active");
    overlay.classList.remove("active");

            // Sidebar close hone par saare menus reset kar dein
            document.querySelectorAll(".menu .has-submenu").forEach(item => {
                closeMenu(item);
            });
        }

        closeBtn.addEventListener("click", closeSidebar);
        overlay.addEventListener("click", closeSidebar);

        /* Recursive Parent Height Adjuster (Deep Level Fix) */
        function updateParentHeights(element) {
            let current = element;
            while (current && current !== sidebar) {
                if (current.classList.contains("submenu")) {
                    // Temporarily disable transition & clear max-height to get true scrollHeight of deep children
                    const oldTransition = current.style.transition;
                    current.style.transition = 'none';
                    current.style.maxHeight = 'none';
                    
                    const trueHeight = current.scrollHeight;
                    
                    // Force a synchronous reflow to ensure calculations are solid
                    current.offsetHeight;
                    
                    // Restore transitions and apply correct calculated pixel height
                    current.style.transition = oldTransition;
                    current.style.maxHeight = trueHeight + "px";
                }
                current = current.parentElement;
            }
        }

        /* Accordion Menu Toggle */
        document.querySelectorAll(".menu-btn").forEach((button) => {
            button.addEventListener("click", function (e) {
                e.preventDefault();
                const parentLi = this.parentElement;
                const submenu = this.nextElementSibling;
                const icon = this.querySelector("span");

                const siblings = parentLi.parentElement.children;

                // Apne hi level ke doosre open siblings ko band karein
                [...siblings].forEach((item) => {
                    if (item !== parentLi && item.classList.contains("has-submenu")) {
                        closeMenu(item);
                    }
                });

                if (parentLi.classList.contains("active")) {
                    closeMenu(parentLi);
                } else {
                    parentLi.classList.add("active");
                    submenu.style.maxHeight = submenu.scrollHeight + "px";
                    if (icon) icon.textContent = "−";
                    
                    // Bubble up height recalculation
                    updateParentHeights(submenu);
                }
            });
        });

        /* Recursive Collapse Handler */
        function closeMenu(menuItem) {
            menuItem.classList.remove("active");

            const submenu = menuItem.querySelector(":scope > .submenu");
            const icon = menuItem.querySelector(":scope > .menu-btn span");

            if (submenu) {
                submenu.style.maxHeight = null;
            }

            if (icon) {
                icon.textContent = "+";
            }

            // Iske andar ke saare nested child submenus ko bhi reset karein
            menuItem.querySelectorAll(".has-submenu").forEach((child) => {
                child.classList.remove("active");

                const childSub = child.querySelector(".submenu");
                const childIcon = child.querySelector(".menu-btn span");

                if (childSub) {
                    childSub.style.maxHeight = null;
                }

                if (childIcon) {
                    childIcon.textContent = "+";
                }
            });

            // Height shrinkage trigger to top parents
            if (submenu) {
                updateParentHeights(submenu.parentElement);
            }
        }

        // ===================  sticky


        window.addEventListener("scroll", function () {

            const header = document.querySelector("header");

            if (window.scrollY > 50) {
                header.classList.add("sticky");
            } else {
                header.classList.remove("sticky");
            }

        });



    </script>
