<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../database/equipment.class.php');
?>

<?php function drawEquipment(array $equipment, array $types, string $activeType) { ?>
<main class="equipment page-cards page alt">
  <div class="container">

    <h1 class="display">Our<br /><em>Equipment.</em></h1>

    <nav class="filters">
      <a href="equipment.php"
         class="btn sm <?= $activeType === '' ? 'primary' : 'ghost' ?>">All</a>
      <?php foreach ($types as $type): ?>
        <a href="equipment.php?type=<?= urlencode($type) ?>"
           class="btn sm <?= $activeType === $type ? 'primary' : 'ghost' ?>">
          <?= htmlspecialchars($type) ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <?php if (empty($equipment)): ?>
      <div class="empty">
        <p>No equipment found<?= $activeType ? ' for ' . htmlspecialchars($activeType) : '' ?>.</p>
      </div>
    <?php else: ?>

      <div class="grid">
        <?php foreach ($equipment as $item): ?>
        <article class="card">

          <header>
            <span><?= htmlspecialchars($item->type) ?></span>
            <h1><?= htmlspecialchars($item->name) ?></h1>
          </header>

          <footer>
            <div class="stat">
              <span><?= $item->quantity ?></span>
              <p>units</p>
            </div>
            <span class="badge <?= $item->isAvailable() ? 'accent' : 'muted' ?>">
              <?= htmlspecialchars($item->status) ?>
            </span>
          </footer>

        </article>
        <?php endforeach; ?>
      </div>

    <?php endif; ?>

  </div>
</main>
<?php } ?>
