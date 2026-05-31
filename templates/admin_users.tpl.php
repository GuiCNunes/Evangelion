<?php

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawAdminUsers(array $users, ?Session $session = null) { ?>
<main class="admin page alt">
  <div class="container">

    <h1 class="display">Manage<br /><em>Users.</em></h1>

    <?php if ($session): foreach ($session->getMessages() as $msg): ?>
      <p class="message <?= htmlspecialchars($msg['type']) ?>">
        <?= htmlspecialchars($msg['text']) ?>
      </p>
    <?php endforeach; endif; ?>

    <nav class="subnav">
      <a href="admin.php" class="btn ghost sm">Dashboard</a>
      <a href="admin_users.php" class="btn primary sm">Users</a>
      <a href="admin_classes.php" class="btn ghost sm">Classes</a>
      <a href="admin_equipment.php" class="btn ghost sm">Equipment</a>
      <a href="admin_analytics.php" class="btn ghost sm">Analytics</a>
      <a href="admin_messages.php" class="btn ghost sm">Messages</a>
    </nav>

    <div class="card wide">
      <header>
        <span>all accounts</span>
        <h1>Users</h1>
      </header>
      <div class="content">
        <?php if (empty($users)): ?>
          <p class="muted">No users found.</p>
        <?php else: ?>
          <div class="tablescroll"><div class="admintable usertable">
            <div class="row head">
              <span>Name</span>
              <span>Username</span>
              <span>Email</span>
              <span>Role</span>
              <span></span>
            </div>
            <?php foreach ($users as $user): ?>
            <div class="row">
              <span><?= htmlspecialchars($user->name) ?></span>
              <span class="muted"><?= htmlspecialchars($user->username) ?></span>
              <span class="muted"><?= htmlspecialchars($user->email) ?></span>
              <span>
                <form method="post" action="../actions/action_admin_user.php" class="inline">
                  <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
                  <input type="hidden" name="_action" value="role">
                  <input type="hidden" name="user_id" value="<?=$user->id?>">
                  <select name="role" onchange="this.form.submit()" class="rolepick">
                    <option value="member"  <?= $user->role === 'member'  ? 'selected' : '' ?>>member</option>
                    <option value="trainer" <?= $user->role === 'trainer' ? 'selected' : '' ?>>trainer</option>
                    <option value="admin"   <?= $user->role === 'admin'   ? 'selected' : '' ?>>admin</option>
                  </select>
                </form>
              </span>
              <span class="actions">
                <form method="post" action="../actions/action_admin_user.php" class="inline"
                      onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($user->name)) ?>?')">
                  <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
                  <input type="hidden" name="_action" value="delete">
                  <input type="hidden" name="user_id" value="<?=$user->id?>">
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
        <span>account management</span>
        <h1>Create User</h1>
      </header>
      <div class="content">
        <form method="post" action="../actions/action_admin_user.php">
          <input type="hidden" name="csrf" value="<?=$session->generateCsrf()?>">
          <input type="hidden" name="_action" value="create">
          <div class="form">
            <label for="cu_name">Full Name</label>
            <input type="text" id="cu_name" name="name" required placeholder="Jane Doe" />
          </div>
          <div class="form">
            <label for="cu_username">Username</label>
            <input type="text" id="cu_username" name="username" required placeholder="janedoe" autocomplete="off" />
          </div>
          <div class="form">
            <label for="cu_email">Email</label>
            <input type="email" id="cu_email" name="email" required placeholder="jane@example.com" autocomplete="off" />
          </div>
          <div class="form">
            <label for="cu_password">Password</label>
            <input type="password" id="cu_password" name="password" required placeholder="••••••••" autocomplete="new-password" />
          </div>
          <div class="form">
            <label for="cu_role">Role</label>
            <select id="cu_role" name="role" required>
              <option value="member">member</option>
              <option value="trainer">trainer</option>
              <option value="admin">admin</option>
            </select>
          </div>
          <button type="submit" class="btn primary full">Create User</button>
        </form>
      </div>
    </div>

  </div>
</main>
<?php } ?>
