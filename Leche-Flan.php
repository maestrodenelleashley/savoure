<?php include 'Article.php'; ?>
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
  <link rel="stylesheet" href="All Dessert.css" />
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

  <!-- Dessert Detail Page -->
  <div class="dessert-banner">
    <!-- Banner image and title section -->
    <img src="images/flan.jpg" alt="Leche Flan Banner">
    <div class="banner-text">
      <h1 class="dessert-title">A Sweet Discovery: Leche Flan</h1>
      <p class="dessert-meta">Sariaya, Quezon • Reviewed by me</p>
    </div>
  </div>

  <div class="dessert-layout">
    <div class="dessert-article">
      <div class="dessert-content">
        <p>Leche Flan is one of the most iconic desserts in Filipino cuisine, often served during holidays, fiestas, and family gatherings. This creamy delight is made from egg yolks, sweetened condensed milk, evaporated milk, and a rich caramel syrup. Its golden caramel top and velvety custard make it both visually appealing and irresistibly delicious. Traditionally steamed in oval-shaped llaneras, Leche Flan brings a sense of comfort and nostalgia that connects generations of Filipino families.</p>
        <p>This creamy delight is a staple in every Filipino celebration. Its golden caramel top and velvety custard make it both visually appealing and irresistibly delicious. Its smooth texture and deep caramel taste bring a nostalgic flavor of home. I love how this particular version balances richness with a hint of citrus. The slight zest enhances the overall flavor without overpowering the sweetness. It’s the perfect ending to any hearty meal.</p>
        <p>As someone from Sariaya, Quezon, I’ve always had a special connection with Leche Flan. Every time I taste it, I’m reminded of childhood celebrations where it was always the star dessert. What makes this version stand out for me is the smooth texture and the balance of sweetness with a touch of bitterness from the caramel. I also love when there’s a bit of citrus zest, it adds just the right brightness without overpowering the flavor. Leche Flan isn’t just a treat for the taste buds; it’s a warm, familiar feeling that lingers long after the last bite.</p>
        <p class="dessert-rating"><strong>My Rating:</strong> ★★★★★</p>
      </div>

      <div class="dessert-extra-box">
        <h2>Why Leche Flan is Loved by Many</h2>
        <p>
          Leche Flan holds a special place in Filipino hearts not only because of its creamy texture and caramel richness, but also because it represents togetherness during holidays, fiestas, and family gatherings. 
          Its preparation is often a shared experience passed down through generations.
        </p>
        <img src="images/flan.png" alt="Slice of Leche Flan">
      </div>

      <!-- Comment Section -->
      <div class="comment-section" id="comments">
        <h2>Leave a Comment</h2>
        <!-- Comment form for user input -->
        <form class="comment-form" action="#comments" method="POST">
          <textarea name="comment" placeholder="Your Comment..." rows="5" required></textarea>
          <button type="submit" name="submit_comment">Post Comment</button>
        </form>

        <div class="comments-display">
          <?php
            // Count number of comments for this article
            $count_stmt = $conn->prepare("
                SELECT COUNT(*) as total 
                FROM comments 
                WHERE article_id = ?
            ");
            $count_stmt->bind_param("i", $article_id);
            $count_stmt->execute();
            $count_result = $count_stmt->get_result();
            $total_comments = $count_result->fetch_assoc()['total'];
          ?>
          <!-- Display total number of comments -->
          <h3>Comments (<?= $total_comments ?>)</h3>

          <ul id="comment-list">
            <?php
              // Retrieve comments and user data for this article
              $stmt = $conn->prepare("
                  SELECT c.comment, c.created_at, u.username, c.comment_id, c.user_id 
                  FROM comments c
                  JOIN users u ON c.user_id = u.user_id
                  WHERE c.article_id = ?
                  ORDER BY c.created_at DESC
              ");
              $stmt->bind_param("i", $article_id);
              $stmt->execute();
              $result = $stmt->get_result();

              while ($row = $result->fetch_assoc()):
                $is_own_comment = $user_id === $row['user_id']; // Check if user owns the comment
            ?>
              <li class="comment-item">
                <div class="comment-header">
                  <strong><?= htmlspecialchars($row['username']) ?></strong>
                  <span class="comment-date"><?= date('M j, Y · g:i A', strtotime($row['created_at'])) ?></span>
                </div>
                <?php if (isset($_POST['start_edit']) && $_POST['comment_id'] == $row['comment_id']): ?>
                  <form class="edit-form" action="#comments" method="POST">
                    <textarea name="new_comment" rows="3" required><?= htmlspecialchars($row['comment']) ?></textarea>
                    <input type="hidden" name="comment_id" value="<?= $row['comment_id'] ?>">
                    <button type="submit" name="edit_comment">Save</button>
                  </form>
                <?php else: ?>
                  <p class="comment-text"><?= nl2br(htmlspecialchars($row['comment'])) ?></p>
                <?php endif; ?>

                <!-- If the comment belongs to the logged-in user, show edit/delete buttons -->
                <?php if ($is_own_comment): ?>
                  <div class="comment-actions">
                    <!-- Button to start editing -->
                    <form action="#comments" method="POST" style="display:inline;">
                      <input type="hidden" name="comment_id" value="<?= $row['comment_id'] ?>">
                      <button type="submit" name="start_edit">Edit</button>
                    </form>
                    <!-- Button to delete comment with confirmation -->
                    <form action="#comments" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this comment?');">
                      <input type="hidden" name="comment_id" value="<?= $row['comment_id'] ?>">
                      <button type="submit" name="delete_comment">Delete</button>
                    </form>
                  </div>
                <?php endif; ?>
              </li>
            <?php endwhile; ?>
          </ul>
        </div>
      </div>
    </div>

    <!-- Sidebar with ingredients list -->
    <aside class="dessert-sidebar">
      <h2>Ingredients</h2>
      <ul>
        <li>10 egg yolks</li>
        <li>1 can (14 oz) condensed milk</li>
        <li>1 can (12 oz) evaporated milk</li>
        <li>1 tsp vanilla extract</li>
        <li>1 cup sugar (for caramel)</li>
      </ul>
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

  <script src="Main.js"></script> <!-- Main JavaScript file for interactivity -->
</body>
</html>
