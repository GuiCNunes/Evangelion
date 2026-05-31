<?php

  require_once(__DIR__ . '/../utils/session.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');
?>

<?php function drawAdminClasses(array $classes, array $trainers, ?FitnessClass $editClass = null, ?Session $session = null) {
  $days = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
?>
<main class="admin page alt">
  <div class="container">

    <h1 class="display">Manage<br /><em>Classes.</em></h1>

    <?php if ($session): foreach ($session->getMessages() as $msg): ?>
      <p class="message <?= htmlspecialchars($msg['type']) ?>">
        <?= htmlspecialchars($msg['text']) ?>
      </p>
    <?php endforeach; endif; ?>

    <nav class="subnav">
      <a href="admin.php" class="btn ghost sm">Dashboard</a>
      <a href="admin_users.php" class="btn ghost sm">Users</a>
      <a href="admin_classes.php" class="btn primary sm">Classes</a>
      <a href="admin_equipment.php" class="btn ghost sm">Equipment</a>
      <a href="admin_analytics.php" class="btn ghost sm">Analytics</a>
      <a href="admin_messages.php" class="btn ghost sm">Messages</a>
    </nav>

    <?php if ($editClass): ?>
    <div class="card wide">
      <header>
        <span>editing</span>
        <h1>Edit Class</h1>
      </header>
      <div class="content">
        <form method="post" action="../actions/action_admin_class.php">
          <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
          <input type="hidden" name="_action" value="update">
          <input type="hidden" name="class_id" value="<?=$editClass->id?>">
          <div class="form">
            <label>Class Name</label>
            <input type="text" name="name" required
                   value="<?= htmlspecialchars($editClass->name) ?>" />
          </div>
          <div class="form">
            <label>Type</label>
            <input type="text" name="type" required
                   value="<?= htmlspecialchars($editClass->type) ?>" placeholder="e.g. Yoga, HIIT" />
          </div>
          <div class="form">
            <label>Trainer</label>
            <select name="trainer_id">
              <option value="">No trainer</option>
              <?php foreach ($trainers as $t): ?>
                <option value="<?=$t->id?>" <?= $editClass->trainerId === $t->id ? 'selected' : '' ?>>
                  <?= htmlspecialchars($t->name) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form">
            <label>Day of Week</label>
            <select name="day_of_week" required>
              <?php foreach ($days as $d): ?>
                <option value="<?=$d?>" <?= $editClass->dayOfWeek === $d ? 'selected' : '' ?>><?=$d?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="formrow">
            <div class="form">
              <label>Start Time</label>
              <input type="time" name="start_time" required
                     value="<?= htmlspecialchars($editClass->startTime) ?>" />
            </div>
            <div class="form">
              <label>End Time</label>
              <input type="time" name="end_time" required
                     value="<?= htmlspecialchars($editClass->endTime) ?>" />
            </div>
            <div class="form">
              <label>Capacity</label>
              <input type="number" name="capacity" required min="1"
                     value="<?=$editClass->capacity?>" />
            </div>
          </div>
          <div class="form">
            <label>Description <span class="optional">(optional)</span></label>
            <textarea name="description"><?= htmlspecialchars($editClass->description ?? '') ?></textarea>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn primary">Save Changes</button>
            <a href="admin_classes.php" class="btn ghost">Cancel</a>
          </div>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <div class="card wide">
      <header>
        <span>all classes</span>
        <h1>Classes</h1>
      </header>
      <div class="content">
        <?php if (empty($classes)): ?>
          <p class="muted">No classes found.</p>
        <?php else: ?>
          <div class="tablescroll"><div class="admintable classtable">
            <div class="row head">
              <span>Name</span>
              <span>Type</span>
              <span>Trainer</span>
              <span>Day</span>
              <span>Time</span>
              <span>Cap</span>
              <span></span>
            </div>
            <?php foreach ($classes as $class): ?>
            <div class="row">
              <span><?= htmlspecialchars($class->name) ?></span>
              <span><span class="badge accent"><?= htmlspecialchars($class->type) ?></span></span>
              <span class="muted"><?= htmlspecialchars($class->trainerName ?? '—') ?></span>
              <span class="muted"><?= htmlspecialchars($class->dayOfWeek) ?></span>
              <span class="mono"><?= htmlspecialchars($class->startTime) ?>–<?= htmlspecialchars($class->endTime) ?></span>
              <span class="mono"><?=$class->enrolled?>/<?=$class->capacity?></span>
              <span class="actions">
                <a href="admin_classes.php?edit=<?=$class->id?>" class="btn ghost sm">Edit</a>
                <form method="post" action="../actions/action_admin_class.php" class="inline"
                      onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($class->name)) ?>?')">
                  <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
                  <input type="hidden" name="_action" value="delete">
                  <input type="hidden" name="class_id" value="<?=$class->id?>">
                  <button type="submit" class="btn ghost sm danger">Delete</button>
                </form>
              </span>
            </div>
            <?php endforeach; ?>
          </div></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card wide">
      <header>
        <span>class management</span>
        <h1>Add Class</h1>
      </header>
      <div class="content">
        <form method="post" action="../actions/action_admin_class.php">
          <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
          <input type="hidden" name="_action" value="create">
          <div class="form">
            <label>Class Name</label>
            <input type="text" name="name" required placeholder="Morning Yoga" />
          </div>
          <div class="form">
            <label>Type</label>
            <input type="text" name="type" required placeholder="Yoga, HIIT, Spinning..." />
          </div>
          <div class="form">
            <label>Trainer</label>
            <select name="trainer_id">
              <option value="">No trainer</option>
              <?php foreach ($trainers as $t): ?>
                <option value="<?=$t->id?>"><?= htmlspecialchars($t->name) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form">
            <label>Day of Week</label>
            <select name="day_of_week" required>
              <?php foreach ($days as $d): ?>
                <option value="<?=$d?>"><?=$d?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="formrow">
            <div class="form">
              <label>Start Time</label>
              <input type="time" name="start_time" required />
            </div>
            <div class="form">
              <label>End Time</label>
              <input type="time" name="end_time" required />
            </div>
            <div class="form">
              <label>Capacity</label>
              <input type="number" name="capacity" required min="1" value="20" />
            </div>
          </div>
          <div class="form">
            <label>Description <span class="optional">(optional)</span></label>
            <textarea name="description" placeholder="Describe the class..."></textarea>
          </div>
          <button type="submit" class="btn primary full">Add Class</button>
        </form>
      </div>
    </div>

  </div>
</main>
<?php } ?>
