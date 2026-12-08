// ===== Clinic contact — replace with the real number (digits only, with country code) =====
var CLINIC_PHONE = '918294816170';

// ===== YouTube (Useful Links page) =====
// Paste a YouTube Data API key here and new uploads appear on the page by themselves.
var YT_API_KEY = '';
var YT_CHANNEL_ID = 'UC3VQDyEwuCb90S7EL_Et92Q';

$(function () {

  // Phone links / text
  var pretty = '+' + CLINIC_PHONE.slice(0, 2) + ' ' + CLINIC_PHONE.slice(2, 7) + ' ' + CLINIC_PHONE.slice(7);
  $('.js-phone-link').attr('href', 'tel:+' + CLINIC_PHONE);
  $('.js-phone-text').text(pretty);
  $('.js-wa-link').attr('href', 'https://wa.me/' + CLINIC_PHONE + '?text=' + encodeURIComponent('Hello Dr. Nathani, I would like to book an appointment.'));

  // ===== Hero typing headline =====
  var $typed = $('.js-typed');
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if ($typed.length && !reduceMotion) {
    var words = ['Blood Disorders', 'Low Haemoglobin', 'Low Platelets', 'Bleeding Issues', 'Blood Cancers', 'Bone Marrow Transplant'];
    var w = 0, c = words[0].length, deleting = true;
    var tick = function () {
      var word = words[w];
      c += deleting ? -1 : 1;
      $typed.text(word.slice(0, c));
      var delay = deleting ? 45 : 85;
      if (!deleting && c === word.length) { deleting = true; delay = 2000; }
      else if (deleting && c === 0) { deleting = false; w = (w + 1) % words.length; delay = 300; }
      setTimeout(tick, delay);
    };
    setTimeout(tick, 2200);
  }

  // ===== Slick: services =====
  $('.services-slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    dots: true,
    arrows: true,
    autoplay: true,
    autoplaySpeed: 3500,
    speed: 500,
    responsive: [
      { breakpoint: 992, settings: { slidesToShow: 2 } },
      { breakpoint: 576, settings: { slidesToShow: 1 } }
    ]
  });

  // ===== Slick: testimonials =====
  $('.testi-slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    dots: true,
    arrows: false,
    autoplay: true,
    autoplaySpeed: 5000,
    speed: 600,
    pauseOnHover: true,
    responsive: [
      { breakpoint: 992, settings: { slidesToShow: 2 } },
      { breakpoint: 576, settings: { slidesToShow: 1 } }
    ]
  });

  // ===== Slick: care steps (services page) =====
  $('.steps-slider').slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    dots: true,
    arrows: false,
    autoplay: true,
    autoplaySpeed: 3000,
    infinite: false,
    responsive: [
      { breakpoint: 992, settings: { slidesToShow: 2 } },
      { breakpoint: 576, settings: { slidesToShow: 1 } }
    ]
  });

  // ===== Muzaffarpur next visit (1st & 3rd Thursday, 11 AM – 2 PM) =====
  function nthThursday(year, month, n) {
    var d = new Date(year, month, 1);
    var offset = (4 - d.getDay() + 7) % 7;
    return new Date(year, month, 1 + offset + (n - 1) * 7, 14, 0, 0);
  }

  function nextMuzaffarpurVisit(from) {
    for (var i = 0; i < 3; i++) {
      var y = from.getFullYear();
      var m = from.getMonth() + i;
      var dates = [nthThursday(y, m, 1), nthThursday(y, m, 3)];
      for (var j = 0; j < dates.length; j++) {
        if (dates[j] > from) return dates[j];
      }
    }
  }

  function isMuzaffarpurDay(date) {
    if (date.getDay() !== 4) return false;
    var week = Math.ceil(date.getDate() / 7);
    return week === 1 || week === 3;
  }

  function formatVisit(d) {
    return d.toLocaleDateString('en-IN', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
  }

  var next = nextMuzaffarpurVisit(new Date());
  $('.js-next-visit').text(formatVisit(next) + ', 11 AM – 2 PM');

  // Upcoming visits list (clinics page)
  var $visitList = $('.js-visit-list');
  if ($visitList.length) {
    var d = new Date();
    for (var k = 0; k < 6; k++) {
      d = nextMuzaffarpurVisit(d);
      var week = Math.ceil(d.getDate() / 7) === 1 ? '1st Thursday' : '3rd Thursday';
      $visitList.append(
        $('<li>').append(
          $('<div>').append($('<strong>').text(formatVisit(d)), '<br>', $('<span>').text(week + ' · 11:00 AM – 2:00 PM')),
          k === 0 ? $('<em>').addClass('badge-next').text('Next') : ''
        )
      );
    }
  }

  // ===== Navbar: mobile menu slides in from the left =====
  function toggleMenu(open) {
    $('#mainMenu, .menu-overlay').toggleClass('open', open);
    $('body').toggleClass('menu-lock', open);
    $('.js-menu-open').attr('aria-expanded', open);
  }
  $('.js-menu-open').on('click', function () { toggleMenu(true); });
  $('.js-menu-close, .main-nav .nav-link').on('click', function () { toggleMenu(false); });
  $(document).on('keydown', function (e) { if (e.key === 'Escape') toggleMenu(false); });

  function onScroll() {
    $('.back-top').toggleClass('show', $(window).scrollTop() > 500);
  }
  $(window).on('scroll', onScroll);
  onScroll();

  // ===== Reveal on scroll =====
  var $reveal = $('.hl-item, .about-img, .edu-item, .cond-card, .clinic-card, .bmt-card, .appt-box, .section-title, .info-card, .svc-detail .row, .cond-detail, .yt-channel, .yt-feature > div');
  $reveal.addClass('reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.15 });
    $reveal.each(function () { io.observe(this); });
  } else {
    $reveal.addClass('in');
  }

  // ===== Gallery: filter =====
  $('.gallery-filter button').on('click', function () {
    var f = $(this).data('filter');
    $(this).addClass('active').siblings().removeClass('active');
    $('.gallery-item').each(function () {
      $(this).toggleClass('hide', f !== 'all' && $(this).data('cat') !== f);
    });
    $('.gallery-empty').toggleClass('hide', $('.gallery-item:not(.hide)').length > 0);
  });

  // ===== Useful Links: Shorts slider =====
  var shortsOpts = {
    slidesToShow: 4,
    slidesToScroll: 1,
    dots: true,
    arrows: false,
    infinite: false,
    responsive: [
      { breakpoint: 992, settings: { slidesToShow: 3 } },
      { breakpoint: 768, settings: { slidesToShow: 2 } }
    ]
  };
  $('.shorts-slider').slick(shortsOpts);
  $('.js-shorts-prev').on('click', function () { $('.shorts-slider').slick('slickPrev'); });
  $('.js-shorts-next').on('click', function () { $('.shorts-slider').slick('slickNext'); });

  // ===== Useful Links: pull new uploads from YouTube automatically =====
  // Without a key the videos written in useful-links.html are shown as they are.
  if ($('.shorts-slider').length && YT_API_KEY) {
    var api = 'https://www.googleapis.com/youtube/v3/';
    var esc = function (t) { return $('<div>').text(t).html(); };
    var ytDate = function (iso) {
      return new Date(iso).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
    };
    var seconds = function (d) {
      var m = /PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?/.exec(d) || [];
      return (+m[1] || 0) * 3600 + (+m[2] || 0) * 60 + (+m[3] || 0);
    };

    $.getJSON(api + 'playlistItems', {
      part: 'contentDetails', maxResults: 50, key: YT_API_KEY,
      playlistId: 'UU' + YT_CHANNEL_ID.slice(2)
    }).then(function (res) {
      var ids = $.map(res.items, function (it) { return it.contentDetails.videoId; });
      return $.getJSON(api + 'videos', { part: 'snippet,contentDetails', id: ids.join(','), key: YT_API_KEY });
    }).then(function (res) {
      var videos = res.items, shorts = [], latest = null;
      $.each(videos, function (i, v) {
        // YouTube Shorts are 3 minutes or less
        if (seconds(v.contentDetails.duration) <= 180) shorts.push(v);
        else if (!latest) latest = v;
      });

      $('.js-yt-count').text(videos.length);

      if (latest) {
        var t = latest.snippet.title;
        $('.js-feat-thumb').attr({ 'data-id': latest.id, 'aria-label': 'Play ' + t })
          .find('img').attr({ src: 'https://i.ytimg.com/vi/' + latest.id + '/hqdefault.jpg', alt: t });
        $('.js-feat-link').attr('href', 'https://www.youtube.com/watch?v=' + latest.id);
        $('.js-feat-date').html('<i class="fa-regular fa-calendar"></i> ' + ytDate(latest.snippet.publishedAt));
      }

      if (shorts.length) {
        var html = $.map(shorts, function (v, i) {
          var num = (i < 9 ? '0' : '') + (i + 1), title = esc(v.snippet.title), day = ytDate(v.snippet.publishedAt);
          return '<div class="short-slide"><div class="short-card">' +
            '<span class="short-badge"><i class="fa-brands fa-youtube"></i> Shorts</span>' +
            '<span class="short-num">' + num + '</span>' +
            '<button type="button" class="yt-thumb js-yt" data-id="' + v.id + '" aria-label="Play ' + title + '">' +
            '<img src="https://i.ytimg.com/vi/' + v.id + '/hqdefault.jpg" alt="' + title + '" loading="lazy">' +
            '<span class="yt-play"><i class="fa-solid fa-play"></i></span></button>' +
            '<div class="short-foot"><span><i class="fa-regular fa-calendar"></i> ' + day + '</span>' +
            '<a href="https://www.youtube.com/shorts/' + v.id + '" target="_blank" rel="noopener" aria-label="Open on YouTube">' +
            '<i class="fa-solid fa-arrow-up-right-from-square"></i></a></div></div></div>';
        }).join('');
        $('.shorts-slider').slick('unslick').html(html).slick(shortsOpts);
      }
    });
  }

  // ===== Useful Links: load the YouTube player only when clicked =====
  $(document).on('click', '.js-yt', function () {
    var id = $(this).attr('data-id');
    $(this).replaceWith('<div class="yt-thumb"><iframe src="https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0" title="YouTube video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>');
  });

  // ===== Gallery: lightbox (navigates only the visible photos) =====
  var $lb = $('#lightbox');
  if ($lb.length) {
    var $lbImg = $lb.find('img'), $lbCap = $lb.find('figcaption');
    var items = [], current = 0;

    var show = function (i) {
      current = (i + items.length) % items.length;
      var $a = $(items[current]);
      $lbImg.attr({ src: $a.attr('href'), alt: $a.find('img').attr('alt') });
      $lbCap.text($a.data('caption'));
    };
    var close = function () {
      $lb.removeClass('open').attr('aria-hidden', 'true');
      $('body').css('overflow', '');
    };

    $('.gallery-link').on('click', function (e) {
      e.preventDefault();
      items = $('.gallery-item:not(.hide) .gallery-link').get();
      show(items.indexOf(this));
      $lb.addClass('open').attr('aria-hidden', 'false');
      $('body').css('overflow', 'hidden');
    });
    $lb.find('.lb-prev').on('click', function () { show(current - 1); });
    $lb.find('.lb-next').on('click', function () { show(current + 1); });
    $lb.find('.lb-close').on('click', close);
    $lb.on('click', function (e) { if (e.target === this) close(); });
    $(document).on('keydown', function (e) {
      if (!$lb.hasClass('open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(current - 1);
      if (e.key === 'ArrowRight') show(current + 1);
    });
  }

  // Map tabs: switch the embedded map between clinics
  $('.map-tabs button').on('click', function () {
    $(this).addClass('active').siblings().removeClass('active');
    $(this).closest('.col-md-12').find('.js-clinic-map').attr('src', $(this).data('map'));
  });

  // "Book Here" on a clinic card: pick that clinic in the form and scroll to it
  $('.js-pick-clinic').on('click', function (e) {
    e.preventDefault();
    $('#fClinic').val($(this).data('clinic'));
    document.getElementById('apptForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
    document.getElementById('fName').focus({ preventScroll: true });
  });

  // ===== Appointment form → WhatsApp =====
  // Pre-select service / clinic from ?service=… or ?clinic=… in the URL
  var params = new URLSearchParams(window.location.search);
  if (params.get('service')) $('#fService').val(params.get('service'));
  if (params.get('clinic')) $('#fClinic').val(params.get('clinic'));

  var $date = $('#fDate');
  $date.attr('min', new Date().toISOString().split('T')[0]);

  $('#apptForm').on('submit', function (e) {
    e.preventDefault();
    var form = this;
    var clinic = $('#fClinic').val();
    var dateVal = $date.val();

    $date[0].setCustomValidity('');
    $('.js-date-msg').text('Please choose a date.');
    if (dateVal && clinic === 'Muzaffarpur') {
      var parts = dateVal.split('-');
      var picked = new Date(parts[0], parts[1] - 1, parts[2]);
      if (!isMuzaffarpurDay(picked)) {
        $date[0].setCustomValidity('Muzaffarpur OPD is only on 1st & 3rd Thursday.');
        $('.js-date-msg').text('Muzaffarpur OPD is only on the 1st & 3rd Thursday.');
      }
    }

    if (!form.checkValidity()) {
      form.classList.add('was-validated');
      return;
    }

    var msg = 'Hello Dr. Ketan Chandra Nathani,%0A%0AI would like to book an appointment.%0A' +
      '*Name:* ' + encodeURIComponent($('#fName').val()) + '%0A' +
      '*Phone:* ' + encodeURIComponent($('#fPhone').val()) + '%0A' +
      '*Clinic:* ' + encodeURIComponent($('#fClinic option:selected').text()) + '%0A' +
      '*Date:* ' + encodeURIComponent(dateVal) + '%0A' +
      '*Service:* ' + encodeURIComponent($('#fService').val());
    var note = $('#fMsg').val().trim();
    if (note) msg += '%0A*Message:* ' + encodeURIComponent(note);

    window.open('https://wa.me/' + CLINIC_PHONE + '?text=' + msg, '_blank');
    form.reset();
    form.classList.remove('was-validated');
  });

  $('#year').text(new Date().getFullYear());
});
