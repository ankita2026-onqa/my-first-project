   <?php 
/* Template Name: Appointment */
get_header();
?>

  <!-- ===== Page Banner ===== -->
  <section class="page-banner">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url('/home/') ); ?>">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php the_title();?></li>
        </ol>
      </nav>
      <h1>Book an <?php the_title();?></h1>
      <p><?php the_content();?></p>
    </div>
  </section>

  <!-- ===== Form ===== -->
  <section class="section appointment">
    <div class="container">
      <div class="row g-0 appt-box">
        <div class="col-md-5">
          <div class="appt-side">
            <img src="<?php echo the_post_thumbnail_url();?>" alt="Dr. Ketan Chandra Nathani">
            <div class="appt-side-text">
              <h3>Dr. Ketan Chandra Nathani</h3>
              <p>Hematologist · Hemato-Oncologist · BMT Physician</p>
            </div>
          </div>
        </div>
        <div class="col-md-7">
            <?php echo do_shortcode('[contact-form-7 id="1593d94" title="Contact form 1"]'); ?>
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
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Clinic Locations ===== -->
  <section class="section clinics">
    <div class="container">
      <div class="row">
        <div class="col-md-8 mx-auto text-center">
          <span class="section-tag">Visit Us</span>
          <h2 class="section-title">Our Clinic Locations</h2>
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
              <a href="appointment.html?clinic=Patna" class="btn btn-outline-brand">Book Here</a>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
       
        <div class="col-md-12">
          <div class="map-tabs">
        <?php
            $i = 0;
            if( have_rows('google_map') ):
                while( have_rows('google_map') ) : the_row();
        ?> 
            <button type="button" <?php if ($i == 0){ ?> class="active" <?php } ?> data-map="<?php the_sub_field('map_embed_url');?>"><i class="fa-solid fa-location-dot"></i> <?php the_sub_field('clinic_details');?> </button>
        <?php
            $i = 1;
            endwhile;
            else :
            endif;
        ?>
          </div>
          <div class="clinic-map">
            <iframe class="js-clinic-map" src="https://maps.google.com/maps?q=93%2FA%2C%20RK%20Avenue%2C%20Rajendra%20Nagar%2C%20Patna%2C%20Bihar%20800016&amp;z=16&amp;output=embed" title="Map of Dr. Nathani's clinics" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>
  
<?php 
get_footer();
?>