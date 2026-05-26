<?php function drawPlans() { ?>
  <main class="plans">

    <section class="section" style="padding-top: calc(var(--nav-height) + var(--space-12));">
      <div class="container">
        <div class="section-header">
          <div>
            <h1 class="section-header__title">choose your plan</h1>
          </div>
        </div>
        <p style="font-size:var(--fs-md);color:var(--color-text-secondary);font-weight:var(--fw-light);max-width:52ch;line-height:var(--lh-relaxed);">
          Simple pricing, no hidden fees. Pick the plan that fits your lifestyle.
        </p>
      </div>
    </section>

    <section class="section section--alt">
      <div class="container">
        <div class="grid">

          <!-- Basic -->
          <div class="card">
            <header>
              <span>plan 01</span>
              <h1>Basic</h1>
              <div class="plan-price">
                <span class="currency">€</span>20<span class="period">/month</span>
              </div>
            </header>
            <div class="content">
              <ul style="display:flex;flex-direction:column;gap:var(--space-4);list-style:none;">
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Personalized training plan
                </li>
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Nutrition consultations
                </li>
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Fixed training schedule
                </li>
                <li class="plan-feature muted">
                  <span class="plan-feature__icon plan-feature__icon--no">✕</span>
                  Flexible hours
                </li>
                <li class="plan-feature muted">
                  <span class="plan-feature__icon plan-feature__icon--no">✕</span>
                  Book fitness classes
                </li>
                <li class="plan-feature muted">
                  <span class="plan-feature__icon plan-feature__icon--no">✕</span>
                  All Evangelion clubs
                </li>
              </ul>
            </div>
            <footer>
              <a href="register.php" class="btn ghost lg" style="width:100%;">Get Started</a>
            </footer>
          </div>

          <!-- Intermediate (featured) -->
          <div class="card inverse">
            <div class="plan-card__badge">Most Popular</div>
            <header>
              <span>plan 02</span>
              <h1>Intermediate</h1>
              <div class="plan-price">
                <span class="currency">€</span>25<span class="period">/month</span>
              </div>
            </header>
            <div class="content">
              <ul style="display:flex;flex-direction:column;gap:var(--space-4);list-style:none;">
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Personalized training plan
                </li>
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Nutrition consultations
                </li>
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Flexible training hours
                </li>
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Up to 8 classes / month
                </li>
                <li class="plan-feature muted">
                  <span class="plan-feature__icon plan-feature__icon--no">✕</span>
                  All Evangelion clubs
                </li>
              </ul>
            </div>
            <footer>
              <a href="register.php" class="btn primary lg" style="width:100%;">Get Started</a>
            </footer>
          </div>

          <!-- Premium -->
          <div class="card">
            <header>
              <span>plan 03</span>
              <h1>Premium</h1>
              <div class="plan-price">
                <span class="currency">€</span>45<span class="period">/month</span>
              </div>
            </header>
            <div class="content">
              <ul style="display:flex;flex-direction:column;gap:var(--space-4);list-style:none;">
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Personalized training plan
                </li>
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Nutrition consultations
                </li>
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Flexible training hours
                </li>
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  Unlimited class bookings
                </li>
                <li class="plan-feature">
                  <span class="plan-feature__icon plan-feature__icon--yes">✓</span>
                  All Evangelion clubs
                </li>
              </ul>
            </div>
            <footer>
              <a href="register.php" class="btn ghost lg" style="width:100%;">Get Started</a>
            </footer>
          </div>

        </div>
      </div>
    </section>

  </main>
<?php } ?>
