<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawHeader(?Session $session = null, string $activePage = 'home') { ?>
<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="EVANGELION" />
    <title>EVANGELION | Gym Management Platform</title>
    <link rel="stylesheet" href="../style.css"/>
    <script>
      if (localStorage.getItem('theme') === 'dark')
        document.documentElement.setAttribute('theme', 'dark')
    </script>
    <script src="../js/theme.js" defer></script>
  </head>
  <body>
    <header>
      <nav class="nav">
        <div>
          <a href="index.php" class="logo">
            <span class="logotype">EV<span>ANGELION</span></span>
          </a>
          <ul>
            <li><a href="index.php"   class="<?= $activePage === 'home'     ? 'active' : '' ?>">Home</a></li>
            <li><a href="schedule.php" class="<?= $activePage === 'schedule' ? 'active' : '' ?>">Schedule</a></li>
            <li><a href="trainers.php" class="<?= $activePage === 'trainers' ? 'active' : '' ?>">Trainers</a></li>
            <li><a href="equipment.php" class="<?= $activePage === 'equipment' ? 'active' : '' ?>">Equipment</a></li>
            <li><a href="reviews.php" class="<?= $activePage === 'reviews'  ? 'active' : '' ?>">Reviews</a></li>
            <?php if ($session && $session->isAdmin()): ?>
              <li><a href="admin.php" class="<?= $activePage === 'admin' ? 'active' : '' ?>">Admin</a></li>
            <?php endif; ?>
          </ul>
          <div class="actions">
            <?php if ($session && $session->isLoggedIn()): ?>
              <a href="profile.php">Hello, <?= htmlspecialchars($session->getName()) ?></a>
              <a href="../actions/action_logout.php" class="btn ghost sm">Log Out</a>
            <?php else: ?>
              <a href="login.php" class="btn ghost sm">Log In</a>
              <a href="register.php" class="btn primary sm">Join Now</a>
            <?php endif; ?>
            <button id="themeToggle" class="btn ghost sm">Light</button>
          </div>
        </div>
      </nav>
    </header>


<?php } ?>

<?php function drawHero(array $classes = array(), int $memberCount = 0, int $trainerCount = 0) { ?>
  <main>
    <section class="hero">
      <div class="container">
        <div class="inner">
          <div class="content">
            <h1>
              Train<br />
              <em>Harder.</em><br />
              Manage<br />
              <em>Smarter.</em>
            </h1>
            <p>
              EVANGELION brings together members and trainers in one platform.
            </p>
            <div>
              <a href="register.php" class="btn primary lg">Start Your Journey</a>
            </div>
            <section class="stats">
              <article class="stat">
                <span><?= $memberCount ?>+</span>
                <p>members</p>
              </article>
              <article class="stat">
                <span>1.6M</span>
                <p>Kgs lifted</p>
              </article>
              <article class="stat">
                <span><?= $trainerCount ?></span>
                <p>trainers</p>
              </article>
            </section>
          </div>
          <div class="visual">
            <div class="card" id="schedule">
              <header>Today's classes</header>
              <?php if (empty($classes)): ?>
                <p style="padding: 1rem; color: var(--color-muted, #888);">No classes scheduled today.</p>
              <?php else: ?>
                <ul>
                  <?php foreach ($classes as $class): ?>
                    <li>
                      <header><?= htmlspecialchars($class->startTime) ?></header>
                      <div class="info">
                        <p><?= htmlspecialchars($class->name) ?></p>
                        <span><?= htmlspecialchars($class->trainerName ?? 'TBA') ?></span>
                      </div>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
              <footer>
                <a href="schedule.php" class="btn ghost sm" style="width: 100%;">View Full Schedule</a>
              </footer>
            </div>
          </div>

        </div>
      </div>
    </section>
    <section class="section alt">
      <div class="container">
        <header>
          <div>
            <span>what we offer</span>
            <h2>everything you need</h2>
          </div>
        </header>
        <div id="features">
          <article>
            <a href="schedule.php">
              <h3>class scheduling</h3>
              <p>Browse several classes. Enroll with one click.</p>
            </a>
          </article>
          <article>
            <a href="trainers.php">
              <h3>Trainer profiles</h3>
              <p>Explore our expert trainers.</p>
            </a>
          </article>
          <article>
            <a href="equipment.php">
              <h3>equipment status</h3>
              <p>Check real-time availability of every equipment.</p>
            </a>
          </article>
          <article>
            <a href="reviews.php">
              <h3>Reviews & feedback</h3>
              <p>Leave ratings and reviews for classes you've attended. Your feedback helps everyone.</p>
            </a>
          </article>
          <article>
            <a href="profile.php">
              <h3>member menu</h3>
              <p>Update your photo, bio, and preferences anytime.</p>
            </a>
          </article>
          <article>
            <a href="plans.php">
              <h3>membership plans</h3>
              <p>Choose the perfect plan for your fitness journey.</p>
            </a>
          </article>
        </div>
      </div>
    </section>
    <section class="cta">
      <div class="container">
        <div class="inner">
          <div>
            <h2>ready to<br />start?</h2>
            <p>Join hundreds of members training smarter.</p>
          </div>
          <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
            <a href="register.php" class="btn lg ghost inverse">Create Account</a>
            <a href="login.php" class="btn lg inverse">Log In</a>
          </div>
        </div>
      </div>
    </section>
<?php } ?>

<?php function drawFooter() { ?>
    <footer class="footer">
    <div class="container">
      <div class="grid">
        <div>
          <span class="logotype">EV<span>ANGELION</span></span>
          <p>
            A gym management platform built by estudantes para estudantes ;)
          </p>
        </div>
        <nav>
          <p>Platform</p>
          <ul>
            <li><a href="schedule.php">Class Schedule</a></li>
            <li><a href="trainers.php">Trainers</a></li>
            <li><a href="equipment.php">Equipment</a></li>
          </ul>
        </nav>
        <nav>
          <p>Account</p>
          <ul>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Log In</a></li>
            <li><a href="profile.php">My Profile</a></li>
          </ul>
        </nav>
        <nav>
          <p>Info</p>
          <ul>
            <li><a href="index.php">About EVANGELION</a></li>
            <li><a href="contact.php">Contact Us</a></li>
          </ul>
        </nav>
      </div>
      <div class="bottom">
        <p> 2026 EVANGELION Gym Management Platform. LTW Project.</p>
      </div>
    </div>
  </footer>
</body>
</html>
<?php } ?>
