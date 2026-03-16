<?php session_start(); ?> <!-- Start PHP session for user login state -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Food Webpage</title>
  <!-- Google Fonts and Font Awesome for icons -->
  <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville&display=swap" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <!-- Custom CSS for this page -->
  <link rel="stylesheet" href="About.css" />
</head>
<body>
  <!-- Navbar: Top navigation bar with logo, menu, links, and user profile/login -->
  <div class="navbar">
    <div class="logo-menu">
      <img src="images/logo.png" alt="Logo" />
      <button class="menu-toggle"><i class="fas fa-bars"></i></button>
    </div>
    <div class="links">
      <!-- Navigation links -->
      <a href="Home Page.php"><span class="red">Home</span></a>
      <a href="Desserts.php">Desserts</a>
      <a href="About.php">About</a>
      <a href="Contact.php">Contact</a>
    </div>
    <div class="profile">
      <div class="login-register">
        <?php if (isset($_SESSION['username'])): ?>
          <!-- User profile dropdown if logged in -->
          <div class="user-dropdown" id="userDropdownWrapper">
            <i class="fas fa-user-circle" id="userIcon" title="User Profile"></i>
            <div class="dropdown-content" id="userDropdown">
              <img src="images/logo.png" alt="Site Logo" />
              <p class="greeting">Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</p>
              <div class="user-info-wrapper">
                <p class="user-info">Username: <br><?= htmlspecialchars($_SESSION['username']) ?></p>
                <p class="user-info">Email: <br><?= htmlspecialchars($_SESSION['email']) ?></p>
              </div>
              <p class="phrase">Thanks for being part of our sweet community.</p>
              <form action="logout.php" method="post">
                <button type="submit" class="logout-btn">Log Out</button>
              </form>
            </div>
          </div>
        <?php else: ?>
          <!-- Show login/register link if not logged in -->
          <a href="Log-in Form.php">Login | Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Introduction Section: About the site -->
  <section class="intro-section">
    <div class="intro-container">
      <h1>
        Welcome to 
      </h1>
      <img src="images/logo.png" alt="Savouré Logo" class="logo" />
      <div class="intro-text">
        <hr>
        <br><br>
        <p>
          <strong>Savouré</strong> is your digital dessert diary, carefully crafted to showcase the rich, vibrant, and sweet food culture of Sariaya, Quezon. 
          This webpage is more than just a collection of food photos. It’s a personal journey of tasting, discovering, and celebrating our town’s 
          finest local sweets.
        </p>
        <br><br>
        <p>
          Here, you’ll find detailed reviews of popular and hidden gem desserts, from classic Filipino favorites like leche flan and yema cake, 
          to uniquely Sariayahin creations you may not have heard of. Every post reflects a genuine, firsthand experience written from a local’s 
          point of view with honesty, warmth, and love for food.
        </p>
        <br><br>
        <p>
          Whether you’re a dessert lover, a local resident looking for new flavors, or a curious traveler seeking authentic Filipino sweets, 
          <strong>Savouré</strong> helps you explore and appreciate what makes our community's desserts so special.
        </p>
        <br><br>
        <p>
          Enjoy reading, discovering, and maybe even drooling a little, because here at <strong>Savouré</strong>, every dessert has a story.
        </p>
        <br><br>
        <hr>
      </div>
    </div>
  </section>

  <!-- About Me Section -->
  <section class="about-section">
    <div class="about-container">
      <div class="about-text">
        <h2>About Me</h2>
        <p>
          Hi! I’m Denelle, a dessert lover from Sariaya, Quezon. I started this blog to celebrate the 
          incredible local sweets we often take for granted. My goal is to shine a light on homegrown 
          delicacies and the stories behind them, straight from my taste buds to your screen.
        </p>
        <p>
          Growing up surrounded by rich traditions and vibrant flavors, I’ve always been passionate about food, especially desserts that carry a taste of home. Through this blog, I hope to preserve and promote the sweet treasures of our town. Whether it’s a fiesta favorite or a humble street snack, every bite has a story and I’m here to share it with you.
        </p>
      </div>
      <div class="about-image">
        <img src="images/me.jpg" alt="About Me" class="me">
      </div>
    </div>
  </section>

  <!-- Footer: Contact info, social links, and disclaimer -->
  <footer class="footer">
    <div class="content">
      <div class="left">
        <img src="images/logo.png" alt="Logo" />
        <p>
          Savouré is my personal space for sharing the sweet side of Sariaya, one dessert at a time. 
          Through honest reviews and personal insights, I highlight local favorites that reflect our town’s 
          rich food culture. Discover stories behind each treat and join me in celebrating the flavors that 
          make Sariaya special.
        </p>
      </div>
      <div class="right">
        <h2>Contact Us</h2>
        <p>We’d love to hear from you! Whether you have a question, suggestion, or just want to say hello, feel free to reach out.</p>
        <p class="contact">Email: ellenedmaestro@gmail.com</p>
        <p class="contact">Phone: +63 964 9707 980</p>
        <p>Location: Sariaya, Quezon, Philippines</p>
        <div class="social-icons">
          <!-- Social media links -->
          <a href="https://www.facebook.com/ashleymaestro.05" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/dnll.ashh/" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="https://x.com/elle_maestro" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
    <div class="disclaimer">
      <p>
        <strong>Disclaimer:</strong> The content shared on Savouré reflects my personal tastes, 
        experiences, and cultural perspective as I explore local desserts from Sariaya. 
        All reviews and opinions are based on individual preferences and should not be taken as professional 
        advice on ingredients, preparation, or food safety. Tastes may vary, and I encourage readers to explore 
        with an open mind.
      </p>
    </div>
    <div class="bottom">
      <p>&copy; 2025 Savouré. All rights reserved.</p>
      <div class="links2">
        <a href="Terms Of Use.php">Terms of Use</a>
        <a href="Privacy Policy.php">Privacy Policy</a>
      </div>
    </div>
  </footer>

  <script src="Main.js"></script> <!-- Main JS for menu and interactivity -->
</body>
</html>
