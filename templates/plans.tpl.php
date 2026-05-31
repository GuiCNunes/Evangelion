<?php function drawPlanGrid($currentPlan = null, $session = null) { ?>
  <div class="grid">

    <article class="card <?= $currentPlan === 'basic' ? 'active' : '' ?>">
      <header>
        <span>plan 01</span>
        <h1>Basic</h1>
        <div class="planprice">
          <span class="currency">€</span>20<span class="period">/month</span>
        </div>
      </header>
      <div class="content">
        <ul class="planfeatures">
          <li class="planfeature"><span class="planicon">✓</span>Personalized training plan</li>
          <li class="planfeature"><span class="planicon">✓</span>Nutrition consultations</li>
          <li class="planfeature"><span class="planicon">✓</span>Fixed training schedule</li>
          <li class="planfeature muted"><span class="planicon">✕</span>Flexible hours</li>
          <li class="planfeature muted"><span class="planicon">✕</span>Book fitness classes</li>
          <li class="planfeature muted"><span class="planicon">✕</span>All Evangelion clubs</li>
        </ul>
      </div>
      <footer>
        <?php if (!$session || !$session->isLoggedIn()): ?>
          <a href="register.php" class="btn ghost lg">Get Started</a>
        <?php elseif ($currentPlan === 'basic'): ?>
          <span class="btn primary lg">Current Plan</span>
        <?php else: ?>
          <form method="post" action="../actions/action_plan.php">
            <input type="hidden" name="csrf" value="<?= $session->generateCsrf() ?>">
            <input type="hidden" name="plan" value="basic">
            <button type="submit" class="btn ghost lg">Select Plan</button>
          </form>
        <?php endif; ?>
      </footer>
    </article>

    <article class="card special <?= $currentPlan === 'intermediate' ? 'active' : '' ?>">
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
          <li class="planfeature"><span class="planicon">✓</span>Personalized training plan</li>
          <li class="planfeature"><span class="planicon">✓</span>Nutrition consultations</li>
          <li class="planfeature"><span class="planicon">✓</span>Flexible training hours</li>
          <li class="planfeature"><span class="planicon">✓</span>Up to 8 classes / month</li>
          <li class="planfeature muted"><span class="planicon">✕</span>All Evangelion clubs</li>
        </ul>
      </div>
      <footer>
        <?php if (!$session || !$session->isLoggedIn()): ?>
          <a href="register.php" class="btn primary lg">Get Started</a>
        <?php elseif ($currentPlan === 'intermediate'): ?>
          <span class="btn primary lg">Current Plan</span>
        <?php else: ?>
          <form method="post" action="../actions/action_plan.php">
            <input type="hidden" name="csrf" value="<?= $session->generateCsrf() ?>">
            <input type="hidden" name="plan" value="intermediate">
            <button type="submit" class="btn primary lg">Select Plan</button>
          </form>
        <?php endif; ?>
      </footer>
    </article>

    <article class="card <?= $currentPlan === 'premium' ? 'active' : '' ?>">
      <header>
        <span>plan 03</span>
        <h1>Premium</h1>
        <div class="planprice">
          <span class="currency">€</span>45<span class="period">/month</span>
        </div>
      </header>
      <div class="content">
        <ul class="planfeatures">
          <li class="planfeature"><span class="planicon">✓</span>Personalized training plan</li>
          <li class="planfeature"><span class="planicon">✓</span>Nutrition consultations</li>
          <li class="planfeature"><span class="planicon">✓</span>Flexible training hours</li>
          <li class="planfeature"><span class="planicon">✓</span>Unlimited class bookings</li>
          <li class="planfeature"><span class="planicon">✓</span>All Evangelion clubs</li>
        </ul>
      </div>
      <footer>
        <?php if (!$session || !$session->isLoggedIn()): ?>
          <a href="register.php" class="btn ghost lg">Get Started</a>
        <?php elseif ($currentPlan === 'premium'): ?>
          <span class="btn primary lg">Current Plan</span>
        <?php else: ?>
          <form method="post" action="../actions/action_plan.php">
            <input type="hidden" name="csrf" value="<?= $session->generateCsrf() ?>">
            <input type="hidden" name="plan" value="premium">
            <button type="submit" class="btn ghost lg">Select Plan</button>
          </form>
        <?php endif; ?>
      </footer>
    </article>

  </div>
<?php } ?>

<?php function drawPlans($currentPlan = null, $session = null) { ?>
  <main class="plans">

    <section class="section">
      <div class="container">
        <header>
          <div>
            <span>membership</span>
            <h2>choose your plan</h2>
          </div>
        </header>
        <p class="intro">Simple pricing, no hidden fees. Pick the plan that fits your lifestyle.</p>
        <?php if ($session): foreach ($session->getMessages() as $msg): ?>
          <p class="message <?= htmlspecialchars($msg['type']) ?>">
            <?= htmlspecialchars($msg['text']) ?>
          </p>
        <?php endforeach; endif; ?>
      </div>
    </section>

    <section class="section alt">
      <div class="container">
        <?php drawPlanGrid($currentPlan, $session); ?>
      </div>
    </section>

  </main>
<?php } ?>
