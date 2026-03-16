<?php
$error = ""; // To store error messages

// Database connection setup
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

// Handle form submission when method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Trim inputs to remove unnecessary whitespace
  $username        = trim($_POST['username']);
  $email           = trim($_POST['email']);
  $password        = $_POST['password'];
  $confirmPassword = $_POST['confirm_password'];

  // Validate required fields
  if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
    $error = "All fields are required.";
  } elseif ($password !== $confirmPassword) {
    // Check if passwords match
    $error = "Passwords do not match.";
  } else {
    // Check if username or email already exists
    $checkUser = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
    $checkUser->bind_param("ss", $username, $email);
    $checkUser->execute();
    $checkUser->store_result();

    // If user already exists, show an error
    if ($checkUser->num_rows > 0) {
      $error = "Username or email already exists.";
    } else {
      // Hash the password
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      // Insert user into database
      $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $username, $email, $hashedPassword);

      // If registration is successful, redirect to login page
      if ($stmt->execute()) {
        header("Location: Log-in Form.php");
        exit();
      } else {
        // Show error if insert fails
        $error = "Registration failed. Please try again.";
      }
      $stmt->close();
    }
    $checkUser->close();
  }

  $conn->close();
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
  <link rel="stylesheet" href="Registration Form.css" />
</head>
<body>
  <!-- Navbar: Top navigation bar with logo, menu, links, and user profile/login -->
  <div class="navbar">
    <div class="logo-menu">
      <img src="images/logo.png" alt="Logo" />
      <button class="menu-toggle"><i class="fas fa-bars"></i></button>
    </div>
    <div class="links">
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

  <!-- Register Section -->
  <div class="register-container">
    <div class="register-box">
      <div class="register-form">
        <h2>Join Us<span class="red">.</span> Indulge<span class="red">.</span> Authentic<span class="red">.</span></h2>
        <p>Register and explore a world of endless flavors!</p>
        <form action="Registration Form.php" method="POST">
          <input type="text" name="username" placeholder="Username" required />
          <input type="email" name="email" placeholder="Email Address" required />
          <input type="password" name="password" placeholder="Enter your password" required />
          <input type="password" name="confirm_password" placeholder="Confirm Password" required />
          <button type="submit">Register</button>
          <?php if (!empty($error)): ?>
            <div class="alert-error">
              <i class="fas fa-exclamation-circle"></i>
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>
          <p class="login">Already have an account? <a href="Log-in Form.php">Login</a></p>
        </form>
      </div>
      <div class="register-image">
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
        <a href="terms.php">Terms of Use</a>
        <a href="privacy.php">Privacy Policy</a>
      </div>
    </div>
  </footer>

  <script src="Main.js"></script> <!-- Main JavaScript file for interactivity -->
</body>
</html>
