<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  require_once(__DIR__ . '/../database/equipment.class.php');
?>

<?php function drawAdminEquipment(array $equipment, ?Equipment $editItem = null, ?Session $session = null) { ?>
<main class="admin page alt">
  <div class="container">

    <h1 class="display">Manage<br /><em>Equipment.</em></h1>

    <?php if ($session): foreach ($session->getMessages() as $msg): ?>
      <p class="message <?= htmlspecialchars($msg['type']) ?>">
        <?= htmlspecialchars($msg['text']) ?>
      </p>
    <?php endforeach; endif; ?>

    <nav class="subnav">
      <a href="admin.php" class="btn ghost sm">Dashboard</a>
      <a href="admin_users.php" class="btn ghost sm">Users</a>
      <a href="admin_classes.php" class="btn ghost sm">Classes</a>
      <a href="admin_equipment.php" class="btn primary sm">Equipment</a>
      <a href="admin_analytics.php" class="btn ghost sm">Analytics</a>
    </nav>

    <?php if ($editItem): ?>
    <div class="card wide">
      <header>
        <span>editing</span>
        <h1>Edit Equipment</h1>
      </header>
      <div class="content">
        <form method="post" action="../actions/action_admin_equipment.php">
          <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
          <input type="hidden" name="_action" value="update">
          <input type="hidden" name="equipment_id" value="<?=$editItem->id?>">
          <div class="form">
            <label for="ee_name">Name</label>
            <input type="text" id="ee_name" name="name" required
                   value="<?= htmlspecialchars($editItem->name) ?>" />
          </div>
          <div class="form">
            <label for="ee_type">Type</label>
            <input type="text" id="ee_type" name="type" required
                   value="<?= htmlspecialchars($editItem->type) ?>" placeholder="Cardio, Strength..." />
          </div>
          <div class="formrow">
            <div class="form">
              <label for="ee_status">Status</label>
              <select id="ee_status" name="status" required>
                <option value="available"   <?= $editItem->status === 'available'   ? 'selected' : '' ?>>available</option>
                <option value="maintenance" <?= $editItem->status === 'maintenance' ? 'selected' : '' ?>>maintenance</option>
              </select>
            </div>
            <div class="form">
              <label for="ee_qty">Quantity</label>
              <input type="number" id="ee_qty" name="quantity" required min="1"
                     value="<?=$editItem->quantity?>" />
            </div>
          </div>
          <div style="display:flex; gap:var(--space-3)">
            <button type="submit" class="btn primary">Save Changes</button>
            <a href="admin_equipment.php" class="btn ghost">Cancel</a>
          </div>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <div class="card wide">
      <header>
        <span>all items</span>
        <h1>Equipment</h1>
      </header>
      <div class="content">
        <?php if (empty($equipment)): ?>
          <p style="color: var(--color-text-secondary);">No equipment found.</p>
        <?php else: ?>
          <div class="tablescroll"><div class="admintable equiptable">
            <div class="row head">
              <span>Name</span>
              <span>Type</span>
              <span>Status</span>
              <span>Qty</span>
              <span></span>
            </div>
            <?php foreach ($equipment as $item): ?>
            <div class="row">
              <span><?= htmlspecialchars($item->name) ?></span>
              <span class="muted"><?= htmlspecialchars($item->type) ?></span>
              <span>
                <span class="badge <?= $item->isAvailable() ? 'accent' : 'muted' ?>">
                  <?= htmlspecialchars($item->status) ?>
                </span>
              </span>
              <span class="mono"><?=$item->quantity?></span>
              <span class="actions">
                <a href="admin_equipment.php?edit=<?=$item->id?>" class="btn ghost sm">Edit</a>
                <form method="post" action="../actions/action_admin_equipment.php" class="inline"
                      onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($item->name)) ?>?')">
                  <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
                  <input type="hidden" name="_action" value="delete">
                  <input type="hidden" name="equipment_id" value="<?=$item->id?>">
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
        <span>equipment management</span>
        <h1>Add Equipment</h1>
      </header>
      <div class="content">
        <form method="post" action="../actions/action_admin_equipment.php">
          <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
          <input type="hidden" name="_action" value="create">
          <div class="form">
            <label for="ce_name">Name</label>
            <input type="text" id="ce_name" name="name" required placeholder="Treadmill" />
          </div>
          <div class="form">
            <label for="ce_type">Type</label>
            <input type="text" id="ce_type" name="type" required placeholder="Cardio, Strength..." />
          </div>
          <div class="formrow">
            <div class="form">
              <label for="ce_status">Status</label>
              <select id="ce_status" name="status" required>
                <option value="available">available</option>
                <option value="maintenance">maintenance</option>
              </select>
            </div>
            <div class="form">
              <label for="ce_qty">Quantity</label>
              <input type="number" id="ce_qty" name="quantity" required min="1" value="1" />
            </div>
          </div>
          <button type="submit" class="btn primary full">Add Equipment</button>
        </form>
      </div>
    </div>

  </div>
</main>
<?php } ?>
