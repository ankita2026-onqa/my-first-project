<?php
/**
 * The header.
 *
 * This is the template that displays all of the <head> section and everything up until main.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dr. Ketan Chandra Nathani | Hematologist &amp; BMT Physician in Patna</title>
  <?php wp_head();?>
  <meta name="description" content="Dr. Ketan Chandra Nathani – trusted hematologist in Patna, Hemato-Oncologist & BMT Physician. Treatment for low Hb, low WBC, low platelets, bleeding disorders & leukemia.">
  <!-- <link rel="icon" href="img/logo.png"> -->
   <link rel="icon" href="<?php echo esc_url(
    get_stylesheet_directory_uri() . '/drketan-assets/img/logo.png'
); ?>">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!-- Slick Slider -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

  <!-- <link rel="stylesheet" href="css/style.css"> -->
<link rel="stylesheet" href="<?php echo esc_url(
    get_stylesheet_directory_uri() . '/drketan-assets/css/style.css'
); ?>">
  <!-- Local business details for search engines -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Physician",
    "name": "Dr. Ketan Chandra Nathani",
    "description": "Hematologist, Hemato-Oncologist and Bone Marrow Transplant Physician in Patna. Treatment for low Hb, low white cell count, low platelet count, bleeding disorders, leukemia and other blood diseases.",
    "medicalSpecialty": ["Hematologic", "Oncologic"],
    "telephone": "+91-82948-16170",
    "image": "img/d-3.jpeg",
    "logo": "img/logo.png",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "93/A, RK Avenue, below Fitness Garage Gym, Dujra, Rajendra Nagar",
      "addressLocality": "Patna",
      "addressRegion": "Bihar",
      "postalCode": "800016",
      "addressCountry": "IN"
    },
    "openingHoursSpecification": {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
      "opens": "16:00"
    }
  }
  </script>
</head>
<body>

  <!-- ===== Top Bar ===== -->
  <div class="topbar d-none d-md-block">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-8">
          <span><i class="fa-solid fa-location-dot"></i> Patna &amp; Muzaffarpur, Bihar</span>
          <span><i class="fa-regular fa-calendar"></i> Muzaffarpur OPD: 1st &amp; 3rd Thursday, 11 AM – 2 PM</span>
        </div>
        <div class="col-md-4 text-md-end">
          <a href="tel:<?php the_field('contact_number', 'option'); ?>" class="js-phone-link"><i class="fa-solid fa-phone"></i> <span class="js-phone-text"><?php the_field('contact_number', 'option'); ?></span></a>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== Navbar ===== -->
  <nav class="navbar navbar-expand-lg sticky-top main-nav">
    <div class="container">
      <a class="navbar-brand" href="index.html">
        <!-- <img src="img/logo.png" alt="Dr. Ketan Chandra Nathani logo"> -->
         <img src="<?php the_field('logo', 'option'); ?>"alt="Dr. Ketan Chandra Nathani logo">
      </a>
      <button class="navbar-toggler js-menu-open" type="button" aria-controls="mainMenu" aria-expanded="false" aria-label="Open menu">
        <i class="fa-solid fa-bars"></i>
      </button>
      <div class="collapse navbar-collapse" id="mainMenu">
        <div class="menu-head d-lg-none">
          <!-- <img src="img/logo.png" alt="Dr. Ketan Chandra Nathani logo"> -->
           <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/drketan-assets/img/logo.png'); ?>"alt="Dr. Ketan Chandra Nathani logo">
           <button type="button" class="menu-close js-menu-close" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <!-- <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link active" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
          <li class="nav-item"><a class="nav-link" href="services.html">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="clinics.html">Clinics</a></li>
          <li class="nav-item"><a class="nav-link" href="gallery.html">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="useful-links.html">Useful Links</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-brand" href="appointment.html">Book Appointment</a></li>
        </ul> -->
        <?php
          wp_nav_menu(array(
              'theme_location' => 'header-menu',
              'container'      => false,
              'menu_class'     => 'navbar-nav ms-auto align-items-lg-center',
        ));
        ?>
      </div>
    </div>
    <div class="menu-overlay js-menu-close"></div>
  </nav>
