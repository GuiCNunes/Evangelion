<?php function drawHeader(?Session $session = null, string $activePage = 'home') { ?>
<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="EVANGELION" />
    <title>EVANGELION | Gym Management Platform</title>
    <link rel="stylesheet" href="../style.css"/>
  </head>
  <body>
    <header>
      <nav class="nav">
        <div class="nav__inner">
          <a href="index.php" class="nav__logo">
            <span class="nav__logo-text">EV<span>ANGELION</span></span>
          </a>
          <ul class="nav__links">
            <li><a href="index.php"   class="nav__link <?= $activePage === 'home'    ? 'nav__link--active' : '' ?>">Home</a></li>
            <li><a href="index.php"   class="nav__link <?= $activePage === 'schedule' ? 'nav__link--active' : '' ?>">Schedule</a></li>
            <li><a href="index.php"   class="nav__link <?= $activePage === 'trainers' ? 'nav__link--active' : '' ?>">Trainers</a></li>
            <li><a href="index.php"   class="nav__link <?= $activePage === 'equipment' ? 'nav__link--active' : '' ?>">Equipment</a></li>
            <li><a href="reviews.php" class="nav__link <?= $activePage === 'reviews' ? 'nav__link--active' : '' ?>">Reviews</a></li>
          </ul>
          <div class="nav__actions">
            <?php if ($session && $session->isLoggedIn()): ?>
              <span class="nav__link">Hello, <?= htmlspecialchars($session->getName()) ?></span>
              <a href="../actions/action_logout.php" class="btn ghost sm">Log Out</a>
            <?php else: ?>
              <a href="../pages/login.php" class="btn ghost sm">Log In</a>
              <a href="../pages/register.php" class="btn primary sm">Join Now</a>
            <?php endif; ?>
          </div>
        </div>
      </nav>
    </header>


<?php } ?>

<?php function drawHero(array $classes = [], int $memberCount = 0, int $trainerCount = 0) { ?>
  <main>
    <section class="hero">
      <div class="container">
        <div class="hero__inner">
          <div class="hero__content">
            <h1 class="hero__heading">
              Train<br />
              <em>Harder.</em><br />
              Manage<br />
              <em>Smarter.</em>
            </h1>
            <p class="hero__sub">
              EVANGELION brings together members and trainers in one platform.
            </p>
            <div class="hero__cta">
              <a href="../pages/index.php" class="btn primary lg">Start Your Journey</a>
            </div>
            <section class="hero__stats">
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
          <div class="hero__visual">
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
                <a href="index.php" class="btn ghost sm" style="width: 100%;">View Full Schedule</a>
              </footer>
            </div>
          </div>

        </div>
      </div>
    </section>
    <section class="section section--alt">
      <div class="container">
        <div class="section-header">
          <div>
            <span class="section-header__label">what we offer</span>
            <h2 class="section-header__title">everything you need</h2>
          </div>
        </div>
        <div class="features-grid">
          <article class="feature-item">
            <h3 class="feature-item__title">class scheduling</h3>
            <p class="feature-item__desc">Browse several classes. Enroll with one click.</p>
          </article>
          <article class="feature-item">
            <h3 class="feature-item__title">Trainer profiles</h3>
            <p class="feature-item__desc">Explore our expert trainers.</p>
          </article>
          <article class="feature-item">
            <h3 class="feature-item__title">equipment status</h3>
            <p class="feature-item__desc">Check real-time availability of every equipment.</p>
          </article>
          <article class="feature-item">
            <h3 class="feature-item__title">Reviews & feedback</h3>
            <p class="feature-item__desc">Leave ratings and reviews for classes you've attended. Your feedback helps everyone.</p>
          </article>
          <article class="feature-item">
            <h3 class="feature-item__title">member menu</h3>
            <p class="feature-item__desc">Update your photo, bio, and preferences anytime.</p>
          </article>
          <article class="feature-item">
            <h3 class="feature-item__title">membership plans</h3>
            <p class="feature-item__desc">Choose the perfect plan for your fitness journey.</p>
          </article>
        </div>
      </div>
    </section>
    <section class="cta-section">
      <div class="container">
        <div class="cta-section__inner">
          <div>
            <h2 class="cta-section__heading">ready to<br />start?</h2>
            <p class="cta-section__sub">Join hundreds of members training smarter.</p>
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
      <div class="footer__grid">
        <div>
          <span class="nav__logo-text">EV<span>ANGELION</span></span>
          <p class="footer__brand-desc">
            A gym management platform built by estudantes para estudantes ;)
          </p>
        </div>
        <nav>
          <p class="footer__col-title">Platform</p>
          <ul class="footer__links">
            <li><a href="index.php" class="footer__link">Class Schedule</a></li>
            <li><a href="index.php" class="footer__link">Trainers</a></li>
            <li><a href="index.php" class="footer__link">Equipment</a></li>
          </ul>
        </nav>
        <nav>
          <p class="footer__col-title">Account</p>
          <ul class="footer__links">
            <li><a href="pages/login.php" class="footer__link">Register</a></li>
            <li><a href="pages/login.php" class="footer__link">Log In</a></li>
            <li><a href="index.php" class="footer__link">My Profile</a></li>
            <li><a href="register.php" class="footer__link">Register</a></li>
            <li><a href="login.php" class="footer__link">Log In</a></li>
            <li><a href="index.php" class="footer__link">My Profile</a></li>
          </ul>
        </nav>
        <nav>
          <p class="footer__col-title">Info</p>
          <ul class="footer__links">
            <li><a href="index.php" class="footer__link">About EVANGELION</a></li>
            <li><a href="index.php" class="footer__link">Contact Us</a></li>
          </ul>
        </nav>
      </div>
      <div class="footer__bottom">
        <p class="footer__copy"> 2026 EVANGELION Gym Management Platform. LTW Project.</p>
      </div>
    </div>
  </footer>
</body>
</html>
<?php } ?>