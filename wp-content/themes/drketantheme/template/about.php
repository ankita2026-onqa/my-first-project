 <?php 
/* Template Name: About */
get_header();
?>

<!-- ===== Page Banner ===== -->
  <section class="page-banner">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url('/home/') ); ?>">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">About</li>
        </ol>
      </nav>
      <h1>About the Doctor</h1>
      <p><?php the_content()?></p>
    </div>
  </section>

  <!-- ===== Intro ===== -->
  <section class="section about">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-md-5">
          <div class="about-img">
            <img src="<?php echo the_post_thumbnail_url();?>" alt="Dr. Ketan Chandra Nathani in white coat">
            <div class="about-badge">
              <strong>BMT</strong>
              <span>Physician</span>
            </div>
          </div>
        </div>
        <div class="col-md-7">
          <span class="section-tag">Meet Your Doctor</span>
          <h2 class="section-title">Dr. Ketan Chandra Nathani</h2>
          <h3 class="about-sub"><?php the_field('degree')?></h3>
          <div class="about-text">
           <?php the_field('about')?>
          </div>
          <div class="quote-box">
            <p><?php the_field('dr_quote')?></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Education ===== -->
  <section class="section services">
    <div class="container">
      <div class="row">
        <div class="col-md-8 mx-auto text-center">
          <span class="section-tag">Education</span>
          <h2 class="section-title">Qualifications</h2>
        </div>
      </div>
      <div class="row g-4 mt-2">
        <?php
          if( have_rows('education') ):
            while( have_rows('education') ) : the_row();
        ?>
        <div class="col-md-3 col-6">
          <div class="info-card">
            <div class="info-icon"><?php the_sub_field('icons');?></div>
            <?php the_sub_field('details');?>
          </div>
        </div>
        <?php
          endwhile;
          else :
          endif;
        ?>
        <!-- <div class="col-md-3 col-6">
          <div class="info-card">
            <div class="info-icon"><i class="fa-solid fa-book-medical"></i></div>
            <span class="meta">Postgraduate · 2017</span>
            <h4>MD – Pathology</h4>
            <p>UCMS &amp; GTB Hospital, New Delhi</p>
            <small class="info-sub">Delhi University</small>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="info-card">
            <div class="info-icon"><i class="fa-solid fa-certificate"></i></div>
            <span class="meta">Board Certification</span>
            <h4>DNB</h4>
            <p>NBE, New Delhi</p>
            <small class="info-sub">National Board of Examinations</small>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="info-card accent">
            <div class="info-icon"><i class="fa-solid fa-award"></i></div>
            <span class="meta">Super-speciality · 2022</span>
            <h4>DM – Clinical Hematology</h4>
            <p>KEM Hospital, Mumbai</p>
            <small class="info-sub">Maharashtra University of Health Sciences, Nashik</small>
          </div>
        </div> -->
      </div>
    </div>
  </section>

  <!-- ===== Experience ===== -->
  <section class="section">
    <div class="container">
      <div class="row">
        <div class="col-md-8 mx-auto text-center">
          <span class="section-tag">Career</span>
          <h2 class="section-title">Work Experience</h2>
        </div>
      </div>
      <div class="row mt-3">
        <div class="col-md-8 mx-auto">
          <ul class="exp-timeline">
            <?php
              if( have_rows('career') ):
                while( have_rows('career') ) : the_row();
            ?>
            <li class="current">
              <span class="exp-dot"> <?php the_sub_field('icons');?> </span>
              <div class="exp-body">
                <?php the_sub_field('work_experience');?>
              </div>
            </li>
            <?php
                endwhile;
                else :
                endif;
            ?>
            <!-- <li>
              <span class="exp-dot"><i class="fa-solid fa-ribbon"></i></span>
              <div class="exp-body">
                <span class="exp-tag">Former</span>
                <h4>Consultant</h4>
                <span class="exp-place">Mahavir Cancer Sansthan, Patna</span>
              </div>
            </li>
            <li>
              <span class="exp-dot"><i class="fa-solid fa-hospital-user"></i></span>
              <div class="exp-body">
                <span class="exp-tag">Former</span>
                <h4>Consultant</h4>
                <span class="exp-place">Marengo Hospital, Faridabad</span>
              </div>
            </li>
            <li>
              <span class="exp-dot"><i class="fa-solid fa-user-doctor"></i></span>
              <div class="exp-body">
                <span class="exp-tag">Former</span>
                <h4>Associate Consultant</h4>
                <span class="exp-place">Metro Hospital, Faridabad</span>
              </div>
            </li>
            <li>
              <span class="exp-dot"><i class="fa-solid fa-chalkboard-user"></i></span>
              <div class="exp-body">
                <span class="exp-tag">2022 – 2023</span>
                <h4>Assistant Professor, Hematology</h4>
                <span class="exp-place">KEM Hospital, Mumbai</span>
              </div>
            </li>
            <li>
              <span class="exp-dot"><i class="fa-solid fa-stethoscope"></i></span>
              <div class="exp-body">
                <span class="exp-tag">1 Year</span>
                <h4>Senior Residency</h4>
                <span class="exp-place">SGPGI, Lucknow</span>
              </div>
            </li> -->
          </ul>
        </div>
      </div>
    </div>
  </section>



  <!-- ===== CTA ===== -->
  <section class="cta-band">
    <div class="container">
      <div class="row align-items-center g-3">
        <div class="col-md-8">
          <h3>Have a blood report that worries you?</h3>
          <p>Get it reviewed by a specialist. Book a consultation in Patna or Muzaffarpur.</p>
        </div>
        <div class="col-md-4 text-md-end">
          <a href="<?php echo esc_url( home_url('/book-appointment/') ); ?>" class="btn btn-light-brand">Book Appointment</a>
        </div>
      </div>
    </div>
  </section>

<?php 
get_footer();
?>