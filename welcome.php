
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>welcome</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">

  

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
    }

    .slider-container {
      position: relative;
      overflow: hidden;
      height: 400px;
      border: 1px solid #ccc;
      border-radius: 10px;
    }

    .slide {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      background-size: cover;
      background-position: center;
      opacity: 0;
      z-index: 0;
      transition: opacity 1s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 20px;
    }

    .slide.active {
      opacity: 1;
      z-index: 1;
    }

    .slide h2 {
      font-size: 48px;
      color: #fff;
      text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.6);
      margin-bottom: 20px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      letter-spacing: 2px;
    }

    .explore-btn {
      background: linear-gradient(135deg, #007BFF, #00c6ff);
      color: white;
      padding: 14px 24px;
      font-size: 18px;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
    }

    .explore-btn:hover {
      background: linear-gradient(135deg, #0056b3, #0099cc);
      transform: translateY(-3px);
      box-shadow: 0 12px 20px rgba(0, 0, 0, 0.3);
    }

    
/* Feature cards container */
.feature-container {
    display: flex;
    gap: 70px;
    justify-content: center;
    flex-wrap: wrap;
    padding: 20px;
  }
  
  /* styling for individual feature card */
  .feature-card {
    /* 
    background-color: #adcdf3; */
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    width: 250px;
    text-align: center;
    padding: 20px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  
  /* Hover effect for feature cards */
  .feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
  }
  
  /* image styling */
  .feature-img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 20px;
  }
  
  /* Title styling */
  .feature-title {
    font-size: 1.25rem;
    color: #036;
    margin-bottom: 10px;
  }
  
  /* Description styling */
  .feature-description {
    font-size: 1rem;
    color: #000;
    margin-bottom: 10px;
  }
  
  /* Responsive Design */
  @media (max-width: 768px) {
    .feature-container {
      flex-direction: column;
      align-items: center;
    }
  
    .feature-card {
      margin-bottom: 20px;
    }
  }

  
.footer {
    background-color: #f7f9fc;
    color: #333;
    font-family: 'Segoe UI', sans-serif;
    padding: 50px 20px 20px;
    border-top: 1px solid #e1e1e1;
  }
  
  .footer-container {
    max-width: 1200px;
    margin: auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 30px;
  }
  
  .footer-brand h2 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #0077cc;
  }
  
  .footer-brand p {
    max-width: 300px;
    line-height: 1.6;
  }
  
  .footer-links > div {
    min-width: 180px;
  }
  
  .footer-links h4 {
    font-size: 16px;
    margin-bottom: 10px;
    color: #0077cc;
  }
  
  .footer-links ul {
    list-style: none;
    padding: 0;
  }
  
  .footer-links ul li {
    margin: 8px 0;
  }
  
  .footer-links ul li a {
    text-decoration: none;
    color: #555;
    transition: color 0.3s ease;
  }
  
  .footer-links ul li a:hover {
    color: #0077cc;
  }
  
  .social-icons a {
    margin-right: 10px;
    color: #555;
    font-size: 18px;
    transition: color 0.3s ease;
  }
  
  .social-icons a:hover {
    color: #0077cc;
  }
  
  .footer-bottom {
    text-align: center;
    margin-top: 30px;
    font-size: 14px;
    color: #999;
  }
  
  /* Responsive */
  @media (max-width: 768px) {
    .footer-container {
      flex-direction: column;
      align-items: flex-start;
    }
  
    .footer-links {
      display: flex;
      flex-direction: column;
      gap: 20px;
      width: 100%;
    }
  
    .footer-links > div {
      width: 100%;
    }
  }
  </style>
</head>
<body>
  <?php require 'partials/_nav.php'; ?>
  <br>

  <div class="slider-container">
    <div class="slide active" style="background-image: url('liabrary/webdev.jpg');">
      <h2>Learn Web Development</h2>
      <button class="explore-btn"><a style="text-decoration: none; color:#ffffff" href="courses.php"><b>Explore Courses</b></a></button>
    </div>
    <div class="slide" style="background-image: url('liabrary/datasci.jpg');">
      <h2>Master Data Science</h2>
      <button class="explore-btn"><a style="text-decoration: none; color:#ffffff" href="courses.php"><b>Explore Courses</b></a></button>
    </div>
    <div class="slide" style="background-image: url('liabrary/uiux.jpg');">
      <h2>Design Beautiful UI</h2>
      <button class="explore-btn"><a style="text-decoration: none; color:#ffffff" href="courses.php"><b>Explore Courses</b></a></button>
    </div>
  </div>

<br><br><b>
<h3>Courses By Categories</h3>
</b>
<?php

include 'partials/_dbconnect.php'; // DB connection

// Fetch all categories
$categories = mysqli_query($conn, "SELECT DISTINCT category FROM courses");

while ($cat = mysqli_fetch_assoc($categories)) {
    $category = $cat['category'];
    echo "<h2 class='text-2xl font-bold text-blue-700 mt-8 mb-4'>$category</h2>";

    // Fetch courses under this category
    $courses = mysqli_query($conn, "SELECT * FROM courses WHERE category = '$category'");

    echo "<div class='grid grid-cols-1 md:grid-cols-3 gap-6'>";

    while ($course = mysqli_fetch_assoc($courses)) {
        echo "
        <div class='bg-white rounded-xl shadow-lg p-4 hover:shadow-2xl transition-all duration-300'>
            <h3 class='text-lg font-semibold text-gray-800'>{$course['title']}</h3>
            <p class='text-sm text-gray-600 mb-2'>{$course['description']}</p>
            <span class='text-xs text-green-600'>Duration: {$course['duration']}</span>
            <a href='courses.php?id={$course['course_id']}' class='block mt-4 text-white bg-blue-500 px-4 py-2 rounded hover:bg-blue-600 text-center'>View Course</a>
        </div>
        ";
    }
    echo "</div>";
}
?>

<br><br>

  
<div class="feature-container">
    <div class="feature-card">
      <img src="liabrary/card2.jpeg" alt="Interactive Lessons" class="feature-img">
      <h3 class="feature-title">Interactive Lessons</h3>
      <p class="feature-description">Engage with hands-on exercises and real-time feedback to ensure you understand the concepts.</p>
    </div>

    <div class="feature-card">
      <img src="liabrary/card3.jpeg" alt="Expert Instructors" class="feature-img">
      <h3 class="feature-title">Expert Instructors</h3>
      <p class="feature-description">Learn from industry professionals with years of experience in the field.</p>
    </div>
    
    <div class="feature-card">
      <img src="liabrary/card1.webp" alt="Flexible Learning" class="feature-img">
      <h3 class="feature-title">Flexible Learning</h3>
      <p class="feature-description">Access the course materials anytime, anywhere—perfect for your schedule.</p>
    </div>
  </div>

  <!-- Footer Start -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-brand">
      <h2>Shikshaverse</h2>
      <p>Empowering education through technology. Learn, grow, and explore with us.</p>
    </div>

    <div class="footer-links">
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="#">Home</a></li>
          <li><a href="#">Courses</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">About Us</a></li>
        </ul>
      </div>

      <div>
        <h4>Support</h4>
        <ul>
          <li><a href="#">FAQs</a></li>
          <li><a href="#">Help Center</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Use</a></li>
        </ul>
      </div>

      <div>
        <h4>Contact Us</h4>
        <p>Email: support@shikshaverse.com</p>
        <p>Phone: +91 12345 67890</p>
        <div class="social-icons">
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
        </div>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 Shikshaverse. All rights reserved.</p>
  </div>
</footer>
<!-- Footer End -->

<!-- Font Awesome CDN for social icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />


  <script>
    const slides = document.querySelectorAll('.slide');
    let current = 0;

    function showNextSlide() {
      slides[current].classList.remove('active');
      current = (current + 1) % slides.length;
      slides[current].classList.add('active');
    }

    setInterval(showNextSlide, 4000);
  </script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>

</body>
</html>
