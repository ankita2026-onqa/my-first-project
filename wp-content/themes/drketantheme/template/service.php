<?php 
/* Template Name: Service*/
get_header();
?>

<!-- ===== Page Banner ===== -->
  <section class="page-banner">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php the_title();?></li>
        </ol>
      </nav>
      <h1>Our <?php the_title();?></h1>
      <p><?php the_content();?></p>
    </div>
  </section>

<!-- ===== Quick jump ===== -->
 <?php if (have_rows('every_services')) : ?>
  <section class="pt-5">
    <div class="container">
      <div class="chip-nav">
        <?php while (have_rows('every_services')) : the_row(); ?>
        <?php
          $service_link = get_sub_field('link');
          $service_title = get_sub_field('title');
        ?>
        <?php if ($service_link && $service_title) : ?>

        <a href="#<?php echo esc_attr(sanitize_title($service_link)); ?>"><?php echo esc_html($service_title); ?></a>
        <?php endif; ?>
  <?php endwhile; ?>
        <!-- <a href="#bone-marrow-biopsy">Bone Marrow Biopsy</a>
        <a href="#blood-transfusion">Blood Transfusion</a>
        <a href="#platelet-transfusion">Platelet Transfusion</a>
        <a href="#chemotherapy">Chemotherapy</a>
        <a href="#immunotherapy">Immunotherapy</a>
        <a href="#bmt">Bone Marrow Transplant</a>
        <a href="#day-care">Day Care</a> -->
      </div>
    </div>
  </section>

  <!-- ===== Service details ===== -->
  <section class="pb-5">
    <div class="container">
    <?php
            $counter = 1;

            while (have_rows('every_services')) :
                the_row();

                $service_link  = get_sub_field('link');
                $service_title = get_sub_field('title');
                $service_image = get_sub_field('feature_image');
                $description   = get_sub_field('description');
                $service_icon  = get_sub_field('icons');

                // ACF Image field supports Array, URL or ID
                $image_url = '';

                if (is_array($service_image)) {
                    $image_url = $service_image['url'] ?? '';
                } elseif (is_numeric($service_image)) {
                    $image_url = wp_get_attachment_image_url($service_image, 'full');
                } elseif (is_string($service_image)) {
                    $image_url = $service_image;
                }

                $section_id = sanitize_title($service_link);
    ?>
      <div class="svc-detail" id="<?php echo esc_attr($section_id); ?>">
        <div class="row align-items-center g-4">
          <div class="col-md-4">
            <?php if ($image_url) : ?>
              <div class="svc-detail-img"><img src="<?php echo esc_url($image_url); ?>" alt="OPD consultation – blood sample tubes" loading="lazy">
               <?php if ($service_icon) : ?>
              <span class="svc-detail-badge"><?php echo wp_kses_post($service_icon); ?>
              </span>
              <?php endif; ?>
              </div> <?php endif; ?></div>
          <div class="col-md-8">
            <span class="svc-no"> <?php echo esc_html(sprintf('%02d', $counter)); ?> </span>
            <h2><?php echo esc_html($service_title); ?></h2>
             <?php echo wp_kses_post($description); ?>
             <?php if ($card_content) : ?>
            <a href="appointment.html?service=OPD%20Consultation" class="btn btn-brand mt-4">Book Consultation</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php
        $counter++;
        endwhile;
      ?>
      <!-- <div class="svc-detail" id="bone-marrow-biopsy">
        <div class="row align-items-center g-4 flex-md-row-reverse">
          <div class="col-md-4"><div class="svc-detail-img"><img src="img/svc-biopsy.jpg" alt="Microscope used for bone marrow examination" loading="lazy"><span class="svc-detail-badge"><i class="fa-solid fa-microscope"></i></span></div></div>
          <div class="col-md-8">
            <span class="svc-no">02</span>
            <h2>Bone Marrow Aspiration &amp; Biopsy</h2>
            <p>A small sample of bone marrow, usually taken from the hip bone under local anaesthesia, shows how blood cells are being produced. It is a key test to diagnose blood cancers, unexplained low counts and marrow failure.</p>
            <ul class="check-list">
              <li>Done under local anaesthesia</li>
              <li>Short procedure — usually go home the same day</li>
              <li>Used for diagnosis and to check treatment response</li>
            </ul>
            <a href="appointment.html?service=Bone%20Marrow%20Aspiration%20%26%20Biopsy" class="btn btn-brand mt-4">Book Procedure</a>
          </div>
        </div>
      </div>

      <div class="svc-detail" id="blood-transfusion">
        <div class="row align-items-center g-4">
          <div class="col-md-4"><div class="svc-detail-img"><img src="img/svc-blood-transfusion.jpg" alt="Blood transfusion bag on a stand" loading="lazy"><span class="svc-detail-badge"><i class="fa-solid fa-droplet"></i></span></div></div>
          <div class="col-md-8">
            <span class="svc-no">03</span>
            <h2>Blood Transfusion</h2>
            <p>Safe, monitored red blood cell transfusions for patients with severe anaemia — including thalassemia, aplastic anaemia and patients on cancer treatment.</p>
            <ul class="check-list">
              <li>Supervised transfusion with monitoring</li>
              <li>Regular transfusion programmes for thalassemia</li>
              <li>Available as a day care service</li>
            </ul>
            <a href="appointment.html?service=Blood%20Transfusion" class="btn btn-brand mt-4">Book Appointment</a>
          </div>
        </div>
      </div>

      <div class="svc-detail" id="platelet-transfusion">
        <div class="row align-items-center g-4 flex-md-row-reverse">
          <div class="col-md-4"><div class="svc-detail-img"><img src="img/svc-platelet.jpg" alt="Platelet collection from a donor" loading="lazy"><span class="svc-detail-badge"><i class="fa-solid fa-vial"></i></span></div></div>
          <div class="col-md-8">
            <span class="svc-no">04</span>
            <h2>Platelet Transfusion</h2>
            <p>Platelet support for patients with very low platelet counts or active bleeding — common during chemotherapy, in marrow failure, and in some infections.</p>
            <ul class="check-list">
              <li>Given when platelet count is dangerously low</li>
              <li>Support during chemotherapy and transplant</li>
              <li>Careful evaluation of the cause of low platelets</li>
            </ul>
            <a href="appointment.html?service=Platelet%20Transfusion" class="btn btn-brand mt-4">Book Appointment</a>
          </div>
        </div>
      </div>

      <div class="svc-detail" id="chemotherapy">
        <div class="row align-items-center g-4">
          <div class="col-md-4"><div class="svc-detail-img"><img src="img/svc-chemotherapy.jpg" alt="Chemotherapy infusion bags" loading="lazy"><span class="svc-detail-badge"><i class="fa-solid fa-syringe"></i></span></div></div>
          <div class="col-md-8">
            <span class="svc-no">05</span>
            <h2>Chemotherapy</h2>
            <p>Standard, evidence-based chemotherapy protocols for blood cancers such as leukaemia, lymphoma and multiple myeloma, with close monitoring of side effects and blood counts.</p>
            <ul class="check-list">
              <li>Personalised treatment protocols</li>
              <li>Supportive care for side effects</li>
              <li>Many cycles can be given in day care</li>
            </ul>
            <a href="appointment.html?service=Chemotherapy" class="btn btn-brand mt-4">Book Appointment</a>
          </div>
        </div>
      </div>

      <div class="svc-detail" id="immunotherapy">
        <div class="row align-items-center g-4 flex-md-row-reverse">
          <div class="col-md-4"><div class="svc-detail-img"><img src="img/svc-immunotherapy.jpg" alt="Immunotherapy infusion bags" loading="lazy"><span class="svc-detail-badge"><i class="fa-solid fa-shield-virus"></i></span></div></div>
          <div class="col-md-8">
            <span class="svc-no">06</span>
            <h2>Immunotherapy</h2>
            <p>Modern targeted therapies and monoclonal antibodies that help the body's immune system recognise and attack cancer cells, often used alongside or after chemotherapy.</p>
            <ul class="check-list">
              <li>Targeted treatment for selected blood cancers</li>
              <li>Often fewer side effects than conventional chemotherapy</li>
              <li>Planned based on diagnosis and test results</li>
            </ul>
            <a href="appointment.html?service=Immunotherapy" class="btn btn-brand mt-4">Book Appointment</a>
          </div>
        </div>
      </div>

      <div class="svc-detail" id="bmt">
        <div class="row align-items-center g-4">
          <div class="col-md-4"><div class="svc-detail-img"><img src="img/svc-bmt.jpg" alt="Stem cells under the microscope" loading="lazy"><span class="svc-detail-badge"><i class="fa-solid fa-dna"></i></span></div></div>
          <div class="col-md-8">
            <span class="svc-no">07</span>
            <h2>Bone Marrow Transplant</h2>
            <p>Bone marrow (stem cell) transplant replaces diseased marrow with healthy stem cells. It can offer a cure or long-term control for many blood cancers and marrow disorders. Dr. Nathani has performed numerous transplants of all three types:</p>
            <ul class="check-list">
              <li><strong>Autologous</strong> — the patient's own stem cells</li>
              <li><strong>Allogenic</strong> — stem cells from a matched donor</li>
              <li><strong>Haplo</strong> — stem cells from a half-matched family donor</li>
            </ul>
            <a href="appointment.html?service=Bone%20Marrow%20Transplant" class="btn btn-brand mt-4">Discuss Transplant</a>
          </div>
        </div>
      </div>

      <div class="svc-detail" id="day-care">
        <div class="row align-items-center g-4 flex-md-row-reverse">
          <div class="col-md-4"><div class="svc-detail-img"><img src="img/svc-day-care.jpg" alt="Patient receiving day care infusion" loading="lazy"><span class="svc-detail-badge"><i class="fa-solid fa-bed-pulse"></i></span></div></div>
          <div class="col-md-8">
            <span class="svc-no">08</span>
            <h2>Day Care Services</h2>
            <p>Many treatments don't need a hospital stay. In day care, patients receive their treatment under supervision and go home the same day.</p>
            <ul class="check-list">
              <li>Blood and platelet transfusions</li>
              <li>Chemotherapy and immunotherapy infusions</li>
              <li>Bone marrow procedures</li>
            </ul>
            <a href="appointment.html?service=Day%20Care%20Services" class="btn btn-brand mt-4">Book Appointment</a>
          </div>
        </div>
      </div> -->

    </div>
  </section>
  <?php endif; ?>



  <!-- ===== How care works (slick) ===== -->
  <section class="section services">
    <div class="container">
      <div class="row">
        <div class="col-md-8 mx-auto text-center">
          <span class="section-tag">Your Journey</span>
          <h2 class="section-title">How Treatment Works</h2>
        </div>
      </div>
      <div class="steps-slider">

        <?php if ( have_rows('journey') ) : ?>
    <?php $step_count = 1; ?>

    <?php while ( have_rows('journey') ) : the_row(); ?>

        <div class="step-wrap">
            <div class="step-card">

                <span class="step-no">
                    <?php echo esc_html( sprintf('%02d', $step_count) ); ?>
                </span>

                <i class="fa-solid fa-calendar-check"></i>

                <?php the_sub_field('treatment_works');?>

            </div>
        </div>

        <?php $step_count++; ?>

    <?php endwhile; ?>
<?php endif; ?>
        <!-- <div class="step-wrap">
          <div class="step-card">
            <span class="step-no">01</span>
            <i class="fa-solid fa-calendar-check"></i>
            <h4>Book a Visit</h4>
            <p>Choose Patna or Muzaffarpur and book your OPD slot.</p>
          </div>
        </div>
        <div class="step-wrap">
          <div class="step-card">
            <span class="step-no">02</span>
            <i class="fa-solid fa-user-doctor"></i>
            <h4>Consultation</h4>
            <p>Your history and reports are reviewed in detail.</p>
          </div>
        </div>
        <div class="step-wrap">
          <div class="step-card">
            <span class="step-no">03</span>
            <i class="fa-solid fa-flask-vial"></i>
            <h4>Diagnosis</h4>
            <p>Blood tests or bone marrow examination as needed.</p>
          </div>
        </div>
        <div class="step-wrap">
          <div class="step-card">
            <span class="step-no">04</span>
            <i class="fa-solid fa-notes-medical"></i>
            <h4>Treatment Plan</h4>
            <p>A clear plan — medicines, transfusion, chemo or transplant.</p>
          </div>
        </div>
        <div class="step-wrap">
          <div class="step-card">
            <span class="step-no">05</span>
            <i class="fa-solid fa-heart-pulse"></i>
            <h4>Follow-up</h4>
            <p>Regular monitoring until you are back to health.</p>
          </div>
        </div> -->
      </div>
    </div>
  </section>

  <!-- ===== CTA ===== -->
  <section class="cta-band">
    <div class="container">
      <div class="row align-items-center g-3">
        <div class="col-md-8">
          <h3>Not sure which service you need?</h3>
          <p>Start with an OPD consultation — we'll guide you from there.</p>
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