<?php
// Database connection
$host = "localhost";
$user = "your_database_user";
$pass = "your_database_password";
$db   = "your_database_name";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mahshid Bridal Couture | Custom Wedding Dresses & Alterations in Vancouver</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="keywords" content="wedding dresses Vancouver, bridal alterations, custom gowns, Mahshid couture, evening wear tailoring">
  <meta property="og:title" content="Mahshid Bridal Couture | Custom Wedding Dresses in Vancouver" />
  <meta property="og:description" content="Timeless bridal gowns and couture-level alterations tailored with love in Vancouver." />
  <meta property="og:image" content="https://mahshidbridal.com/images/22_resize.jpg" />
  <meta property="og:url" content="https://mahshidbridal.com" />
  <meta property="og:type" content="website" />
  
  <meta name="description" content="Custom wedding dresses and expert bridal alterations by Mahshid Bridal Couture in Vancouver. Over 20 years of experience in tailoring elegant and timeless gowns." />
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="icon" href="images/icon.jpeg" type="image/jpeg">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
      var $title = $('#stickyTitle');

      $(window).on('scroll', function () {
        var scroll = $(window).scrollTop();
        var heroHeight = $('.hero').outerHeight() ;

        if (scroll > heroHeight/2-30) {
          $title.addClass('sticky-title');
        } else {
          $title.removeClass('sticky-title header-mode');
        }

        if (scroll > heroHeight-80) {
          $title.addClass('header-mode');
          $title.removeClass('sticky-title');
        } else {
          $title.removeClass('header-mode');
        }
      });

      $(".scroll-down").on("click", function (e) {
      e.preventDefault(); 
      var targetOffset = $("#collection").offset().top - 70;
      $("html, body").animate({ scrollTop: targetOffset }, 100);
    });    


    function revealContactBoxes() {
      $('.contact-box').each(function (i) {
        const elTop = $(this).offset().top;
        const scrollBottom = $(window).scrollTop() + $(window).height();
        if (scrollBottom > elTop + 40) {
          $(this).delay(i * 150).queue(function (next) {
            $(this).css({ opacity: 1, transform: 'translateY(0)' });
            next();
          });
        }
      });
    }

    $(window).on('scroll', revealContactBoxes);
    revealContactBoxes();
    });

    function animateAlterationBlocks() {
    $('.alteration-feature').each(function () {
      const elTop = $(this).offset().top;
      const scrollBottom = $(window).scrollTop() + $(window).height();

      if (scrollBottom > elTop + 30) {
        $(this).addClass('visible');
      }
    });
  }

  $(document).ready(function () {
    animateAlterationBlocks();
    $(window).on('scroll', animateAlterationBlocks);
  });


  $(document).ready(function () {
    $('.hamburger').on('click', function () {
      const $menu = $('.mobile-menu');
      if ($menu.is(':visible')) {
        $menu.slideUp(200);
      } else {
        $menu.css('display', 'flex').hide().slideDown(200);
      }
    });
    $('.mobile-menu a').on('click', function () {
      $('.mobile-menu').slideUp(200);
    });
  });

  document.addEventListener("DOMContentLoaded", function () {
    const track = document.querySelector('.review-track');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    const cards = document.querySelectorAll('.review-card');

    let currentSlide = 0;

    function visibleCards() {
        return window.innerWidth <= 768 ? 1 : 4; // موبایل = 1 کارت، دسکتاپ = 4 کارت
    }

    function updateSlider() {
      const cardWidth = document.querySelector('.review-card').offsetWidth ;
      track.style.transform = `translateX(-${currentSlide * cardWidth}px)`;
    }

    nextBtn.addEventListener('click', () => {
      if (currentSlide < cards.length - visibleCards()) {
          currentSlide++;
          updateSlider();
      }
    });

    prevBtn.addEventListener('click', () => {
      if (currentSlide > 0) {
          currentSlide--;
          updateSlider();
      }
    });

    window.addEventListener('resize', updateSlider);
  });

  

</script>
</head>

  <body>
    <div class="mobile-header">
      <h1><a href="index.html">Mahshid Bridal</a></h1>
      <div class="hamburger">&#9776;</div>
    </div>

    <div class="mobile-image-banner">
      <img src="images/2222.JPG" alt="Bridal Visual" />
    </div>

    <div class="mobile-menu">
      <a href="#collection">Collection</a>
      <a href="#about">About</a>
      <a href="#alteration">Alteration</a>
      <a href="#reviews">Reviews</a>
      <a href="#contact">Contact</a>
      <a href="https://www.instagram.com/mahshid_couture" target="_blank">Instagram</a>
    </div>
  <!-- Hero Section -->
  <section class="hero">
    <img src="images/22_resize.jpg" alt="Hero Wedding Dress" class="hero-img" />
    <div class="hero-content">
      <div class="sticky-box">
        <div id="stickyTitle">
          <h1>Mahshid Bridal Couture</h1>
          <nav class="header-nav">
            <ul>
              <li><a href="https://www.instagram.com/mahshid_couture?igsh=eWVuamk4MnV3cmxq" target="_blank"><i style="font-size:23px" class="fa">&#xf16d;</i></a></li>
              <li><a href="#collection">Collection</a></li>
              <li><a href="#about">About</a></li>
              <li><a href="#alteration">Alteration</a></li>
              <li><a href="#reviews">Reviews</a></li>
              <li><a href="#contact">Contact</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
    <a href="#" class="scroll-down">↓</a>
  </section>

  <!-- Collection Section -->
  <section class="collection-flex" id="collection">
  <div class="collection-header">
    <h2>The 2025 Bridal Collection</h2>
    <p>Each gown, a unique masterpiece of elegance and craftsmanship.</p>
  </div>

  <div class="collection-row">
    <div class="collection-card">
      <img src="images/WhatsApp Image 2025-06-22 at 18.23.11.jpeg" alt="Lace Elegance Dress" />
      <p class="caption">Lace Elegance</p>
    </div>
    <div class="collection-card">
      <img src="images/122_resize.jpg" alt="Modern Grace Dress" />
      <p class="caption">Modern Grace</p>
    </div>
    <div class="collection-card">
      <img src="images/Mahshid red 1.jpeg" alt="Silk Royalty Dress" />
      <p class="caption">Silk Royalty</p>
    </div>
    <div class="collection-card">
      <img src="images/WhatsApp Image 2025-05-09 at 09.55.29.jpeg" alt="Boho Dream Dress" />
      <p class="caption">Boho Dream</p>
    </div>
  </div>
</section>




    <!-- About Section - Responsive Flex Layout -->
    <section class="about" id="about">
      <h2>About us</h2>
      <div class="about-row">
        <div class="about-text-first">
          <h3>Reliable & Professional<br>Tailor in Vancouver BC</h3>
          <p>At the heart of our bridal studio is Mahshid — a master bridal tailor with over 20 years of experience in designing and creating custom gowns. Her signature is simple yet powerful: every dress is custom-made to reflect the unique beauty and story of each woman who wears it.</p>
          <p>From breathtaking wedding gowns to perfectly coordinated bridesmaid dresses and elegant evening wear, Mahshid brings your vision to life with unmatched precision, care, and artistry.</p>
        </div>
        <div class="about-image">
          <img src="images/mahshid baloon1.jpeg" alt="Mahshid working with bride">
        </div>
      </div>

      <div class="about-row reverse">
        <div class="about-text-second">
          <h3>Meet the Founder</h3>
          <p>With over 20 years of experience. We believe every dress should reflect the individuality and beauty of the bride wearing it.</p>
          <blockquote>“Our pride is in every stitch, and our goal is your happiness.”</blockquote>
          <p class="signature">Founder & Master Tailor</p>
        </div>
        <div class="about-image-second">
          <img src="images/mahshid qermez moraba.jpeg" alt="Mahshid portrait">
        </div>
      </div>
    </section>


    <section id="alteration">
    <!-- Alteration Hero -->
    <section class="alteration-hero-section">
      <img src="images/ChatGPT Image Jun 28, 2025 at 08_02_55 PM.png" alt="Bridal tailoring studio" class="alteration-hero-img" />
      <div class="alteration-hero-text">
        <h2>Expert Bridal Alterations</h2>
        <p>Custom-fit elegance tailored to your body and story.</p>
      </div>
    </section>

    <!-- Intro -->
    <section class="alteration-intro-section">
      <div class="alteration-intro-wrapper">
        <h3>Why Choose Mahshid for Alterations?</h3>
        <p>Our bridal alterations are crafted with precision and heart. Whether it’s resizing your gown, adjusting length, or modernizing your heirloom dress — we focus on perfect fit, comfort, and elegance. Every detail matters, and every stitch tells your story.</p>
      </div>
    </section>

    <!-- Alteration Services - Block Layouts -->
    <section class="alteration-features">
      <!-- Block 1 -->
      <div class="alteration-feature reverse">
        <div class="alteration-image alteration-feature animate-left">
          <img src="images/chatgptlength.png" alt="Length adjustment" />
        </div>
        <div class="alteration-content alteration-feature animate-right">
          <h4>Length Adjustment</h4>
          <p>From floor-grazing bridal elegance to comfortable evening gowns, we custom-fit the length for your style and movement.</p>
        </div>
      </div>

      <!-- Block 2 -->
      <div class="alteration-feature">
        <div class="alteration-image alteration-feature animate-right" >
          <img src="images/gptresize.png" alt="Resizing dresses" />
        </div>
        <div class="alteration-content alteration-feature animate-left">
          <h4>Resizing & Shaping</h4>
          <p>Every silhouette is unique. We reshape dresses to follow your natural lines, enhancing comfort and confidence on your big day.</p>
        </div>
      </div>

      <!-- Block 3 -->
      <div class="alteration-feature reverse">
        <div class="alteration-image alteration-feature animate-left">
          <img src="images/gptlebasshab.png" alt="Evening gown alteration" />
        </div>
        <div class="alteration-content alteration-feature animate-right">
          <h4>Evening & Casual Wear</h4>
          <p>Beyond bridal — we also alter evening gowns and everyday garments, giving every piece a couture-level finish and fit.</p>
        </div>
      </div>
    </section>
  </section>
  <section id="reviews">
    <div class="reviews-wrapper">
      <h2>Customer Reviews</h2>
  
      <!-- review submission -->


      <div class="review-form-wrapper">
        <h3>Share Your Experience</h3>
        <?php if (isset($_GET['error'])): ?>
          <div class="review-error">
              <?php if ($_GET['error'] == 'invalid_email') echo "Invalid email format."; ?>
              <?php if ($_GET['error'] == 'invalid_phone') echo "Phone number must be 10 digits."; ?>
          </div>
          <script>
            if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.pathname + "#reviews");
            }
          </script>
        <?php endif; ?>
        <form action="submit_review.php" method="POST" class="review-form">
          <input type="text" name="name" placeholder="Your Name" required>
          <input type="email" name="email" placeholder="Your Email" required>
          <input type="tel" name="phone" placeholder="Your Phone Number" required>

          <label for="service">Service Provided:</label>
          <select name="service" id="service" required>
            <option value="">Select...</option>
            <option value="Wedding Dress Alteration">Wedding Dress Alteration</option>
            <option value="Evening Dress Alteration">Evening Dress Alteration</option>
            <option value="Custom Bridal Gown">Custom Bridal Gown</option>
          </select>

          <label>Rating:</label>
          <div class="star-rating">
            <input type="radio" name="rating" value="5" id="5"><label for="5">★</label>
            <input type="radio" name="rating" value="4" id="4"><label for="4">★</label>
            <input type="radio" name="rating" value="3" id="3"><label for="3">★</label>
            <input type="radio" name="rating" value="2" id="2"><label for="2">★</label>
            <input type="radio" name="rating" value="1" id="1"><label for="1">★</label>
          </div>

          <textarea name="message" placeholder="Write your review..." required></textarea>
          <button type="submit">Submit Review</button>
        </form>

      </div>
    </div>
  </section>
  

  <section class="contact-section" id="contact">
    <div class="contact-wrapper">
      <div class="contact-heading">
        <h2 class="contact-title">Let’s Create Something Beautiful Together</h2>
        <p class="contact-subtitle">
        We’d love to hear from you — whether it’s for custom bridal alterations, a studio visit, or just a quick question.
        </p>
      </div>
      <!-- Left Contact Info -->
      <div class="contact-info">
        <div class="info-columns">
          <div class="info-column">
            <div class="info-block">
              <h3>Studio Address</h3>
              <p><a href="https://maps.app.goo.gl/3FLnF2pxLXLPJcSB9" target="_blank">Vancouver, BC, Canada</a></p>
            </div>
            <div class="info-block">
              <h3>Website</h3>
              <p><a href="http://mahshidcouture.com" target="_blank">mahshidcouture.com</a></p>
            </div>
            <div class="info-block">
              <h3>Instagram</h3>
              <p><a href="https://www.instagram.com/mahshid_couture?igsh=eWVuamk4MnV3cmxq" target="_blank">mahshid_couture</a></p>
            </div>
          </div>
          <div class="info-column">
            <div class="info-block">
              <h3>Call Us</h3>
              <p><a href="tel:+11234567890">(604) 715-5535</a></p>
            </div>
            <div class="info-block">
              <h3>Email</h3>
              <p><a href="mailto:mahshid.tailoring@gmail.com">mahshid.tailoring@gmail.com</a></p>
            </div>
          </div>
        </div>
      </div>


      <div class="contact-visuals">
        <div class="map-container">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2751.6672397497478!2d-123.1242425!3d49.2846925!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5486718059e02531%3A0xb7ae5d8f33f5c484!2s774%20Thurlow%20St%2C%20Vancouver%2C%20BC%20V6E%201V9!5e1!3m2!1sen!2sca!4v1753567387288!5m2!1sen!2sca" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>        </div>
      </div>
    </div>
  </section>
  <div>

  

</body>
</html>
