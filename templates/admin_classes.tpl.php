<?php
  declare(strict_types = 1);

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
            <label for="ec_name">Class Name</label>
            <input type="text" id="ec_name" name="name" required
                   value="<?= htmlspecialchars($editClass->name) ?>" />
          </div>
          <div class="form">
            <label for="ec_type">Type</label>
            <input type="text" id="ec_type" name="type" required
                   value="<?= htmlspecialchars($editClass->type) ?>" placeholder="e.g. Yoga, HIIT" />
          </div>
          <div class="form">
            <label for="ec_trainer">Trainer</label>
            <select id="ec_trainer" name="trainer_id">
              <option value="">No trainer</option>
              <?php foreach ($trainers as $t): ?>
                <option value="<?=$t->id?>" <?= $editClass->trainerId === $t->id ? 'selected' : '' ?>>
                  <?= htmlspecialchars($t->name) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form">
            <label for="ec_day">Day of Week</label>
            <select id="ec_day" name="day_of_week" required>
              <?php foreach ($days as $d): ?>
                <option value="<?=$d?>" <?= $editClass->dayOfWeek === $d ? 'selected' : '' ?>><?=$d?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="formrow">
            <div class="form">
              <label for="ec_start">Start Time</label>
              <input type="time" id="ec_start" name="start_time" required
                     value="<?= htmlspecialchars($editClass->startTime) ?>" />
            </div>
            <div class="form">
              <label for="ec_end">End Time</label>
              <input type="time" id="ec_end" name="end_time" required
                     value="<?= htmlspecialchars($editClass->endTime) ?>" />
            </div>
            <div class="form">
              <label for="ec_cap">Capacity</label>
              <input type="number" id="ec_cap" name="capacity" required min="1"
                     value="<?=$editClass->capacity?>" />
            </div>
          </div>
          <div class="form">
            <label for="ec_desc">Description
              <span style="color:var(--color-text-muted); font-weight:400; text-transform:none">(optional)</span>
            </label>
            <textarea id="ec_desc" name="description"><?= htmlspecialchars($editClass->description ?? '') ?></textarea>
          </div>
          <div style="display:flex; gap:var(--space-3)">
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
          <p style="color: var(--color-text-secondary);">No classes found.</p>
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
            <label for="cc_name">Class Name</label>
            <input type="text" id="cc_name" name="name" required placeholder="Morning Yoga" />
          </div>
          <div class="form">
            <label for="cc_type">Type</label>
            <input type="text" id="cc_type" name="type" required placeholder="Yoga, HIIT, Spinning..." />
          </div>
          <div class="form">
            <label for="cc_trainer">Trainer</label>
            <select id="cc_trainer" name="trainer_id">
              <option value="">No trainer</option>
              <?php foreach ($trainers as $t): ?>
                <option value="<?=$t->id?>"><?= htmlspecialchars($t->name) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form">
            <label for="cc_day">Day of Week</label>
            <select id="cc_day" name="day_of_week" required>
              <?php foreach ($days as $d): ?>
                <option value="<?=$d?>"><?=$d?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="formrow">
            <div class="form">
              <label for="cc_start">Start Time</label>
              <input type="time" id="cc_start" name="start_time" required />
            </div>
            <div class="form">
              <label for="cc_end">End Time</label>
              <input type="time" id="cc_end" name="end_time" required />
            </div>
            <div class="form">
              <label for="cc_cap">Capacity</label>
              <input type="number" id="cc_cap" name="capacity" required min="1" value="20" />
            </div>
          </div>
          <div class="form">
            <label for="cc_desc">Description
              <span style="color:var(--color-text-muted); font-weight:400; text-transform:none">(optional)</span>
            </label>
            <textarea id="cc_desc" name="description" placeholder="Describe the class..."></textarea>
          </div>
          <button type="submit" class="btn primary full">Add Class</button>
        </form>
      </div>
    </div>

  </div>
</main>
<?php } ?>
