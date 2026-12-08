<?php 
/* Template Name: Home */
get_header();
?>

<!-- ===== Hero Banner ===== -->
  <section id="home" class="hero">
    <!-- decorative background -->
    <div class="hero-bg" aria-hidden="true">
      <span class="cell c1"></span>
      <span class="cell c2"></span>
      <span class="cell c3"></span>
      <span class="cell c4"></span>
      <span class="cell c5"></span>
      <svg class="ecg" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M0 60 H420 L450 60 L470 20 L495 105 L520 5 L545 90 L565 60 H760 L780 60 L795 40 L812 80 L828 60 H1200" />
      </svg>
    </div>
  
    <!-- <div class="hero-slide">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-md-7">
            <div class="hero-text">
              <span class="eyebrow"><span class="pulse-dot"></span> Hematologist · Hemato-Oncologist · BMT Physician</span>
              <h1>Specialist Care for<br><em class="js-typed">Blood Disorders</em><span class="caret"></span></h1>
              <p>Dr. Ketan Chandra Nathani now consults at <strong>Rajendra Nagar</strong> &amp; <strong>Bailey Road, Patna</strong> and at <strong>Prabhat Cardiac Centre, Muzaffarpur</strong> — advanced hematology and bone marrow transplant care, close to home in Bihar.</p>
              <div class="hero-btns">
                <a href="appointment.html" class="btn btn-brand btn-lg btn-glow"><i class="fa-regular fa-calendar-check me-1"></i> Book Appointment</a>
                <a href="about.html" class="btn btn-ghost btn-lg">Know the Doctor <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
          <div class="col-md-5">
            <div class="hero-img">
              <span class="ring" aria-hidden="true"></span>
              <img src="img/d-3.jpeg" alt="Dr. Ketan Chandra Nathani in white coat">
              
            </div>
          </div>
        </div>
      </div>
    </div> -->
    
<?php
$banner_query = new WP_Query(array(
    'post_type'      => 'banner',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'ASC',
));

$slide_index = 0;
?>

<?php if ($banner_query->have_posts()) : ?>

<?php while ($banner_query->have_posts()) : $banner_query->the_post(); ?>

<div class="hero-slide carousel slide <?php echo $slide_index === 0 ? 'active' : ''; ?>"
     data-bs-ride="carousel"
     data-bs-interval="5000">

    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-md-7">
                <div class="hero-text">

                    <span class="eyebrow">
                        <span class="pulse-dot"></span>
                        <?php the_title(); ?>
                    </span>

                    <?php the_content(); ?>

                    <div class="hero-btns">
                      <a href="<?php echo esc_url( home_url('/book-appointment/') ); ?>" class="btn btn-brand btn-lg btn-glow"><i class="fa-regular fa-calendar-check me-1"></i> Book Appointment
                      </a>
                      <a href="<?php echo esc_url( home_url('/about/') ); ?>" class="btn btn-ghost btn-lg">Know the Doctor <i class="fa-solid fa-arrow-right ms-1"></i>
                      </a>
                    </div>

                </div>
            </div>

            <div class="col-md-5">
                <div class="hero-img">
                    <span class="ring" aria-hidden="true"></span>

                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', array(
                            'alt' => esc_attr(get_the_title()),
                        )); ?>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

</div>

<?php $slide_index++; ?>
<?php endwhile; ?>

<?php endif; ?>

<?php wp_reset_postdata(); ?>


    <svg class="hero-wave" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0 40 C 240 90 480 0 720 30 C 960 60 1200 10 1440 40 V80 H0 Z" />
    </svg>
  </section>

  <!-- ===== Highlights strip ===== -->
  <section class="highlights">
    <div class="container">
      <div class="row g-3">
        <?php
          if( have_rows('points') ):
            while( have_rows('points') ) : the_row();
        ?>
        <div class="col-md-3 col-6">
          <div class="hl-item"><?php the_sub_field('icons');?></i><span><?php the_sub_field('point');?></span></div>
        </div>
         <?php
            endwhile;
            else :
            endif;
          ?>
        <!-- <div class="col-md-3 col-6">
          <div class="hl-item"><i class="fa-solid fa-dna"></i><span>Bone Marrow</span></div>
        </div>
        <div class="col-md-3 col-6">
          <div class="hl-item"><i class="fa-solid fa-ribbon"></i><span>Blood Cancer</span></div>
        </div>
        <div class="col-md-3 col-6">
          <div class="hl-item"><i class="fa-solid fa-house-medical"></i><span>Day Care</span></div>
        </div> -->
      </div>
    </div>
  </section>

  <!-- ===== About ===== -->
  <section id="about" class="section about">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-md-5">
          <div class="about-img">
            <img src="<?php echo the_post_thumbnail_url();?>" alt="Dr. Ketan Chandra Nathani portrait">
            <div class="about-badge">
              <strong>DM</strong>
              <span>Hematology</span>
            </div>
          </div>
        </div>
        <div class="col-md-7">
          <span class="section-tag">About the Doctor</span>
          <h2 class="section-title"><?php the_field('dr_name')?></h2>
          <!-- <h3 class="about-sub">Hematologist | Hemato-Oncologist | Bone Marrow Transplant Physician</h3>
          <div class="about-text">
            <p>Hi, I am Dr. Ketan Chandra Nathani, a trusted <strong>hematologist in Patna</strong>, Hemato-Oncologist and Bone Marrow Transplant Physician. I specialize in treating low Hb, low white cell count, low platelet count, bleeding disorders, leukemia and other complex blood diseases.</p>
            <p>If you are looking for an experienced hematology doctor in Patna, I provide advanced, compassionate and result-oriented care — with expert blood disorder treatment and complete support in your fight against disease.</p>
            <p>I have performed numerous bone marrow transplants, including <strong>Autologous</strong>, <strong>Allogenic</strong> and <strong>Haplo</strong> bone marrow transplants.</p>
            <p>After working at premier institutes in Mumbai and Delhi, I am now practising in Patna to help the patients of Bihar get rid of their blood disorders — without having to travel far from home.</p>
          </div> -->
          <?php the_field('description')?>

          <div class="current-post">
            <i class="fa-solid fa-hospital"></i>
            <span>Currently <strong><?php the_field('dr_address')?></strong></span>
          </div>
        </div>
      </div>

      <div class="row g-4 mt-2">
        <div class="col-md-6">
          <div class="cred-box">
            <h3 class="cred-title"><i class="fa-solid fa-graduation-cap"></i> Qualifications</h3>
            <div class="edu-timeline">
        <?php
          if( have_rows('dr_qualifications') ):
            while( have_rows('dr_qualifications') ) : the_row();
        ?>
              <div class="edu-item">
                <div class="edu-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div>
                  <?php the_sub_field('degrees');?>
                </div>
              </div>
        <?php
          endwhile;
          else :
          endif;
        ?>
              <!-- <div class="edu-item">
                <div class="edu-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div>
                  <h4>MD</h4>
                  <span>UCMS &amp; GTB Hospital, New Delhi</span>
                </div>
              </div>
              <div class="edu-item">
                <div class="edu-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div>
                  <h4>DNB</h4>
                  <span>NBE, New Delhi</span>
                </div>
              </div>
              <div class="edu-item">
                <div class="edu-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div>
                  <h4>DM – Clinical Hematology</h4>
                  <span>KEM Hospital, Mumbai</span>
                </div>
              </div> -->
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="cred-box">
            <h3 class="cred-title"><i class="fa-solid fa-briefcase-medical"></i> Experience</h3>
            <div class="edu-timeline">
        <?php
          if( have_rows('dr_experience') ):
            while( have_rows('dr_experience') ) : the_row();
        ?> 
              <div class="edu-item">
                <div class="edu-icon"> <?php the_sub_field('stickers');?></div>
                <div>
                 <?php the_sub_field('jobs');?>
                </div>
              </div>
        <?php
          endwhile;
          else :
          endif;
        ?>
              <!-- <div class="edu-item">
                <div class="edu-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div>
                  <h4>Assistant Professor, Hematology <small>(2022–2023)</small></h4>
                  <span>KEM Hospital, Mumbai</span>
                </div>
              </div>
              <div class="edu-item">
                <div class="edu-icon"><i class="fa-solid fa-briefcase-medical"></i></div>
                <div>
                  <h4>Associate Consultant <small>(Ex)</small></h4>
                  <span>Metro Hospital, Faridabad</span>
                </div>
              </div>
              <div class="edu-item">
                <div class="edu-icon"><i class="fa-solid fa-briefcase-medical"></i></div>
                <div>
                  <h4>Consultant <small>(Ex)</small></h4>
                  <span>Marengo Hospital, Faridabad</span>
                </div>
              </div>
              <div class="edu-item">
                <div class="edu-icon"><i class="fa-solid fa-briefcase-medical"></i></div>
                <div>
                  <h4>Consultant <small>(Ex)</small></h4>
                  <span>Mahavir Cancer Sansthan, Patna</span>
                </div>
              </div>
              <div class="edu-item current">
                <div class="edu-icon"><i class="fa-solid fa-hospital"></i></div>
                <div>
                  <h4>Consultant <small>(Working)</small></h4>
                  <span>Paras HMRI Hospital, Patna</span>
                </div>
              </div> -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Services ===== -->
  <section id="services" class="section services">
    <div class="container">
      <div class="row">
        <div class="col-md-8 mx-auto text-center">
          <span class="section-tag">What We Offer</span>
          <h2 class="section-title">Our Services</h2>
          <div class="section-lead">
            <p>Comprehensive diagnosis and treatment for all blood-related conditions under one specialist.</p>
          </div>
        </div>
      </div>

      <div class="services-slider">
    <?php
      $services = new WP_Query(array(
          'post_type'      => 'service',
          'posts_per_page' => -1,
          'post_status'    => 'publish',
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
    ));

    if ($services->have_posts()) :
        while ($services->have_posts()) :
            $services->the_post();

            $card_content = get_field('card_content');
            $icons        = get_field('icons');
            $featured_image = get_the_post_thumbnail_url(
                get_the_ID(),
                'full'
            );
    ?>

        <div class="svc-wrap">
          <div class="svc-card">
            <div class="svc-thumb"> <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('full', array(
                            'alt'     => esc_attr(get_the_title()),
                            'loading' => 'lazy',
                        )); ?>
                    <?php endif; ?>
            </div>
            <div class="svc-icon"><?php echo $icons; ?></div>
            <h4><?php the_title(); ?></h4>
            <p><?php echo esc_html($card_content); ?></p>
          </div>
        </div>
    <?php
      endwhile;
      wp_reset_postdata();
      endif;
    ?>
        <!-- <div class="svc-wrap">
          <div class="svc-card">
            <div class="svc-thumb"><img src="img/svc-biopsy.jpg" alt="Microscope used for bone marrow examination" loading="lazy"></div>
            <div class="svc-icon"><i class="fa-solid fa-microscope"></i></div>
            <h4>Bone Marrow Aspiration &amp; Biopsy</h4>
            <p>A medical procedure to collect bone marrow samples for diagnosing blood disorders and diseases.</p>
          </div>
        </div>
        <div class="svc-wrap">
          <div class="svc-card">
            <div class="svc-thumb"><img src="img/svc-blood-transfusion.jpg" alt="Blood transfusion bag on a stand" loading="lazy"></div>
            <div class="svc-icon"><i class="fa-solid fa-droplet"></i></div>
            <h4>Blood Transfusion</h4>
            <p>A medical procedure in which donated blood is given to a patient intravenously.</p>
          </div>
        </div>
        <div class="svc-wrap">
          <div class="svc-card">
            <div class="svc-thumb"><img src="img/svc-platelet.jpg" alt="Platelet collection from a donor" loading="lazy"></div>
            <div class="svc-icon"><i class="fa-solid fa-vial"></i></div>
            <h4>Platelet Transfusion</h4>
            <p>A medical procedure that gives donated platelets to patients to prevent excessive bleeding.</p>
          </div>
        </div>
        <div class="svc-wrap">
          <div class="svc-card">
            <div class="svc-thumb"><img src="img/svc-chemotherapy.jpg" alt="Chemotherapy infusion bags" loading="lazy"></div>
            <div class="svc-icon"><i class="fa-solid fa-syringe"></i></div>
            <h4>Chemotherapy</h4>
            <p>Evidence-based chemotherapy protocols for leukaemia, lymphoma and myeloma.</p>
          </div>
        </div>
        <div class="svc-wrap">
          <div class="svc-card">
            <div class="svc-thumb"><img src="img/svc-immunotherapy.jpg" alt="Immunotherapy infusion bags" loading="lazy"></div>
            <div class="svc-icon"><i class="fa-solid fa-shield-virus"></i></div>
            <h4>Immunotherapy</h4>
            <p>A treatment that strengthens or guides the immune system to fight diseases.</p>
          </div>
        </div>
        <div class="svc-wrap">
          <div class="svc-card">
            <div class="svc-thumb"><img src="img/svc-bmt.jpg" alt="Stem cells under the microscope" loading="lazy"></div>
            <div class="svc-icon"><i class="fa-solid fa-dna"></i></div>
            <h4>Bone Marrow Transplant</h4>
            <p>A medical procedure that replaces damaged bone marrow with healthy blood-forming stem cells.</p>
          </div>
        </div>
        <div class="svc-wrap">
          <div class="svc-card">
            <div class="svc-thumb"><img src="img/svc-day-care.jpg" alt="Patient receiving day care infusion" loading="lazy"></div>
            <div class="svc-icon"><i class="fa-solid fa-bed-pulse"></i></div>
            <h4>Day Care Services</h4>
            <p>Medical treatments and procedures provided during the day without requiring overnight hospital admission.</p>
          </div>
        </div> -->
      </div>
      <div class="text-center mt-5">
        <a href="<?php echo esc_url( home_url('/services/') ); ?>" class="btn btn-outline-brand">View All Services <i class="fa-solid fa-arrow-right ms-1"></i></a>
      </div>
    </div>
  </section>

  <!-- ===== BMT Banner ===== -->
  <section class="bmt-banner">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-md-5">
          <span class="section-tag light">Specialised Expertise</span>
          <h2>Bone Marrow Transplant</h2>
          <p>A bone marrow transplant replaces damaged or diseased marrow with healthy stem cells. Dr. Nathani has performed all three major types.</p>
        </div>
        <div class="col-md-7">
          <div class="row g-3">
          <?php if (have_rows('specialised_expertise_repeater')) : ?>
            <?php $i = 1; ?>

          <?php while (have_rows('specialised_expertise_repeater')) : the_row(); ?>
  
            <div class="col-md-4">
              <div class="bmt-card">
                <span class="bmt-num"> <?php echo sprintf('%02d', $i); ?></span>
                <?php the_sub_field('numbers');?>
              </div>
            </div>
          <?php $i++; ?>
            <?php endwhile; ?>
          <?php endif; ?>
            <!-- <div class="col-md-4">
              <div class="bmt-card">
                <span class="bmt-num">02</span>
                <h4>Allogenic</h4>
                <p>Stem cells come from a matched donor, often a sibling.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="bmt-card">
                <span class="bmt-num">03</span>
                <h4>Haplo</h4>
                <p>Half-matched family donor — opens transplant to more patients.</p>
              </div>
            </div> -->
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Conditions ===== -->
  <section id="conditions" class="section conditions">
    <div class="container">
      <div class="row">
        <div class="col-md-8 mx-auto text-center">
          <span class="section-tag">Conditions Treated</span>
          <h2 class="section-title">When Should You See a Hematologist?</h2>
        </div>
      </div>
      <div class="row g-4 mt-2">
        <?php
          if( have_rows('conditions_treated') ):
            while( have_rows('conditions_treated') ) : the_row();
        ?> 
        <div class="col-md-3 col-6">
          <div class="cond-card">
            <?php the_sub_field('icons');?>
            <?php the_sub_field('desciption');?>
          </div>
        </div>
        <?php
          endwhile;
          else :
          endif;
        ?>
        <!-- <div class="col-md-3 col-6">
          <div class="cond-card">
            <i class="fa-solid fa-circle-dot"></i>
            <h4>Low Platelets</h4>
            <p>ITP and other thrombocytopenias</p>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="cond-card">
            <i class="fa-solid fa-droplet"></i>
            <h4>Bleeding Disorders</h4>
            <p>Haemophilia, excessive or unexplained bleeding</p>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="cond-card">
            <i class="fa-solid fa-ribbon"></i>
            <h4>Blood Cancers</h4>
            <p>Leukaemia, lymphoma, multiple myeloma</p>
          </div>
        </div> -->
      </div>
    </div>
  </section>

  <!-- ===== Clinics ===== -->
  <section id="clinics" class="section clinics">
    <div class="container">
      <div class="row">
        <div class="col-md-8 mx-auto text-center">
          <span class="section-tag">Visit Us</span>
          <h2 class="section-title">Clinic Locations</h2>
        </div>
      </div>
      <div class="row g-4 mt-2">
        <?php if (have_rows('cards', 147)) : ?>
        <?php while (have_rows('cards', 147)) : the_row(); ?>

            <?php
            $clinic_details = get_sub_field('clinic_details');
            $address        = get_sub_field('address');
            $timing         = get_sub_field('timing');
            $phone          = get_sub_field('phone_no');
            $direction      = get_sub_field('direction');
            $extra_info     = get_sub_field('extra_info');

            $phone_link = preg_replace('/[^0-9+]/', '', $phone);
        ?>

        <div class="col-md-6">
          <div class="clinic-card">
            <div class="clinic-head">
              <?php the_sub_field('icons');?>
              <div>
                <?php echo wp_kses_post($clinic_details); ?>
                <!-- <h4>Patna – Rajendra Nagar</h4>
                <span>Nathani Hematology Oncology Clinic</span> -->
              </div>
            </div>
            <ul class="clinic-info">
            <?php if ($address) : ?>
              <li><i class="fa-solid fa-location-dot"></i> <span><?php echo esc_html($address); ?></span></li>
            <?php endif; ?>
            <?php if ($extra_info) : ?>
              <li><i class="fa-regular fa-calendar-check"></i><span><?php echo esc_html($extra_info); ?></span></li>
            <?php endif; ?>
            <?php if ($timing) : ?>
              <li><i class="fa-regular fa-clock"></i> <span><?php echo esc_html($timing); ?></span></li>
            <?php endif; ?>
            <?php if ($phone) : ?>
              <li><i class="fa-solid fa-phone"></i> <a href="tel:<?php echo esc_attr($phone_link); ?>" class="js-phone-link"><span
                    class="js-phone-text"><?php echo esc_html($phone); ?></span></a></li>
             <?php endif; ?>
            </ul>
            <div class="d-flex flex-wrap gap-2">
            <?php if ($direction) : ?>
              <a href="<?php echo esc_url($direction); ?>" target="_blank" rel="noopener" class="btn btn-brand"><i
                  class="fa-solid fa-diamond-turn-right"></i> Get Directions</a>
            <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
        <!-- <div class="col-md-6">
          <div class="clinic-card">
            <div class="clinic-head">
              <i class="fa-solid fa-house-medical"></i>
              <div>
                <h4>Patna – Bailey Road</h4>
                <span>Atulya Clinic</span>
              </div>
            </div>
            <ul class="clinic-info">
              <li><i class="fa-solid fa-location-dot"></i> <span>Atulya Clinic, Rupaspur Bridge, Bailey Road, near Golden Crown Hotel, IAS Colony, Patna, Bihar – 801503</span></li>
              <li><i class="fa-regular fa-clock"></i> <span>Please call to confirm timings</span></li>
              <li><i class="fa-solid fa-phone"></i> <a href="tel:+918294816170" class="js-phone-link"><span class="js-phone-text">+91 82948 16170</span></a></li>
            </ul>
            <div class="d-flex flex-wrap gap-2">
              <a href="https://www.google.com/maps/search/?api=1&amp;query=Atulya+Clinic+Rupaspur+Bridge+Bailey+Road+Patna" target="_blank" rel="noopener" class="btn btn-brand"><i class="fa-solid fa-diamond-turn-right"></i> Get Directions</a>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="clinic-card">
            <div class="clinic-head">
              <i class="fa-solid fa-hospital-user"></i>
              <div>
                <h4>Paras HMRI Hospital</h4>
                <span>Raja Bazar, Bailey Road, Patna</span>
              </div>
            </div>
            <ul class="clinic-info">
              <li><i class="fa-solid fa-location-dot"></i> <span>NH 30, Bailey Road, MLA Colony, Raja Bazar, Indrapuri, Patna, Bihar – 800014</span></li>
              <li><i class="fa-regular fa-clock"></i> <span>Monday – Saturday, 10:00 AM – 4:00 PM</span></li>
              <li><i class="fa-solid fa-phone"></i> <a href="tel:+918294816170" class="js-phone-link"><span class="js-phone-text">+91 82948 16170</span></a></li>
            </ul>
            <div class="d-flex flex-wrap gap-2">
              <a href="https://www.google.com/maps/search/?api=1&amp;query=NH+30+Bailey+Road+MLA+Colony+Raja+Bazar+Indrapuri+Patna+800014" target="_blank" rel="noopener" class="btn btn-brand"><i class="fa-solid fa-diamond-turn-right"></i> Get Directions</a>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="clinic-card">
            <div class="clinic-head">
              <i class="fa-solid fa-clinic-medical"></i>
              <div>
                <h4>Muzaffarpur</h4>
                <span>Prabhat Cardiac Centre · Visiting OPD</span>
              </div>
            </div>
            <ul class="clinic-info">
              <li><i class="fa-solid fa-location-dot"></i> <span>Prabhat Cardiac Centre, Road No. 3, Juran Chhapra Main Road, Brahmapura, Muzaffarpur, Bihar – 842001</span></li>
              <li><i class="fa-regular fa-calendar-check"></i> <span>1st &amp; 3rd Thursday of every month</span></li>
              <li><i class="fa-regular fa-clock"></i> <span>11:00 AM – 2:00 PM</span></li>
            </ul>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Prabhat+Cardiac+Centre+Juran+Chhapra+Muzaffarpur" target="_blank" rel="noopener" class="btn btn-brand"><i class="fa-solid fa-diamond-turn-right"></i> Get Directions</a>
          </div>
        </div> -->
      </div>
    </div>
  </section>

  <!-- ===== Testimonials =====
       Replace each [placeholder] with a REAL patient review (with the patient's permission).
       To add more, copy one <div class="testi-wrap"> block. -->
  <section class="section testimonials">
    <div class="container">
      <div class="row">
        <div class="col-md-8 mx-auto text-center">
          <span class="section-tag">Testimonials</span>
          <h2 class="section-title">What Our Patients Say</h2>
        </div>
      </div>

      <div class="testi-slider">
         <?php
                  $testimonial = new WP_Query(array( 
                  'post_type' => 'testimonial', 
                  'post-status' => 'publish',
                  'posts_per_page' => -1,
                  'order' => 'ASC'
                  )); 
          if ($testimonial->have_posts()) : while ($testimonial->have_posts()) : $testimonial->the_post(); ?> 
        <div class="testi-wrap">
          <div class="testi-card">
            <i class="fa-solid fa-quote-left testi-quote"></i>
            
            <!-- <div class="testi-stars" aria-label="5 out of 5 stars">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div> -->

            <?php $rating = (int) get_field('rating'); ?>

<div class="testi-stars" aria-label="<?php echo esc_attr($rating); ?> out of 5 stars">
    <?php
    $rating = ($rating >= 1 && $rating <= 5) ? $rating : 5;

    for ($i = 1; $i <= 5; $i++) {
        echo '<i class="fa-solid fa-star" style="color:'
            . ($i <= $rating ? '#ffc107' : '#ccc')
            . '"></i>';
    }
    ?>
</div>
            <p><?php the_content() ?></p>
            <div class="testi-person">
              <span class="testi-avatar">P</span>
              <div>
                <h5><?php the_title() ?></h5>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile; wp_reset_postdata(); endif; ?>
        <!-- <div class="testi-wrap">
          <div class="testi-card">
            <i class="fa-solid fa-quote-left testi-quote"></i>
            <div class="testi-stars" aria-label="5 out of 5 stars">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p>One of the best Dr in Patna for Hematology and Oncology treatment.</p>
            <div class="testi-person">
              <span class="testi-avatar">P</span>
              <div>
                <h5>MD Afzal Alam</h5>
              </div>
            </div>
          </div>
        </div>
        <div class="testi-wrap">
          <div class="testi-card">
            <i class="fa-solid fa-quote-left testi-quote"></i>
            <div class="testi-stars" aria-label="5 out of 5 stars">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p>I have sent a patient suffering from blood disorder to Dr. Ketan Nathani Sir. He appropriately diagnosed the condition and started treatment which really helped the patient. Sir is known for his compassionate behaviour, upto date knowledge of the subject and professionalism.</p>
            <div class="testi-person">
              <span class="testi-avatar">P</span>
              <div>
                <h5>Rounak Kumar</h5>
              </div>
            </div>
          </div>
        </div>
        <div class="testi-wrap">
          <div class="testi-card">
            <i class="fa-solid fa-quote-left testi-quote"></i>
            <div class="testi-stars" aria-label="5 out of 5 stars">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p>Very knowledgeable doctor
            Dr ne bahot acche se takleef ke bare mein suna aur sateek dawai di</p>
            <div class="testi-person">
              <span class="testi-avatar">P</span>
              <div>
                <h5>Prashant Tibrewal</h5>
              </div>
            </div>
          </div>
        </div> -->
      </div>
    </div>
  </section>

  <!-- ===== Appointment ===== -->
  <section id="appointment" class="section appointment">
    <div class="container">
      <div class="row g-0 appt-box">
        <div class="col-md-5">
          <div class="appt-side">
            <img src="<?php echo esc_url(get_template_directory_uri());?>/drketan-assets/img/d-1.jpeg" alt="Dr. Ketan Chandra Nathani">
            <div class="appt-side-text">
              <h3>Book an Appointment</h3>
              <p>Fill in your details and send them directly on WhatsApp. Our team will confirm your slot.</p>
            </div>
          </div>
        </div>
        <div class="col-md-7">
          <!-- <form id="apptForm" class="appt-form" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label for="fName" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="fName" required>
                <div class="invalid-feedback">Please enter your name.</div>
              </div>
              <div class="col-md-6">
                <label for="fPhone" class="form-label">Phone Number</label>
                <input type="tel" class="form-control" id="fPhone" pattern="[0-9+\s-]{10,15}" required>
                <div class="invalid-feedback">Please enter a valid phone number.</div>
              </div>
              <div class="col-md-6">
                <label for="fClinic" class="form-label">Clinic</label>
                <select class="form-select" id="fClinic" required>
                  <option value="Patna">Patna – Rajendra Nagar</option>
                  <option value="Atulya">Patna – Atulya Clinic, Bailey Road</option>
                  <option value="RajaBazar">Paras HMRI Hospital, Raja Bazar, Patna (Mon–Sat, 10 AM–4 PM)</option>
                  <option value="Muzaffarpur">Muzaffarpur – Prabhat Cardiac Centre (1st &amp; 3rd Thu)</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="fDate" class="form-label">Preferred Date</label>
                <input type="date" class="form-control" id="fDate" required>
                <div class="invalid-feedback js-date-msg">Please choose a date.</div>
              </div>
              <div class="col-md-12">
                <label for="fService" class="form-label">Service</label>
                <select class="form-select" id="fService">
                  <option>OPD Consultation</option>
                  <option>Bone Marrow Aspiration &amp; Biopsy</option>
                  <option>Blood Transfusion</option>
                  <option>Platelet Transfusion</option>
                  <option>Chemotherapy</option>
                  <option>Immunotherapy</option>
                  <option>Bone Marrow Transplant</option>
                  <option>Day Care Services</option>
                </select>
              </div>
              <div class="col-md-12">
                <label for="fMsg" class="form-label">Message (optional)</label>
                <textarea class="form-control" id="fMsg" rows="3"></textarea>
              </div>
              <div class="col-md-12">
                <input type="submit" class="btn btn-brand btn-lg w-100" value="Submit">
              </div>
            </div>
          </form> -->
          <?php echo do_shortcode('[contact-form-7 id="18ec3c4" title="Home Page Contact Form"]');?>
  
        </div>
      </div>
    </div>
  </section>
  
<?php 
get_footer();
?>