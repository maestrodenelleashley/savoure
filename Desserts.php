<?php
// Start the session to track user login state
session_start();
// Check if user is logged in
$loggedIn = isset($_SESSION['username']);
?>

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
  <link rel="stylesheet" href="Desserts.css" />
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

  <div class="blog-layout">
    <!-- Main blog articles section -->
    <main class="blog-container">

      <!-- Article: Leche Flan -->
      <article class="food-blog" id="leche-flan">
        <header>
          <h1 class="blog-title">A Sweet Discovery: Leche Flan</h1>
          <p class="blog-meta">Sariaya, Quezon • Reviewed by me</p>
          <div class="image-container">
            <img src="images/flan.jpg" alt="Leche Flan" class="blog-image">
          </div>
        </header>
        <section class="blog-content">
          <p>This creamy delight is a staple in every Filipino celebration. Its golden caramel top and velvety custard make it both visually appealing and irresistibly delicious.</p>
          <div class="more-content">
            <p>Its smooth texture and deep caramel taste bring a nostalgic flavor of home. I love how this particular version balances richness with a hint of citrus. The slight zest enhances the overall flavor without overpowering the sweetness. It’s the perfect ending to any hearty meal.</p>
          </div>
          <p><a href="Leche-Flan.php" class="read-more">Read More</a></p>
          <p class="blog-rating"><strong>My Rating:</strong> ★★★★★</p>
        </section>
      </article>

      <!-- Article: Meringue -->
      <article class="food-blog" id="meringue">
        <header>
          <h1 class="blog-title">Light and Crisp: Meringue Magic</h1>
          <p class="blog-meta">Sariaya, Quezon • Reviewed by me</p>
          <div class="image-container">
            <img src="images/meringue3.jpg" alt="Meringue" class="blog-image">
          </div>
        </header>
        <section class="blog-content">
          <p>This airy, sweet treat is a delightful snack or dessert topper that melts in your mouth. Its delicate texture makes every bite feel like a whisper of sweetness.</p>
          <div class="more-content">
            <p>Meringue is made from whipped egg whites and sugar, baked to perfection until it forms a crisp, light shell. I especially enjoy the subtle vanilla flavor and satisfying crunch. Perfect with tea or coffee! Some versions even include a hint of almond or lemon zest for a flavor twist. Whether piped into shapes or dropped rustic-style, meringue never fails to charm.</p>
          </div>
          <p><a href="Meringue.php" class="read-more">Read More</a></p>
          <p class="blog-rating"><strong>My Rating:</strong> ★★★★☆</p>
        </section>
      </article>

      <!-- Article: Pasulbot -->
      <article class="food-blog" id="pasulbot">
        <header>
          <h1 class="blog-title">Wrapped in Flavor: The Charm of Pasulbot</h1>
          <p class="blog-meta">Sariaya, Quezon • Reviewed by me</p>
          <div class="image-container">
            <img src="images/pasulbot.jpg" alt="Pasulbot" class="blog-image">
          </div>
        </header>
        <section class="blog-content">
          <p>Pasulbot is a classic Filipino dessert, cherished for its unique texture and sweet flavor. It’s a staple at town fiestas and family gatherings here in Sariaya, passed down through generations.</p>
          <div class="more-content">
            <p>This delicacy is made with glutinous rice, coconut milk, and sugar, traditionally cooked and wrapped in banana leaves. Its soft and chewy bite, combined with the creamy coconut taste, brings a comforting nostalgia of home and celebrations. The aroma from the banana leaves adds a subtle earthiness that enhances every bite. Truly, Pasulbot is more than just a dessert, it's a slice of heritage on a plate.</p>
          </div>
          <p><a href="Pasulbot.php" class="read-more">Read More</a></p>
          <p class="blog-rating"><strong>My Rating:</strong> ★★★★☆</p>
        </section>
      </article>

      <!-- Article: Taho -->
      <article class="food-blog" id="taho">
        <header>
          <h1 class="blog-title">Morning Sweetness: A Cup of Taho</h1>
          <p class="blog-meta">Sariaya, Quezon • Reviewed by me</p>
          <div class="image-container">
            <img src="images/taho3.jpg" alt="Taho" class="blog-image">
          </div>
        </header>
        <section class="blog-content">
          <p>Taho is a classic Filipino street snack, beloved for its soft texture and sweet, comforting flavor. It’s not just food, it’s a part of our morning routine and local identity.</p>
          <div class="more-content">
            <p>This warm treat consists of fresh silken tofu, rich arnibal (brown sugar syrup), and chewy sago pearls. Often sold by street vendors in the early morning, taho is a nostalgic delight that brings back memories of childhood and simple joys. Its warm sweetness is perfect for starting the day. I always look forward to the vendor’s familiar call echoing through the neighborhood. That brief exchange over a warm cup of taho connects us to a shared cultural experience.</p>
          </div>
          <p><a href="Taho.php" class="read-more">Read More</a></p>
          <p class="blog-rating"><strong>My Rating:</strong> ★★★★☆</p>
        </section>
      </article>

      <!-- Article: Leche Puto -->
      <article class="food-blog" id="lecheputo">
        <header>
          <h1 class="blog-title">Layered Delight: Leche Puto Fusion</h1>
          <p class="blog-meta">Sariaya, Quezon • Reviewed by me</p>
          <div class="image-container">
            <img src="images/lecheputo.jpg" alt="Leche Puto" class="blog-image">
          </div>
        </header>
        <section class="blog-content">
          <p>Leche Puto is a creative and indulgent twist on two beloved Filipino treats: puto and leche flan. This fusion dessert is a crowd-pleaser, combining classic flavors in one convenient bite.</p>
          <div class="more-content">
            <p>This two-layered delicacy features a fluffy steamed rice cake base topped with rich, creamy leche flan. The contrast between the lightness of the puto and the smooth sweetness of the flan creates a delightful experience in every bite. Often served during fiestas and special occasions, Leche Puto is both festive and satisfying, perfect for dessert or merienda. I love how the caramel glaze on top adds an extra touch of sweetness and elegance. It’s a treat that always disappears fast on the table!</p>
          </div>
          <p><a href="Leche-Puto.php" class="read-more">Read More</a></p>
          <p class="blog-rating"><strong>My Rating:</strong> ★★★★☆</p>
        </section>
      </article>

    </main>

    <!-- Sidebar: Quick shortcuts to each dessert article -->
    <aside class="sidebar">
      <h2>Shortcuts</h2>
      <a href="#leche-flan" class="shortcut-btn">Leche Flan</a>
      <a href="#meringue" class="shortcut-btn">Meringue</a>
      <a href="#pasulbot" class="shortcut-btn">Pasulbot</a>
      <a href="#taho" class="shortcut-btn">Taho</a>
      <a href="#lecheputo" class="shortcut-btn">Leche Puto</a>
    </aside>
  </div>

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
