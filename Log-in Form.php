<?php
session_start(); // Start the session to manage user login state
 
// Redirect if already logged in
if (isset($_SESSION["user_id"])) {
  header("Location: Home Page.php");
  exit();
}

// Database connection
$servername   = "localhost";
$username_db  = "maestro";
$password_db  = "database";
$dbname       = "desserts";

// Create a new connection to the MySQL database
$conn = new mysqli($servername, $username_db, $password_db, $dbname);
// Check if the connection failed
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$error = ""; // To store error messages

// Check if form was submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];

  // Make sure both fields are filled
  if (!empty($username) && !empty($password)) {
    // Prepare a statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT user_id, email, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result(); // Store result to check number of rows

    // Check if the user exists
    if ($stmt->num_rows === 1) {
      // Bind result columns to variables
      $stmt->bind_result($user_id, $email, $hashed_password);
      $stmt->fetch();
      // Verify the entered password with the hashed one
      if (password_verify($password, $hashed_password)) {
        // Set session variables on successful login
        $_SESSION["user_id"]  = $user_id;
        $_SESSION["username"] = $username;
        $_SESSION["email"]    = $email;

        // Redirect to homepage
        header("Location: Home Page.php");
        exit();
      } else {
        // Password didn't match
        $error = "Invalid password.";
      }
    } else {
      // User not found
      $error = "User not found.";
    }

    $stmt->close(); 
  } else {
    // Fields were left empty
    $error = "All fields are required.";
  }

  $conn->close(); // Close database connection
}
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
  <link rel="stylesheet" href="Log-in Form.css"/>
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
        <a href="Log-in Form.php">Login | Register</a>
      </div>
    </div>
  </div>

  <!-- Login Section -->
  <div class="login-container">
    <div class="login-box">
      <div class="login-form">
        <h2>Flavors<span class="red">.</span> Stories<span class="red">.</span> Unfiltered<span class="red">.</span></h2>
        <p>Want to explore further? Log in and dive into the full flavor.</p>
        <form method="POST" action="Log-in Form.php">
          <input type="text" name="username" placeholder="Username" required />
          <input type="password" name="password" placeholder="Enter your password" required />
          <button type="submit">Login</button>
          <?php if (!empty($error)): ?>
            <div class="alert-error">
              <i class="fas fa-exclamation-circle"></i>
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>
          <p class="register">Don't have an account? <a href="Registration Form.php">Register</a></p>
        </form>
      </div>
      <div class="login-image">
        <div class="slider">
          <img src="images/food1.jpg" class="slide" />
          <img src="images/food2.jpg" class="slide" />
          <img src="images/food3.jpg" class="slide" />
          <img src="images/food4.jpg" class="slide" />
        </div>
      </div>
    </div>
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

  <script src="Main.js"></script> <!-- Main JavaScript file for interactivity -->
</body>
</html>
