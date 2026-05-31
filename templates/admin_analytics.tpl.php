<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawAdminAnalytics(array $topClasses, int $memberCount, int $activeMembers, int $totalEnrollments, int $classesAtCap, int $equipAvailable, int $equipMaintenance, int $equipUnavailable, ?Session $session = null) { ?>
<main class="admin page alt">
  <div class="container">

    <h1 class="display">Gym<br /><em>Analytics.</em></h1>

    <?php if ($session): foreach ($session->getMessages() as $msg): ?>
      <p class="message <?= htmlspecialchars($msg['type']) ?>">
        <?= htmlspecialchars($msg['text']) ?>
      </p>
    <?php endforeach; endif; ?>

    <nav class="subnav">
      <a href="admin.php" class="btn ghost sm">Dashboard</a>
      <a href="admin_users.php" class="btn ghost sm">Users</a>
      <a href="admin_classes.php" class="btn ghost sm">Classes</a>
      <a href="admin_equipment.php" class="btn ghost sm">Equipment</a>
      <a href="admin_analytics.php" class="btn primary sm">Analytics</a>
      <a href="admin_messages.php" class="btn ghost sm">Messages</a>
    </nav>

    <div class="statsrow">
      <article class="stat card">
        <span><?=$memberCount?></span>
        <p>Members</p>
      </article>
      <article class="stat card">
        <span><?=$activeMembers?></span>
        <p>Active Members</p>
      </article>
      <article class="stat card">
        <span><?=$totalEnrollments?></span>
        <p>Total Enrollments</p>
      </article>
      <article class="stat card">
        <span><?=$classesAtCap?></span>
        <p>Classes at Capacity</p>
      </article>
    </div>

    <div class="card wide">
      <header>
        <span>by enrollment</span>
        <h1>Most Popular Classes</h1>
      </header>
      <div class="content">
        <?php if (empty($topClasses)): ?>
          <p class="muted">No classes found.</p>
        <?php else: ?>
          <div class="tablescroll"><div class="admintable">
            <div class="row head">
              <span>Name</span>
              <span>Type</span>
              <span>Trainer</span>
              <span>Enrolled</span>
            </div>
            <?php foreach ($topClasses as $class): ?>
            <div class="row">
              <span><?= htmlspecialchars($class->name) ?></span>
              <span><span class="badge accent"><?= htmlspecialchars($class->type) ?></span></span>
              <span class="muted"><?= htmlspecialchars($class->trainerName ?? '—') ?></span>
              <span class="mono"><?=$class->enrolled?>/<?=$class->capacity?></span>
            </div>
            <?php endforeach; ?>
          </div></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card wide">
      <header>
        <span>current state</span>
        <h1>Equipment Status</h1>
      </header>
      <div class="content">
        <div class="tablescroll"><div class="admintable">
          <div class="row head">
            <span>Status</span>
            <span>Count</span>
          </div>
          <div class="row">
            <span>Available</span>
            <span class="mono"><?=$equipAvailable?></span>
          </div>
          <div class="row">
            <span>Maintenance</span>
            <span class="mono"><?=$equipMaintenance?></span>
          </div>
          <div class="row">
            <span>Unavailable</span>
            <span class="mono"><?=$equipUnavailable?></span>
          </div>
        </div></div>
      </div>
    </div>

  </div>
</main>
<?php } ?>
