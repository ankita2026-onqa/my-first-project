 <?php 
/* Template Name: Home */
get_header();
?>
  <!-- ===== Page Banner ===== -->
  <section class="page-banner">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url('/home/') ); ?>">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Gallery</li>
        </ol>
      </nav>
      <h1><?php the_title();?></h1>
      <p><?php the_content();?></p>
    </div>
  </section>

  <!-- ===== Gallery ===== -->

<?php
$gallery_query = new WP_Query(array(
    'post_type'      => 'gallery',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'order'          => 'ASC',
));

$gallery_terms = get_terms(array(
    'taxonomy'   => 'gallery_category',
    'hide_empty' => false,
    'order'      => 'DESC',
));
?>

<section class="section">
    <div class="container">

        <!-- Dynamic Gallery Filters -->
        <div class="gallery-filter">
            <button type="button" class="active" data-filter="all">
                All
            </button>

            <?php if (!is_wp_error($gallery_terms) && !empty($gallery_terms)) : ?>
                <?php foreach ($gallery_terms as $term) : ?>
                    <button
                        type="button"
                        data-filter="<?php echo esc_attr($term->slug); ?>"
                    >
                        <?php if ($term->slug === 'camp') : ?>
                            <i class="fa-solid fa-people-group"></i>
                        <?php else : ?>
                            <i class="fa-solid fa-location-dot"></i>
                        <?php endif; ?>

                        <?php echo esc_html($term->name); ?>
                    </button>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="row g-3 gallery-grid">

            <?php if ($gallery_query->have_posts()) : ?>

                <?php while ($gallery_query->have_posts()) : ?>
                    <?php
                    $gallery_query->the_post();

                    $post_id = get_the_ID();

                    // Featured image URLs.
                    $image_url = get_the_post_thumbnail_url(
                        $post_id,
                        'full'
                    );

                    // ACF overlay caption.
                    $caption = function_exists('get_field')
                        ? get_field('gallery_caption', $post_id)
                        : '';

                    // Fallback to the post title.
                    if (empty($caption)) {
                        $caption = get_the_title($post_id);
                    }

                    // Assigned gallery categories.
                    $terms = get_the_terms(
                        $post_id,
                        'gallery_category'
                    );

                    $category_slugs = array();

                    if ($terms && !is_wp_error($terms)) {
                        foreach ($terms as $term) {
                            $category_slugs[] = $term->slug;
                        }
                    }

                    $category_classes = implode(' ', $category_slugs);

                    // Image alt text.
                    $image_alt = get_post_meta(
                        get_post_thumbnail_id($post_id),
                        '_wp_attachment_image_alt',
                        true
                    );

                    if (empty($image_alt)) {
                        $image_alt = $caption;
                    }
                    ?>

                    <?php if ($image_url) : ?>
                        <div
                            class="col-md-4 col-6 gallery-item"
                            data-cat="<?php echo esc_attr($category_classes); ?>"
                        >
                            <a
                                href="<?php echo esc_url($image_url); ?>"
                                class="gallery-link"
                                data-caption="<?php echo esc_attr($caption); ?>"
                            >
                                <?php
                                echo wp_get_attachment_image(
                                    get_post_thumbnail_id($post_id),
                                    'large',
                                    false,
                                    array(
                                        'alt'     => $image_alt,
                                        'loading' => 'lazy',
                                    )
                                );
                                ?>

                                <span class="gallery-overlay">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                    <span><?php echo esc_html($caption); ?></span>
                                </span>
                            </a>
                        </div>
                    <?php endif; ?>

                <?php endwhile; ?>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>

        <!-- Empty State -->
        <div class="gallery-empty hide">
            <i class="fa-regular fa-images"></i>
            <h4>Photos coming soon</h4>
            <p>
                We will add photos of this clinic shortly.
                <a href="<?php echo esc_url(home_url('/clinics/')); ?>">
                    See clinic address &amp; timings
                </a>.
            </p>
        </div>

    </div>
</section>

<!-- Lightbox -->
<div
    class="lightbox"
    id="lightbox"
    aria-hidden="true"
    role="dialog"
    aria-label="Image viewer"
>
    <button type="button" class="lb-btn lb-close" aria-label="Close">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <button type="button" class="lb-btn lb-prev" aria-label="Previous">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <figure>
        <img src="" alt="">
        <figcaption></figcaption>
    </figure>

    <button type="button" class="lb-btn lb-next" aria-label="Next">
        <i class="fa-solid fa-chevron-right"></i>
    </button>
</div>

<?php wp_reset_postdata(); ?>


  <!-- ===== CTA ===== -->
  <section class="cta-band">
    <div class="container">
      <div class="row align-items-center g-3">
        <div class="col-md-8">
          <h3>Visit us in Patna or Muzaffarpur</h3>
          <p>Book your consultation with Dr. Ketan Chandra Nathani.</p>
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