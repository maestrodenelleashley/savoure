<?php 
// Start the session to manage user login state
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Food Webpage</title>
  <!-- Google Fonts for custom font style -->
  <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville&display=swap" rel="stylesheet" />
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <!-- Main CSS file -->
  <link rel="stylesheet" href="Home Page.css" />
</head>
<body>
  <!-- Navbar: Top navigation bar with logo, links, and user profile/login -->
  <div class="navbar">
    <div class="logo-menu">
      <img src="images/logo.png" alt="Logo" />
      <!-- Hamburger menu for mobile view -->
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
          <!-- If user is logged in, show user dropdown -->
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
              <!-- Logout form -->
              <form action="logout.php" method="post">
                <button type="submit" class="logout-btn">Log Out</button>
              </form>
            </div>
          </div>
        <?php else: ?>
          <!-- If not logged in, show login/register link -->
          <a href="Log-in Form.php">Login | Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Banner Section: Main image and introduction -->
  <div class="banner-image-wrapper">
    <div class="banner-image">
      <img src="images/hpimg1.png" alt="Banner" />
      <div class="banner-box">
        <h1>Sweet Treasures of Sariaya.</h1>
        <p>
          Discover and savor the finest desserts from Sariaya, Quezon. From local delicacies to timeless favorites, we bring you authentic reviews and the stories behind each delightful bite.
        </p>
        <!-- Link to desserts page -->
        <a href="Desserts.php" class="learn-more">
          Learn More
          <span class="arrow"><i class="fas fa-arrow-right"></i></span>
        </a>
        <img src="images/taho.jpg" id="taho" alt="Banner Image" />
      </div>
    </div>
  </div>

  <!-- Circle Box Section: Featured desserts in circles -->
  <div class="circle-box-wrapper">
    <div class="circle-row">
      <div class="circle"><img src="images/pasulbot.jpg" alt="Circle 1" /></div>
      <div class="circle"><img src="images/flan.jpg" alt="Circle 2" /></div>
      <div class="circle"><img src="images/meringue3.jpg" alt="Circle 3" /></div>
      <div class="circle"><img src="images/lecheputo.jpg" alt="Circle 4" /></div>
    </div>
    <div class="under-box">
      <h3>- Sweet Finds from My Hometown -</h3>
      <p>
        As someone who loves exploring local treats, these desserts have truly stood out to me. Each one offers a unique taste of Sariaya’s sweet culture. Whether it’s creamy, chewy, or rich with tradition, these are my personal must-tries that I think you’ll love too!
      </p>
    </div>
  </div>

  <!-- Banner Article Section: Highlighted dessert and story -->
  <div class="banner-article">
    <img src="images/flan.png" id="flan" alt="Banner Image" />
    <h3>Dessert in the Spotlight</h3>
    <hr />
    <p style="text-indent: 2em;">
      Indulge in the sweetest side of Sariaya, Quezon, where traditional desserts bring comfort, nostalgia, and cultural pride. From the crumbly delight of broas to the creamy richness of leche flan, with more desserts waiting to be discovered, each treat is lovingly made and steeped in generations of local tradition. These sweets are more than just indulgences; they’re cherished parts of our culinary heritage, often shared during celebrations, fiestas, and everyday gatherings.
    </p>
    <p style="text-indent: 2em;">
      We shine a light on the beloved desserts that define Sariaya’s unique flavor. Join us as we uncover their stories, ingredients, and what makes each one special. Whether you're a local or a curious traveler, you're sure to find something to satisfy your sweet cravings.
    </p>
  </div>

  <!-- Footer: Site info, contact, social links, and disclaimer -->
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
        <!-- Social media icons -->
        <div class="social-icons">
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

  <!-- Main JavaScript file for interactivity -->
  <script src="Main.js"></script>
</body>
</html>
