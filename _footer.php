<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        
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
    
  <!-- Footer Start -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-brand">
      <h2>Nextclass</h2>
      <p>Empowering education through technology. Learn, grow, and explore with us.</p>
    </div>

    <div class="footer-links">
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="welcome.php">Home</a></li>
          <li><a href="courses.php">Courses</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="aboutus.php">About Us</a></li>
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
        <p>Email: support@Nextclass.com</p>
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
    <p>&copy; 2025 Nextclass. All rights reserved.</p>
  </div>
</footer>
<!-- Footer End -->

<!-- Font Awesome CDN for social icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />


</body>
</html>