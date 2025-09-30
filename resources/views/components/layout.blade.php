<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Adventure Landing Page</title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  <x-navbar></x-navbar>
    
  {{ $slot }}

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-content">
      <!-- Footer About -->
      <div class="footer-about">
        <img src="/assets/img/footer/logo-footer.png" alt="Logo" class="footer-logo">
        <p>
          We craft personalized canyoning adventures that blend adrenaline, culture, and nature.
        </p>
  
        <div class="footer-partners">
          <span>We are on</span>
          <div class="partners-logos">
            <img src="/assets/img/footer/ready.png" alt="Ready Bali">
            <img src="/assets/img/footer/kayak.png" alt="Kayak">
          </div>
        </div>
      </div>
  
      <!-- Footer Contact -->
      <div class="footer-contact">
        <div class="contact-item">
          <div class="icon"><img src="/assets/img/footer/whatsapp.png" alt="WhatsApp"></div>
          <span>+62 877-5434-8849</span>
        </div>
        <div class="contact-item">
          <div class="icon"><img src="/assets/img/footer/mail.png" alt="Email"></div>
          <span>info@adrenalinerushbali.com</span>
        </div>
        <div class="contact-item">
          <div class="icon"><img src="/assets/img/footer/location.png" alt="Location"></div>
          <span>Gitgit, Sukasada, Bali – Indonesia</span>
        </div>
      </div>
  
      <!-- Footer Links -->
      <div class="footer-links">
        <h4>Quick Way</h4>
        <ul>
          <li><a href="#">Canyoning List</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Trekking</a></li>
          <li><a href="#">About</a></li>
        </ul>
      </div>
  
      <!-- Footer Legal -->
      <div class="footer-legal">
        <h4>Others</h4>
        <ul>
          <li><a href="#">Privacy policy</a></li>
          <li><a href="#">Terms & conditions</a></li>
        </ul>
      </div>
    </div>
  
    <!-- Footer Copyright -->
    <div class="footer-copyright">
      <span>© Copyright 2024 Bali Canyoning by Adrenaline Rush Bali Team. All rights reserved.</span>
      <div class="socials">
        <a href="#"><img src="/assets/img/footer/instagram.png" alt="Instagram"></a>
        <a href="#"><img src="/assets/img/footer/facebook.png" alt="Facebook"></a>
        <a href="#"><img src="/assets/img/footer/youtube.png" alt="YouTube"></a>
      </div>
    </div>
  </footer> 

  <!-- WhatsApp Button -->
  <a href="https://wa.me/6287754348849" 
    target="_blank" 
    class="whatsapp-button">
    <img src="/assets/img/whatsapp.png" alt="WhatsApp">
  </a>

  {{-- -------------Java Script --------------- --}}
  {{-- Script Navbar --}}
  <script>
    const toggle = document.getElementById("menu-toggle");
    const mobileMenu = document.getElementById("mobile-menu");

    toggle.addEventListener("click", () => {
      mobileMenu.classList.toggle("active");
    });
  </script>

  {{-- Script Carousel --}}
  <script>
    const track = document.querySelector('.carousel-track');
    const nextBtn = document.querySelector('.next');
    const prevBtn = document.querySelector('.prev');
    const cardWidth = document.querySelector('.testimonial-card').offsetWidth + 20; // +gap

    nextBtn.addEventListener('click', () => {
      track.scrollBy({ left: cardWidth, behavior: 'smooth' });
    });

    prevBtn.addEventListener('click', () => {
      track.scrollBy({ left: -cardWidth, behavior: 'smooth' });
    });
  </script>

  {{-- FaQ Script  --}}
  <script>
    document.querySelectorAll(".faq-question").forEach(button => {
      button.addEventListener("click", () => {
        const item = button.closest(".faq-item");
    
        if (item.classList.contains("active")) {
          item.classList.remove("active");
        } else {
          document.querySelectorAll(".faq-item").forEach(i => i.classList.remove("active"));
          item.classList.add("active");
        }
      });
    });
  </script>
    
</body>
</html>
