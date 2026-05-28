<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php
function drawSchedule(array $classes, array $enrolledIds, string $activeDay, ?Session $session = null) {
  $days  = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
  $byDay = array_fill_keys($days, array());
  foreach ($classes as $class)
    $byDay[$class->dayOfWeek][] = $class;
  $today = date('l');
?>
<main class="schedule page">
  <div class="container">

    <h1 class="display">Class<br /><em>Schedule.</em></h1>

    <?php if ($session): foreach ($session->getMessages() as $msg): ?>
      <p class="message <?= htmlspecialchars($msg['type']) ?>">
        <?= htmlspecialchars($msg['text']) ?>
      </p>
    <?php endforeach; endif; ?>

    <nav class="filters">
      <a href="schedule.php"
         class="btn sm <?= $activeDay === '' ? 'primary' : 'ghost' ?>">All</a>
      <?php foreach ($days as $day): ?>
        <a href="schedule.php?day=<?= urlencode($day) ?>"
           class="btn sm <?= $activeDay === $day ? 'primary' : 'ghost' ?><?= $day === $today ? ' today' : '' ?>">
          <?= substr($day, 0, 3) ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <?php
    $hasAny = false;
    foreach ($byDay as $dayclasses) if (!empty($dayclasses)) { $hasAny = true; break; }
    if (!$hasAny): ?>
      <div class="empty">
        <p>No classes scheduled<?= $activeDay ? ' for ' . htmlspecialchars($activeDay) : '' ?>.</p>
      </div>
    <?php else: ?>

      <?php foreach ($days as $day): ?>
        <?php if (empty($byDay[$day])) continue; ?>
        <section class="day">
          <p>
            <?= htmlspecialchars($day) ?>
            <?php if ($day === $today): ?><span class="badge accent sm">today</span><?php endif; ?>
          </p>
          <ul class="list">
            <?php foreach ($byDay[$day] as $class):
              $enrolled = isset($enrolledIds[$class->id]);
              $full     = !$class->hasSpace();
            ?>
            <li class="item">
              <span class="time">
                <?= htmlspecialchars($class->startTime) ?><br />
                <?= htmlspecialchars($class->endTime) ?>
              </span>
              <div class="info">
                <p><?= htmlspecialchars($class->name) ?></p>
                <span class="badge accent sm"><?= htmlspecialchars($class->type) ?></span>
              </div>
              <span class="trainer">
                <?= htmlspecialchars($class->trainerName ?? 'TBA') ?>
              </span>
              <span class="spots <?= $full ? 'full' : '' ?>">
                <?= $class->enrolled ?>/<?= $class->capacity ?>
              </span>
              <div class="action">
                <?php if (!$session || !$session->isLoggedIn()): ?>
                  <a href="login.php" class="btn ghost sm">Log in</a>
                <?php elseif ($enrolled): ?>
                  <form method="post" action="../actions/action_cancel.php">
                    <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
                    <input type="hidden" name="class_id" value="<?= $class->id ?>" />
                    <button type="submit" class="btn ghost sm">Cancel</button>
                  </form>
                <?php elseif ($full): ?>
                  <span class="badge muted">Full</span>
                <?php else: ?>
                  <form method="post" action="../actions/action_enroll.php">
                    <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
                    <input type="hidden" name="class_id" value="<?= $class->id ?>" />
                    <button type="submit" class="btn primary sm">Enroll</button>
                  </form>
                <?php endif; ?>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>

    <?php endif; ?>

  </div>
</main>
<?php } ?>
