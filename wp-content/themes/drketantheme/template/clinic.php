<?php 
/* Template Name: Clinics */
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
      <h1>Clinic Locations</h1>
      <p><?php the_content();?></p>
    </div>
  </section>

  <!-- ===== Clinics ===== -->
  <section class="section clinics">
    <div class="container">
      <div class="row g-4">
        <?php if (have_rows('cards')) : ?>
        <?php while (have_rows('cards')) : the_row(); ?>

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
              <a href="<?php echo esc_url( home_url('/book-appointment/') ); ?>" class="btn btn-outline-brand">Book Here</a>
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
              <li><i class="fa-solid fa-location-dot"></i> <span>Atulya Clinic, Rupaspur Bridge, Bailey Road, near
                  Golden Crown Hotel, IAS Colony, Patna, Bihar – 801503</span></li>
              <li><i class="fa-regular fa-clock"></i> <span>Please call to confirm timings</span></li>
              <li><i class="fa-solid fa-phone"></i> <a href="tel:+918294816170" class="js-phone-link"><span
                    class="js-phone-text">+91 82948 16170</span></a></li>
            </ul>
            <div class="d-flex flex-wrap gap-2">
              <a href="https://www.google.com/maps/search/?api=1&amp;query=Atulya+Clinic+Rupaspur+Bridge+Bailey+Road+Patna"
                target="_blank" rel="noopener" class="btn btn-brand"><i class="fa-solid fa-diamond-turn-right"></i> Get
                Directions</a>
              <a href="appointment.html?clinic=Atulya" class="btn btn-outline-brand">Book Here</a>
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
              <li><i class="fa-solid fa-location-dot"></i> <span>NH 30, Bailey Road, MLA Colony, Raja Bazar, Indrapuri,
                  Patna, Bihar – 800014</span></li>
              <li><i class="fa-regular fa-clock"></i> <span>Monday – Saturday, 10:00 AM – 4:00 PM</span></li>
              <li><i class="fa-solid fa-phone"></i> <a href="tel:+918294816170" class="js-phone-link"><span
                    class="js-phone-text">+91 82948 16170</span></a></li>
            </ul>
            <div class="d-flex flex-wrap gap-2">
              <a href="https://www.google.com/maps/search/?api=1&amp;query=NH+30+Bailey+Road+MLA+Colony+Raja+Bazar+Indrapuri+Patna+800014"
                target="_blank" rel="noopener" class="btn btn-brand"><i class="fa-solid fa-diamond-turn-right"></i> Get
                Directions</a>
              <a href="appointment.html?clinic=RajaBazar" class="btn btn-outline-brand">Book Here</a>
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
              <li><i class="fa-solid fa-location-dot"></i> <span>Prabhat Cardiac Centre, Road No. 3, Juran Chhapra Main
                  Road, Brahmapura, Muzaffarpur, Bihar – 842001</span></li>
              <li><i class="fa-regular fa-calendar-check"></i> <span>1st &amp; 3rd Thursday of every month</span></li>
              <li><i class="fa-regular fa-clock"></i> <span>11:00 AM – 2:00 PM</span></li>
            </ul>
            <div class="d-flex flex-wrap gap-2">
              <a href="https://www.google.com/maps/search/?api=1&amp;query=Prabhat+Cardiac+Centre+Juran+Chhapra+Muzaffarpur"
                target="_blank" rel="noopener" class="btn btn-brand"><i class="fa-solid fa-diamond-turn-right"></i> Get
                Directions</a>
              <a href="appointment.html?clinic=Muzaffarpur" class="btn btn-outline-brand">Book Here</a>
            </div>
          </div>
        </div> -->
        <div class="col-md-12">
          <div class="map-tabs">
        <?php
            $i = 0;
            if( have_rows('google_map', 168) ):
                while( have_rows('google_map', 168) ) : the_row();
        ?>
            <button type="button" <?php if ($i == 0){ ?> class="active" <?php } ?>
              data-map="<?php the_sub_field('map_embed_url');?>"><i
                class="fa-solid fa-location-dot"></i> <?php the_sub_field('clinic_details');?> </button>
        <?php
            $i = 1;
            endwhile;
            else :
            endif;
        ?> 
          </div>
          <div class="clinic-map">
            <iframe class="js-clinic-map"
              src="https://maps.google.com/maps?q=93%2FA%2C%20RK%20Avenue%2C%20Rajendra%20Nagar%2C%20Patna%2C%20Bihar%20800016&amp;z=16&amp;output=embed"
              title="Map of Dr. Nathani's clinics" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
              allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php 
get_footer();
?>