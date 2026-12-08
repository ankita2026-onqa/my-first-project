   <?php 
/* Template Name: Useful Links */
get_header();
?>

<!-- ===== Page Banner ===== -->
  <section class="page-banner yt-banner">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url('/home/') ); ?>">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php the_title();?></li>
        </ol>
      </nav>
      <h1><?php the_title();?></h1>
      <p><?php the_content();?></p>
    </div>
  </section>

  <!-- ===== Channel strip ===== -->
  <section class="section yt-intro">
    <div class="container">
      <div class="yt-channel">
        <div class="row align-items-center g-4">
          <div class="col-md-8">
            <div class="yt-channel-in">
              <div class="yt-channel-logo"><img src="<?php echo the_post_thumbnail_url();?>" alt="Dr. Ketan Chandra Nathani"><span><i class="fa-brands fa-youtube"></i></span></div>
              <div>
                <span class="yt-kicker">Official YouTube Channel</span>
                <h2>Dr. Ketan Chandra Nathani</h2>
                <span class="yt-handle"><?php the_field('channel_name')?> &nbsp;·&nbsp; <span class="js-yt-count"><?php the_field('number_of_videos')?></span> videos</span>
              </div>
            </div>
          </div>
          <div class="col-md-4 text-md-end">
            <a href="<?php the_field('card_youtube_link')?>" target="_blank" rel="noopener" class="btn btn-yt btn-yt-lg"><i class="fa-brands fa-youtube"></i> Subscribe</a>
          </div>
        </div>
      </div>

      <!-- Latest video -->
      <div class="row align-items-center g-5 yt-feature">
        <div class="col-md-7">
          <div class="yt-frame">
            <span class="yt-new">New</span>
            <button type="button" class="yt-thumb js-yt js-feat-thumb" data-id="<?php the_field('video_id');?>" aria-label="Play latest video">
              <img src="<?php the_field('banner_image_of_video');?>" alt="Latest video by Dr. Ketan Chandra Nathani" loading="lazy">
              <span class="yt-play yt-play-lg"><i class="fa-solid fa-play"></i></span>
            </button>
          </div>
        </div>
        <?php the_field('latest_video_info');?>
        <!-- <div class="col-md-5">
          <span class="section-tag">Latest Video</span>
          <h2 class="section-title">Learn about your blood health</h2>
          <p>Dr. Nathani explains blood disorders, blood cancer and bone marrow transplant in simple language — so patients and families know what to expect.</p>
          <ul class="yt-points">
            <li><i class="fa-solid fa-droplet"></i> Anemia, low platelets &amp; bleeding disorders</li>
            <li><i class="fa-solid fa-ribbon"></i> Leukemia, lymphoma &amp; myeloma</li>
            <li><i class="fa-solid fa-dna"></i> Bone marrow transplant</li>
          </ul>
          <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="https://www.youtube.com/watch?v=L_nhtAVKtFA" target="_blank" rel="noopener" class="btn btn-brand js-feat-link"><i class="fa-brands fa-youtube"></i> Watch on YouTube</a>
            <span class="yt-date js-feat-date"><i class="fa-regular fa-calendar"></i> 27 Oct 2026</span>
          </div>
        </div> -->
      </div>
    </div>
  </section>

  <!-- ===== Shorts ===== -->
  <section class="section yt-shorts">
    <span class="yt-blob one"></span><span class="yt-blob two"></span>
    <div class="container">
      <div class="row align-items-end g-3 mb-4">
        <div class="col-md-8">
          <span class="section-tag light">Quick Health Tips</span>
          <h2 class="section-title">YouTube Shorts</h2>
          <p>Under a minute each — tap any video to play it here.</p>
        </div>
        <div class="col-md-4 text-md-end">
          <div class="shorts-nav">
            <button type="button" class="js-shorts-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="js-shorts-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>
      </div>
      <div class="shorts-slider">
    <?php if ( have_rows('youtube_shorts') ) : ?>
        <?php $step_count = 1; ?>
    <?php while ( have_rows('youtube_shorts') ) : the_row(); ?>

          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num"><?php echo esc_html( sprintf('%02d', $step_count) ); ?></span>
              <button type="button" class="yt-thumb js-yt" data-id="6CTTG8zg6k0" aria-label="Play short from 25 Oct 2026">
                <img src="<?php the_sub_field('banner_images');?>" alt="Short video by Dr. Ketan Chandra Nathani, 25 Oct 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> <?php the_sub_field('upload_date');?> </span>
                <a href="<?php the_sub_field('video_links');?>" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
    <?php $step_count++; ?>
        <?php endwhile; ?>
        <?php endif; ?>
          <!-- <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">02</span>
              <button type="button" class="yt-thumb js-yt" data-id="0-mRTNa1FaE" aria-label="Play short from 29 Sep 2026">
                <img src="https://i.ytimg.com/vi/0-mRTNa1FaE/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 29 Sep 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 29 Sep 2026</span>
                <a href="https://www.youtube.com/shorts/0-mRTNa1FaE" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">03</span>
              <button type="button" class="yt-thumb js-yt" data-id="c1JFFN83MbI" aria-label="Play short from 24 Sep 2026">
                <img src="https://i.ytimg.com/vi/c1JFFN83MbI/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 24 Sep 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 24 Sep 2026</span>
                <a href="https://www.youtube.com/shorts/c1JFFN83MbI" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">04</span>
              <button type="button" class="yt-thumb js-yt" data-id="_IN4ZoylKLw" aria-label="Play short from 4 Jul 2026">
                <img src="https://i.ytimg.com/vi/_IN4ZoylKLw/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 4 Jul 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 4 Jul 2026</span>
                <a href="https://www.youtube.com/shorts/_IN4ZoylKLw" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">05</span>
              <button type="button" class="yt-thumb js-yt" data-id="I-UqlbgGE9I" aria-label="Play short from 26 Jun 2026">
                <img src="https://i.ytimg.com/vi/I-UqlbgGE9I/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 26 Jun 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 26 Jun 2026</span>
                <a href="https://www.youtube.com/shorts/I-UqlbgGE9I" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">06</span>
              <button type="button" class="yt-thumb js-yt" data-id="tgMPkI6YXtA" aria-label="Play short from 24 Jun 2026">
                <img src="https://i.ytimg.com/vi/tgMPkI6YXtA/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 24 Jun 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 24 Jun 2026</span>
                <a href="https://www.youtube.com/shorts/tgMPkI6YXtA" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">07</span>
              <button type="button" class="yt-thumb js-yt" data-id="YBCciSQHbl8" aria-label="Play short from 22 Jun 2026">
                <img src="https://i.ytimg.com/vi/YBCciSQHbl8/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 22 Jun 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 22 Jun 2026</span>
                <a href="https://www.youtube.com/shorts/YBCciSQHbl8" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">08</span>
              <button type="button" class="yt-thumb js-yt" data-id="OXhrii_kGNY" aria-label="Play short from 22 Jun 2026">
                <img src="https://i.ytimg.com/vi/OXhrii_kGNY/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 22 Jun 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 22 Jun 2026</span>
                <a href="https://www.youtube.com/shorts/OXhrii_kGNY" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">09</span>
              <button type="button" class="yt-thumb js-yt" data-id="8aov4QUa2AA" aria-label="Play short from 22 Jun 2026">
                <img src="https://i.ytimg.com/vi/8aov4QUa2AA/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 22 Jun 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 22 Jun 2026</span>
                <a href="https://www.youtube.com/shorts/8aov4QUa2AA" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">10</span>
              <button type="button" class="yt-thumb js-yt" data-id="ZjlzRjel2oY" aria-label="Play short from 23 May 2026">
                <img src="https://i.ytimg.com/vi/ZjlzRjel2oY/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 23 May 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 23 May 2026</span>
                <a href="https://www.youtube.com/shorts/ZjlzRjel2oY" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">11</span>
              <button type="button" class="yt-thumb js-yt" data-id="tW70Q-Q4tiU" aria-label="Play short from 18 May 2026">
                <img src="https://i.ytimg.com/vi/tW70Q-Q4tiU/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 18 May 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 18 May 2026</span>
                <a href="https://www.youtube.com/shorts/tW70Q-Q4tiU" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">12</span>
              <button type="button" class="yt-thumb js-yt" data-id="kI3DUNZwSjg" aria-label="Play short from 18 May 2026">
                <img src="https://i.ytimg.com/vi/kI3DUNZwSjg/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 18 May 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 18 May 2026</span>
                <a href="https://www.youtube.com/shorts/kI3DUNZwSjg" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div>
          <div class="short-slide">
            <div class="short-card">
              <span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>
              <span class="short-num">13</span>
              <button type="button" class="yt-thumb js-yt" data-id="kSHhfNpfV2E" aria-label="Play short from 18 May 2026">
                <img src="https://i.ytimg.com/vi/kSHhfNpfV2E/hqdefault.jpg" alt="Short video by Dr. Ketan Chandra Nathani, 18 May 2026" loading="lazy">
                <span class="yt-play"><i class="fa-solid fa-play"></i></span>
              </button>
              <div class="short-foot">
                <span><i class="fa-regular fa-calendar"></i> 18 May 2026</span>
                <a href="https://www.youtube.com/shorts/kSHhfNpfV2E" target="_blank" rel="noopener" aria-label="Open on YouTube"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
            </div>
          </div> -->
      </div>
      <div class="text-center mt-5">
        <a href="https://www.youtube.com/@ketannathani2201/shorts" target="_blank" rel="noopener" class="btn btn-yt btn-yt-lg"><i class="fa-brands fa-youtube"></i> See All Videos on YouTube</a>
      </div>
    </div>
  </section>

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