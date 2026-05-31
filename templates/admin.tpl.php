<?php

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawAdmin(int $memberCount, int $trainerCount, int $classCount, int $equipCount, ?Session $session = null) { ?>
<main class="admin page alt">
  <div class="container">

    <h1 class="display">Admin<br /><em>Panel.</em></h1>

    <?php if ($session): foreach ($session->getMessages() as $msg): ?>
      <p class="message <?= htmlspecialchars($msg['type']) ?>">
        <?= htmlspecialchars($msg['text']) ?>
      </p>
    <?php endforeach; endif; ?>

    <nav class="subnav">
      <a href="admin.php" class="btn primary sm">Dashboard</a>
      <a href="admin_users.php" class="btn ghost sm">Users</a>
      <a href="admin_classes.php" class="btn ghost sm">Classes</a>
      <a href="admin_equipment.php" class="btn ghost sm">Equipment</a>
      <a href="admin_analytics.php" class="btn ghost sm">Analytics</a>
      <a href="admin_messages.php" class="btn ghost sm">Messages</a>
    </nav>

    <div class="statsrow">
      <article class="stat card">
        <span><?=$memberCount?></span>
        <p>Members</p>
      </article>
      <article class="stat card">
        <span><?=$trainerCount?></span>
        <p>Trainers</p>
      </article>
      <article class="stat card">
        <span><?=$classCount?></span>
        <p>Classes</p>
      </article>
      <article class="stat card">
        <span><?=$equipCount?></span>
        <p>Equipment</p>
      </article>
    </div>

    <div class="quicklinks">
      <a href="admin_users.php" class="card link">
        <h2>Manage Users</h2>
        <p>Create accounts, update roles, and remove members or trainers.</p>
      </a>
      <a href="admin_classes.php" class="card link">
        <h2>Manage Classes</h2>
        <p>Add, edit, and remove fitness classes. Assign trainers.</p>
      </a>
      <a href="admin_equipment.php" class="card link">
        <h2>Manage Equipment</h2>
        <p>Track status and quantities of gym equipment.</p>
      </a>
    </div>

  </div>
</main>
<?php } ?>
