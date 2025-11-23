<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>School Management System</title>
  <style>
    /* ====== Next CSS Style (Modern & Clean) ====== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: #f8f9fb;
      color: #333;
      overflow-x: hidden;
    }

    /* ====== Hero / Start Section ====== */
    .home-section {
      position: relative;
      width: 100%;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: linear-gradient(to right, #0052d4, #4364f7, #6fb1fc);
      color: white;
      text-align: center;
      padding: 40px;
    }

    .home-section h1 {
      font-size: 3rem;
      margin-bottom: 20px;
      letter-spacing: 1px;
    }

    .home-section p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: auto;
      line-height: 1.6;
    }

    /* ====== Image Slider ====== */
    .slider {
      position: relative;
      margin-top: 50px;
      width: 80%;
      max-width: 900px;
      height: 400px;
      overflow: hidden;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .slides {
      display: flex;
      width: 100%;
      transition: transform 1s ease;
    }

    .slides img {
      width: 100%;
      flex-shrink: 0;
      object-fit: cover;
    }

    /* ====== Slider Buttons ====== */
    .slider-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(255, 255, 255, 0.7);
      color: #333;
      border: none;
      padding: 10px 15px;
      font-size: 20px;
      border-radius: 50%;
      cursor: pointer;
      transition: 0.3s;
    }

    .slider-btn:hover {
      background: #fff;
    }

    .prev {
      left: 15px;
    }

    .next {
      right: 15px;
    }

    /* ====== Responsive ====== */
    @media (max-width: 768px) {
      .home-section h1 {
        font-size: 2rem;
      }

      .slider {
        height: 250px;
      }
    }
  </style>
</head>
<body>

  <!-- ===== Home Start Section ===== -->
  <section class="home-section">
    <h1>Welcome to Our School Management System</h1>
    <p>Empowering education with smart technology — manage students, teachers, and records effortlessly with our modern school management platform.</p>

    <!-- ===== JS Image Slider ===== -->
    <div class="slider">
      <div class="slides">
        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7" alt="School Campus">
        <img src="https://images.unsplash.com/photo-1596495577886-d920f1fb7238" alt="Classroom">
        <img src="https://images.unsplash.com/photo-1588075592446-264a91f7bb70" alt="Library">
        <img src="https://images.unsplash.com/photo-1581091870632-1a52e47f6b7b" alt="Students Learning">
      </div>
      <button class="slider-btn prev">&#10094;</button>
      <button class="slider-btn next">&#10095;</button>
    </div>
  </section>

  <script>
    // ====== JavaScript Slider Functionality ======
    const slides = document.querySelector('.slides');
    const images = document.querySelectorAll('.slides img');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    let index = 0;

    function showSlide(i) {
      index = (i + images.length) % images.length;
      slides.style.transform = `translateX(${-index * 100}%)`;
    }

    nextBtn.addEventListener('click', () => showSlide(index + 1));
    prevBtn.addEventListener('click', () => showSlide(index - 1));

    // Auto-slide every 4 seconds
    setInterval(() => showSlide(index + 1), 4000);
  </script>
</body>
</html>
