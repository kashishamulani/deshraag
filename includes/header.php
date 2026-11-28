<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Default values set karein agar variable define nahi hai -->
    <?php
    $page_title = isset($title) ? $title : ' NGO in India for Education & Rural Development | Deshraag';
    $page_desc  = isset($description) ? $description : 'Deshraag is an NGO in India dedicated to education, women empowerment, rural development, digital literacy, and nature conservation. Join us to create lasting social impact.';
    $page_keys  = isset($keywords) ? $keywords : 'NGO in India, Deshraag Foundation, Education NGO India, Rural Development NGO, Women Empowerment NGO, Digital Literacy NGO, Nature Conservation NGO, Community Development, Volunteer NGO, Donate to NGO India ';
    ?>

    <!-- Ab yahan variables ki jagah upar banaye gaye dynamic variables use karein -->
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $page_desc; ?>">
    <meta name="keywords" content="<?php echo $page_keys; ?>">


    <!-- canonical tag -->
    <link rel="canonical" href="https://deshraag.in/" />

    <link rel="icon" type="image/png" href="assets/images/logo/favicon.png">
    <!-- Tailwind Play Local -->
    <script src="assets/js/tailwind.js"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&family=Instrument+Serif:ital@0;1&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#ec7d2d', // Orange from logo
                        secondary: '#f6d5c0', // Lighter orange/peach for accents
                        cream: '#FCF9F1', // Premium cream background
                        dark: '#0f172a', // Dark Slate 900
                        light: '#f8fafc', // Slate 50
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                        serif: ['Instrument Serif', 'serif'],
                        signature: ['Dancing Script', 'cursive'],
                    },
                }
            }
        }
    </script>

    <!-- Schema.org -->

    <script type="application/ld+json">
        {
          "@context": "https://schema.org/",
          "@type": "WebSite",
          "name": "Deshraag",
          "url": "https://deshraag.in/",
          "potentialAction": {
          "@type": "SearchAction",
          "target": "https://deshraag.in/about.php{search_term_string}",
          "query-input": "required name=search_term_string"
      }
  }
</script>



<link rel="stylesheet" href="assets/css/comman.css">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/responsive.css">

<!-- Swiper JS & CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!--  -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox/fancybox.css"/>

<!-- Slick SLider CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.css" />

</head>

<body class="bg-gray-50 font-sans">

    <?php include 'loader.php'; ?>