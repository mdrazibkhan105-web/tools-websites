$(function() {
  // Navbar scroll effect
  $(window).scroll(function() {
    if ($(this).scrollTop() > 50) {
      $('.navbar').addClass('scrolled');
    } else {
      $('.navbar').removeClass('scrolled');
    }
  });

  // Mobile nav toggle
  $('#navToggle').click(function() {
    $('#navMenu').toggleClass('open');
  });

  // Close mobile nav on link click
  $('.nav-links .nav-link').click(function() {
    $('#navMenu').removeClass('open');
  });

  // FAQ accordion
  $(document).on('click', '.faq-question', function() {
    var item = $(this).parent();
    var isActive = item.hasClass('active');
    $('.faq-item').removeClass('active');
    if (!isActive) item.addClass('active');
  });

  // Animate elements on scroll
  function animateOnScroll() {
    $('.tool-card, .faq-item, .stat-card').each(function() {
      var elemTop = $(this).offset().top;
      var viewBottom = $(window).scrollTop() + $(window).height() - 60;
      if (elemTop < viewBottom) {
        $(this).css({ opacity: 1, transform: 'translateY(0)' });
      }
    });
  }

  // Initial states
  $('.tool-card, .stat-card').css({ opacity: 0, transform: 'translateY(30px)', transition: 'all 0.5s ease' });

  $(window).scroll(animateOnScroll);
  animateOnScroll();

  // Smooth scroll for anchor links
  $('a[href^="#"]').click(function(e) {
    var target = $(this.getAttribute('href'));
    if (target.length) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: target.offset().top - 80 }, 600);
    }
  });

  // Mockup card animation
  var mockupCards = $('.mockup-card');
  var currentActive = 0;
  if (mockupCards.length > 0) {
    setInterval(function() {
      mockupCards.removeClass('active');
      currentActive = (currentActive + 1) % mockupCards.length;
      mockupCards.eq(currentActive).addClass('active');
    }, 2000);
  }
});