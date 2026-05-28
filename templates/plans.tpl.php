<?php function drawPlanGrid() { ?>
  <div class="grid">
    <article class="card">
      <header>
        <span>plan 01</span>
        <h1>Basic</h1>
        <div class="planprice">
          <span class="currency">€</span>20<span class="period">/month</span>
        </div>
      </header>
      <div class="content">
        <ul class="planfeatures">
          <li class="planfeature">
            <span class="planicon">✓</span>
            Personalized training plan
          </li>
          <li class="planfeature">
            <span class="planicon">✓</span>
            Nutrition consultations
          </li>
          <li class="planfeature">
            <span class="planicon">✓</span>
            Fixed training schedule
          </li>
          <li class="planfeature muted">
            <span class="planicon">✕</span>
            Flexible hours
          </li>
          <li class="planfeature muted">
            <span class="planicon">✕</span>
            Book fitness classes
          </li>
          <li class="planfeature muted">
            <span class="planicon">✕</span>
            All Evangelion clubs
          </li>
        </ul>
      </div>
      <footer>
        <a href="register.php" class="btn ghost lg">Get Started</a>
      </footer>
    </article>
    <article class="card special">
      <div class="planbadge">Most Popular</div>
      <header>
        <span>plan 02</span>
        <h1>Intermediate</h1>
        <div class="planprice">
          <span class="currency">€</span>25<span class="period">/month</span>
        </div>
      </header>
      <div class="content">
        <ul class="planfeatures">
          <li class="planfeature">
            <span class="planicon">✓</span>
            Personalized training plan
          </li>
          <li class="planfeature">
            <span class="planicon">✓</span>
            Nutrition consultations
          </li>
          <li class="planfeature">
            <span class="planicon">✓</span>
            Flexible training hours
          </li>
          <li class="planfeature">
            <span class="planicon">✓</span>
            Up to 8 classes / month
          </li>
          <li class="planfeature muted">
            <span class="planicon">✕</span>
            All Evangelion clubs
          </li>
        </ul>
      </div>
      <footer>
        <a href="register.php" class="btn primary lg">Get Started</a>
      </footer>
    </article>
    <article class="card">
      <header>
        <span>plan 03</span>
        <h1>Premium</h1>
        <div class="planprice">
          <span class="currency">€</span>45<span class="period">/month</span>
        </div>
      </header>
      <div class="content">
        <ul class="planfeatures">
          <li class="planfeature">
            <span class="planicon">✓</span>
            Personalized training plan
          </li>
          <li class="planfeature">
            <span class="planicon">✓</span>
            Nutrition consultations
          </li>
          <li class="planfeature">
            <span class="planicon">✓</span>
            Flexible training hours
          </li>
          <li class="planfeature">
            <span class="planicon">✓</span>
            Unlimited class bookings
          </li>
          <li class="planfeature">
            <span class="planicon">✓</span>
            All Evangelion clubs
          </li>
        </ul>
      </div>
      <footer>
        <a href="register.php" class="btn ghost lg">Get Started</a>
      </footer>
    </article>
  </div>
<?php } ?>

<?php function drawPlans() { ?>
  <main class="plans">

    <section class="section">
      <div class="container">
        <header>
          <div>
            <span>membership</span>
            <h2>choose your plan</h2>
          </div>
        </header>
        <p class="intro">Simple pricing, hidden fees. Pick the plan that fits your lifestyle.</p>
      </div>
    </section>

    <section class="section alt">
      <div class="container">
        <?php drawPlanGrid(); ?>
      </div>
    </section>

  </main>
<?php } ?>
