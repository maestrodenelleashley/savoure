<?php session_start(); ?> 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Food Webpage</title>
  <!-- Google Fonts for custom font style -->
  <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville&display=swap" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <!-- Custom CSS for this page -->
  <link rel="stylesheet" href="Footer Links.css" />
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
          <!-- Show user dropdown if logged in -->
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

  <main class="terms">
    <h1>Terms of Use</h1>
    <p>Effective Date: March 27, 2025</p>
    <p>
      Welcome to Savouré. By accessing and using this platform, you agree to abide by the following Terms of Use. If you do not consent to these terms, we kindly ask that you refrain from using the site. Your continued use signifies acceptance of all policies outlined herein.
    </p>
    <h2>1. Use of Content</h2>
    <p>
      All content provided on this platform is intended solely for personal, non-commercial use. You are welcome to share links to our pages or content, but reproducing or copying the full content without prior permission is prohibited. Respecting intellectual property rights is essential to maintaining a fair and respectful community.
    </p>
    <h2>2. Intellectual Property</h2>
    <p>
      The intellectual property rights of all content, including images, text, and design, are owned by Savouré unless explicitly stated otherwise. Unauthorized use, reproduction, or distribution of our content may violate applicable laws and is strictly prohibited.
    </p>
    <h2>3. Comments and Conduct</h2>
    <p>
      We encourage respectful and constructive engagement from our users. Any comments or conduct that are offensive, spammy, or harmful will be removed without notice. We reserve the right to restrict or ban users who violate these guidelines to maintain a positive environment.
    </p>
    <h2>4. Third-Party Links</h2>
    <p>
      Our platform may contain links to external websites for your convenience. Please note that Savouré is not responsible for the content, practices, or policies of these third-party sites. We recommend reviewing their terms and privacy policies before engaging with their content.
    </p>
    <h2>5. No Professional Advice</h2>
    <p>
      The information shared on this platform reflects personal experiences and opinions. It should not be considered professional advice, and we recommend consulting qualified professionals for specific concerns related to health, safety, or legal matters.
    </p>
    <h2>6. Changes to Terms</h2>
    <p>
      We reserve the right to modify these Terms of Use at any time without prior notice. Continued use of the platform after any changes indicates your acceptance of the updated terms. We recommend reviewing this page periodically.
    </p>
    <h2>7. Contact Information</h2>
    <p>
      If you have any questions or concerns regarding these terms, please feel free to contact
    </p>
  </main>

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

  <!-- Main JavaScript file for interactivity -->
  <script src="Main.js"></script>
</body>
</html>
