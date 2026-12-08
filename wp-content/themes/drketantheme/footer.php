<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

?>
  <footer class="footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="footer-logo"><img src="<?php the_field('logo', 'option'); ?>" alt="Dr. Ketan Chandra Nathani logo"></div>
          <p><?php the_field('footer_text', 'option'); ?></p>
        </div>
        <div class="col-md-2 col-6">
          <h5>Quick Links</h5>
          <?php
            wp_nav_menu(array(
                'theme_location' => 'footer-menu',
                'container'      => false,
                'menu_class'     => 'col-md-2 col-6',
                'items_wrap'     => '<ul>%3$s</ul>',
                'fallback_cb'    => false,
                'depth'          => 1,
          ));
          ?>
        </div>
        
       <div class="col-md-3 col-6">
          <h5>Services</h5>
          <?php
          wp_nav_menu(array(
              'theme_location' => 'services-menu',
              'container'      => false,
              'menu_class'     => '',
          ));
        ?>
        </div> 
        
        <div class="col-md-3">
          <h5>Contact</h5>
          <ul class="footer-contact">
            <!-- <li><i class="fa-solid fa-location-dot"></i> <a href="https://share.google/eZy8HEyaWnnQMa0k8" target="_blank" rel="noopener">93/A, RK Avenue, Rajendra Nagar, Patna – 800016</a></li>
            <li><i class="fa-solid fa-location-dot"></i> <a href="https://www.google.com/maps/search/?api=1&amp;query=Atulya+Clinic+Rupaspur+Bridge+Bailey+Road+Patna" target="_blank" rel="noopener">Atulya Clinic, Bailey Road, Patna – 801503</a></li>
            <li><i class="fa-solid fa-location-dot"></i> <a href="https://www.google.com/maps/search/?api=1&amp;query=NH+30+Bailey+Road+MLA+Colony+Raja+Bazar+Indrapuri+Patna+800014" target="_blank" rel="noopener">NH 30, Bailey Road, Raja Bazar, Patna – 800014</a></li>
            <li><i class="fa-solid fa-location-dot"></i> <a href="https://www.google.com/maps/search/?api=1&amp;query=Prabhat+Cardiac+Centre+Juran+Chhapra+Muzaffarpur" target="_blank" rel="noopener">Prabhat Cardiac Centre, Juran Chhapra, Muzaffarpur — 1st &amp; 3rd Thu, 11 AM–2 PM</a></li> -->
            
<?php if ( have_rows('clinic_locations', 'option') ) : ?>

    <?php while ( have_rows('clinic_locations', 'option') ) : the_row(); ?>

        <?php
        $address = get_sub_field('clinic_address');
        $map_url = get_sub_field('google_maps_url');

        if ( empty($address) ) {
            continue;
        }
        ?>

        <li>
            <i class="fa-solid fa-location-dot"></i>

            <?php if ( ! empty($map_url) ) : ?>
                <a
                    href="<?php echo esc_url($map_url); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?php echo esc_html($address); ?>
                </a>
            <?php else : ?>
                <?php echo esc_html($address); ?>
            <?php endif; ?>
        </li>

    <?php endwhile; ?>

<?php endif; ?>

            <li><i class="fa-solid fa-phone"></i> <a href="tel:<?php the_field('contact_number', 'option'); ?>" class="js-phone-link"><span class="js-phone-text"><?php the_field('contact_number', 'option'); ?></span></a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; <span id="year"></span> Dr. Ketan Chandra Nathani. All rights reserved.</span>
      </div>
    </div>
  </footer>

  <a href="https://wa.me/918294816170?text=Hello%20Dr.%20Nathani%2C%20I%20would%20like%20to%20book%20an%20appointment." class="wa-float js-wa-link" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><i class="fa-brands fa-whatsapp"></i><span class="wa-label">Chat on WhatsApp</span></a>
  <a href="#home" class="back-top" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></a>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
  <script src="<?php echo esc_url(get_template_directory_uri());?>/drketan-assets/js/main.js"></script>
  <?php wp_footer();?>
</body>
</html>