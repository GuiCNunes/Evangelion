<?php
  declare(strict_types = 1);
?>

<?php
function drawTrainers(array $trainers, array $specializations, string $activeSpec, array $classCounts) {
?>
<main class="trainers page alt">
  <section class="container">

    <h1 class="display">Our<br /><em>Trainers.</em></h1>

    <div class="filters">
      <a href="trainers.php"
         class="btn sm <?= $activeSpec === '' ? 'primary' : 'ghost' ?>">All</a>
      <?php foreach ($specializations as $spec): ?>
        <a href="trainers.php?specialization=<?= urlencode($spec) ?>"
           class="btn sm <?= $activeSpec === $spec ? 'primary' : 'ghost' ?>">
          <?= htmlspecialchars($spec) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($trainers)): ?>
      <div class="empty">
        <p>No trainers found<?= $activeSpec ? ' for ' . htmlspecialchars($activeSpec) : '' ?>.</p>
      </div>
    <?php else: ?>

      <div class="grid">
        <?php foreach ($trainers as $trainer): ?>
        <article class="card">

          <header>
            <?php if ($trainer->photo): ?>
              <img src="<?= htmlspecialchars($trainer->photo) ?>"
                   alt="<?= htmlspecialchars($trainer->name) ?>"
                   class="photo lg" />
            <?php else: ?>
              <div class="photo lg placeholder">
                <?= htmlspecialchars(substr($trainer->name, 0, 1)) ?>
              </div>
            <?php endif; ?>
            <span>Trainer</span>
            <h1><?= htmlspecialchars($trainer->name) ?></h1>
          </header>

          <div class="content">
            <?php if ($trainer->specialization): ?>
              <div class="badges">
                <?php foreach (array_map('trim', explode(',', $trainer->specialization)) as $spec): ?>
                  <span class="badge accent"><?= htmlspecialchars($spec) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if ($trainer->bio): ?>
              <p><?= htmlspecialchars($trainer->bio) ?></p>
            <?php endif; ?>

            <?php if ($trainer->certifications): ?>
              <span class="badge muted"><?= htmlspecialchars($trainer->certifications) ?></span>
            <?php endif; ?>
          </div>

          <footer>
            <div class="stat">
              <span><?= $classCounts[$trainer->id] ?? 0 ?></span>
              <p>classes / week</p>
            </div>
          </footer>

        </article>
        <?php endforeach; ?>
      </div>

    <?php endif; ?>

  </section>
</main>

<?php } ?>
