<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../database/fitnessclass.class.php');
?>

<?php function drawRoster(FitnessClass $class, array $roster) { ?>
<main class="roster page">
  <div class="container">

    <a href="profile.php" class="btn ghost sm back">&#8592; Back to Profile</a>

    <h1 class="display"><?= htmlspecialchars($class->name) ?><br /><em>Roster.</em></h1>

    <div class="classinfo">
      <span class="badge accent"><?= htmlspecialchars($class->type) ?></span>
      <span class="badge muted"><?= htmlspecialchars($class->dayOfWeek) ?></span>
      <span class="badge muted"><?= htmlspecialchars($class->startTime) ?> – <?= htmlspecialchars($class->endTime) ?></span>
    </div>

    <?php if (empty($roster)): ?>
      <div class="empty">
        <p>No members enrolled yet.</p>
      </div>
    <?php else: ?>
      <div class="card wide">
        <header>
          <span><?= count($roster) ?> / <?= $class->capacity ?> spots filled</span>
          <h1>Enrolled Members</h1>
        </header>
        <div class="content">
          <div class="tablescroll"><div class="admintable">
            <div class="row head">
              <span>Name</span>
              <span>Username</span>
              <span>Email</span>
              <span>Enrolled</span>
            </div>
            <?php foreach ($roster as $member): ?>
            <div class="row">
              <span><?= htmlspecialchars($member['Name']) ?></span>
              <span class="muted"><?= htmlspecialchars($member['Username']) ?></span>
              <span class="muted"><?= htmlspecialchars($member['Email']) ?></span>
              <span class="muted"><?= htmlspecialchars(substr($member['EnrolledAt'], 0, 10)) ?></span>
            </div>
            <?php endforeach; ?>
          </div></div>
        </div>
      </div>
    <?php endif; ?>

  </div>
</main>
<?php } ?>
