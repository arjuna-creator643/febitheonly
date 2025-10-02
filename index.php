<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Untuk Febi 💕</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Cormorant Garamond', 'Playfair Display', serif;
      background: linear-gradient(145deg, #fdf7f9, #fff0f5, #fdebf5);
      background-size: 300% 300%;
      animation: gradientBG 20s ease infinite;
      color: #5a3e4a;
      position: relative;
      padding-bottom: 100px;
      line-height: 1.6;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    #start-screen {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(253, 247, 249, 0.96);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      z-index: 1000;
      opacity: 1;
      transition: opacity 1.2s ease;
    }

    #start-btn {
      background: linear-gradient(135deg, #ff7aa2, #ff5a8c);
      color: white;
      border: none;
      padding: 18px 48px;
      font-size: 1.5rem;
      border-radius: 60px;
      cursor: pointer;
      box-shadow: 0 10px 30px rgba(255, 90, 140, 0.3);
      font-weight: 600;
      letter-spacing: 1px;
      position: relative;
      overflow: hidden;
      font-family: 'Playfair Display', serif;
      transition: all 0.4s ease;
    }

    #start-btn:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 35px rgba(255, 90, 140, 0.45);
    }

    .header {
      text-align: center;
      padding: 40px 20px 30px;
      position: relative;
      z-index: 10;
    }

    .title {
      font-size: 3.1rem;
      color: #d45a8a;
      margin-bottom: 28px;
      text-shadow: 0 3px 8px rgba(212, 90, 138, 0.12);
      font-weight: 700;
      letter-spacing: 1.5px;
      font-family: 'Playfair Display', serif;
    }

    .subtitle {
      font-size: 1.3rem;
      color: #a86a8f;
      margin-top: 12px;
      font-style: italic;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .nav-buttons {
      display: flex;
      justify-content: center;
      gap: 22px;
      flex-wrap: wrap;
      padding: 0 20px;
      margin-top: 20px;
    }

    .btn {
      background: linear-gradient(135deg, #ff9ec0, #ff7aa2);
      color: white;
      border: none;
      padding: 15px 32px;
      font-size: 1.2rem;
      border-radius: 60px;
      cursor: pointer;
      transition: all 0.45s cubic-bezier(0.165, 0.84, 0.44, 1);
      box-shadow: 0 6px 18px rgba(255, 122, 162, 0.28);
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      position: relative;
      overflow: hidden;
      font-family: 'Cormorant Garamond', serif;
      letter-spacing: 0.5px;
    }

    .btn::after {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: linear-gradient(135deg, #ff5a8c, #ff3c7a);
      opacity: 0;
      transition: opacity 0.4s;
      z-index: -1;
    }

    .btn:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: 0 10px 25px rgba(255, 122, 162, 0.45);
    }

    .btn:hover::after {
      opacity: 1;
    }

    #content {
      width: 100%;
      max-width: 920px;
      margin: 0 auto;
      padding: 30px 25px;
      opacity: 0;
      transform: translateY(20px) scale(0.98);
      transition: all 0.9s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    #content.loaded {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    .particles {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      pointer-events: none;
      z-index: 0;
    }

    .particle {
      position: absolute;
      font-size: 18px;
      opacity: 0;
      animation: floatParticle 15s infinite ease-in-out;
    }

    @keyframes floatParticle {
      0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
      10% { opacity: 0.6; }
      90% { opacity: 0.4; }
      100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
    }

    #music-control {
      position: fixed;
      bottom: 30px;
      right: 30px;
      z-index: 999;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: white;
      display: flex;
      justify-content: center;
      align-items: center;
      box-shadow: 0 6px 20px rgba(212, 90, 138, 0.35);
      cursor: pointer;
      opacity: 0;
      transition: all 0.6s ease;
      border: 2px solid #ff9ec0;
    }

    #music-control.show {
      opacity: 1;
      transform: scale(1);
    }

    #music-control:hover {
      transform: scale(1.12);
      box-shadow: 0 8px 25px rgba(212, 90, 138, 0.5);
    }

    #music-icon {
      color: #d45a8a;
      font-size: 1.4rem;
      transition: color 0.3s;
    }

    #music-control:hover #music-icon {
      color: #ff5a8c;
    }

    footer {
      text-align: center;
      padding: 30px 20px 50px;
      color: #a86a8f;
      font-style: italic;
      font-size: 1.15rem;
      position: relative;
      z-index: 10;
      font-family: 'Playfair Display', serif;
    }

    @media (max-width: 600px) {
      .title { font-size: 2.4rem; }
      .btn { padding: 14px 26px; font-size: 1.1rem; }
      .nav-buttons { gap: 16px; }
    }
  </style>
</head>
<body>

  <!-- Layar Mulai -->
  <div id="start-screen">
    <h2 style="font-size: 2.5rem; color: #d45a8a; margin-bottom: 30px; text-align: center; font-family: 'Playfair Display', serif; text-shadow: 0 3px 8px rgba(212,90,138,0.15);">
      ❤️ Dunia Cinta untuk Febi ❤️
    </h2>
    <button id="start-btn">
      <i class="fas fa-play"></i> Mulai dengan Musik
    </button>
    <p style="margin-top: 25px; color: #a86a8f; font-style: italic; font-size: 1.15rem; max-width: 500px; text-align: center;">
      Sebuah surat cinta digital yang hanya untukmu...
    </p>
  </div>

  <!-- Audio -->
  <audio id="bg-music" loop>
    <source src="assets/lagu.mp3" type="audio/mpeg">
    <source src="https://www.soundjay.com/misc/sounds/bell-ringing-05.wav" type="audio/mpeg">
  </audio>

  <!-- Kontrol Musik -->
  <div id="music-control" title="Kontrol Musik">
    <i class="fas fa-volume-up" id="music-icon"></i>
  </div>

  <!-- Partikel Latar -->
  <div class="particles" id="particles"></div>

  <!-- Header -->
  <div class="header">
    <h1 class="title">Hanya untuk Febi 💕</h1>
    <p class="subtitle">Karena kamu layak mendengar semua kata cinta ini</p>
    <div class="nav-buttons">
      <button class="btn" data-page="tentang_febi.html">
        <i class="fas fa-user"></i> Tentang Febi
      </button>
      <button class="btn" data-page="kenangan_febi.html">
        <i class="fas fa-images"></i> Mengenalmu
      </button>
      <button class="btn" data-page="harapan_febi.html">
        <i class="fas fa-star"></i> Harapan untuk Febi
      </button>
    </div>
  </div>

  <!-- Konten Dinamis -->
  <div id="content">
    <div style="text-align: center; padding: 60px 20px; color: #a86a8f; font-size: 1.3rem; line-height: 1.8; font-family: 'Playfair Display', serif;">
      <p>Klik salah satu tombol di atas</p>
      <p>untuk membuka surat cinta ini 💖</p>
    </div>
  </div>

  <footer>
    Dibuat dengan cinta yang tak berujung...
  </footer>

  <script>
    const startScreen = document.getElementById('start-screen');
    const startBtn = document.getElementById('start-btn');
    const music = document.getElementById('bg-music');
    const musicControl = document.getElementById('music-control');
    const musicIcon = document.getElementById('music-icon');
    const contentDiv = document.getElementById('content');
    const navButtons = document.querySelectorAll('.btn[data-page]');
    const particlesContainer = document.getElementById('particles');

    startBtn.addEventListener('click', () => {
      music.play().then(() => {
        localStorage.setItem('musicPlayed', 'true');
        startScreen.style.opacity = '0';
        setTimeout(() => {
          startScreen.style.display = 'none';
          musicControl.classList.add('show');
        }, 1000);
      }).catch(e => {
        alert("Izinkan suara di browser, lalu klik lagi.");
      });
    });

    musicControl.addEventListener('click', () => {
      if (music.paused) {
        music.play();
        musicIcon.className = 'fas fa-volume-up';
      } else {
        music.pause();
        musicIcon.className = 'fas fa-volume-mute';
      }
    });

    function loadPage(page) {
      contentDiv.style.opacity = '0';
      contentDiv.style.transform = 'translateY(10px) scale(0.99)';
      
      setTimeout(() => {
        fetch(page)
          .then(response => response.ok ? response.text() : Promise.reject('Halaman tidak ditemukan'))
          .then(html => {
            contentDiv.innerHTML = html;
            contentDiv.style.transform = 'translateY(20px) scale(0.98)';
            setTimeout(() => {
              contentDiv.style.opacity = '1';
              contentDiv.style.transform = 'translateY(0) scale(1)';
              window.scrollTo({ top: 0, behavior: 'smooth' });
            }, 30);
            
            if (page === 'kenangan_febi.html') {
              initKenanganSlider();
            }
          })
          .catch(err => {
            contentDiv.innerHTML = `<div style="text-align:center; padding:40px; color:#d45a8a; font-size:1.3rem;">${err}</div>`;
            contentDiv.style.opacity = '1';
            contentDiv.style.transform = 'translateY(0) scale(1)';
          });
      }, 350);
    }

    navButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        const page = btn.getAttribute('data-page');
        loadPage(page);
      });
    });

    function initKenanganSlider() {
      const slides = document.querySelectorAll('.slide');
      if (slides.length === 0) return;

      let currentSlide = 0;
      const totalSlides = slides.length;
      const slideContainer = document.querySelector('.slides');
      const dots = document.querySelectorAll('.dot');
      let slideInterval;

      function showSlide(index) {
        slideContainer.style.transform = `translateX(-${index * 100}%)`;
        dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
        currentSlide = index;
      }

      function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        showSlide(currentSlide);
      }

      slideInterval = setInterval(nextSlide, 5000);

      dots.forEach(dot => {
        dot.addEventListener('click', () => {
          clearInterval(slideInterval);
          showSlide(parseInt(dot.dataset.index));
          slideInterval = setInterval(nextSlide, 5000);
        });
      });
    }

    function createParticle() {
      const symbols = ['💖', '✨', '🌸', '💫'];
      const particle = document.createElement('div');
      particle.classList.add('particle');
      particle.innerHTML = symbols[Math.floor(Math.random() * symbols.length)];
      particle.style.left = Math.random() * 100 + 'vw';
      particle.style.fontSize = (Math.random() * 16 + 14) + 'px';
      particle.style.color = `hsl(${Math.random() * 360}, 75%, 68%)`;
      particle.style.animationDuration = (Math.random() * 10 + 12) + 's';
      particlesContainer.appendChild(particle);
      setTimeout(() => particle.remove(), 18000);
    }

    setInterval(createParticle, 900);
  </script>

</body>
</html>